@extends('frontoffice.layouts.app')

@section('title', __('tools/xml-sitemap-generator.title'))
@section('meta_description', __('tools/xml-sitemap-generator.meta_description'))
@section('meta_keywords', __('tools/xml-sitemap-generator.meta_keywords'))
@section('og_title', __('tools/xml-sitemap-generator.og_title'))
@section('og_description', __('tools/xml-sitemap-generator.og_description'))
@section('twitter_description', __('tools/xml-sitemap-generator.twitter_description'))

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
                    class="hover:text-[#00AEEF] transition-colors" href="{{ lurl('/tools') }}">{{ __('tools/xml-sitemap-generator.x_breadcrumb_tools') }}</a><span>/</span><span
                    class="text-black font-medium">{{ __('tools/xml-sitemap-generator.text_0') }}</span></nav>
            <div class="mb-8">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-black mb-4 leading-tight">
                    {{ __('tools/xml-sitemap-generator.h1_seo') }}</h1>
                <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto">
                    {{ __('tools/xml-sitemap-generator.text_2') }}</p>
            </div>
            <div
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-50 border border-green-200 rounded-full text-sm">
                <div class="relative">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <div class="absolute inset-0 w-2 h-2 bg-green-500 rounded-full animate-ping opacity-75"></div>
                </div><span class="text-green-700 font-medium">{{ __('tools/xml-sitemap-generator.text_3') }}</span>
            </div>
        </div>
    </section>
    <section class="max-w-5xl mx-auto px-4 py-12">
        <div class="space-y-8">
            <div class="bg-white rounded-2xl border-2 border-gray-200 p-8">
                <div class="space-y-6">
                    <div class="space-y-2"><label class="block text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.x_label_urls') }} <span
                                class="text-[#00AEEF]">*</span></label>
                        <textarea
                            placeholder="{{ __('tools/xml-sitemap-generator.x_placeholder_urls') }}"
                            rows="8"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-black placeholder:text-gray-400 focus:border-[#00AEEF] focus:ring-2 focus:ring-[#00AEEF]/20 focus:outline-none transition-all duration-200 resize-none"></textarea>
                        <p class="text-xs text-gray-500">{{ __('tools/xml-sitemap-generator.text_4') }}</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2"><label
                                class="block text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.text_5') }}</label><select
                                class="h-12 w-full px-4 bg-white border border-gray-200 rounded-xl text-black focus:border-[#00AEEF] focus:ring-2 focus:ring-[#00AEEF]/20 focus:outline-none transition-all duration-200">
                                <option value="always">{{ __('tools/xml-sitemap-generator.opt_355') }}</option>
                                <option value="hourly">{{ __('tools/xml-sitemap-generator.opt_356') }}</option>
                                <option value="daily">{{ __('tools/xml-sitemap-generator.opt_357') }}</option>
                                <option value="weekly" selected="">{{ __('tools/xml-sitemap-generator.text_6') }}
                                </option>
                                <option value="monthly">{{ __('tools/xml-sitemap-generator.opt_358') }}</option>
                                <option value="yearly">{{ __('tools/xml-sitemap-generator.opt_359') }}</option>
                                <option value="never">{{ __('tools/xml-sitemap-generator.opt_360') }}</option>
                            </select>
                            <p class="text-xs text-gray-500">{{ __('tools/xml-sitemap-generator.text_7') }}</p>
                        </div>
                        <div class="space-y-2"><label class="block text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.x_priority_label') }}
                                <!-- -->0.8</label><input type="range" min="0" max="1" step="0.1"
                                class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#00AEEF]"
                                value="0.8" />
                            <div class="flex justify-between text-xs text-gray-500"><span>{{ __('tools/xml-sitemap-generator.x_priority_low') }}</span><span>{{ __('tools/xml-sitemap-generator.x_priority_medium') }}</span><span>{{ __('tools/xml-sitemap-generator.x_priority_high') }}</span></div>
                            <p class="text-xs text-gray-500">{{ __('tools/xml-sitemap-generator.text_8') }}</p>
                        </div>
                    </div><button
                        class="inline-flex items-center justify-center font-medium transition-all duration-200 cursor-pointer disabled:pointer-events-none disabled:opacity-50 relative overflow-hidden transform-gpu focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus-ring)] focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--bg-primary)] bg-gradient-to-r from-[var(--color-primary-orange)] to-[var(--color-orange-hover)] text-white shadow-[0_8px_20px_rgba(0,174,239,0.3),0_4px_10px_rgba(0,174,239,0.2)] hover:-translate-y-0.5 hover:shadow-[0_12px_30px_rgba(0,174,239,0.4),0_6px_15px_rgba(0,174,239,0.3)] active:translate-y-0 active:shadow-[0_4px_15px_rgba(0,174,239,0.3)] h-10 px-6 text-base rounded-full w-full"
                        tabindex="0">{{ __('tools/xml-sitemap-generator.text_9') }}</button>
                </div>
            </div>
            @include('frontoffice.partials.site-scan-panel', ['page' => 'xml-sitemap-generator', 'run' => 'site-sitemap'])
            <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl border-2 border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-black mb-4">{{ __('tools/xml-sitemap-generator.text_10') }}</h2>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div
                            class="w-6 h-6 rounded-full bg-[#00AEEF] text-white flex items-center justify-center flex-shrink-0 text-sm font-bold mt-0.5">
                            1</div>
                        <div>
                            <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.text_11') }}</p>
                            <p class="text-sm text-gray-600">{{ __('tools/xml-sitemap-generator.text_12') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div
                            class="w-6 h-6 rounded-full bg-[#00AEEF] text-white flex items-center justify-center flex-shrink-0 text-sm font-bold mt-0.5">
                            2</div>
                        <div>
                            <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.text_13') }}</p>
                            <p class="text-sm text-gray-600">{{ __('tools/xml-sitemap-generator.text_14') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div
                            class="w-6 h-6 rounded-full bg-[#00AEEF] text-white flex items-center justify-center flex-shrink-0 text-sm font-bold mt-0.5">
                            3</div>
                        <div>
                            <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.text_15') }}</p>
                            <p class="text-sm text-gray-600">{{ __('tools/xml-sitemap-generator.x_step3_text') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div
                            class="w-6 h-6 rounded-full bg-[#00AEEF] text-white flex items-center justify-center flex-shrink-0 text-sm font-bold mt-0.5">
                            4</div>
                        <div>
                            <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.text_16') }}</p>
                            <p class="text-sm text-gray-600">{{ __('tools/xml-sitemap-generator.text_17') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div
                            class="w-6 h-6 rounded-full bg-[#00AEEF] text-white flex items-center justify-center flex-shrink-0 text-sm font-bold mt-0.5">
                            5</div>
                        <div>
                            <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.x_step5_title') }}</p>
                            <p class="text-sm text-gray-600">{{ __('tools/xml-sitemap-generator.x_step5_text') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl border-2 border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-black mb-4">{{ __('tools/xml-sitemap-generator.text_18') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <div class="flex items-start gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-[#00AEEF] flex-shrink-0 mt-2"></div>
                            <div>
                                <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.text_19') }}
                                </p>
                                <p class="text-xs text-gray-600">{{ __('tools/xml-sitemap-generator.text_20') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-[#00AEEF] flex-shrink-0 mt-2"></div>
                            <div>
                                <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.text_155') }}
                                </p>
                                <p class="text-xs text-gray-600">{{ __('tools/xml-sitemap-generator.text_21') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-[#00AEEF] flex-shrink-0 mt-2"></div>
                            <div>
                                <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.text_22') }}
                                </p>
                                <p class="text-xs text-gray-600">{{ __('tools/xml-sitemap-generator.text_23') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-start gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-[#00AEEF] flex-shrink-0 mt-2"></div>
                            <div>
                                <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.text_24') }}
                                </p>
                                <p class="text-xs text-gray-600">{{ __('tools/xml-sitemap-generator.text_25') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-[#00AEEF] flex-shrink-0 mt-2"></div>
                            <div>
                                <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.x_submit_engines') }}</p>
                                <p class="text-xs text-gray-600">{{ __('tools/xml-sitemap-generator.text_26') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-[#00AEEF] flex-shrink-0 mt-2"></div>
                            <div>
                                <p class="text-sm font-medium text-black">{{ __('tools/xml-sitemap-generator.x_add_robots') }}</p>
                                <p class="text-xs text-gray-600">{{ __('tools/xml-sitemap-generator.text_27') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-orange-50 to-white rounded-2xl border-2 border-orange-200 p-6">
                <h2 class="text-lg font-semibold text-black mb-4">{{ __('tools/xml-sitemap-generator.text_28') }}</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm font-semibold text-black mb-2">{{ __('tools/xml-sitemap-generator.x_change_frequency') }}</p>
                        <div class="text-sm text-gray-700 space-y-1">
                            <p><span class="font-medium">always:</span> {!! __('tools/xml-sitemap-generator.x_freq_always') !!}</p>
                            <p><span class="font-medium">hourly:</span> {{ __('tools/xml-sitemap-generator.x_freq_hourly') }}</p>
                            <p><span class="font-medium">daily:</span> {{ __('tools/xml-sitemap-generator.x_freq_daily') }}</p>
                            <p><span class="font-medium">weekly:</span> {{ __('tools/xml-sitemap-generator.x_freq_weekly') }}</p>
                            <p><span class="font-medium">monthly:</span> {{ __('tools/xml-sitemap-generator.x_freq_monthly') }}</p>
                            <p><span class="font-medium">yearly:</span> {{ __('tools/xml-sitemap-generator.x_freq_yearly') }}</p>
                            <p><span class="font-medium">never:</span> {{ __('tools/xml-sitemap-generator.x_freq_never') }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-black mb-2">{{ __('tools/xml-sitemap-generator.x_priority') }}</p>
                        <div class="text-sm text-gray-700 space-y-1">
                            <p><span class="font-medium">1.0:</span> {{ __('tools/xml-sitemap-generator.x_prio_10') }}</p>
                            <p><span class="font-medium">0.8:</span> {{ __('tools/xml-sitemap-generator.x_prio_08') }}</p>
                            <p><span class="font-medium">0.6:</span> {{ __('tools/xml-sitemap-generator.x_prio_06') }}</p>
                            <p><span class="font-medium">0.4:</span> {{ __('tools/xml-sitemap-generator.x_prio_04') }}</p>
                            <p><span class="font-medium">0.0-0.3:</span> {{ __('tools/xml-sitemap-generator.x_prio_low') }}</p>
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
                        <h2 class="text-xl md:text-2xl font-bold text-black">
                            {{ __('tools/xml-sitemap-generator.text_29') }}</h2>
                    </div>
                    <p class="text-sm md:text-base text-gray-600">{{ __('tools/xml-sitemap-generator.text_30') }}</p>
                </div>
                <div class="bg-white rounded-lg border border-gray-200 p-4 md:p-6">
                    <div class="border-b border-gray-200 last:border-0"><button
                            class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                            <div
                                class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-[#00AEEF]">1</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base md:text-lg font-semibold text-black">
                                    {{ __('tools/xml-sitemap-generator.text_31') }}</h3>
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
                            <p>{{ __('tools/xml-sitemap-generator.text_32') }}</p>
                        </div>
                    </div>
                    <div class="border-b border-gray-200 last:border-0"><button
                            class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                            <div
                                class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-[#00AEEF]">2</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base md:text-lg font-semibold text-black">
                                    {{ __('tools/xml-sitemap-generator.text_33') }}</h3>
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
                            <p>{{ __('tools/xml-sitemap-generator.text_34') }}</p>
                        </div>
                    </div>
                    <div class="border-b border-gray-200 last:border-0"><button
                            class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                            <div
                                class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-[#00AEEF]">3</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base md:text-lg font-semibold text-black">
                                    {{ __('tools/xml-sitemap-generator.text_35') }}</h3>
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
                            <p>{{ __('tools/xml-sitemap-generator.x_faq_a_submit') }}</p>
                        </div>
                    </div>
                    <div class="border-b border-gray-200 last:border-0"><button
                            class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                            <div
                                class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-[#00AEEF]">4</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base md:text-lg font-semibold text-black">
                                    {{ __('tools/xml-sitemap-generator.text_36') }}</h3>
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
                            <p>{{ __('tools/xml-sitemap-generator.text_37') }}</p>
                        </div>
                    </div>
                    <div class="border-b border-gray-200 last:border-0"><button
                            class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                            <div
                                class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-[#00AEEF]">5</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base md:text-lg font-semibold text-black">
                                    {{ __('tools/xml-sitemap-generator.text_38') }}</h3>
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
                            <p>{{ __('tools/xml-sitemap-generator.text_39') }}</p>
                        </div>
                    </div>
                    <div class="border-b border-gray-200 last:border-0"><button
                            class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                            <div
                                class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-[#00AEEF]">6</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base md:text-lg font-semibold text-black">
                                    {{ __('tools/xml-sitemap-generator.text_40') }}</h3>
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
                            <p>{{ __('tools/xml-sitemap-generator.text_41') }}</p>
                        </div>
                    </div>
                    <div class="border-b border-gray-200 last:border-0"><button
                            class="w-full py-6 flex items-start gap-4 text-left hover:bg-gray-50 -mx-4 px-4 rounded-lg transition-colors duration-200">
                            <div
                                class="flex-shrink-0 w-8 h-8 bg-[#00AEEF]/10 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-[#00AEEF]">7</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base md:text-lg font-semibold text-black">
                                    {{ __('tools/xml-sitemap-generator.text_42') }}</h3>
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
                            <p>{{ __('tools/xml-sitemap-generator.text_43') }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600 mb-2">{{ __('tools/xml-sitemap-generator.text_44') }}</p><a
                        href="{{ lurl('/contact') }}"
                        class="text-[#00AEEF] font-semibold hover:underline inline-flex items-center gap-2 text-sm md:text-base">{{ __('tools/xml-sitemap-generator.text_45') }}<svg
                            class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg></a>
                </div>
            </div>
        </div>
    </section>
    <section class="py-16 bg-white border-t border-gray-100">
        <div class="max-w-5xl mx-auto px-4">
            <div class="text-center mb-10">
                <h2 class="text-2xl md:text-3xl font-bold text-black mb-3" style="font-family:var(--font-heading)">
                    {{ __('tools/xml-sitemap-generator.text_46') }}</h2>
                <p class="text-gray-600 text-lg">{{ __('tools/xml-sitemap-generator.text_47') }}</p>
            </div>
            <div class="grid md:grid-cols-3 gap-6 mb-8"><div class="cs-plain group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-[#00AEEF] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 card-link">
                    <div class="mb-4">
                        <div class="inline-flex p-3 rounded-xl bg-[#00AEEF]/10 group-hover:bg-[#00AEEF] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-map w-6 h-6 text-[#00AEEF] group-hover:text-white transition-colors"
                                aria-hidden="true">
                                <path
                                    d="M14.106 5.553a2 2 0 0 0 1.788 0l3.659-1.83A1 1 0 0 1 21 4.619v12.764a1 1 0 0 1-.553.894l-4.553 2.277a2 2 0 0 1-1.788 0l-4.212-2.106a2 2 0 0 0-1.788 0l-3.659 1.83A1 1 0 0 1 3 19.381V6.618a1 1 0 0 1 .553-.894l4.553-2.277a2 2 0 0 1 1.788 0z">
                                </path>
                                <path d="M15 5.764v15"></path>
                                <path d="M9 3.236v15"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-black mb-2 group-hover:text-[#00AEEF] transition-colors hd-3" style="font-family:var(--font-heading)"><a href="{{ lurl('/tools/sitemap-validator') }}" class="stretched-link">{{ __('tools/xml-sitemap-generator.x_rel_sitemap_validator') }}</a></div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ __('tools/xml-sitemap-generator.text_48') }}
                    </p>
                    <div
                        class="flex items-center gap-2 text-[#00AEEF] font-semibold text-sm group-hover:gap-3 transition-all">
                        <span>{{ __('tools/xml-sitemap-generator.x_try_free') }}</span><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-4 right-4"><span
                            class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full capitalize">{{ __('tools/xml-sitemap-generator.x_cat_seo') }}</span>
                    </div>
                </div><div class="cs-plain group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-[#00AEEF] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 card-link">
                    <div class="mb-4">
                        <div class="inline-flex p-3 rounded-xl bg-[#00AEEF]/10 group-hover:bg-[#00AEEF] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-file-text w-6 h-6 text-[#00AEEF] group-hover:text-white transition-colors"
                                aria-hidden="true">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                <path d="M10 9H8"></path>
                                <path d="M16 13H8"></path>
                                <path d="M16 17H8"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-black mb-2 group-hover:text-[#00AEEF] transition-colors hd-3" style="font-family:var(--font-heading)"><a href="{{ lurl('/tools/robots-txt-generator') }}" class="stretched-link">{{ __('tools/xml-sitemap-generator.x_rel_robots_generator') }}</a></div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ __('tools/xml-sitemap-generator.text_49') }}
                    </p>
                    <div
                        class="flex items-center gap-2 text-[#00AEEF] font-semibold text-sm group-hover:gap-3 transition-all">
                        <span>{{ __('tools/xml-sitemap-generator.x_try_free') }}</span><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-4 right-4"><span
                            class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full capitalize">{{ __('tools/xml-sitemap-generator.x_cat_seo') }}</span>
                    </div>
                </div><div class="cs-plain group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-[#00AEEF] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 card-link">
                    <div class="mb-4">
                        <div class="inline-flex p-3 rounded-xl bg-[#00AEEF]/10 group-hover:bg-[#00AEEF] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-shield w-6 h-6 text-[#00AEEF] group-hover:text-white transition-colors"
                                aria-hidden="true">
                                <path
                                    d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-black mb-2 group-hover:text-[#00AEEF] transition-colors hd-3" style="font-family:var(--font-heading)"><a href="{{ lurl('/tools/robots-validator') }}" class="stretched-link">{{ __('tools/xml-sitemap-generator.x_rel_robots_validator') }}</a></div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ __('tools/xml-sitemap-generator.text_50') }}
                    </p>
                    <div
                        class="flex items-center gap-2 text-[#00AEEF] font-semibold text-sm group-hover:gap-3 transition-all">
                        <span>{{ __('tools/xml-sitemap-generator.x_try_free') }}</span><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-4 right-4"><span
                            class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full capitalize">{{ __('tools/xml-sitemap-generator.x_cat_seo') }}</span>
                    </div>
                </div><div class="cs-plain group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-[#00AEEF] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 card-link">
                    <div class="mb-4">
                        <div class="inline-flex p-3 rounded-xl bg-[#00AEEF]/10 group-hover:bg-[#00AEEF] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-globe w-6 h-6 transition-colors text-[#00AEEF] group-hover:text-white"
                                        aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                        <path d="M2 12h20"></path>
                                    </svg>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-black mb-2 group-hover:text-[#00AEEF] transition-colors hd-3" style="font-family:var(--font-heading)"><a href="{{ lurl('/tools/hreflang-generator') }}" class="stretched-link">{{ __('tools.text_18') }}</a></div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ __('tools.ml_564') }}</p>
                    <div
                        class="flex items-center gap-2 text-[#00AEEF] font-semibold text-sm group-hover:gap-3 transition-all">
                        <span>{{ __('tools/xml-sitemap-generator.x_try_free') }}</span><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-4 right-4"><span
                            class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full capitalize">{{ __('tools/xml-sitemap-generator.x_cat_seo') }}</span>
                    </div>
                </div></div>
            <div class="text-center"><a
                    class="inline-flex items-center gap-2 px-6 py-3 border-2 border-[#00AEEF] text-[#00AEEF] rounded-full font-semibold hover:bg-[#00AEEF] hover:text-white transition-colors"
                    href="{{ lurl('/tools') }}">{{ __('tools/xml-sitemap-generator.text_51') }} <!-- -->{{ \App\Support\ToolsCatalog::count() }}<!-- --> {{ __('tools/xml-sitemap-generator.x_free_tools') }}<svg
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
                        style="font-family:var(--font-display)">{{ __('tools/xml-sitemap-generator.text_52') }}</h2>
                    <p class="cta-elite__sub">
                        {{ __('tools/xml-sitemap-generator.text_53') }}</p>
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
                                style="font-family:Inter, sans-serif;font-weight:500;letter-spacing:-0.04em">{{ __('tools/xml-sitemap-generator.text_54') }}</span>
                        </a></div>
                    <p class="cta-elite__note">{{ __('tools/xml-sitemap-generator.text_55') }}</p>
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
    <script src="{{ asset('js/tools/xml-sitemap-generator.js') }}" defer></script>
    <script src="{{ asset_v('js/tools/run-api.js') }}" defer></script>
    <script src="{{ asset_v('js/tools/site-scan.js') }}" defer></script>
@endpush
