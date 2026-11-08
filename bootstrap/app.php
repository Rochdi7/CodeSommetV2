<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'super_admin' => \App\Http\Middleware\SuperAdmin::class,
        ]);

        // /index.php, /index.php/… → URL propre (301, une étape, GET/HEAD) avant toute
        // autre couche (pas de session démarrée pour une simple redirection).
        $middleware->prepend(\App\Http\Middleware\RedirectIndexPhp::class);

        // Langue FR / EN : slugs publics -> chemins internes, 301 des anciennes URL.
        $middleware->append(\App\Http\Middleware\LocalizeRequest::class);

        // Résultats d'outils (JSON) traduits pour les visiteurs EN, au moment de la réponse.
        $middleware->api(append: [\App\Http\Middleware\TranslateApiResponse::class]);

        // Baseline security headers on every response.
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // Collapses Blade indentation out of the rendered HTML (config/minify.php
        // scopes this to the homepage).
        $middleware->append(\App\Http\Middleware\MinifyHtml::class);

        // Trust reverse-proxy headers when TRUSTED_PROXIES is set (e.g. "*" or
        // a comma-separated list) so HTTPS/host detection works behind a proxy.
        if ($proxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(
                at: $proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)),
            );
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
