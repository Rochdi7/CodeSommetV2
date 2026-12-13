<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Support\Localizer;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/**
 * Sitemap XML dynamique.
 *
 * N'inclut que des URL canoniques, publiques et indexables (statut 200) :
 * pages cœur, légales, services, villes, outils, études de cas et articles
 * de blog publiés. Exclut l'admin, la preview du blog et l'API.
 *
 * Chaque page existe en FR (racine, slugs français) et en EN (/en) : les deux
 * URL sont listées, avec les alternatives hreflang réciproques (fr, en,
 * x-default = FR). Articles de blog : chacun sous l'URL de sa langue, avec
 * les hreflang de ses traductions (même translation_group).
 */
class SitemapController extends Controller
{
    public function index(): Response
    {
        $base = rtrim(config('app.url'), '/');
        $sitemap = Sitemap::create();

        foreach ($this->staticPaths() as $path) {
            foreach ($this->localizedTags($path) as $tag) {
                $sitemap->add($tag);
            }
        }

        // Pages vidéo (watch pages) + extension sitemap vidéo Google.
        $noindexedCaseStudies = config('pages.noindexed_case_studies', []);
        foreach (config('videos', []) as $slug => $video) {
            if (in_array($slug, $noindexedCaseStudies, true)) {
                continue;
            }
            $seconds = (int) preg_replace('/\D/', '', $video['duration']);
            foreach ($this->localizedTags('/our-work/'.$slug.'/video') as $locale => $tag) {
              $sitemap->add(
                $tag
                    ->addVideo(
                        asset($video['thumbnail']),
                        trans("videos.{$slug}.name", [], $locale),
                        trans("videos.{$slug}.description", [], $locale),
                        asset($video['file']),
                        null,
                        [
                            'duration' => $seconds,
                            'publication_date' => $video['upload_date'],
                            'family_friendly' => 'yes',
                        ]
                    )
              );
            }
        }

        // Articles publiés — lastmod réel (date de dernière modification).
        $posts = BlogPost::published()->orderByDesc('published_at')
            ->get(['id', 'slug', 'language', 'translation_group', 'updated_at']);
        foreach ($posts as $post) {
            $tag = Url::create(Localizer::absolute($post->path()))
                ->setLastModificationDate($post->updated_at ?? now());

            $versions = $post->translation_group
                ? $posts->where('translation_group', $post->translation_group)->keyBy(fn (BlogPost $p) => $p->locale)
                : collect();
            if ($versions->count() > 1) {
                foreach ($versions as $versionLocale => $version) {
                    $tag->addAlternate(Localizer::absolute($version->path()), config("localization.locales.{$versionLocale}.hreflang", $versionLocale));
                }
                $tag->addAlternate(Localizer::absolute(($versions->get(Localizer::defaultLocale()) ?? $post)->path()), 'x-default');
            }
            $sitemap->add($tag);
        }

        return response($sitemap->render(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * Une balise <url> par langue pour un chemin interne, chacune portant les
     * alternatives hreflang de toutes les langues + x-default.
     *
     * @return array<string, Url> locale => tag
     */
    private function localizedTags(string $internal): array
    {
        $alternates = Localizer::alternates($internal);
        if ($alternates === []) {
            return [Localizer::defaultLocale() => Url::create(Localizer::absolute($internal))];
        }

        $tags = [];
        foreach ($alternates as $locale => $url) {
            $tag = Url::create($url);
            if (count($alternates) > 1) {
                foreach ($alternates as $altLocale => $altUrl) {
                    $tag->addAlternate($altUrl, config("localization.locales.{$altLocale}.hreflang", $altLocale));
                }
                $tag->addAlternate($alternates[Localizer::defaultLocale()], 'x-default');
            }
            $tags[$locale] = $tag;
        }

        return $tags;
    }

    /**
     * Chemins internes (routes) des pages statiques.
     *
     * @return list<string>
     */
    private function staticPaths(): array
    {
        $paths = ['/', '/about', '/contact', '/get-quote', '/our-work', '/industries', '/locations', '/tools', '/blog'];

        foreach (config('pages.legal', []) as $slug) {
            $paths[] = "/legal/{$slug}";
        }

        foreach (config('pages.services', []) as $slug) {
            $paths[] = "/services/{$slug}";
        }

        // Landing pages publiées en anglais seulement (pas de version FR).
        foreach (config('pages.en_only_services', []) as $slug) {
            $paths[] = "/services/{$slug}";
        }

        foreach (config('pages.cities', []) as $city) {
            $paths[] = "/web-development-company/{$city}";
        }

        // Outils et études de cas : l'existence de la vue Blade fait office de whitelist.
        foreach (File::glob(resource_path('views/frontoffice/pages/tools/*.blade.php')) as $file) {
            $paths[] = '/tools/'.basename($file, '.blade.php');
        }

        $noindexedCaseStudies = config('pages.noindexed_case_studies', []);
        foreach (File::glob(resource_path('views/frontoffice/pages/our-work/*.blade.php')) as $file) {
            $slug = basename($file, '.blade.php');
            if (in_array($slug, $noindexedCaseStudies, true)) {
                continue;
            }
            $paths[] = '/our-work/'.$slug;
        }

        return $paths;
    }
}
