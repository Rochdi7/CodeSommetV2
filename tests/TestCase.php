<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Uri;

abstract class TestCase extends BaseTestCase
{
    /**
     * Les requêtes de test partent EXACTEMENT de l'URL écrite dans le test.
     *
     * Par défaut Laravel construit l'URL de test avec url(), or url() est
     * localisé (App\Routing\LocalizedUrlGenerator) : $this->get('/about')
     * demandait en réalité /a-propos (ou /en/about si la requête précédente
     * était en anglais — la locale de l'application persiste entre deux
     * requêtes d'un même test). Les anciennes URL (301) devenaient impossibles
     * à tester et la langue « fuyait » d'une requête à l'autre.
     *
     * Les tests qui veulent la page publique utilisent lurl('/chemin-interne').
     */
    protected function prepareUrlForRequest($uri)
    {
        $uri = $uri instanceof Uri ? $uri->value() : $uri;

        if (str_starts_with($uri, '/')) {
            $uri = substr($uri, 1);
        }

        $plain = new UrlGenerator($this->app['router']->getRoutes(), $this->app['request']);

        return trim($plain->to($uri), '/');
    }
}
