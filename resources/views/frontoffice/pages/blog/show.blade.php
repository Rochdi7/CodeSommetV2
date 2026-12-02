@extends('frontoffice.layouts.app')

@php
    // <title> ≤ 60 caractères : le suffixe de marque n'est ajouté que s'il tient.
    // Meta description ≤ 155 caractères (coupe au mot) si l'admin en saisit une plus longue.
    $seoBaseTitle = $post->meta_title ?: $post->title;
    $seoTitle = mb_strlen($seoBaseTitle.' | CodeSommet') <= 60 ? $seoBaseTitle.' | CodeSommet' : $seoBaseTitle;
    $seoDescription = (string) ($post->meta_description ?: $post->excerpt);
    if (mb_strlen($seoDescription) > 155) {
        $seoDescription = rtrim(\Illuminate\Support\Str::limit($seoDescription, 154, '', true), " ,;:-").'…';
    }
    // Langue réelle du contenu (réglée dans l'admin) : attribut lang sur le texte
    // de l'article quand elle diffère de l'interface, og:locale et inLanguage.
    $postLanguage = in_array($post->language, ['fr', 'en'], true) ? $post->language : 'fr';
    $postLangAttr = $postLanguage !== app()->getLocale() ? ' lang="'.$postLanguage.'"' : '';
    $postContent = localize_links($post->content);
    if ($post->has_sponsored_links) {
        $postContent = \App\Support\SponsoredLinks::apply($postContent);
    }
@endphp
@section('og_locale', config("localization.locales.{$postLanguage}.og", 'fr_FR'))
@section('title', $seoTitle)
@section('meta_description', $seoDescription)
@section('og_title', $post->meta_title ?: $post->title)
@section('og_description', $post->meta_description ?: $post->excerpt)
@section('og_type', 'article')
@section('twitter_title', $post->meta_title ?: $post->title)
@section('twitter_description', $post->meta_description ?: $post->excerpt)
@if($post->featured_image)
@section('og_image', asset('storage/' . $post->featured_image))
@section('og_image_alt', $post->image_alt ?: $post->title)
@php
    // Dimensions réelles de l'image OG (le layout annonce 1536x1024 par défaut).
    $ogImagePath = public_path('storage/' . $post->featured_image);
    $ogImageSize = is_file($ogImagePath) ? getimagesize($ogImagePath) : false;
@endphp
@if($ogImageSize)
@section('og_image_width', (string) $ogImageSize[0])
@section('og_image_height', (string) $ogImageSize[1])
@endif
@section('twitter_image', asset('storage/' . $post->featured_image))
@endif

@section('structured_data')
@php
    $postUrl = rtrim(config('app.url'), '/') . '/blog/' . $post->slug;
    // Articles signés par la marque : on référence l'Organization (même @id que le
    // schéma global) au lieu de typer « CodeSommet » comme une Person.
    $blogAuthor = (blank($post->author) || strcasecmp(trim($post->author), 'CodeSommet') === 0)
        ? ['@type' => 'Organization', '@id' => rtrim(config('app.url'), '/') . '/#organization', 'name' => 'CodeSommet']
        : ['@type' => 'Person', 'name' => $post->author];
    $blogSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->title,
        'description' => $post->meta_description ?: $post->excerpt,
        'url' => $postUrl,
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $postUrl],
        'inLanguage' => $postLanguage,
        'author' => $blogAuthor,
        'publisher' => [
            '@type' => 'Organization',
            '@id' => rtrim(config('app.url'), '/') . '/#organization',
            'name' => 'CodeSommet',
            'logo' => ['@type' => 'ImageObject', 'url' => asset('logo.svg')],
        ],
        'datePublished' => $post->published_at?->toIso8601String(),
        'dateModified' => $post->updated_at->toIso8601String(),
    ];
    if ($post->category) {
        $blogSchema['articleSection'] = $post->category->display_name;
    }
    if ($post->tags->isNotEmpty()) {
        $blogSchema['keywords'] = $post->tags->pluck('name')->implode(', ');
    }
    if ($post->featured_image) {
        $blogImage = ['@type' => 'ImageObject', 'url' => asset('storage/' . $post->featured_image)];
        if (! empty($ogImageSize)) {
            $blogImage['width'] = $ogImageSize[0];
            $blogImage['height'] = $ogImageSize[1];
        }
        if ($post->featured_image_caption) {
            $blogImage['caption'] = $post->featured_image_caption;
        }
        if ($post->featured_image_description) {
            $blogImage['description'] = $post->featured_image_description;
        }
        $blogSchema['image'] = $blogImage;
    }

    // FAQPage : questions (h3) et réponses (p / listes) de la section « Questions
    // fréquentes » du contenu, pour que le schéma reflète exactement le texte affiché.
    $blogFaq = [];
    if (is_string($post->content) && preg_match('#<h2[^>]*>\s*(?:Questions fréquentes|Frequently asked questions)#iu', $post->content)) {
        $faqDom = new \DOMDocument();
        $prevLibxml = libxml_use_internal_errors(true);
        $faqDom->loadHTML('<?xml encoding="UTF-8"><div>' . $post->content . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prevLibxml);

        $faqRoot = $faqDom->getElementsByTagName('div')->item(0);
        $faqInSection = false;
        $faqQuestion = null;
        $faqAnswer = [];
        $faqFlush = function () use (&$blogFaq, &$faqQuestion, &$faqAnswer) {
            if ($faqQuestion !== null && $faqAnswer !== []) {
                $blogFaq[] = [
                    '@type' => 'Question',
                    'name' => $faqQuestion,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => implode(' ', $faqAnswer)],
                ];
            }
            $faqQuestion = null;
            $faqAnswer = [];
        };
        foreach ($faqRoot ? $faqRoot->childNodes : [] as $faqNode) {
            if ($faqNode->nodeType !== XML_ELEMENT_NODE) {
                continue;
            }
            $faqTag = strtolower($faqNode->nodeName);
            $faqText = trim(preg_replace('/\s+/u', ' ', $faqNode->textContent));
            if ($faqTag === 'h2') {
                $faqFlush();
                $faqInSection = (bool) preg_match('/^(?:Questions fréquentes|Frequently asked questions)/iu', $faqText);
            } elseif ($faqInSection && $faqTag === 'h3') {
                $faqFlush();
                $faqQuestion = $faqText;
            } elseif ($faqInSection && $faqQuestion !== null && in_array($faqTag, ['p', 'ul', 'ol'], true) && $faqText !== '') {
                $faqAnswer[] = $faqText;
            }
        }
        $faqFlush();
    }
    // Construit ici (bloc @php) : dans un écho {!! !!}, Blade compilait « '@context' »
    // comme sa directive @context et la clé disparaissait du JSON-LD.
    $blogFaqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $blogFaq];
@endphp
<script type="application/ld+json">
{!! json_encode($blogSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
</script>
@if($blogFaq !== [])
<script type="application/ld+json">
{!! json_encode($blogFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
</script>
@endif
@endsection

@push('head')
{{-- Tableaux du contenu (règles d'origine du chunk 091f2075115b2b44.css, non chargé sur cette page)
     + défilement horizontal sur mobile pour les tableaux comparatifs à 4 colonnes. --}}
<style>
.blog-content table{width:100%;border-collapse:separate;border-spacing:0;margin:2rem 0;display:block;overflow-x:auto;-webkit-overflow-scrolling:touch;border:1px solid #e5e7eb;border-radius:12px}
.blog-content thead{background:#f9fafb}
.blog-content th{padding:1rem 1.5rem;text-align:left;font-size:.875rem;font-weight:600;color:#111827;border-bottom:1px solid #e5e7eb;min-width:9rem}
.blog-content tbody{background:white}
.blog-content td{padding:1rem 1.5rem;font-size:.875rem;color:#374151;border-bottom:1px solid #f3f4f6;vertical-align:top;min-width:9rem}
.blog-content tbody tr:nth-child(2n){background:#f9fafb}
.blog-content tbody tr:last-child td{border-bottom:none}
@media (min-width:768px){.blog-content table{display:table}}
</style>
@endpush

@section('content')
{{-- Hero / Header --}}
<section class="relative pt-24 md:pt-28 lg:pt-32 pb-12 md:pb-16 lg:pb-24 overflow-hidden">
    @include('frontoffice.components.shared.hero-background')
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[var(--container-max)] relative z-10">

        {{-- Back button --}}
        <div class="mb-6 md:mb-8">
            <a href="{{ route('blog') }}">
                <button class="inline-flex items-center justify-center font-medium cursor-pointer disabled:pointer-events-none disabled:opacity-50 relative overflow-hidden transform-gpu focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus-ring)] focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--bg-primary)] border border-[var(--border-default)] text-[var(--text-primary)] bg-transparent hover:border-[var(--color-primary-orange)] hover:text-[var(--color-primary-orange)] hover:bg-[var(--hover-primary)] h-10 px-6 rounded-full group hover:shadow-lg transition-all duration-300 text-sm md:text-base" tabindex="0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 md:w-4 md:h-4 mr-2 group-hover:-translate-x-1 transition-transform" aria-hidden="true">
                        <path d="m12 19-7-7 7-7"></path>
                        <path d="M19 12H5"></path>
                    </svg>
                    {{ __('blog/show.x_back') }}
                </button>
            </a>
        </div>

        {{-- Article Header --}}
        <div class="max-w-4xl mx-auto text-center">
            {{-- Category Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-[#00AEEF]/10 to-[#0071BC]/10 rounded-full border border-[#00AEEF]/20 mb-6" style="transform:scale(0.9)">
                <div class="w-2 h-2 rounded-full bg-[#00AEEF] animate-pulse"></div>
                <span class="text-sm font-semibold text-[#00AEEF]">{{ $post->category_name }}</span>
            </div>

            <h1{!! $postLangAttr !!} class="text-3xl md:text-4xl lg:text-5xl font-bold leading-tight mb-6" style="font-family:var(--font-heading)">{{ $post->title }}</h1>

            @if($post->excerpt)
            <p{!! $postLangAttr !!} class="text-lg md:text-xl text-[var(--text-secondary)] max-w-2xl mx-auto mb-8">{{ $post->excerpt }}</p>
            @endif

            {{-- Meta Info --}}
            <div class="flex flex-wrap items-center justify-center gap-4 md:gap-6 mb-8">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-full bg-white border border-[var(--border-light)] flex items-center justify-center flex-shrink-0 overflow-hidden">
                        <img width="24" height="24" src="{{ asset('logo.svg') }}" alt="CodeSommet" loading="lazy" class="w-full h-full object-contain scale-[1.3]" />
                    </div>
                    <div class="text-left">
                        <div class="text-sm font-semibold text-[var(--text-primary)]">{{ $post->author }}</div>
                        <div class="text-xs text-[var(--text-tertiary)]">{{ __('blog/show.x_author') }}</div>
                    </div>
                </div>
                <div class="w-px h-8 bg-[var(--border-light)] hidden md:block"></div>
                <div class="flex items-center gap-2 text-sm text-[var(--text-secondary)]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect><line x1="16" x2="16" y1="2" y2="6"></line><line x1="8" x2="8" y1="2" y2="6"></line><line x1="3" x2="21" y1="10" y2="10"></line></svg>
                    {{ $post->formatted_date }}
                </div>
                <div class="w-px h-8 bg-[var(--border-light)] hidden md:block"></div>
                <div class="flex items-center gap-2 text-sm text-[var(--text-secondary)]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    {{ $post->read_time }} {{ __('blog/show.text_102') }}
                </div>
            </div>

            {{-- Tags --}}
            @if($post->tags->isNotEmpty())
            <div class="flex flex-wrap justify-center gap-2 mb-8">
                @foreach($post->tags as $tag)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gray-100 text-xs font-medium text-[var(--text-secondary)]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#00AEEF]"></span>
                    {{ $tag->name }}
                </span>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>

{{-- Featured Image --}}
<section class="pb-12 md:pb-16 -mt-8 relative z-10">
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[900px]">
        <div class="rounded-3xl overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.12)]">
            @if($post->featured_image)
            @php
                // Dimensions intrinsèques (réservent le ratio, h-auto garde le rendu responsive).
                $featuredPath = public_path('storage/' . $post->featured_image);
                $featuredSize = is_file($featuredPath) ? @getimagesize($featuredPath) : false;
            @endphp
            <figure>
                <img src="{{ asset('storage/' . $post->featured_image) }}"
                     alt="{{ $post->image_alt }}"
                     @if($post->featured_image_description) title="{{ $post->featured_image_description }}" @endif
                     @if($featuredSize) width="{{ $featuredSize[0] }}" height="{{ $featuredSize[1] }}" @endif
                     class="w-full h-auto object-cover" loading="eager" fetchpriority="high" />
                @if($post->featured_image_caption)
                <figcaption class="px-5 py-3 text-xs text-[var(--text-tertiary)] bg-gray-50 text-center">
                    {{ $post->featured_image_caption }}
                </figcaption>
                @endif
            </figure>
            @else
            <div class="w-full aspect-[16/8] bg-gradient-to-br from-[#00AEEF]/20 via-[#0071BC]/10 to-[#00AEEF]/5 flex items-center justify-center">
                <div class="text-center space-y-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#00AEEF" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="mx-auto opacity-30">
                        <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"></path>
                    </svg>
                    <p class="text-sm text-[var(--text-tertiary)]">{{ __('blog/show.text_101') }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- Article Content --}}
<section class="py-12 md:py-16 bg-white">
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[860px]">
        <div class="blog-content"{!! $postLangAttr !!}>
            {!! $postContent !!}
        </div>

        {{-- Share & Tags (inside the article column: no extra section padding) --}}
        <div class="blog-share">
            @if($post->tags->isNotEmpty())
            <div class="blog-share__tags">
                @foreach($post->tags as $tag)
                <span class="blog-share__tag">
                    #{{ $tag->name }}
                </span>
                @endforeach
            </div>
            @endif

            <div class="blog-share__actions">
                <span class="blog-share__label">{{ __('blog/show.x_share') }}</span>
                <a href="https://x.com/intent/post?text={{ urlencode($post->title) }}&amp;url={{ urlencode(route('blog.show', $post->slug)) }}" target="_blank" rel="nofollow noopener" class="blog-share__btn" aria-label="{{ __('blog/show.x_share_x') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg>
                </a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&amp;url={{ urlencode(route('blog.show', $post->slug)) }}&amp;title={{ urlencode($post->title) }}" target="_blank" rel="nofollow noopener" class="blog-share__btn" aria-label="{{ __('blog/show.x_share_linkedin') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg>
                </a>
                <button type="button" class="blog-share__btn blog-share__btn--copy" aria-label="{{ __('blog/show.x_copy_link') }}" onclick="var b=this;navigator.clipboard.writeText(location.href).then(function(){b.classList.add('is-copied');clearTimeout(b._t);b._t=setTimeout(function(){b.classList.remove('is-copied')},2000)})">
                    <svg class="blog-share__ico-link" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                    <svg class="blog-share__ico-check" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                    <span class="blog-share__toast" aria-hidden="true">{{ __('blog/show.x_link_copied') }}</span>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- Author Box --}}
<section class="py-12 md:py-16 bg-[#F5F5F5]">
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[860px]">
        <div class="bg-white rounded-3xl p-8 md:p-10 shadow-[0_4px_20px_rgba(0,0,0,0.06)] border border-gray-100">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">
                <div class="w-16 h-16 rounded-2xl bg-white border border-[var(--border-light)] shadow-sm flex items-center justify-center flex-shrink-0 overflow-hidden">
                    <img width="24" height="24" src="{{ asset('logo.svg') }}" alt="CodeSommet" loading="lazy" class="w-full h-full object-contain scale-[1.3]" />
                </div>
                <div class="text-center sm:text-left">
                    <div class="text-xs font-semibold text-[#00AEEF] uppercase tracking-wider mb-1">{{ __('blog/show.text_0') }}</div>
                    <h3 class="text-lg font-bold text-[var(--text-primary)] mb-2" style="font-family:var(--font-heading)">{{ $post->author }}</h3>
                    <p class="text-sm text-[var(--text-secondary)] leading-relaxed">{{ __('blog/show.text_1') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Posts --}}
<section class="py-16 md:py-20 bg-white">
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[var(--container-max)]">
        <div class="text-center mb-12">
            <span class="inline-flex items-center gap-2 px-3 py-1 bg-[#00AEEF]/10 text-[#00AEEF] text-xs font-semibold rounded-full mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>{{ __('blog/show.ml_502') }}</span>
            <h2 class="text-3xl md:text-4xl font-bold text-[var(--text-primary)]" style="font-family:var(--font-heading)">{{ __('blog/show.x_similar') }}</h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @if($relatedPosts->isNotEmpty())
                @foreach($relatedPosts as $related)
                <article style="opacity:0;transform:translateY(30px)" data-delay="{{ $loop->index + 1 }}">
                    <div class="block group card-link relative">
                        <div class="w-full bg-white rounded-3xl shadow-[0_4px_20px_rgba(0,0,0,0.08)] overflow-hidden p-2.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300">
                            <div class="relative aspect-[16/10] overflow-hidden rounded-[14px] bg-[#F3F4F6]">
                                @if($related->featured_image)
                                <img width="1376" height="768" src="{{ asset('storage/' . $related->featured_image) }}" alt="{{ $related->image_alt }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy" />
                                @else
                                <div class="w-full h-full bg-gradient-to-br from-[#00AEEF]/20 to-[#0071BC]/10 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#00AEEF" stroke-width="1" class="opacity-30">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z"></path>
                                    </svg>
                                </div>
                                @endif
                                <div class="absolute top-4 right-4 px-3 py-1.5 bg-white/20 backdrop-blur-md rounded-full border border-white/30">
                                    <span class="text-xs font-bold text-white tracking-wide uppercase">{{ $related->category_name }}</span>
                                </div>
                            </div>
                            <div class="px-5 py-4">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="text-xs text-[var(--text-tertiary)]">{{ $related->formatted_date }}</span>
                                    <span class="text-[var(--text-tertiary)]">&middot;</span>
                                    <span class="text-xs text-[var(--text-tertiary)]">{{ $related->read_time }} {{ __('blog/show.text_102') }}</span>
                                </div>
                                <div class="text-lg font-semibold text-[var(--text-primary)] mb-2 group-hover:text-[#00AEEF] transition-colors line-clamp-2 hd-3"><a href="{{ route('blog.show', $related->slug) }}" class="stretched-link">{{ $related->title }}</a></div>
                                <p class="text-sm text-[var(--text-secondary)] leading-relaxed line-clamp-2">{{ $related->excerpt }}</p>
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            @else
                @php
                $relatedStatic = [
                    ['title' => 'Guide Complet du SEO Technique pour Laravel', 'excerpt' => 'Optimisez votre site Laravel pour les moteurs de recherche avec ce guide pratique.', 'category' => 'SEO', 'date' => '20 Mars 2026', 'read_time' => '12 min', 'gradient' => 'from-[#10B981]/20 to-[#059669]/5'],
                    ['title' => 'Les 10 Tendances du Design Web en 2026', 'excerpt' => '' . __('blog/show.php_1002') . '', 'category' => 'Design', 'date' => '22 Mars 2026', 'read_time' => '6 min', 'gradient' => 'from-[#8B5CF6]/20 to-[#7C3AED]/5'],
                    ['title' => '' . __('blog/show.php_1003') . '', 'excerpt' => 'Architecture, authentification Sanctum, pagination et documentation automatique.', 'category' => '' . __('blog/show.php_1004') . '', 'date' => '8 Mars 2026', 'read_time' => '15 min', 'gradient' => 'from-[#00AEEF]/20 to-[#0071BC]/5'],
                ];
                @endphp
                @foreach($relatedStatic as $index => $related)
                <article style="opacity:0;transform:translateY(30px)" data-delay="{{ $index + 1 }}">
                    <div class="block group card-link relative">
                        <div class="w-full bg-white rounded-3xl shadow-[0_4px_20px_rgba(0,0,0,0.08)] overflow-hidden p-2.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300">
                            <div class="relative aspect-[16/10] overflow-hidden rounded-[14px] bg-[#F3F4F6]">
                                <div class="w-full h-full bg-gradient-to-br {{ $related['gradient'] }} flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="opacity-20 text-[var(--text-primary)]"><path d="M12 20h9"></path><path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z"></path></svg>
                                </div>
                                <div class="absolute top-4 right-4 px-3 py-1.5 backdrop-blur-md rounded-full border border-white/30" style="background:rgba(255,255,255,0.2)">
                                    <span class="text-xs font-bold text-white tracking-wide uppercase">{{ $related['category'] }}</span>
                                </div>
                            </div>
                            <div class="px-5 py-4">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="text-xs text-[var(--text-tertiary)]">{{ $related['date'] }}</span>
                                    <span class="text-[var(--text-tertiary)]">&middot;</span>
                                    <span class="text-xs text-[var(--text-tertiary)]">{{ $related['read_time'] }} {{ __('blog/show.text_102') }}</span>
                                </div>
                                <div class="text-lg font-semibold text-[var(--text-primary)] mb-2 group-hover:text-[#00AEEF] transition-colors line-clamp-2 hd-3"><a href="{{ route('blog') }}" class="stretched-link">{{ $related['title'] }}</a></div>
                                <p class="text-sm text-[var(--text-secondary)] leading-relaxed line-clamp-2">{{ $related['excerpt'] }}</p>
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            @endif
        </div>
    </div>
</section>

{{-- CTA Banner --}}
@include('frontoffice.components.shared.cta-banner')
@endsection
