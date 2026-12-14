@extends('frontoffice.layouts.app')

@section('title', __('tools/website-analyzer.title'))
@section('meta_description', __('tools/website-analyzer.meta_description'))
@section('meta_keywords', __('tools/website-analyzer.meta_keywords'))
@section('og_title', __('tools/website-analyzer.og_title'))
@section('og_description', __('tools/website-analyzer.og_description'))
@section('twitter_description', __('tools/website-analyzer.twitter_description'))

@php
    $waCheckIco = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check w-4 h-4 text-green-600 flex-shrink-0" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>';
    $waArrowIco = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-4 h-4" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>';
    // Section « Ce que l'analyse de site vérifie » : 5 familles (titres non-heading, .hd-3).
    $waChecks = [
        ['key' => 'seo', 'bg' => 'bg-orange-50', 'color' => 'text-[#00AEEF]', 'link' => route('tool', 'schema-generator'), 'link_key' => 'x_schema_link',
            'icon' => '<path d="M16 7h6v6"></path><path d="m22 7-8.5 8.5-5-5L2 17"></path>', 'lucide' => 'trending-up'],
        ['key' => 'perf', 'bg' => 'bg-green-50', 'color' => 'text-green-600', 'link' => route('tool', 'page-speed-analyzer'), 'link_key' => 'x_speed_link',
            'icon' => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>', 'lucide' => 'zap'],
        ['key' => 'design', 'bg' => 'bg-purple-50', 'color' => 'text-purple-600', 'link' => null, 'link_key' => null,
            'icon' => '<path d="M12 22a1 1 0 0 1 0-20 10 9 0 0 1 10 9 5 5 0 0 1-5 5h-2.25a1.75 1.75 0 0 0-1.4 2.8l.3.4a1.75 1.75 0 0 1-1.4 2.8z"></path><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle>', 'lucide' => 'palette'],
        ['key' => 'sec', 'bg' => 'bg-blue-50', 'color' => 'text-blue-600', 'link' => route('tool', 'ssl-certificate-checker'), 'link_key' => 'x_ssl_link',
            'icon' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>', 'lucide' => 'shield'],
        ['key' => 'health', 'bg' => 'bg-teal-50', 'color' => 'text-teal-600', 'link' => route('tool', 'website-readiness-checker'), 'link_key' => 'x_intro_link',
            'icon' => '<circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path>', 'lucide' => 'circle-check'],
    ];
    // Bloc offre : ancres uniques sur la page (titres des cartes = liens).
    $waOffers = [
        ['t' => 'offer_seo_t', 'd' => 'offer_seo_d', 'href' => lurl('/services/seo-maroc'), 'grad' => 'from-orange-50 to-amber-50', 'color' => 'text-[#00AEEF]',
            'icon' => '<circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path>', 'lucide' => 'search', 'track' => 'Analyseur offre : audit SEO'],
        ['t' => 'offer_web_t', 'd' => 'offer_web_d', 'href' => lurl('/locations'), 'grad' => 'from-blue-50 to-cyan-50', 'color' => 'text-blue-600',
            'icon' => '<rect width="20" height="14" x="2" y="3" rx="2"></rect><path d="M8 21h8"></path><path d="M12 17v4"></path>', 'lucide' => 'monitor', 'track' => 'Analyseur offre : refonte'],
        ['t' => 'offer_speed_t', 'd' => 'offer_speed_d', 'href' => route('get-quote'), 'grad' => 'from-green-50 to-emerald-50', 'color' => 'text-green-600',
            'icon' => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>', 'lucide' => 'zap', 'track' => 'Analyseur offre : vitesse'],
    ];
    $waProof = [
        ['slug' => 'akoubri', 'text' => 'proof_akoubri', 'link' => 'proof_akoubri_link'],
        ['slug' => 'mednoukhal', 'text' => 'proof_mednoukhal', 'link' => 'proof_mednoukhal_link'],
        ['slug' => 'mon-asso', 'text' => 'proof_monasso', 'link' => 'proof_monasso_link'],
    ];
    $waRows = [
        ['x_row_cost', 'x_manual_cost', 'x_auto_cost'],
        ['x_row_time', 'x_manual_time', 'x_auto_time'],
        ['text_44', 'x_manual_checks', 'text_45'],
        ['Core Web Vitals', 'text_46', 'x_auto_cwv'],
        ['x_row_plan', 'x_manual_plan', 'text_47'],
        ['x_row_followup', 'text_48', 'text_49'],
    ];
@endphp

@section('content')
    <section class="relative overflow-hidden pt-28 pb-6 md:pb-8 bg-white">
        <div class="absolute inset-0 pointer-events-none" style="z-index:0">
            <div class="absolute inset-0 w-full h-full"
                style="background-image:linear-gradient(to right, rgba(180, 180, 180, 0.2) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(180, 180, 180, 0.2) 1px, transparent 1px);background-size:30px 30px;background-position:center center">
            </div>
            <div class="absolute inset-0 w-full h-full"
                style="background:radial-gradient(
            ellipse 70% 70% at center,
            transparent 0%,
            transparent 10%,
            rgba(255, 255, 255, 0.1425) 25%,
            rgba(255, 255, 255, 0.33249999999999996) 40%,
            rgba(255, 255, 255, 0.57) 60%,
            rgba(255, 255, 255, 0.8075) 80%,
            rgba(255, 255, 255, 0.95) 100%
          )">
            </div>
        </div>
        <div class="relative z-10 max-w-5xl mx-auto px-4 text-center">
            <nav class="flex items-center justify-center gap-2 text-sm text-gray-600 mb-4 md:mb-8"><a
                    class="hover:text-[#00AEEF] transition-colors" href="{{ lurl('/') }}">CodeSommet</a><span>/</span><a
                    class="hover:text-[#00AEEF] transition-colors" href="{{ lurl('/tools') }}">{{ __('tools/website-analyzer.x_breadcrumb_tools') }}</a><span>/</span><span
                    class="text-black font-medium">{{ __('tools/website-analyzer.text_173') }}</span></nav>
            <div class="mb-4 md:mb-6">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-black mb-4 leading-tight">
                    {{ __('tools/website-analyzer.h1_seo') }}</h1>
                <p class="text-base md:text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto">
                    {{ __('tools/website-analyzer.text_0') }}</p>
            </div>
            <ul class="flex flex-wrap items-center justify-center gap-2 text-sm">
                <li class="inline-flex items-center gap-2 px-3 py-1.5 bg-green-50 border border-green-200 rounded-full">
                    <span class="relative">
                        <span class="block w-2 h-2 bg-green-500 rounded-full"></span>
                        <span class="absolute inset-0 w-2 h-2 bg-green-500 rounded-full animate-ping opacity-75"></span>
                    </span><span class="text-green-700 font-medium">{{ __('tools/website-analyzer.trust_free') }}</span>
                </li>
                @foreach (['trust_signup', 'trust_checks', 'trust_time'] as $trust)
                    <li class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-200 rounded-full text-gray-700 font-medium">
                        {!! $waCheckIco !!}<span>{{ __('tools/website-analyzer.' . $trust) }}</span></li>
                @endforeach
            </ul>
        </div>
    </section>
    <section class="max-w-5xl mx-auto px-4 pb-12">
        <div class="space-y-6 sm:space-y-8 overflow-x-hidden">
            <div class="bg-white rounded-2xl border-2 border-gray-200 p-4 sm:p-6 lg:p-8">
                <div class="space-y-4">
                    <div class="space-y-2"><label for="wa-url"
                            class="block text-sm font-medium text-black">{{ __('tools/website-analyzer.label_172') }}<span
                                class="text-[#00AEEF] ml-1">*</span></label>
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-globe w-5 h-5" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                    <path d="M2 12h20"></path>
                                </svg></div><input id="wa-url" type="text" placeholder="https://example.com" required=""
                                inputmode="url" autocomplete="url"
                                class="h-12 w-full px-4 rounded-lg bg-white border border-gray-200 text-black placeholder:text-gray-400 transition-all duration-200 focus:border-[#00AEEF] focus:ring-2 focus:ring-[#00AEEF]/20 focus:outline-none disabled:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-60 pl-11"
                                value="" />
                        </div>
                        <p class="text-sm text-gray-500">{{ __('tools/website-analyzer.text_3') }}</p>
                    </div><button
                        class="inline-flex items-center justify-center font-medium transition-all duration-200 cursor-pointer disabled:pointer-events-none disabled:opacity-50 relative overflow-hidden transform-gpu focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus-ring)] focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--bg-primary)] from-[var(--color-primary-orange)] to-[var(--color-orange-hover)] shadow-[0_8px_20px_rgba(0,174,239,0.3),0_4px_10px_rgba(0,174,239,0.2)] hover:-translate-y-0.5 hover:shadow-[0_12px_30px_rgba(0,174,239,0.4),0_6px_15px_rgba(0,174,239,0.3)] active:translate-y-0 active:shadow-[0_4px_15px_rgba(0,174,239,0.3)] h-10 px-6 text-base rounded-full w-full bg-[#00AEEF] hover:bg-[#0071BC] text-white"
                        tabindex="0">{{ __('tools/website-analyzer.text_175') }}</button>
                </div>
            </div>
            <div class="space-y-6 sm:space-y-8">
                <div class="bg-gradient-to-br from-gray-50 to-white border border-gray-200 rounded-lg p-6 md:p-8">
                    <div class="mb-8">
                        <h2 class="text-2xl md:text-3xl font-bold text-black mb-3">{{ __('tools/website-analyzer.checks_title') }}</h2>
                        <p class="text-base text-gray-600">{{ __('tools/website-analyzer.checks_intro') }}</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        @foreach ($waChecks as $c)
                            <div
                                class="flex gap-4 p-4 sm:p-6 bg-white rounded-xl border border-gray-200 hover:border-[#00AEEF] hover:shadow-md transition-all duration-200">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 rounded-xl {{ $c['bg'] }} flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-{{ $c['lucide'] }} w-6 h-6 {{ $c['color'] }}"
                                            aria-hidden="true">{!! $c['icon'] !!}</svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="hd-3 text-lg sm:text-xl font-bold text-black mb-2">
                                        {{ __('tools/website-analyzer.check_' . $c['key'] . '_t') }}</div>
                                    <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                                        {{ __('tools/website-analyzer.check_' . $c['key'] . '_d') }}@if ($c['link'])
                                            <a class="text-[#00AEEF] hover:text-[#0071BC] font-medium transition-colors" href="{{ $c['link'] }}">{{ __('tools/website-analyzer.' . $c['link_key']) }}</a>.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div
                        class="mt-6 p-4 bg-gradient-to-r from-[#00AEEF]/10 to-orange-50 border border-[#00AEEF]/20 rounded-lg">
                        <p class="text-sm text-gray-700"><strong
                                class="text-black">{{ __('tools/website-analyzer.text_25') }}</strong>{{ __('tools/website-analyzer.text_26') }}</p>
                    </div>
                    <div class="mt-6 p-6 bg-gradient-to-r from-[#00AEEF] to-[#0071BC] rounded-xl text-white">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div>
                                <div class="hd-3 text-xl font-bold mb-1">{{ __('tools/website-analyzer.text_41') }}</div>
                                <p class="text-sm text-white/90">{{ __('tools/website-analyzer.text_42') }}</p>
                            </div><button type="button" data-scroll-to-tool
                                class="flex items-center gap-2 text-sm font-medium bg-white text-[#00AEEF] px-6 py-3 rounded-full hover:shadow-lg hover:scale-105 transition-all flex-shrink-0 cursor-pointer"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4" aria-hidden="true">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span>{{ __('tools/website-analyzer.cta_scroll_up') }}</span></button>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-lg p-6 md:p-8">
                    <div class="mb-8">
                        <h2 class="text-2xl md:text-3xl font-bold text-black mb-3">
                            {{ __('tools/website-analyzer.text_14') }}</h2>
                        <p class="text-base text-gray-600">{{ __('tools/website-analyzer.text_15') }}</p>
                    </div>
                    <div class="space-y-3" data-accordion-group>
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden" data-accordion-item><button type="button"
                                data-accordion-trigger aria-expanded="false" aria-controls="wa-checks-seo"
                                class="w-full p-5 sm:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors duration-200">
                                <div
                                    class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-trending-up w-6 h-6 text-[#00AEEF]" aria-hidden="true">
                                        <path d="M16 7h6v6"></path>
                                        <path d="m22 7-8.5 8.5-5-5L2 17"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 text-left min-w-0">
                                    <h3 class="text-lg sm:text-xl font-bold text-black mb-1">{{ __('tools/website-analyzer.x_seo_analysis') }}</h3>
                                    <p class="text-sm text-gray-600">10<!-- --> {{ __('tools/website-analyzer.text_16') }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0" data-accordion-chevron><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg></div>
                            </button>
                            <div id="wa-checks-seo" class="overflow-hidden" data-accordion-panel hidden style="height:0;opacity:0">
                                <div class="px-5 sm:px-6 pb-6 pt-2 border-t border-gray-100">
                                    <div class="space-y-3">
                                        @foreach (range(1, 10) as $i)
                                            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-circle-check w-5 h-5 text-[#00AEEF] flex-shrink-0 mt-0.5"
                                                    aria-hidden="true">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <path d="m9 12 2 2 4-4"></path>
                                                </svg>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-sm font-semibold text-black mb-1">
                                                        {{ __('tools/website-analyzer.check_seo_' . $i . '_name') }}</h4>
                                                    <p class="text-xs text-gray-600 leading-relaxed">
                                                        {{ __('tools/website-analyzer.check_seo_' . $i . '_desc') }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden" data-accordion-item><button type="button"
                                data-accordion-trigger aria-expanded="false" aria-controls="wa-checks-perf"
                                class="w-full p-5 sm:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors duration-200">
                                <div
                                    class="w-12 h-12 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-zap w-6 h-6 text-green-600" aria-hidden="true">
                                        <path
                                            d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="flex-1 text-left min-w-0">
                                    <h3 class="text-lg sm:text-xl font-bold text-black mb-1">
                                        {{ __('tools/website-analyzer.text_17') }}</h3>
                                    <p class="text-sm text-gray-600">8<!-- --> {{ __('tools/website-analyzer.text_18') }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0" data-accordion-chevron><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg></div>
                            </button>
                            <div id="wa-checks-perf" class="overflow-hidden" data-accordion-panel hidden style="height:0;opacity:0">
                                <div class="px-5 sm:px-6 pb-6 pt-2 border-t border-gray-100">
                                    <div class="space-y-3">
                                        @foreach (range(1, 8) as $i)
                                            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-circle-check w-5 h-5 text-green-600 flex-shrink-0 mt-0.5"
                                                    aria-hidden="true">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <path d="m9 12 2 2 4-4"></path>
                                                </svg>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-sm font-semibold text-black mb-1">
                                                        {{ __('tools/website-analyzer.check_perf_' . $i . '_name') }}</h4>
                                                    <p class="text-xs text-gray-600 leading-relaxed">
                                                        {{ __('tools/website-analyzer.check_perf_' . $i . '_desc') }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden" data-accordion-item><button type="button"
                                data-accordion-trigger aria-expanded="false" aria-controls="wa-checks-design"
                                class="w-full p-5 sm:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors duration-200">
                                <div
                                    class="w-12 h-12 rounded-lg bg-purple-50 flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-palette w-6 h-6 text-purple-600" aria-hidden="true">
                                        <path
                                            d="M12 22a1 1 0 0 1 0-20 10 9 0 0 1 10 9 5 5 0 0 1-5 5h-2.25a1.75 1.75 0 0 0-1.4 2.8l.3.4a1.75 1.75 0 0 1-1.4 2.8z">
                                        </path>
                                        <circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle>
                                        <circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle>
                                        <circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle>
                                        <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle>
                                    </svg>
                                </div>
                                <div class="flex-1 text-left min-w-0">
                                    <h3 class="text-lg sm:text-xl font-bold text-black mb-1">
                                        {{ __('tools/website-analyzer.text_19') }}</h3>
                                    <p class="text-sm text-gray-600">7<!-- --> {{ __('tools/website-analyzer.text_20') }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0" data-accordion-chevron><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg></div>
                            </button>
                            <div id="wa-checks-design" class="overflow-hidden" data-accordion-panel hidden style="height:0;opacity:0">
                                <div class="px-5 sm:px-6 pb-6 pt-2 border-t border-gray-100">
                                    <div class="space-y-3">
                                        @foreach (range(1, 7) as $i)
                                            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-circle-check w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5"
                                                    aria-hidden="true">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <path d="m9 12 2 2 4-4"></path>
                                                </svg>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-sm font-semibold text-black mb-1">
                                                        {{ __('tools/website-analyzer.check_design_' . $i . '_name') }}</h4>
                                                    <p class="text-xs text-gray-600 leading-relaxed">
                                                        {{ __('tools/website-analyzer.check_design_' . $i . '_desc') }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden" data-accordion-item><button type="button"
                                data-accordion-trigger aria-expanded="false" aria-controls="wa-checks-sec"
                                class="w-full p-5 sm:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors duration-200">
                                <div
                                    class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-shield w-6 h-6 text-blue-600" aria-hidden="true">
                                        <path
                                            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="flex-1 text-left min-w-0">
                                    <h3 class="text-lg sm:text-xl font-bold text-black mb-1">
                                        {{ __('tools/website-analyzer.text_21') }}</h3>
                                    <p class="text-sm text-gray-600">7<!-- --> {{ __('tools/website-analyzer.text_22') }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0" data-accordion-chevron><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg></div>
                            </button>
                            <div id="wa-checks-sec" class="overflow-hidden" data-accordion-panel hidden style="height:0;opacity:0">
                                <div class="px-5 sm:px-6 pb-6 pt-2 border-t border-gray-100">
                                    <div class="space-y-3">
                                        @foreach (range(1, 7) as $i)
                                            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-circle-check w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5"
                                                    aria-hidden="true">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <path d="m9 12 2 2 4-4"></path>
                                                </svg>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-sm font-semibold text-black mb-1">
                                                        {{ __('tools/website-analyzer.check_sec_' . $i . '_name') }}</h4>
                                                    <p class="text-xs text-gray-600 leading-relaxed">
                                                        {{ __('tools/website-analyzer.check_sec_' . $i . '_desc') }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden" data-accordion-item><button type="button"
                                data-accordion-trigger aria-expanded="false" aria-controls="wa-checks-tech"
                                class="w-full p-5 sm:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors duration-200">
                                <div
                                    class="w-12 h-12 rounded-lg bg-teal-50 flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-circle-check w-6 h-6 text-teal-600" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <path d="m9 12 2 2 4-4"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 text-left min-w-0">
                                    <h3 class="text-lg sm:text-xl font-bold text-black mb-1">
                                        {{ __('tools/website-analyzer.text_23') }}</h3>
                                    <p class="text-sm text-gray-600">8<!-- --> {{ __('tools/website-analyzer.text_24') }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0" data-accordion-chevron><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg></div>
                            </button>
                            <div id="wa-checks-tech" class="overflow-hidden" data-accordion-panel hidden style="height:0;opacity:0">
                                <div class="px-5 sm:px-6 pb-6 pt-2 border-t border-gray-100">
                                    <div class="space-y-3">
                                        @foreach (range(1, 8) as $i)
                                            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-circle-check w-5 h-5 text-teal-600 flex-shrink-0 mt-0.5"
                                                    aria-hidden="true">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <path d="m9 12 2 2 4-4"></path>
                                                </svg>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-sm font-semibold text-black mb-1">
                                                        {{ __('tools/website-analyzer.check_tech_' . $i . '_name') }}</h4>
                                                    <p class="text-xs text-gray-600 leading-relaxed">
                                                        {{ __('tools/website-analyzer.check_tech_' . $i . '_desc') }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-lg p-6 md:p-8">
                    <div class="mb-8">
                        <h2 class="text-2xl md:text-3xl font-bold text-black mb-3">{{ __('tools/website-analyzer.offer_title') }}</h2>
                        <p class="text-base text-gray-600">{{ __('tools/website-analyzer.offer_intro') }}</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                        @foreach ($waOffers as $o)
                            <div
                                class="card-link relative p-6 rounded-xl bg-gradient-to-br {{ $o['grad'] }} border border-gray-200 hover:shadow-lg hover:scale-[1.02] transition-all duration-200">
                                <div
                                    class="w-12 h-12 bg-white rounded-lg flex items-center justify-center flex-shrink-0 shadow-sm mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-{{ $o['lucide'] }} w-6 h-6 {{ $o['color'] }}"
                                        aria-hidden="true">{!! $o['icon'] !!}</svg>
                                </div>
                                <div class="hd-3 text-lg font-bold text-black mb-2"><a class="stretched-link"
                                        href="{{ $o['href'] }}" data-track="{{ $o['track'] }}">{{ __('tools/website-analyzer.' . $o['t']) }}</a></div>
                                <p class="text-sm text-gray-700 leading-relaxed">{{ __('tools/website-analyzer.' . $o['d']) }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-8">
                        <p class="text-sm font-semibold text-gray-900 mb-3">{{ __('tools/website-analyzer.proof_title') }}</p>
                        <ul class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            @foreach ($waProof as $p)
                                <li class="p-4 bg-white rounded-lg border border-gray-200">
                                    <p class="text-sm text-gray-700 leading-relaxed mb-2">{{ __('tools/website-analyzer.' . $p['text']) }}</p>
                                    <a class="inline-flex items-center gap-2 text-sm text-[#00AEEF] hover:text-[#0071BC] font-medium transition-colors"
                                        href="{{ lurl('/our-work/' . $p['slug']) }}">{!! $waArrowIco !!}{{ __('tools/website-analyzer.' . $p['link']) }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-gray-50 to-white border border-gray-200 rounded-lg p-6 md:p-8">
                    <div class="mb-8">
                        <h2 class="text-2xl md:text-3xl font-bold text-black mb-3">
                            {{ __('tools/website-analyzer.text_176') }}</h2>
                        <p class="text-base text-gray-600">{{ __('tools/website-analyzer.text_43') }}</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="border-b-2 border-gray-200">
                                    <th
                                        class="text-left py-4 px-4 text-sm font-bold text-gray-700 uppercase tracking-wide">
                                        {{ __('tools/website-analyzer.x_th_criterion') }}</th>
                                    <th
                                        class="text-left py-4 px-4 text-sm font-bold text-gray-700 uppercase tracking-wide">
                                        {{ __('tools/website-analyzer.x_th_manual') }}</th>
                                    <th
                                        class="text-left py-4 px-4 text-sm font-bold text-[#00AEEF] uppercase tracking-wide">
                                        {{ __('tools/website-analyzer.text_177') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($waRows as $i => $row)
                                    <tr
                                        class="border-b border-gray-100 {{ $i % 2 ? 'bg-gray-50' : 'bg-white' }} hover:bg-orange-50 transition-colors duration-200">
                                        <td class="py-4 px-4 text-sm font-medium text-gray-900">{{ str_contains($row[0], ' ') ? $row[0] : __('tools/website-analyzer.' . $row[0]) }}</td>
                                        <td class="py-4 px-4 text-sm text-gray-600">{{ __('tools/website-analyzer.' . $row[1]) }}</td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center gap-2">{!! $waCheckIco !!}<span
                                                    class="text-sm font-semibold text-black">{{ __('tools/website-analyzer.' . $row[2]) }}</span></div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="bg-gradient-to-r from-[#00AEEF]/10 to-orange-50">
                                    <td class="py-4 px-4 text-sm font-bold text-black">{{ __('tools/website-analyzer.x_row_pro') }}</td>
                                    <td class="py-4 px-4" colspan="2">
                                        <p class="text-sm text-gray-700 leading-relaxed mb-2">{{ __('tools/website-analyzer.x_row_pro_text') }}</p>
                                        <a class="inline-flex items-center gap-2 text-sm text-[#00AEEF] hover:text-[#0071BC] font-semibold transition-colors"
                                            href="{{ route('get-quote') }}" data-track="Analyseur : audit + corrections (tableau)">{!! $waArrowIco !!}{{ __('tools/website-analyzer.x_row_pro_cta') }}</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-lg">
                        <div class="flex items-start gap-3"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-circle-check w-5 h-5 text-green-600 flex-shrink-0 mt-0.5"
                                aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <div>
                                <p class="text-sm text-gray-800 leading-relaxed"><strong class="text-black">{{ __('tools/website-analyzer.x_note_strong') }}</strong>{{ __('tools/website-analyzer.x_note_rest') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-gray-50 to-white border border-gray-200 rounded-lg p-6 md:p-8">
                <div class="mb-6">
                    <div class="flex items-center gap-2 mb-3"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-circle-question-mark w-5 h-5 text-[#00AEEF]" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                            <path d="M12 17h.01"></path>
                        </svg>
                        <h2 class="text-xl md:text-2xl font-bold text-black">{{ __('tools/website-analyzer.text_50') }}
                        </h2>
                    </div>
                    <p class="text-sm md:text-base text-gray-600">{{ __('tools/website-analyzer.text_51') }}</p>
                </div>
                <div class="bg-white rounded-lg border border-gray-200 p-4 md:p-6">
                    @foreach (range(1, 7) as $n)
                        <div class="border-b border-gray-200 last:border-0"><button
                                class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                                <div
                                    class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-bold text-[#00AEEF]">{{ $n }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base md:text-lg font-semibold text-black">
                                        {{ __('tools/website-analyzer.faq_q' . $n) }}</h3>
                                </div>
                                <div class="flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg></div>
                            </button>
                            <div class="faq-answer hidden px-4 pb-6 text-sm text-gray-700 leading-relaxed"
                                style="padding-left:3.5rem">
                                <p>{!! __('tools/website-analyzer.faq_a' . $n, ['seo_url' => lurl('/services/seo-maroc')]) !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @include('frontoffice.partials.tool-fix-cta')
    <section class="relative w-full px-4 py-12 md:py-16 lg:py-20 bg-[#F5F5F5]">
        <div class="max-w-7xl mx-auto">
            <div class="relative overflow-hidden rounded-[24px] md:rounded-[32px] px-6 cta-elite"
                style="background:linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%)">
                <div class="absolute inset-0 z-0"
                    style="background-image:linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px),
                                 linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px);background-size:50px 50px">
                </div>
                <div class="absolute inset-0 z-[1]"
                    style="background:radial-gradient(
                ellipse 70% 70% at center,
                transparent 0%,
                transparent 10%,
                rgba(10, 10, 10, 0.15) 25%,
                rgba(10, 10, 10, 0.35) 40%,
                rgba(10, 10, 10, 0.6) 60%,
                rgba(10, 10, 10, 0.85) 80%,
                rgba(10, 10, 10, 0.95) 100%
              )">
                </div>
                <div class="relative z-10 text-center">
                    <h2 class="mx-auto max-w-4xl px-2 text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold tracking-tight text-white"
                        style="font-family:var(--font-display)">{{ __('tools/website-analyzer.text_69') }}</h2>
                    <p class="cta-elite__sub">
                        {{ __('tools/website-analyzer.text_70') }}</p>
                    <div class="cta-elite__actions flex flex-col items-center gap-4"><a
                            class="group relative inline-flex items-center gap-3 px-8 py-4 rounded-full overflow-hidden transition-transform hover:scale-105"
                            style="background-color:rgba(0, 0, 0, 0.11);border-radius:118px;box-shadow:rgba(0, 0, 0, 0.067) 0px 2.51941px 2.51941px -0.46875px,
                      rgba(0, 0, 0, 0.067) 0px 5.97144px 5.97144px -0.9375px,
                      rgba(0, 0, 0, 0.063) 0px 10.8925px 10.8925px -1.40625px,
                      rgba(0, 0, 0, 0.063) 0px 18.1088px 18.1088px -1.875px"
                            href="{{ route('get-quote') }}" data-track="Analyseur : demander un devis (bandeau)">
                            <div class="absolute inset-[3px] rounded-[114px] bg-white z-0"></div><span
                                class="relative z-10 text-base md:text-lg font-medium tracking-tight text-black"
                                style="font-family:Inter, sans-serif;font-weight:500;letter-spacing:-0.04em">{{ __('tools/website-analyzer.text_71') }}</span>
                        </a></div>
                    <p class="cta-elite__note">{{ __('tools/website-analyzer.text_72') }}</p>
                    <div class="cta-elite__mq">
                        @include('frontoffice.partials.cta-marquee')
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/tools-common.js') }}" defer></script>
    <script src="{{ asset_v('js/tools/site-report.js') }}" defer></script>
    <script src="{{ asset_v('js/tools/api-tools.js') }}" defer></script>
@endpush
