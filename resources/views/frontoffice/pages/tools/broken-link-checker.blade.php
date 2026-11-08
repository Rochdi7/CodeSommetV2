@extends('frontoffice.layouts.app')

@section('title', __('tools/broken-link-checker.title'))
@section('meta_description', __('tools/broken-link-checker.meta_description'))
@section('meta_keywords', __('tools/broken-link-checker.meta_keywords'))
@section('og_title', __('tools/broken-link-checker.og_title'))
@section('og_description', __('tools/broken-link-checker.og_description'))
@section('twitter_description', __('tools/broken-link-checker.twitter_description'))

@section('content')
    <section class="relative overflow-hidden pt-28 pb-16 bg-white">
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
            <nav class="flex items-center justify-center gap-2 text-sm text-gray-600 mb-8"><a
                    class="hover:text-[#00AEEF] transition-colors" href="{{ lurl('/') }}">CodeSommet</a><span>/</span><a
                    class="hover:text-[#00AEEF] transition-colors" href="{{ lurl('/tools') }}">{{ __('tools/broken-link-checker.x_outils_seo') }}</a><span>/</span><span
                    class="text-black font-medium">{{ __('tools/broken-link-checker.text_0') }}</span></nav>
            <div class="mb-8">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-black mb-4 leading-tight">
                    {{ __('tools/broken-link-checker.h1_seo') }}</h1>
                <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto">
                    {{ __('tools/broken-link-checker.text_2') }}</p>
            </div>
            <div
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-50 border border-green-200 rounded-full text-sm">
                <div class="relative">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <div class="absolute inset-0 w-2 h-2 bg-green-500 rounded-full animate-ping opacity-75"></div>
                </div><span class="text-green-700 font-medium">{{ __('tools/broken-link-checker.text_3') }}</span>
            </div>
        </div>
    </section>
    <section class="max-w-5xl mx-auto px-4 py-12">
        <div class="space-y-6">
            <div class="space-y-4">
                <div class="space-y-2"><label
                        class="block text-sm font-medium text-black">{{ __('tools/broken-link-checker.label_134') }}<span
                            class="text-[#00AEEF] ml-1">*</span></label>
                    <div class="relative"><input type="url" placeholder="https://example.com" required=""
                            class="h-12 w-full px-4 rounded-lg bg-white border border-gray-200 text-black placeholder:text-gray-400 transition-all duration-200 focus:border-[#00AEEF] focus:ring-2 focus:ring-[#00AEEF]/20 focus:outline-none disabled:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-60"
                            value="" /></div>
                    <p class="text-sm text-gray-500">{{ __('tools/broken-link-checker.text_4') }}</p>
                </div><button
                    class="inline-flex items-center justify-center font-medium transition-all duration-200 cursor-pointer disabled:pointer-events-none disabled:opacity-50 relative overflow-hidden transform-gpu focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus-ring)] focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--bg-primary)] bg-gradient-to-r from-[var(--color-primary-orange)] to-[var(--color-orange-hover)] text-white shadow-[0_8px_20px_rgba(0,174,239,0.3),0_4px_10px_rgba(0,174,239,0.2)] hover:-translate-y-0.5 hover:shadow-[0_12px_30px_rgba(0,174,239,0.4),0_6px_15px_rgba(0,174,239,0.3)] active:translate-y-0 active:shadow-[0_4px_15px_rgba(0,174,239,0.3)] h-10 px-6 text-base rounded-full w-full"
                    tabindex="0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-sparkles mr-2 h-4 w-4" aria-hidden="true">
                        <path
                            d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z">
                        </path>
                        <path d="M20 2v4"></path>
                        <path d="M22 4h-4"></path>
                        <circle cx="4" cy="20" r="2"></circle>
                    </svg>{{ __('tools/broken-link-checker.text_5') }}</button>
            </div>
        </div>
    </section>
    <div class="max-w-5xl mx-auto px-4 pb-12">
        @include('frontoffice.partials.site-scan-panel', ['page' => 'broken-link-checker', 'run' => 'site-broken-links'])
    </div>
    <div class="bg-gradient-to-br from-gray-50 to-white border border-gray-200 rounded-lg p-6 md:p-8">
        <div class="mb-6">
            <div class="flex items-center gap-2 mb-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-circle-question-mark w-5 h-5 text-[#00AEEF]"
                    aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                    <path d="M12 17h.01"></path>
                </svg>
                <h2 class="text-xl md:text-2xl font-bold text-black">{{ __('tools/broken-link-checker.text_6') }}</h2>
            </div>
            <p class="text-sm md:text-base text-gray-600">{{ __('tools/broken-link-checker.text_7') }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 md:p-6">
            <div class="border-b border-gray-200 last:border-0"><button
                    class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                    <div class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center"><span
                            class="text-sm font-bold text-[#00AEEF]">1</span></div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base md:text-lg font-semibold text-black">
                            {{ __('tools/broken-link-checker.text_8') }}</h3>
                    </div>
                    <div class="flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg></div>
                </button>
                <div class="faq-answer hidden px-4 pb-6 text-sm text-gray-700 leading-relaxed" style="padding-left:3.5rem">
                    <p>{{ __('tools/broken-link-checker.text_9') }}</p>
                </div>
            </div>
            <div class="border-b border-gray-200 last:border-0"><button
                    class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                    <div class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center"><span
                            class="text-sm font-bold text-[#00AEEF]">2</span></div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base md:text-lg font-semibold text-black">
                            {{ __('tools/broken-link-checker.text_10') }}</h3>
                    </div>
                    <div class="flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg></div>
                </button>
                <div class="faq-answer hidden px-4 pb-6 text-sm text-gray-700 leading-relaxed"
                    style="padding-left:3.5rem">
                    <p>{{ __('tools/broken-link-checker.text_11') }}</p>
                </div>
            </div>
            <div class="border-b border-gray-200 last:border-0"><button
                    class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                    <div class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center"><span
                            class="text-sm font-bold text-[#00AEEF]">3</span></div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base md:text-lg font-semibold text-black">
                            {{ __('tools/broken-link-checker.text_12') }}</h3>
                    </div>
                    <div class="flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg></div>
                </button>
                <div class="faq-answer hidden px-4 pb-6 text-sm text-gray-700 leading-relaxed"
                    style="padding-left:3.5rem">
                    <p>{{ __('tools/broken-link-checker.text_13') }}</p>
                </div>
            </div>
            <div class="border-b border-gray-200 last:border-0"><button
                    class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                    <div class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center"><span
                            class="text-sm font-bold text-[#00AEEF]">4</span></div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base md:text-lg font-semibold text-black">
                            {{ __('tools/broken-link-checker.text_14') }}</h3>
                    </div>
                    <div class="flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg></div>
                </button>
                <div class="faq-answer hidden px-4 pb-6 text-sm text-gray-700 leading-relaxed"
                    style="padding-left:3.5rem">
                    <p>{{ __('tools/broken-link-checker.text_15') }}</p>
                </div>
            </div>
            <div class="border-b border-gray-200 last:border-0"><button
                    class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                    <div class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center"><span
                            class="text-sm font-bold text-[#00AEEF]">5</span></div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base md:text-lg font-semibold text-black">
                            {{ __('tools/broken-link-checker.text_16') }}</h3>
                    </div>
                    <div class="flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg></div>
                </button>
                <div class="faq-answer hidden px-4 pb-6 text-sm text-gray-700 leading-relaxed"
                    style="padding-left:3.5rem">
                    <p>{{ __('tools/broken-link-checker.text_17') }}</p>
                </div>
            </div>
            <div class="border-b border-gray-200 last:border-0"><button
                    class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                    <div class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center"><span
                            class="text-sm font-bold text-[#00AEEF]">6</span></div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base md:text-lg font-semibold text-black">
                            {{ __('tools/broken-link-checker.text_18') }}</h3>
                    </div>
                    <div class="flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg></div>
                </button>
                <div class="faq-answer hidden px-4 pb-6 text-sm text-gray-700 leading-relaxed"
                    style="padding-left:3.5rem">
                    <p>{{ __('tools/broken-link-checker.text_19') }}</p>
                </div>
            </div>
            <div class="border-b border-gray-200 last:border-0"><button
                    class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                    <div class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center"><span
                            class="text-sm font-bold text-[#00AEEF]">7</span></div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base md:text-lg font-semibold text-black">
                            {{ __('tools/broken-link-checker.text_20') }}</h3>
                    </div>
                    <div class="flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-chevron-down w-5 h-5 text-gray-400" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg></div>
                </button>
                <div class="faq-answer hidden px-4 pb-6 text-sm text-gray-700 leading-relaxed"
                    style="padding-left:3.5rem">
                    <p>{{ __('tools/broken-link-checker.text_21') }}</p>
                </div>
            </div>
        </div>
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600 mb-2">{{ __('tools/broken-link-checker.text_22') }}</p><a href="{{ lurl('/contact') }}"
                class="text-[#00AEEF] font-semibold hover:underline inline-flex items-center gap-2 text-sm md:text-base">{{ __('tools/broken-link-checker.text_23') }}<svg
                    class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3">
                    </path>
                </svg></a>
        </div>
    </div>
    <section class="py-16 bg-white border-t border-gray-100">
        <div class="max-w-5xl mx-auto px-4">
            <div class="text-center mb-10">
                <h2 class="text-2xl md:text-3xl font-bold text-black mb-3" style="font-family:var(--font-heading)">
                    {{ __('tools/broken-link-checker.text_24') }}</h2>
                <p class="text-gray-600 text-lg">{{ __('tools/broken-link-checker.text_25') }}</p>
            </div>
            <div class="grid md:grid-cols-3 gap-6 mb-8"><div class="cs-plain group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-[#00AEEF] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 card-link">
                    <div class="mb-4">
                        <div class="inline-flex p-3 rounded-xl bg-[#00AEEF]/10 group-hover:bg-[#00AEEF] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-link2 lucide-link-2 w-6 h-6 text-[#00AEEF] group-hover:text-white transition-colors"
                                aria-hidden="true">
                                <path d="M9 17H7A5 5 0 0 1 7 7h2"></path>
                                <path d="M15 7h2a5 5 0 1 1 0 10h-2"></path>
                                <line x1="8" x2="16" y1="12" y2="12"></line>
                            </svg>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-black mb-2 group-hover:text-[#00AEEF] transition-colors hd-3" style="font-family:var(--font-heading)"><a href="{{ lurl('/tools/nofollow-link-checker') }}" class="stretched-link">{{ __('tools/broken-link-checker.x_verificateur_liens_nofollow') }}</a></div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ __('tools/broken-link-checker.text_26') }}
                    </p>
                    <div
                        class="flex items-center gap-2 text-[#00AEEF] font-semibold text-sm group-hover:gap-3 transition-all">
                        <span>{{ __('tools/broken-link-checker.x_essayer_gratuitement') }}</span><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-4 right-4"><span
                            class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full capitalize">seo</span>
                    </div>
                </div><div class="cs-plain group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-[#00AEEF] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 card-link">
                    <div class="mb-4">
                        <div class="inline-flex p-3 rounded-xl bg-[#00AEEF]/10 group-hover:bg-[#00AEEF] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-list w-6 h-6 text-[#00AEEF] group-hover:text-white transition-colors"
                                aria-hidden="true">
                                <path d="M3 5h.01"></path>
                                <path d="M3 12h.01"></path>
                                <path d="M3 19h.01"></path>
                                <path d="M8 5h13"></path>
                                <path d="M8 12h13"></path>
                                <path d="M8 19h13"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-black mb-2 group-hover:text-[#00AEEF] transition-colors hd-3" style="font-family:var(--font-heading)"><a href="{{ lurl('/tools/heading-analyzer') }}" class="stretched-link">{{ __('tools/broken-link-checker.text_27') }}</a></div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ __('tools/broken-link-checker.text_28') }}
                    </p>
                    <div
                        class="flex items-center gap-2 text-[#00AEEF] font-semibold text-sm group-hover:gap-3 transition-all">
                        <span>{{ __('tools/broken-link-checker.x_essayer_gratuitement') }}</span><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-4 right-4"><span
                            class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full capitalize">seo</span>
                    </div>
                </div><div class="cs-plain group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-[#00AEEF] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 card-link">
                    <div class="mb-4">
                        <div class="inline-flex p-3 rounded-xl bg-[#00AEEF]/10 group-hover:bg-[#00AEEF] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-image w-6 h-6 text-[#00AEEF] group-hover:text-white transition-colors"
                                aria-hidden="true">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect>
                                <circle cx="9" cy="9" r="2"></circle>
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-black mb-2 group-hover:text-[#00AEEF] transition-colors hd-3" style="font-family:var(--font-heading)"><a href="{{ lurl('/tools/image-alt-analyzer') }}" class="stretched-link">{{ __('tools/broken-link-checker.x_analyseur_texte_alt_images') }}</a></div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ __('tools/broken-link-checker.text_29') }}
                    </p>
                    <div
                        class="flex items-center gap-2 text-[#00AEEF] font-semibold text-sm group-hover:gap-3 transition-all">
                        <span>{{ __('tools/broken-link-checker.x_essayer_gratuitement') }}</span><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-4 right-4"><span
                            class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full capitalize">seo</span>
                    </div>
                </div><div class="cs-plain group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-[#00AEEF] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 card-link">
                    <div class="mb-4">
                        <div class="inline-flex p-3 rounded-xl bg-[#00AEEF]/10 group-hover:bg-[#00AEEF] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-link2 lucide-link-2 w-6 h-6 text-[#00AEEF] group-hover:text-white transition-colors"
                                aria-hidden="true">
                                <path d="M9 17H7A5 5 0 0 1 7 7h2"></path>
                                <path d="M15 7h2a5 5 0 1 1 0 10h-2"></path>
                                <line x1="8" x2="16" y1="12" y2="12"></line>
                            </svg>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-black mb-2 group-hover:text-[#00AEEF] transition-colors hd-3" style="font-family:var(--font-heading)"><a href="{{ route('tool', 'canonical-checker') }}" class="stretched-link">{{ __('tools/broken-link-checker.x_verificateur_url_canonical') }}</a></div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ __('tools/broken-link-checker.x_validez_balises_canonical_avec_notre') }}
                    </p>
                    <div
                        class="flex items-center gap-2 text-[#00AEEF] font-semibold text-sm group-hover:gap-3 transition-all">
                        <span>{{ __('tools/broken-link-checker.x_essayer_gratuitement') }}</span><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-4 right-4"><span
                            class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full capitalize">seo</span>
                    </div>
                </div><div class="cs-plain group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-[#00AEEF] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 card-link">
                    <div class="mb-4">
                        <div class="inline-flex p-3 rounded-xl bg-[#00AEEF]/10 group-hover:bg-[#00AEEF] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-list w-6 h-6 text-[#00AEEF] group-hover:text-white transition-colors"
                                aria-hidden="true">
                                <path d="M3 5h.01"></path>
                                <path d="M3 12h.01"></path>
                                <path d="M3 19h.01"></path>
                                <path d="M8 5h13"></path>
                                <path d="M8 12h13"></path>
                                <path d="M8 19h13"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-black mb-2 group-hover:text-[#00AEEF] transition-colors hd-3" style="font-family:var(--font-heading)"><a href="{{ route('tool', 'internal-link-analyzer') }}" class="stretched-link">{{ __('tools/broken-link-checker.x_analyseur_liens_internes') }}</a></div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ __('tools/broken-link-checker.x_utilisez_notre_analyseur_liens_internes') }}
                    </p>
                    <div
                        class="flex items-center gap-2 text-[#00AEEF] font-semibold text-sm group-hover:gap-3 transition-all">
                        <span>{{ __('tools/broken-link-checker.x_essayer_gratuitement') }}</span><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-4 right-4"><span
                            class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full capitalize">seo</span>
                    </div>
                </div></div>
            <div class="text-center"><a
                    class="inline-flex items-center gap-2 px-6 py-3 border-2 border-[#00AEEF] text-[#00AEEF] rounded-full font-semibold hover:bg-[#00AEEF] hover:text-white transition-colors"
                    href="{{ lurl('/tools') }}">{{ __('tools/broken-link-checker.text_30') }} <!-- -->{{ \App\Support\ToolsCatalog::count() }}<!-- --> {{ __('tools/broken-link-checker.x_outils_gratuits') }}<svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg></a></div>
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
                        style="font-family:var(--font-display)">{{ __('tools/broken-link-checker.text_31') }}</h2>
                    <p class="cta-elite__sub">
                        {{ __('tools/broken-link-checker.text_32') }}</p>
                    <div class="cta-elite__actions flex flex-col items-center gap-4"><a target="_blank" rel="noopener noreferrer"
                            class="group relative inline-flex items-center gap-3 px-8 py-4 rounded-full overflow-hidden transition-transform hover:scale-105"
                            style="background-color:rgba(0, 0, 0, 0.11);border-radius:118px;box-shadow:rgba(0, 0, 0, 0.067) 0px 2.51941px 2.51941px -0.46875px,
                      rgba(0, 0, 0, 0.067) 0px 5.97144px 5.97144px -0.9375px,
                      rgba(0, 0, 0, 0.063) 0px 10.8925px 10.8925px -1.40625px,
                      rgba(0, 0, 0, 0.063) 0px 18.1088px 18.1088px -1.875px"
                            data-cal-link="code-sommet/new-client-meeting" data-cal-namespace="new-client-meeting"
                            data-cal-config='{"layout":"month_view","useSlotsViewOnSmallScreen":"true"}' href="#">
                            <div class="absolute inset-[3px] rounded-[114px] bg-white z-0"></div><span
                                class="relative z-10 text-base md:text-lg font-medium tracking-tight text-black"
                                style="font-family:Inter, sans-serif;font-weight:500;letter-spacing:-0.04em">{{ __('tools/broken-link-checker.text_33') }}</span>
                        </a></div>
                    <p class="cta-elite__note">{{ __('tools/broken-link-checker.text_34') }}</p>
                    <div class="cta-elite__mq">
                        @include('frontoffice.partials.cta-marquee')
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/tools-common.js') }}" defer></script>
    <script src="{{ asset('js/tools/api-tools.js') }}" defer></script>
    <script src="{{ asset_v('js/tools/run-api.js') }}" defer></script>
    <script src="{{ asset_v('js/tools/site-scan.js') }}" defer></script>
@endpush
