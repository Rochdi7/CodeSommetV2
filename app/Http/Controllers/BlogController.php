<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Category;
use App\Support\Localizer;
use Illuminate\Http\Request;

/**
 * Blog bilingue : chaque article est rédigé dans une langue (colonne language)
 * et servi sous l'URL de cette langue (/blog/… ou /en/blog/…). Les versions
 * FR et EN d'un même article partagent translation_group (hreflang réciproques).
 */
class BlogController extends Controller
{
    public function index(Request $request)
    {
        $locale = app()->getLocale();
        $query = BlogPost::published()->inLocale($locale)->with(['category', 'tags'])->orderByDesc('published_at');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            // Bound the term and escape LIKE wildcards so a lone "%"/"_" cannot
            // force a full-table scan across the content longText column.
            $search = mb_substr((string) $request->search, 0, 100);
            if (mb_strlen(trim($search)) >= 2) {
                $escaped = addcslashes($search, '%_\\');
                $query->where(function ($q) use ($escaped) {
                    $q->where('title', 'like', "%{$escaped}%")
                      ->orWhere('excerpt', 'like', "%{$escaped}%")
                      ->orWhere('content', 'like', "%{$escaped}%");
                });
            }
        }

        // url() : liens de pagination dans la langue courante (/blog ou /en/blog).
        $posts = $query->paginate(9)->withQueryString()->withPath(url('/blog'));

        // Only categories that actually have a published post in this language.
        $categories = Category::whereHas('posts', fn ($q) => $q->published()->inLocale($locale))
            ->orderBy('name')
            ->get();

        $featuredPost = BlogPost::published()->inLocale($locale)->with('category')->orderByDesc('published_at')->first();

        return view('frontoffice.pages.blog.index', compact('posts', 'categories', 'featuredPost'));
    }

    public function show(string $slug)
    {
        $locale = app()->getLocale();
        $post = BlogPost::published()->with(['category', 'tags'])->where('slug', $slug)->firstOrFail();
        $translations = $post->publishedTranslations();

        // Article demandé dans l'autre langue : redirection permanente vers sa bonne URL.
        // - /en/blog/<article FR> : sa traduction anglaise si elle existe, sinon l'article FR ;
        // - /blog/<article EN>    : l'article lui-même sous /en (même contenu, liens conservés).
        if ($post->locale !== $locale) {
            $target = $locale !== Localizer::defaultLocale() ? ($translations->get($locale) ?? $post) : $post;

            return redirect()->to(Localizer::absolute($target->path()), 301);
        }

        // Ordre des langues de la config (fr puis en), quelle que soit la langue de l'original.
        $versions = [];
        foreach (array_keys(config('localization.locales')) as $versionLocale) {
            $version = $versionLocale === $post->locale ? $post : $translations->get($versionLocale);
            if ($version) {
                $versions[$versionLocale] = $version->path();
            }
        }
        Localizer::setPageVersions($post->path(), $versions);

        $relatedPosts = BlogPost::published()
            ->inLocale($locale)
            ->with('category')
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($relatedPosts->count() < 3) {
            $remaining = 3 - $relatedPosts->count();
            $morePosts = BlogPost::published()
                ->inLocale($locale)
                ->with('category')
                ->where('id', '!=', $post->id)
                ->whereNotIn('id', $relatedPosts->pluck('id'))
                ->orderByDesc('published_at')
                ->limit($remaining)
                ->get();
            $relatedPosts = $relatedPosts->merge($morePosts);
        }

        return view('frontoffice.pages.blog.show', compact('post', 'relatedPosts'));
    }
}
