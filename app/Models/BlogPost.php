<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use HasFactory;

    /** Signature unique du blog : tous les articles sont signés par la marque. */
    public const AUTHOR = 'CodeSommet';

    protected static function booted(): void
    {
        static::saving(function (self $post): void {
            $post->author = self::AUTHOR;
        });
    }

    /** Toujours la marque, quelle que soit la valeur stockée. */
    public function getAuthorAttribute(): string
    {
        return self::AUTHOR;
    }

    public function setAuthorAttribute($value): void
    {
        $this->attributes['author'] = self::AUTHOR;
    }

    /**
     * Build a slug that does not collide with an existing post. Mirrors the
     * Category/Tag helpers. The base is constrained to the public route regex
     * ([a-z0-9-]+) via Str::slug so a saved post is always reachable.
     */
    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'article';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'featured_image_alt',
        'featured_image_caption',
        'featured_image_description',
        'category_id',
        'author',
        'author_avatar',
        'read_time',
        'meta_title',
        'meta_description',
        'status',
        'published_at',
        'language',
        'translation_group',
        'has_sponsored_links',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'has_sponsored_links' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Display name for the category, falling back to the legacy slug column.
     */
    public function getCategoryNameAttribute(): string
    {
        return $this->category?->display_name ?? __('blog/categories.general');
    }

    /** Langue réelle du contenu (fr par défaut pour les anciens articles). */
    public function getLocaleAttribute(): string
    {
        return in_array($this->language, ['fr', 'en'], true) ? $this->language : 'fr';
    }

    /** Articles rédigés dans une langue donnée (null = ancien article français). */
    public function scopeInLocale($query, string $locale)
    {
        return $query->where(function ($q) use ($locale) {
            $q->where('language', $locale);
            if ($locale === 'fr') {
                $q->orWhereNull('language');
            }
        });
    }

    /** Chemin public de l'article dans sa propre langue (/blog/… ou /en/blog/…). */
    public function path(): string
    {
        return \App\Support\Localizer::localizePath('/blog/'.$this->slug, $this->locale);
    }

    /**
     * Versions publiées du même article dans les autres langues, indexées par langue.
     *
     * @return \Illuminate\Support\Collection<string, self>
     */
    public function publishedTranslations(): \Illuminate\Support\Collection
    {
        if (! $this->translation_group) {
            return collect();
        }

        return static::published()
            ->where('translation_group', $this->translation_group)
            ->where('id', '!=', $this->id)
            ->get()
            ->filter(fn (self $p) => $p->locale !== $this->locale)
            ->keyBy(fn (self $p) => $p->locale);
    }

    /**
     * Alt text for the featured image, falling back to the post title.
     */
    public function getImageAltAttribute(): string
    {
        return $this->featured_image_alt ?: $this->title;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function getFormattedDateAttribute()
    {
        return $this->published_at ? $this->published_at->translatedFormat('j F Y') : $this->created_at->translatedFormat('j F Y');
    }

    public function getReadTimeAttribute($value)
    {
        if ($value) return $value;
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = max(1, ceil($wordCount / 200));
        return $minutes . ' min';
    }
}
