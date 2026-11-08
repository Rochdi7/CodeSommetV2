<?php

namespace App\Routing;

use App\Support\Localizer;
use Illuminate\Routing\UrlGenerator;

/**
 * route('about') / url('/about') → URL publique de la langue courante
 * (/a-propos en FR, /en/about en EN). Les chemins qui ne sont pas des pages
 * publiques (admin, API, assets…) sont rendus tels quels.
 */
class LocalizedUrlGenerator extends UrlGenerator
{
    public function route($name, $parameters = [], $absolute = true)
    {
        return Localizer::localizeUrl(parent::route($name, $parameters, $absolute));
    }

    public function to($path, $extra = [], $secure = null)
    {
        return Localizer::localizeUrl(parent::to($path, $extra, $secure));
    }
}
