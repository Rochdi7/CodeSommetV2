<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // URL localisées FR / EN : route()/url() renvoient le slug public de la
        // langue courante (voir config/localization.php et App\Support\Localizer).
        // Même construction que RoutingServiceProvider::registerUrlGenerator ; ses
        // extensions (session, clés de signature, rebinding des routes) s'appliquent.
        $this->app->singleton('url', function ($app) {
            $routes = $app['router']->getRoutes();
            $app->instance('routes', $routes);

            return new \App\Routing\LocalizedUrlGenerator(
                $routes,
                $app->rebinding('request', function ($app, $request) {
                    $app['url']->setRequest($request);
                }),
                $app['config']['app.asset_url']
            );
        });

        // Moteur central d'analyse : la page est téléchargée et parsée une
        // seule fois, puis chaque analyseur enrichit un jeu de données partagé
        // que tous les outils consomment. L'ordre d'enregistrement compte —
        // AssetAnalyzer et AccessibilityAnalyzer lisent la section `images`
        // produite par StructureAnalyzer.
        $this->app->bind(\App\Services\Analysis\AnalysisPipeline::class, function ($app) {
            return (new \App\Services\Analysis\AnalysisPipeline(
                $app->make(\App\Services\SafeHttpFetcher::class),
                $app->make(\App\Services\SafeUrlValidator::class),
            ))->registerMany([
                new \App\Services\Analysis\Analyzers\HttpAnalyzer(),
                new \App\Services\Analysis\Analyzers\MetaAnalyzer(),
                new \App\Services\Analysis\Analyzers\StructureAnalyzer(),
                new \App\Services\Analysis\Analyzers\SchemaAnalyzer(),
                new \App\Services\Analysis\Analyzers\AssetAnalyzer(),
                new \App\Services\Analysis\Analyzers\AccessibilityAnalyzer(),
                $app->make(\App\Services\Analysis\Analyzers\CrawlabilityAnalyzer::class),
                // En dernier : il lit content/assets/headings pour décider si
                // un rendu navigateur se justifie.
                $app->make(\App\Services\Analysis\Analyzers\RenderAnalyzer::class),
            ]);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiters();

        // Shared branded layout/components for transactional emails
        // (resources/views/emails/layout.blade.php + emails/partials/*).
        Blade::component('emails.layout', 'mail-layout');
        Blade::component('emails.partials.field-row', 'mail-field-row');

        // Force HTTPS URLs in production (behind a proxy, pair with TRUSTED_PROXIES).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }

    /**
     * Named rate limiters for public endpoints. Applied via `throttle:<name>`
     * middleware in the route files.
     */
    private function configureRateLimiters(): void
    {
        // API publique des outils, par IP. Les outils qui émettent une rafale de
        // requêtes sortantes par appel (jusqu'à 25 pour le vérificateur de liens)
        // reçoivent un budget bien plus strict, sans quoi l'endpoint peut servir
        // d'amplificateur : 20 appels/min × 25 requêtes = 500 requêtes sortantes.
        // Le quota est compté séparément pour chaque famille (clé distincte),
        // de sorte qu'un outil lourd n'épuise pas le quota des outils légers.
        RateLimiter::for('tools-api', function (Request $request) {
            $slug = (string) $request->route('slug');

            $heavy = in_array($slug, \App\Http\Controllers\ToolsApiController::HEAVY_TOOLS, true)
                || in_array($slug, (array) config('analysis.heavy_tools', []), true);

            return $heavy
                ? Limit::perMinute(5)->by('tools-heavy|' . $request->ip())
                : Limit::perMinute(20)->by('tools|' . $request->ip());
        });

        // Conservé pour un usage explicite via `throttle:tools-api-heavy`.
        RateLimiter::for('tools-api-heavy', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        // Compteur d'utilisation des outils (lecture + incrément) — coût DB
        // négligeable mais throttlé séparément pour ne pas partager le budget
        // des vrais appels d'analyse.
        RateLimiter::for('tools-usage', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));
        // Lecture du compteur (GET au chargement de chaque page outil) : bucket distinct,
        // sinon la simple navigation entre outils consomme le budget de l'incrément
        // (même nom de limiteur = même compteur) et renvoie des 429. Même plafond.
        RateLimiter::for('tools-usage-read', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));

        // Polling d'une analyse (GET /api/v2/runs/{id}) : lecture DB seule.
        // Clé préfixée distincte : ne partage jamais le compteur des scans
        // (POST /api/v2/tools/{slug}/runs reste sous `tools-api`).
        RateLimiter::for('analysis-runs-read', fn (Request $request) => Limit::perMinute(60)->by('analysis-read|' . $request->ip()));

        // Beacon analytics interne (POST /api/track). Un humain envoie quelques
        // lots par page ; 120/min par IP laisse de la marge aux bureaux derrière
        // un NAT partagé tout en coupant court à un script.
        RateLimiter::for('analytics', fn (Request $request) => Limit::perMinute(120)->by('analytics|' . $request->ip()));

        // Admin login — per IP + submitted email.
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(5)
            ->by($request->ip() . '|' . strtolower((string) $request->input('email'))));

        // Budget PIN unlock — per session + IP.
        RateLimiter::for('budget-unlock', fn (Request $request) => Limit::perMinute(5)
            ->by(($request->session()?->getId() ?? 'no-session') . '|' . $request->ip()));

        // Public form submissions.
        //
        // Two stacked limits per form: a burst cap (a human never submits the
        // contact form more than twice a minute) *and* an hourly cap. The
        // hourly one is what actually stops a spam run — an August 2026 bot
        // flood sent ~700 messages at 3-4/min, comfortably under a
        // minute-only limit of 5.
        //
        // Each stacked limit MUST use a distinct key. ThrottleRequests derives
        // the cache key from md5(limiterName . by()), so three limits sharing
        // the bare IP collapse onto ONE counter whose decay is set by the first
        // hit (60 s). The hour/day limits then never accumulate — which is
        // precisely how the September 2026 bot got exactly 2 messages through
        // every minute of the day. The window prefix keeps the counters apart.
        // « Recevez ce rapport par e-mail » (pages outils). Clés préfixées
        // distinctes : deux limites, deux compteurs.
        RateLimiter::for('tool-report', fn (Request $request) => [
            Limit::perMinute(3)->by('tool-report-minute:'.$request->ip()),
            Limit::perHour(10)->by('tool-report-hour:'.$request->ip()),
        ]);

        RateLimiter::for('newsletter', fn (Request $request) => [
            Limit::perMinute(3)->by('minute:'.$request->ip()),
            Limit::perHour(10)->by('hour:'.$request->ip()),
        ]);

        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinute(2)->by('minute:'.$request->ip()),
            Limit::perHour(5)->by('hour:'.$request->ip()),
            Limit::perDay(10)->by('day:'.$request->ip()),
        ]);

        RateLimiter::for('quote', fn (Request $request) => [
            Limit::perMinute(2)->by('minute:'.$request->ip()),
            Limit::perHour(5)->by('hour:'.$request->ip()),
            Limit::perDay(10)->by('day:'.$request->ip()),
        ]);
    }
}
