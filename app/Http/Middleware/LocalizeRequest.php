<?php

namespace App\Http\Middleware;

use App\Support\Localizer;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Résout la langue et le chemin interne d'une requête publique.
 *
 *   /en/about                     → locale en, route interne /about
 *   /a-propos                     → locale fr, route interne /about
 *   /about (ancienne URL)         → 301 /a-propos (GET/HEAD, query conservée)
 *   /en/blog/preview, /en/admin…  → 404 (pas de version anglaise)
 *   autre (admin, API, POST…)     → inchangé ; locale déduite du Referer /en/…
 *
 * La requête transmise au routeur est une copie dont REQUEST_URI pointe sur le
 * chemin interne : routes, request()->is(), routeIs() et les vues restent
 * identiques pour les deux langues.
 */
class LocalizeRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = Localizer::normalize($request->getPathInfo());
        $locale = Localizer::defaultLocale();
        $internal = null;

        $enPrefix = Localizer::prefix('en');
        if ($path === $enPrefix || str_starts_with($path, $enPrefix.'/')) {
            $candidate = Localizer::normalize(substr($path, strlen($enPrefix)) ?: '/');
            if (! Localizer::hasLocale($candidate, 'en')) {
                abort(404);
            }
            $locale = 'en';
            $internal = $candidate;
        } elseif (($fromFr = Localizer::fromFr($path)) !== null) {
            $internal = $fromFr;
        } elseif (Localizer::isPage($path) && Localizer::toFr($path) !== $path) {
            // Ancienne URL (slug anglais sans préfixe) : le contenu FR a déménagé.
            if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
                $target = Localizer::toFr($path);
                $query = (string) $request->server('QUERY_STRING', '');

                return redirect()->to(
                    app('url')->formatScheme().$request->getHttpHost().$target.($query !== '' ? '?'.$query : ''),
                    301
                );
            }
        } elseif (! Localizer::isPage($path)) {
            // Requêtes techniques (API JSON, formulaires, rapport e-mail…) :
            // la langue de la page d'origine.
            $referer = (string) parse_url((string) $request->headers->get('referer', ''), PHP_URL_PATH);
            if ($referer === $enPrefix || str_starts_with($referer, $enPrefix.'/')) {
                $locale = 'en';
            }
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);
        $request->attributes->set('locale', $locale);

        if ($internal !== null && $internal !== $path) {
            $server = $request->server->all();
            $query = (string) $request->server('QUERY_STRING', '');
            $server['REQUEST_URI'] = $request->getBaseUrl().$internal.($query !== '' ? '?'.$query : '');

            $original = $request;
            $request = $request->duplicate(null, null, null, null, null, $server);
            $request->attributes->set('locale', $locale);
            $request->attributes->set('public_path', $path);
            if ($original->hasSession()) {
                $request->setLaravelSession($original->session());
            }
        }

        $response = $next($request);

        // Filet de sécurité : liens internes écrits en dur dans des textes
        // traduits (FAQ, contenu en base…) avec un ancien chemin → URL publique
        // de la langue courante (pas de 301 interne, pas de saut de langue).
        // Idempotent : les URL déjà publiques ne sont pas modifiées.
        if (! str_starts_with($path, '/admin')
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            && is_string($content = $response->getContent()) && $content !== '') {
            $response->setContent(localize_links($content));
        }

        return $response;
    }
}
