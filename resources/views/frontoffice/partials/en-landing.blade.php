{{-- Landing page EN : mêmes sections, classes et accordéon FAQ que les pages services.
     Tout le texte vient de lang/en/services/{slug}-agency.php ($ns). --}}
@php
    $faqCount = 0;
    while (\Illuminate\Support\Facades\Lang::has($ns.'.faq_q'.($faqCount + 1))) {
        $faqCount++;
    }
    $h2Class = 'font-heading font-semibold tracking-tight text-[var(--text-3xl)] md:text-[var(--text-4xl)] lg:text-[var(--text-5xl)] mb-4 text-3xl md:text-4xl lg:text-5xl';
    $badgeClass = 'inline-flex items-center rounded-full font-medium transition-all duration-200 bg-[var(--color-primary-orange)]/10 text-[var(--color-primary-orange)] border border-[var(--color-primary-orange)]/20 px-4 py-1.5 text-sm mb-4';
    $proof = __($ns.'.proof');
@endphp

<section class="relative md:min-h-screen md:flex md:items-center overflow-hidden pt-28 lg:pt-32 pb-[30px] md:pb-16 bg-[var(--bg-primary)]">
    <div class="absolute inset-0 pointer-events-none" style="z-index:0">
        <div class="absolute inset-0 w-full h-full" style="background-image:linear-gradient(to right, rgba(180, 180, 180, 0.2) 1px, transparent 1px),linear-gradient(to bottom, rgba(180, 180, 180, 0.2) 1px, transparent 1px);background-size:30px 30px;background-position:center center"></div>
        <div class="absolute inset-0 w-full h-full" style="background:radial-gradient(ellipse 70% 70% at center, transparent 0%, transparent 10%, rgba(255, 255, 255, 0.1425) 25%, rgba(255, 255, 255, 0.33) 40%, rgba(255, 255, 255, 0.57) 60%, rgba(255, 255, 255, 0.8075) 80%, rgba(255, 255, 255, 0.95) 100%)"></div>
    </div>
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[var(--container-max)] relative z-10">
        <div class="space-y-6 lg:space-y-8 text-center">
            <nav class="flex items-center justify-center gap-2 text-xs text-gray-400" aria-label="Breadcrumb">
                <a class="hover:text-gray-600 transition-colors" href="{{ route('home') }}">CodeSommet</a><span>/</span><a class="hover:text-gray-600 transition-colors" href="{{ route('industries') }}">Industries</a><span>/</span><span class="text-gray-600">{{ __($ns.'.crumb') }}</span>
            </nav>
            <div class="flex justify-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-[#22C55E]/10 rounded-full">
                    <div class="relative">
                        <div class="w-2 h-2 bg-[#22C55E] rounded-full"></div>
                        <div class="absolute inset-0 w-2 h-2 bg-[#22C55E] rounded-full animate-ping opacity-75"></div>
                    </div>
                    <span class="text-xs sm:text-sm font-medium text-[#22C55E]">{{ __($ns.'.badge') }}</span><span class="text-xs sm:text-sm text-[#0F0F0F]/40">•</span><span class="text-xs sm:text-sm text-[#0F0F0F]/70">{{ __($ns.'.badge_place') }}</span>
                </div>
            </div>
            <div class="space-y-6">
                <h1 class="leading-[1.15] tracking-tight uppercase text-[28px] sm:text-[40px] lg:text-[56px] font-extrabold max-w-5xl mx-auto" style="font-family:var(--font-display)">
                    {{ __($ns.'.h1') }}
                    <span class="jsx-5c81c8c63985dc3f inline-block relative text-black"><span style="min-height:1.2em" class="jsx-5c81c8c63985dc3f relative inline-flex items-center justify-center px-3 py-3"><span style="border-color:var(--color-primary-orange);z-index:1" class="jsx-5c81c8c63985dc3f absolute inset-0 border-2 pointer-events-none"><span style="background-color:var(--color-primary-orange)" class="jsx-5c81c8c63985dc3f absolute w-3 h-3 -top-[6px] -left-[6px]"></span><span style="background-color:var(--color-primary-orange)" class="jsx-5c81c8c63985dc3f absolute w-3 h-3 -top-[6px] -right-[6px]"></span><span style="background-color:var(--color-primary-orange)" class="jsx-5c81c8c63985dc3f absolute w-3 h-3 -bottom-[6px] -left-[6px]"></span><span style="background-color:var(--color-primary-orange)" class="jsx-5c81c8c63985dc3f absolute w-3 h-3 -bottom-[6px] -right-[6px]"></span></span>{{ __($ns.'.h1_box') }}</span></span>
                </h1>
                <p class="text-sm sm:text-base lg:text-lg text-[var(--text-secondary)] leading-relaxed max-w-3xl mx-auto">{{ __($ns.'.intro') }}</p>
            </div>
            <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4">
                <a data-cal-link="code-sommet/new-client-meeting" data-cal-namespace="new-client-meeting" data-cal-config='{"layout":"month_view","useSlotsViewOnSmallScreen":"true"}' class="group relative inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full overflow-hidden w-full sm:w-auto bg-black hover:bg-black/90 transition-colors" style="border-radius:118px" href="https://app.eu.cal.com/code-sommet/new-client-meeting"><span class="relative text-[15px] font-semibold text-white z-10">{{ __($ns.'.cta_primary') }}</span></a>
                <a class="group relative inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full border-2 border-[#0F0F0F]/20 hover:border-[#00AEEF] hover:bg-[#00AEEF]/5 transition-all w-full sm:w-auto" href="{{ route('get-quote') }}"><span class="text-[15px] font-semibold text-[#0F0F0F]">{{ __($ns.'.cta_secondary') }}</span></a>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-6 md:gap-8 text-sm md:text-base pt-4">
                @foreach (__($ns.'.pills') as $pill)
                    <div class="flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-[#00AEEF]"></div><span class="font-semibold text-[#0F0F0F]">{{ $pill }}</span></div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="w-full py-24 md:py-32 bg-[#F5F5F5]">
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[var(--container-max)]">
        <div class="text-center mb-12">
            <div class="{{ $badgeClass }}">{{ __($ns.'.why_badge') }}</div>
            <h2 class="{{ $h2Class }}" style="font-family:var(--font-heading)">{{ __($ns.'.why_title') }}</h2>
            <p class="text-[#0F0F0F]/70 text-lg max-w-2xl mx-auto">{{ __($ns.'.why_intro') }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach (__($ns.'.why') as $item)
                <div class="relative h-full bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition-shadow duration-300 p-8">
                    <h3 class="text-xl font-semibold text-[#0F0F0F] mb-3">{{ $item['title'] }}</h3>
                    <p class="text-[#0F0F0F]/70 text-base leading-relaxed">{{ $item['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="w-full py-24 md:py-32 bg-white">
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[var(--container-max)]">
        <div class="text-center mb-12">
            <div class="{{ $badgeClass }}">{{ __($ns.'.what_badge') }}</div>
            <h2 class="{{ $h2Class }}" style="font-family:var(--font-heading)">{{ __($ns.'.what_title') }}</h2>
            <p class="text-[#0F0F0F]/70 text-lg max-w-2xl mx-auto">{{ __($ns.'.what_intro') }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach (__($ns.'.what') as $item)
                <div class="relative h-full bg-[#F8F8F8] rounded-2xl overflow-hidden border border-gray-100 p-8">
                    <div class="w-2 h-2 rounded-full bg-[#00AEEF] mb-4"></div>
                    <h3 class="text-xl font-semibold text-[#0F0F0F] mb-3">{{ $item['title'] }}</h3>
                    <p class="text-[#0F0F0F]/70 text-base leading-relaxed">{{ $item['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="w-full py-24 md:py-32 bg-[#F8F8F8]">
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[var(--container-max)]">
        <div class="text-center mb-12">
            <div class="{{ $badgeClass }}">{{ __($ns.'.process_badge') }}</div>
            <h2 class="{{ $h2Class }}" style="font-family:var(--font-heading)">{{ __($ns.'.process_title') }}</h2>
            <p class="text-[#0F0F0F]/70 text-lg max-w-2xl mx-auto">{{ __($ns.'.process_intro') }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            @foreach (__($ns.'.process') as $i => $step)
                <div class="bg-white rounded-2xl border border-gray-100 p-8 flex items-start gap-4">
                    <div class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center"><span class="text-sm font-bold text-[#00AEEF]">{{ $i + 1 }}</span></div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-xl font-semibold text-[#0F0F0F] mb-2">{{ $step['title'] }}</h3>
                        <p class="text-[#0F0F0F]/70 text-base leading-relaxed">{{ $step['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="w-full py-24 md:py-32 bg-white">
    <div class="max-w-4xl mx-auto px-4 md:px-6">
        <h2 class="{{ $h2Class }} text-center" style="font-family:var(--font-heading)">{{ __($ns.'.guide_title') }}</h2>
        <div class="space-y-8 mt-10">
            @foreach (__($ns.'.guide') as $block)
                <div>
                    <h3 class="text-xl font-semibold text-[#0F0F0F] mb-3">{{ $block['h'] }}</h3>
                    <p class="text-[#0F0F0F]/70 text-base leading-relaxed">{{ $block['p'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if (is_array($proof) && $proof !== [])
    <section class="w-full py-24 md:py-32 bg-[#F5F5F5]" id="portfolio">
        <div class="w-full mx-auto px-[var(--container-padding)] max-w-[var(--container-max)]">
            <div class="text-center mb-12">
                <div class="{{ $badgeClass }}">{{ __($ns.'.proof_badge') }}</div>
                <h2 class="{{ $h2Class }}" style="font-family:var(--font-heading)">{{ __($ns.'.proof_title') }}</h2>
                <p class="text-[#0F0F0F]/70 text-lg max-w-2xl mx-auto">{{ __($ns.'.proof_intro') }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-center">
                @foreach ($proof as $case)
                    <div class="block card-link relative bg-white rounded-2xl border border-gray-100 p-8 hover:shadow-lg transition-shadow duration-300">
                        <span class="text-xs font-bold text-[#00AEEF] tracking-wide uppercase">{{ $case['type'] }}</span>
                        <div class="text-xl font-semibold text-[var(--text-primary)] mt-2 mb-2 hd-3"><a href="{{ route('case-study', $case['slug']) }}" class="stretched-link">{{ $case['name'] }}</a></div>
                        <p class="text-sm text-[var(--text-secondary)] leading-relaxed">{{ $case['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<section class="w-full py-24 md:py-32 bg-[#F5F5F5]">
    <div class="w-full mx-auto px-[var(--container-padding)] max-w-[var(--container-max)]">
        <div class="text-center mb-12">
            <div class="{{ $badgeClass }}">{{ __($ns.'.faq_badge') }}</div>
            <h2 class="{{ $h2Class }}" style="font-family:var(--font-heading)">{{ __($ns.'.faq_title') }}</h2>
            <p class="text-[#0F0F0F]/70 text-lg max-w-2xl mx-auto">{{ __($ns.'.faq_intro') }}</p>
        </div>
        <div class="max-w-4xl mx-auto bg-white rounded-2xl border border-[#0F0F0F]/10 p-6">
            @for ($i = 1; $i <= $faqCount; $i++)
                <div class="border-b border-[#0F0F0F]/10 last:border-0"><button aria-expanded="false" aria-controls="faq-answer-{{ $i }}" class="w-full py-6 flex items-start gap-4 text-left hover:bg-[#00AEEF]/5 -mx-4 px-4 rounded-lg transition-colors duration-200">
                        <div class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center"><span class="text-sm font-bold text-[#00AEEF]">{{ $i }}</span></div>
                        <div class="flex-1 min-w-0"><h3 class="text-lg font-semibold text-[#0F0F0F] mb-1">{{ __($ns.'.faq_q'.$i) }}</h3></div>
                        <div class="flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down w-5 h-5 text-[#0F0F0F]/40" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg></div>
                    </button>
                    <div id="faq-answer-{{ $i }}" class="faq-answer overflow-hidden" style="max-height:0;transition:max-height 0.3s ease"><div class="px-6 pb-6"><p class="text-[#0F0F0F]/70 text-base leading-relaxed">{{ __($ns.'.faq_a'.$i) }}</p></div></div>
                </div>
            @endfor
        </div>
    </div>
</section>

<section class="w-full bg-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="text-center mb-8 md:mb-10">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-semibold text-[#0F0F0F] mb-3 px-4" style="font-family:var(--font-heading)">{{ __($ns.'.related_title') }}</h2>
            <p class="text-base md:text-lg text-[#0F0F0F]/70 max-w-2xl mx-auto px-4">{{ __($ns.'.related_intro') }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
            @foreach (__($ns.'.related') as $rel)
                <div class="svc-rel group card-link">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <div class="text-base md:text-lg font-semibold text-[#0F0F0F] group-hover:text-[#00AEEF] transition-colors truncate hd-3"><a href="{{ route($rel['route'], $rel['param']) }}" class="stretched-link">{{ $rel['name'] }}</a></div>
                            <p class="text-xs md:text-sm text-[#0F0F0F]/60 mt-1 line-clamp-2">{{ $rel['text'] }}</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4 md:w-5 md:h-5 text-[#0F0F0F]/30 group-hover:text-[#00AEEF] group-hover:translate-x-1 transition-all flex-shrink-0" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="relative w-full px-4 py-12 md:py-16 lg:py-20 bg-[#F5F5F5]">
    <div class="max-w-7xl mx-auto">
        <div class="relative overflow-hidden rounded-[24px] md:rounded-[32px] px-6 cta-elite" style="background:linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%)">
            <div class="absolute inset-0 z-0" style="background-image:linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px),linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px);background-size:50px 50px"></div>
            <div class="absolute inset-0 z-[1]" style="background:radial-gradient(ellipse 70% 70% at center, transparent 0%, transparent 10%, rgba(10, 10, 10, 0.15) 25%, rgba(10, 10, 10, 0.35) 40%, rgba(10, 10, 10, 0.6) 60%, rgba(10, 10, 10, 0.85) 80%, rgba(10, 10, 10, 0.95) 100%)"></div>
            <div class="relative z-10 text-center">
                <h2 class="mx-auto max-w-4xl px-2 text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold tracking-tight text-white" style="font-family:var(--font-display)">{{ __($ns.'.cta_title') }}</h2>
                <p class="cta-elite__sub">{{ __($ns.'.cta_sub') }}</p>
                <div class="cta-elite__actions flex flex-col sm:flex-row justify-center items-center gap-4">
                    <a class="group relative inline-flex items-center gap-3 px-8 py-4 rounded-full overflow-hidden bg-white" style="border-radius:118px" data-cal-link="code-sommet/new-client-meeting" data-cal-namespace="new-client-meeting" data-cal-config='{"layout":"month_view","useSlotsViewOnSmallScreen":"true"}' href="https://app.eu.cal.com/code-sommet/new-client-meeting"><span class="relative z-10 text-base md:text-lg font-medium tracking-tight text-black">{{ __($ns.'.cta_primary_bottom') }}</span></a>
                    <a class="group relative inline-flex items-center gap-3 px-8 py-4 rounded-full overflow-hidden border-2 border-white/30 bg-transparent hover:bg-white/10 transition-colors" style="border-radius:118px" href="{{ route('tool', 'website-analyzer') }}"><span class="relative z-10 text-base md:text-lg font-medium tracking-tight text-white">{{ __($ns.'.cta_tool') }}</span></a>
                </div>
                <p class="cta-elite__note">{{ __($ns.'.cta_note') }}</p>
                <div class="cta-elite__mq">@include('frontoffice.partials.cta-marquee')</div>
            </div>
        </div>
    </div>
</div>
