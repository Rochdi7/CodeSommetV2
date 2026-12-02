<?php

namespace Database\Seeders\Concerns;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Tag;
use Carbon\CarbonImmutable;

/**
 * Shared upsert logic for the editorial seeders (SeoArticlesSeeder, SeoGuidesSeeder,
 * BlogTranslationsSeeder).
 *
 * - On an existing post (matched by slug) only the editorial fields are refreshed:
 *   status, category and publish date stay as they are, so a refresh never
 *   republishes a draft or reorders the blog.
 * - With $createMissing = false (used by data migrations on production) a slug that
 *   does not exist is skipped instead of created.
 * - 'language' and 'has_sponsored_links' are only written when the article sets them.
 * - Translations ('translation_of' => slug of the original): skipped when the original
 *   does not exist. Both posts share translation_group (the original's slug unless it
 *   already has a group). A new translation takes the original's category, status and
 *   publish date; image, author, read time, tags and sponsored flag fall back to the
 *   original's when the article does not set them.
 */
trait SyncsBlogArticles
{
    abstract protected function articles(): array;

    public function run(): void
    {
        $this->sync(true);
    }

    public function sync(bool $createMissing = true): int
    {
        $touched = 0;

        foreach ($this->articles() as $article) {
            $original = null;
            if (! empty($article['translation_of'])) {
                $original = BlogPost::with('tags')->where('slug', $article['translation_of'])->first();
                if (! $original) {
                    continue;
                }
            }

            $post = BlogPost::where('slug', $article['slug'])->first();

            if (! $post && ! $createMissing) {
                continue;
            }

            if (! $post) {
                $post = new BlogPost(['slug' => $article['slug']]);
                $post->category_id  = $original?->category_id ?? Category::firstOrCreate(
                    ['slug' => 'web-development'],
                    ['name' => 'Développement Web', 'color' => '#00AEEF']
                )->id;
                $post->status       = $original?->status ?? 'published';
                $post->published_at = $original?->published_at ?? CarbonImmutable::parse($article['published_at']);
            }

            $fields = [
                'title'            => $article['title'],
                'excerpt'          => $article['excerpt'],
                'content'          => $article['content'],
                'meta_title'       => $article['meta_title'],
                'meta_description' => $article['meta_description'],
                'author'           => $article['author'] ?? $original?->author ?? 'CodeSommet',
            ];
            foreach (['featured_image', 'featured_image_alt', 'featured_image_caption', 'featured_image_description'] as $key) {
                $fields[$key] = $article[$key] ?? $original?->{$key};
            }
            if ($original && ! $post->read_time) {
                $fields['read_time'] = $original->read_time;
            }
            if (isset($article['language'])) {
                $fields['language'] = $article['language'];
            }
            if (array_key_exists('has_sponsored_links', $article)) {
                $fields['has_sponsored_links'] = (bool) $article['has_sponsored_links'];
            } elseif ($original) {
                $fields['has_sponsored_links'] = (bool) $original->has_sponsored_links;
            }

            $post->fill($fields);

            if ($original) {
                $group = $original->translation_group ?: $original->slug;
                if ($original->translation_group !== $group) {
                    $original->translation_group = $group;
                    $original->save();
                }
                $post->translation_group = $group;
            }

            $post->save();

            $tagNames = $article['tags'] ?? ($original ? $original->tags->pluck('name')->all() : []);
            $tagIds = collect($tagNames)
                ->map(fn (string $name) => Tag::firstOrCreate(['name' => $name])->id)
                ->all();
            $post->tags()->sync($tagIds);

            $touched++;
        }

        return $touched;
    }
}
