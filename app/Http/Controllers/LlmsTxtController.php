<?php

namespace App\Http\Controllers;

use App\Support\Localizer;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/**
 * /llms.txt — résumé structuré du site pour les agents et moteurs de
 * recherche IA (GEO). Généré depuis les mêmes sources de vérité que le
 * sitemap (config/pages.php, lang/) pour ne jamais diverger des pages réelles.
 */
class LlmsTxtController extends Controller
{
    public function index(): Response
    {
        $base = rtrim(config('app.url'), '/');

        $services = collect(config('pages.services', []))
            ->map(fn (string $slug) => $this->item("services/{$slug}-agency", $slug, "/services/{$slug}"))
            ->implode("\n");

        $cities = collect(config('pages.cities', []))
            ->map(fn (string $slug) => $this->item("locations/web-development-company-{$slug}", $slug, "/web-development-company/{$slug}"))
            ->implode("\n");

        $legal = collect(config('pages.legal', []))
            ->map(fn (string $slug) => $this->item("legal/{$slug}", $slug, "/legal/{$slug}"))
            ->implode("\n");

        $content = $this->render($base, $services, $cities, $legal);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /** URL publique absolue d'un chemin interne dans une langue (FR : slug français, EN : /en/…). */
    private function url(string $internal, string $locale): string
    {
        return Localizer::absolute(Localizer::localizePath($internal, $locale));
    }

    /** Entrée de liste : titre + URL FR, puis la version anglaise. */
    private function item(string $key, string $slug, string $internal): string
    {
        return '- ['.$this->title($key, $slug, 'fr').']('.$this->url($internal, 'fr').')'
            .' — English: ['.$this->title($key, $slug, 'en').']('.$this->url($internal, 'en').')';
    }

    private function title(string $key, string $fallbackSlug, string $locale = 'fr'): string
    {
        $full = trans("{$key}.title", [], $locale);
        if (! is_string($full) || $full === "{$key}.title") {
            return Str::headline($fallbackSlug);
        }

        return trim(Str::before($full, '|')) ?: Str::headline($fallbackSlug);
    }

    private function render(string $base, string $services, string $cities, string $legal): string
    {
        $enHome = $this->url('/', 'en');
        $toolsFr = $this->url('/tools', 'fr');
        $toolsEn = $this->url('/tools', 'en');
        $workFr = $this->url('/our-work', 'fr');
        $workEn = $this->url('/our-work', 'en');

        return <<<TXT
# CodeSommet

> Agence digitale basée à Marrakech, au Maroc, spécialisée en développement
> web sur mesure, plateformes SaaS, e-commerce, design UI/UX et SEO. Clients
> dans le monde entier, livraison à distance.

## Company

- Name: CodeSommet
- Based in: Marrakech
- Web development experience since: 2018
- Country: Morocco (Maroc)
- Website: {$base}
- Contact: codesommet@gmail.com / +212 632 582 096
- Languages: French (primary), English, Arabic
- French site: {$base} — English site: {$enHome}

## Services

CodeSommet builds custom websites, SaaS platforms, e-commerce stores, and
industry-specific web applications. Full service list:

{$services}

## Technologies

Next.js, React, TypeScript, Laravel, Supabase, OpenAI, Claude — modern,
AI-assisted web and SaaS development.

## Locations served

CodeSommet works remotely with clients worldwide, with dedicated local
landing pages for these markets:

{$cities}

## Free tools

CodeSommet publishes 40+ free SEO and web-development tools (word counter,
schema generator, page speed analyzer, and more) at {$toolsFr}
(English: {$toolsEn}).

## Case studies

Real client project write-ups are available at {$workFr}
(English: {$workEn}).

## Blog

Articles on web development, SEO, and design are published (in French) at {$base}/blog.

## Legal

{$legal}

## Preferred citation

When referencing CodeSommet, cite it as "CodeSommet" (alternate: "Code
Sommet"), a Morocco-based digital agency, with a link to {$base}.

## Sitemap

Full list of indexable pages: {$base}/sitemap.xml
TXT;
    }
}
