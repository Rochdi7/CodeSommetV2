<?php

namespace App\Http\Middleware;

use App\Support\ApiTranslator;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Réponses JSON des outils : traduites pour un visiteur EN (langue déduite de la
 * page d'origine par LocalizeRequest). Sans effet en français.
 */
class TranslateApiResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($response instanceof JsonResponse && app()->getLocale() !== config('localization.default', 'fr')) {
            $response->setData(ApiTranslator::translateDeep($response->getData(true)));
        }

        return $response;
    }
}
