<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with(['category', 'tags'])->orderByDesc('created_at');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $posts      = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('backoffice.pages.blog.index', compact('posts', 'categories'));
    }

    public function create()
    {
        return view('backoffice.pages.blog.create', [
            'categories'         => Category::orderBy('name')->get(),
            'tags'               => Tag::orderBy('name')->get(),
            'translationOptions' => $this->translationOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $post = BlogPost::create($this->prepare($validated, $request));
        $post->tags()->sync($validated['tag_ids'] ?? []);
        $this->linkTranslation($post, $validated['translation_of'] ?? null);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Article créé avec succès.');
    }

    public function edit(BlogPost $blog)
    {
        $blog->load('tags');

        return view('backoffice.pages.blog.edit', [
            'post'               => $blog,
            'categories'         => Category::orderBy('name')->get(),
            'tags'               => Tag::orderBy('name')->get(),
            'translationOptions' => $this->translationOptions($blog),
            'linkedTranslation'  => $blog->translation_group
                ? BlogPost::where('translation_group', $blog->translation_group)->where('id', '!=', $blog->id)->value('id')
                : null,
        ]);
    }

    public function update(Request $request, BlogPost $blog)
    {
        $validated = $this->validated($request, $blog);

        $blog->update($this->prepare($validated, $request, $blog));
        $blog->tags()->sync($validated['tag_ids'] ?? []);
        // Champ absent (autre formulaire, API) : le lien de traduction existant est conservé.
        if ($request->has('translation_of')) {
            $this->linkTranslation($blog, $validated['translation_of'] ?? null);
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Article mis à jour avec succès.');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();

        return redirect()->route('admin.blog.index')
            ->with('success', 'Article supprimé avec succès.');
    }

    private function validated(Request $request, ?BlogPost $post = null): array
    {
        $uniqueSlug = 'unique:blog_posts,slug' . ($post ? ',' . $post->id : '');

        return $request->validate([
            'title'                      => 'required|string|max:255',
            // Custom slugs must match the public route regex so the post is
            // always reachable; uniqueness is enforced here and in prepare().
            'slug'                       => 'nullable|string|max:255|regex:/^[a-z0-9-]+$/|' . $uniqueSlug,
            'excerpt'                    => 'nullable|string|max:500',
            'content'                    => 'required|string',
            'featured_image'             => 'nullable|image|max:5120',
            'featured_image_path'        => 'nullable|string',
            'featured_image_alt'         => 'nullable|string|max:255',
            'featured_image_caption'     => 'nullable|string|max:255',
            'featured_image_description' => 'nullable|string|max:1000',
            'category_id'                => 'required|exists:categories,id',
            'tag_ids'                    => 'nullable|array',
            'tag_ids.*'                  => 'integer|exists:tags,id',
            'author'                     => 'nullable|string|max:255',
            'read_time'                  => 'nullable|string|max:50',
            'meta_title'                 => 'nullable|string|max:255',
            'meta_description'           => 'nullable|string|max:500',
            'status'                     => 'required|in:draft,published',
            'language'                   => 'nullable|in:fr,en',
            'has_sponsored_links'        => 'nullable|boolean',
            'translation_of'             => ['nullable', 'integer', 'exists:blog_posts,id', Rule::notIn(array_filter([$post?->id]))],
        ]);
    }

    /** Articles proposés comme traduction (tous sauf l'article édité). */
    private function translationOptions(?BlogPost $post = null)
    {
        return BlogPost::query()
            ->when($post, fn ($q) => $q->where('id', '!=', $post->id))
            ->orderByDesc('published_at')
            ->get(['id', 'title', 'language', 'status']);
    }

    /**
     * Relie l'article à sa traduction (même translation_group) ou le détache.
     * Le groupe existant de l'un ou l'autre article est réutilisé.
     */
    private function linkTranslation(BlogPost $post, $targetId): void
    {
        if (! $targetId) {
            if ($post->translation_group) {
                $post->forceFill(['translation_group' => null])->saveQuietly();
            }

            return;
        }

        $target = BlogPost::find($targetId);
        if (! $target || $target->id === $post->id) {
            return;
        }

        $group = $target->translation_group ?: ($post->translation_group ?: 'post-'.$target->id);
        $post->forceFill(['translation_group' => $group])->saveQuietly();
        $target->forceFill(['translation_group' => $group])->saveQuietly();
    }

    /**
     * Turn validated input into the attribute array stored on the post.
     */
    private function prepare(array $validated, Request $request, ?BlogPost $post = null): array
    {
        unset($validated['tag_ids'], $validated['translation_of']);

        // Optional fields are absent from $validated when left blank. Always
        // resolve to a collision-free slug (auto from title, or de-duplicated
        // custom slug) so a duplicate title never triggers a DB unique error.
        $ignoreId = $post?->id;
        $validated['slug'] = empty($validated['slug'])
            ? BlogPost::uniqueSlug($validated['title'], $ignoreId)
            : BlogPost::uniqueSlug($validated['slug'], $ignoreId);
        $validated['author'] = empty($validated['author']) ? 'CodeSommet' : $validated['author'];
        $validated['language'] = $validated['language'] ?? 'fr';
        // Case décochée = champ absent de la requête.
        $validated['has_sponsored_links'] = $request->boolean('has_sponsored_links');

        // Sanitize rich-text content with HTMLPurifier (allowlist-based).
        if (isset($validated['content'])) {
            $validated['content'] = app(\App\Services\HtmlSanitizer::class)->clean($validated['content']);
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        } elseif (! empty($validated['featured_image_path'])) {
            $validated['featured_image'] = $validated['featured_image_path'];
        } else {
            // Nothing new was chosen — keep whatever the post already had.
            unset($validated['featured_image']);
        }
        unset($validated['featured_image_path']);

        if ($validated['status'] === 'published') {
            // Set publish time only on first publish; keep it stable afterwards.
            if (! $post?->published_at) {
                $validated['published_at'] = now();
            }
        } else {
            // Reverting to draft clears the publish timestamp so a later
            // re-publish gets a fresh, correctly-ordered date.
            $validated['published_at'] = null;
        }

        return $validated;
    }
}
