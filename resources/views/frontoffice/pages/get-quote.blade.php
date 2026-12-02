<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ __('get-quote.text_0') }}</title>
    <meta name="description"
        content="{{ __('get-quote.x_meta_description') }}" />
    <meta name="keywords"
        content="{{ __('get-quote.x_meta_keywords') }}" />
    <meta property="og:title" content="{{ __('get-quote.x_og_title') }}" />
    <meta property="og:description"
        content="{{ __('get-quote.x_og_description') }}" />
    {{-- Page autonome (sans layout) : mêmes balises OG/Twitter que le layout principal --}}
    <meta property="og:url" content="{{ \App\Support\Localizer::canonical() }}" />
    <meta property="og:site_name" content="CodeSommet" />
    <meta property="og:locale" content="{{ config('localization.locales.' . app()->getLocale() . '.og', 'fr_FR') }}" />
    <meta property="og:image" content="{{ asset('heros/saas-hero.webp') }}" />
    <meta property="og:image:width" content="1536" />
    <meta property="og:image:height" content="1024" />
    <meta property="og:image:alt" content="{{ __('get-quote.x_og_image_alt') }}" />
    <meta property="og:type" content="website" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@@code_sommet" />
    <meta name="twitter:creator" content="@@code_sommet" />
    <meta name="twitter:title" content="{{ __('get-quote.x_twitter_title') }}" />
    <meta name="twitter:description"
        content="{{ __('get-quote.x_og_description') }}" />
    <meta name="twitter:image" content="{{ asset('heros/saas-hero.webp') }}" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{ \App\Support\Localizer::canonical() }}" />
    @foreach (\App\Support\Localizer::alternates() as $gqLocale => $gqUrl)
        <link rel="alternate" hreflang="{{ config("localization.locales.{$gqLocale}.hreflang") }}" href="{{ $gqUrl }}" />
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ \App\Support\Localizer::alternates()[config('localization.default')] }}" />
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon/favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset_v('css/main.css') }}" />
    <link rel="stylesheet" href="{{ asset_v('css/components.min.css') }}" />

    {{-- Toastr (notifications) — auto-hébergé (2.1.4 épinglé), plus de dépendance cdnjs --}}
    <link rel="stylesheet" href="{{ asset_v('vendor/toastr/toastr-2.1.4.min.css') }}" />
    <link rel="stylesheet" href="{{ asset_v('css/toastr-theme.css') }}" />

    {{-- Données structurées globales (Organization, WebSite) --}}
    @include('frontoffice.partials.structured-data')

    {{-- This page is standalone (no layout), so it renders the stacks itself.
         The reCAPTCHA partial pushes its widget CSS here. --}}
    @stack('head')
</head>

<body class="antialiased">
    <div class="min-h-screen bg-[#F5F5F5] flex flex-col">

        {{-- Minimal Top Bar --}}
        <header class="w-full bg-white border-b border-gray-100">
            <div class="max-w-2xl mx-auto px-4 h-14 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 flex items-center justify-center">
                        <img width="220" height="150" src="{{ asset('logo.svg') }}" alt="CodeSommet" class="w-full h-full object-contain" />
                    </div>
                    <span class="text-[var(--text-primary)] font-bold text-base font-heading">CodeSommet</span>
                </a>
                <a href="{{ route('home') }}"
                    class="text-sm text-[var(--text-secondary)] hover:text-[var(--text-primary)] transition-colors flex items-center gap-1.5">
                    {{ __('get-quote.x_back_to_site') }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" x2="21" y1="14" y2="3"></line>
                    </svg>
                </a>
            </div>
        </header>

        <main class="flex-1 flex flex-col items-center px-4 py-8 sm:py-12">

            {{-- Header --}}
            <div class="text-center mb-6 sm:mb-8 max-w-lg" id="quoteHeader"
                style="opacity:0;transform:translateY(10px)">
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[var(--text-primary)] mb-3"
                    style="font-family:var(--font-display)">{{ __('get-quote.h1_seo') }}</h1>
                <p class="text-sm sm:text-base text-[var(--text-secondary)]">{{ __('get-quote.text_2') }}</p>
                <div class="flex items-center justify-center gap-4 sm:gap-6 mt-4">
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-gift w-3.5 h-3.5 text-[#00AEEF]"
                            aria-hidden="true">
                            <rect x="3" y="8" width="18" height="4" rx="1"></rect>
                            <path d="M12 8v13"></path>
                            <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"></path>
                            <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5">
                            </path>
                        </svg>
                        <span class="text-xs text-[var(--text-secondary)]">{{ __('get-quote.text_3') }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-clock w-3.5 h-3.5 text-[#00AEEF]"
                            aria-hidden="true">
                            <path d="M12 6v6l4 2"></path>
                            <circle cx="12" cy="12" r="10"></circle>
                        </svg>
                        <span class="text-xs text-[var(--text-secondary)]">{{ __('get-quote.text_371') }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-shield w-3.5 h-3.5 text-[#00AEEF]"
                            aria-hidden="true">
                            <path
                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z">
                            </path>
                        </svg>
                        <span class="text-xs text-[var(--text-secondary)]">{{ __('get-quote.text_4') }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-tag w-3.5 h-3.5 text-[#00AEEF]"
                            aria-hidden="true">
                            <path
                                d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z">
                            </path>
                            <circle cx="7.5" cy="7.5" r=".5" fill="currentColor"></circle>
                        </svg>
                        <span class="text-xs text-[var(--text-secondary)]">{{ __('get-quote.text_5') }}</span>
                    </div>
                </div>
            </div>

            <div class="w-full max-w-2xl">
                <div class="bg-white rounded-xl p-5 sm:p-7 shadow-lg border border-gray-100" id="quoteCard"
                    style="opacity:0;transform:translateY(20px)">

                    {{-- Step Indicator --}}
                    <div class="mb-6">
                        <div class="flex items-center justify-between max-w-xs mx-auto">
                            {{-- Step 1 indicator --}}
                            <div class="flex flex-col items-center relative" id="stepIndicator1">
                                <div class="absolute top-3.5 left-[calc(50%+14px)] h-[2px]" id="stepLine1"
                                    style="width:calc(100% + 32px);background-color:#E5E7EB"></div>
                                <div class="relative z-10 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 bg-[#00AEEF] text-white ring-[3px] ring-[#00AEEF]/20"
                                    id="stepBadge1">1</div>
                                <span class="mt-1.5 text-[10px] font-medium text-[#00AEEF]"
                                    id="stepLabel1">{{ __('get-quote.text_152') }}</span>
                            </div>
                            {{-- Step 2 indicator --}}
                            <div class="flex flex-col items-center relative" id="stepIndicator2">
                                <div class="absolute top-3.5 left-[calc(50%+14px)] h-[2px]" id="stepLine2"
                                    style="width:calc(100% + 32px);background-color:#E5E7EB"></div>
                                <div class="relative z-10 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 bg-gray-100 text-gray-400 border border-gray-200"
                                    id="stepBadge2">2</div>
                                <span class="mt-1.5 text-[10px] font-medium text-gray-400"
                                    id="stepLabel2">{{ __('get-quote.text_6') }}</span>
                            </div>
                            {{-- Step 3 indicator --}}
                            <div class="flex flex-col items-center relative" id="stepIndicator3">
                                <div class="relative z-10 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 bg-gray-100 text-gray-400 border border-gray-200"
                                    id="stepBadge3">3</div>
                                <span class="mt-1.5 text-[10px] font-medium text-gray-400"
                                    id="stepLabel3">{{ __('get-quote.text_372') }}</span>
                            </div>
                        </div>
                    </div>

                    <form id="quoteForm" onsubmit="return false;">
                        {{-- Honeypot: hidden from users, bots fill it. --}}
                        <div style="position:absolute;left:-9999px" aria-hidden="true">
                            <label>{{ __('get-quote.x_honeypot') }}<input type="text" id="website" name="website" tabindex="-1"
                                    autocomplete="off" value="" /></label>
                        </div>
                        <div class="overflow-hidden min-h-[280px]" id="stepsContainer">

                            {{-- STEP 1: About You --}}
                            <div class="space-y-3.5 quote-step" id="step1"
                                style="opacity:1;transform:translateX(0)">
                                <div>
                                    <label for="fullName"
                                        class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.label_144') }}
                                        <span class="text-[#00AEEF]">*</span></label>
                                    <input type="text" id="fullName"
                                        class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150 placeholder:text-gray-350"
                                        style="border-radius:8px" placeholder="{{ __('get-quote.x_name_placeholder') }}" name="fullName"
                                        value="" />
                                    <p class="mt-1 text-xs text-red-500 cs-field-error hidden" role="alert" id="error-fullName"></p>
                                </div>
                                <div>
                                    <label for="email"
                                        class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.label_145') }}
                                        <span class="text-[#00AEEF]">*</span></label>
                                    <input type="email" id="email"
                                        class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150 placeholder:text-gray-350"
                                        style="border-radius:8px" placeholder="{{ __('get-quote.placeholder_19') }}"
                                        name="email" value="" />
                                    <p class="mt-1 text-xs text-red-500 cs-field-error hidden" role="alert" id="error-email"></p>
                                </div>
                                <div class="grid sm:grid-cols-2 gap-3.5">
                                    <div>
                                        <label for="phone"
                                            class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.text_373') }}
                                            <span class="text-[#00AEEF]">*</span></label>
                                        <input type="tel" id="phone"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150 placeholder:text-gray-350"
                                            style="border-radius:8px" placeholder="+33 6 00 00 00 00" name="phone"
                                            value="" />
                                        <p class="mt-1 text-xs text-red-500 cs-field-error hidden" role="alert" id="error-phone"></p>
                                    </div>
                                    <div>
                                        <label for="companyName"
                                            class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.text_7') }}
                                            <span class="text-[#00AEEF]">*</span></label>
                                        <input type="text" id="companyName"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150 placeholder:text-gray-350"
                                            style="border-radius:8px" placeholder="Acme Corp" name="companyName"
                                            value="" />
                                        <p class="mt-1 text-xs text-red-500 cs-field-error hidden" role="alert" id="error-companyName"></p>
                                    </div>
                                </div>
                            </div>

                            {{-- STEP 2: Your Project --}}
                            <div class="space-y-3.5 quote-step" id="step2"
                                style="display:none;opacity:0;transform:translateX(200px)">
                                <div>
                                    <label for="referenceWebsite1"
                                        class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.label_146') }}
                                        <span class="text-[#00AEEF]">*</span></label>
                                    <div class="relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-350">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                            <path d="M2 12h20"></path>
                                        </svg>
                                        <input type="url" id="referenceWebsite1" name="referenceWebsite1"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150 placeholder:text-gray-350 pl-10"
                                            style="border-radius:8px" placeholder="{{ __('get-quote.x_ref1_placeholder') }}"
                                            value="" />
                                    </div>
                                    <p class="mt-1 text-xs text-[var(--text-secondary)]">{{ __('get-quote.text_8') }}
                                    </p>
                                    <p class="mt-1 text-xs text-red-500 cs-field-error hidden" role="alert" id="error-referenceWebsite1"></p>
                                </div>
                                <div>
                                    <label for="referenceWebsite2"
                                        class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.label_147') }}</label>
                                    <div class="relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-350">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                            <path d="M2 12h20"></path>
                                        </svg>
                                        <input type="url" id="referenceWebsite2" name="referenceWebsite2"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150 placeholder:text-gray-350 pl-10"
                                            style="border-radius:8px" placeholder="{{ __('get-quote.x_ref2_placeholder') }}"
                                            value="" />
                                    </div>
                                    <p class="mt-1 text-xs text-red-500 cs-field-error hidden" role="alert" id="error-referenceWebsite2"></p>
                                </div>
                                <div class="grid sm:grid-cols-2 gap-3.5">
                                    <div>
                                        <label for="projectType"
                                            class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.label_148') }}</label>
                                        <select id="projectType" name="projectType"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150"
                                            style="border-radius:8px">
                                            <option value="">{{ __('get-quote.opt_120') }}</option>
                                            <option value="New Website">{{ __('get-quote.opt_121') }}</option>
                                            <option value="Website Redesign">{{ __('get-quote.opt_122') }}</option>
                                            <option value="Web Application">{{ __('get-quote.opt_354') }}</option>
                                            <option value="E-commerce Store">{{ __('get-quote.opt_123') }}</option>
                                            <option value="SaaS Platform">{{ __('get-quote.opt_355') }}</option>
                                            <option value="Landing Page">{{ __('get-quote.opt_124') }}</option>
                                            <option value="Dashboard">{{ __('get-quote.opt_125') }}</option>
                                            <option value="Website Maintenance">{{ __('get-quote.opt_377') }}</option>
                                            <option value="Other">{{ __('get-quote.opt_126') }}</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="industry"
                                            class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.label_149') }}</label>
                                        <select id="industry" name="industry"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150"
                                            style="border-radius:8px">
                                            <option value="">{{ __('get-quote.opt_127') }}</option>
                                            <option value="Education / EdTech">{{ __('get-quote.opt_356') }}</option>
                                            <option value="Healthcare / Medical">{{ __('get-quote.opt_357') }}
                                            </option>
                                            <option value="Study Abroad / Immigration">{{ __('get-quote.opt_358') }}
                                            </option>
                                            <option value="SaaS / B2B Software">{{ __('get-quote.opt_128') }}</option>
                                            <option value="E-commerce / Retail">{{ __('get-quote.opt_129') }}</option>
                                            <option value="FinTech / Finance">{{ __('get-quote.opt_359') }}</option>
                                            <option value="Real Estate">{{ __('get-quote.opt_130') }}</option>
                                            <option value="Travel / Hospitality">{{ __('get-quote.opt_360') }}
                                            </option>
                                            <option value="Other">{{ __('get-quote.opt_131') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="grid sm:grid-cols-2 gap-3.5">
                                    <div>
                                        <label for="currentWebsite"
                                            class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.label_150') }}</label>
                                        <input type="url" id="currentWebsite" name="currentWebsite"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150 placeholder:text-gray-350"
                                            style="border-radius:8px" placeholder="{{ __('get-quote.x_current_site_placeholder') }}"
                                            value="" />
                                        <p class="mt-1 text-xs text-red-500 cs-field-error hidden" role="alert" id="error-currentWebsite"></p>
                                    </div>
                                    <div>
                                        <label for="estimatedPages"
                                            class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.label_151') }}</label>
                                        <select id="estimatedPages" name="estimatedPages"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150"
                                            style="border-radius:8px">
                                            <option value="">{{ __('get-quote.opt_132') }}</option>
                                            <option value="1-5 pages">{{ __('get-quote.opt_361') }}</option>
                                            <option value="6-10 pages">{{ __('get-quote.opt_362') }}</option>
                                            <option value="11-20 pages">{{ __('get-quote.opt_363') }}</option>
                                            <option value="20+ pages">{{ __('get-quote.opt_364') }}</option>
                                            <option value="Not sure">{{ __('get-quote.opt_133') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- STEP 3: Details --}}
                            <div class="space-y-3.5 quote-step" id="step3"
                                style="display:none;opacity:0;transform:translateX(200px)">
                                <div>
                                    <label
                                        class="block text-xs font-medium text-[var(--text-primary)] mb-2">{{ __('get-quote.text_374') }}</label>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2" id="featuresGrid">
                                        @php
                                            $features = [
                                                'Chatbot IA' => __('get-quote.x_feat_ai_chatbot'),
                                                'Blog/CMS' => 'Blog/CMS',
                                                'E-commerce' => 'E-commerce',
                                                'Formulaires de contact' => __('get-quote.x_feat_contact_forms'),
                                                'SEO' => 'SEO',
                                                'Analytique' => __('get-quote.x_feat_analytics'),
                                                'Multilingue' => __('get-quote.x_feat_multilingual'),
                                                'Intégration de paiement' => __('get-quote.x_feat_payment'),
                                                'Authentification' => __('get-quote.x_feat_auth'),
                                                'Tableau de bord admin' => __('get-quote.x_feat_admin'),
                                                'API personnalisée' => __('get-quote.x_feat_api'),
                                                'Système de réservation' => __('get-quote.x_feat_booking'),
                                            ];
                                        @endphp
                                        @foreach ($features as $feature => $featureLabel)
                                            <button type="button" onclick="toggleFeature(this)"
                                                data-feature="{{ $feature }}"
                                                class="feature-btn flex items-center gap-1.5 px-2.5 py-1.5 border text-xs font-medium transition-all duration-150 border-gray-200 bg-white text-gray-600 hover:border-gray-300"
                                                style="border-radius:6px">
                                                <div
                                                    class="w-3.5 h-3.5 rounded flex-shrink-0 flex items-center justify-center transition-colors bg-gray-100">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" class="w-2.5 h-2.5 text-white hidden">
                                                        <path d="M20 6 9 17l-5-5"></path>
                                                    </svg>
                                                </div>
                                                <span class="truncate">{{ $featureLabel }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                                <div>
                                    <label for="description"
                                        class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.text_375') }}</label>
                                    <textarea id="description" name="description" rows="3"
                                        class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150 placeholder:text-gray-350 resize-none"
                                        style="border-radius:8px" placeholder="{{ __('get-quote.placeholder_20') }}"></textarea>
                                </div>
                                <div class="grid sm:grid-cols-2 gap-3.5">
                                    <div>
                                        <label for="budgetRange"
                                            class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.text_376') }}</label>
                                        <select id="budgetRange" name="budgetRange"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150"
                                            style="border-radius:8px">
                                            <option value="">{{ __('get-quote.opt_134') }}</option>
                                            <option value="Starter (Small Project)">{{ __('get-quote.opt_135') }}
                                            </option>
                                            <option value="Growth (Medium Project)">{{ __('get-quote.opt_136') }}
                                            </option>
                                            <option value="Scale (Large Project)">{{ __('get-quote.opt_137') }}
                                            </option>
                                            <option value="Enterprise (Custom)">{{ __('get-quote.text_9') }}</option>
                                            <option value="Not sure yet">{{ __('get-quote.text_10') }}</option>
                                        </select>
                                        <p class="mt-1 text-xs text-[var(--text-secondary)]">
                                            {{ __('get-quote.text_11') }}</p>
                                    </div>
                                    <div>
                                        <label for="startTimeline"
                                            class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.x_when_start') }}</label>
                                        <select id="startTimeline" name="startTimeline"
                                            class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150"
                                            style="border-radius:8px">
                                            <option value="">{{ __('get-quote.opt_138') }}</option>
                                            <option value="ASAP">{{ __('get-quote.text_12') }}</option>
                                            <option value="Within 2 weeks">{{ __('get-quote.opt_365') }}</option>
                                            <option value="Within 1 month">{{ __('get-quote.opt_139') }}</option>
                                            <option value="1-3 months">{{ __('get-quote.opt_140') }}</option>
                                            <option value="Just exploring">{{ __('get-quote.opt_366') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label for="howFoundUs"
                                        class="block text-xs font-medium text-[var(--text-primary)] mb-1.5">{{ __('get-quote.text_13') }}</label>
                                    <select id="howFoundUs" name="howFoundUs"
                                        class="w-full px-3.5 py-2 text-sm border border-gray-200 bg-white focus:outline-none focus:ring-1 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] transition-all duration-150"
                                        style="border-radius:8px">
                                        <option value="">{{ __('get-quote.text_14') }}</option>
                                        <option value="Google Search">{{ __('get-quote.opt_367') }}</option>
                                        <option value="Social Media">{{ __('get-quote.opt_368') }}</option>
                                        <option value="Referral">{{ __('get-quote.opt_141') }}</option>
                                        <option value="LinkedIn">{{ __('get-quote.opt_369') }}</option>
                                        <option value="Instagram">{{ __('get-quote.opt_370') }}</option>
                                        <option value="Facebook">{{ __('get-quote.opt_371') }}</option>
                                        <option value="Clutch / Directory">{{ __('get-quote.opt_142') }}</option>
                                        <option value="Other">{{ __('get-quote.opt_143') }}</option>
                                    </select>
                                </div>

                                {{-- Anti-bot check: lives in step 3 so it is only
                                     shown once, on the step that submits. --}}
                                @include('frontoffice.partials.recaptcha', ['action' => 'quote'])
                            </div>

                        </div>

                        {{-- Navigation buttons --}}
                        <div class="flex items-center justify-between mt-6">
                            <div id="backBtnContainer">
                                {{-- Back button (hidden on step 1) --}}
                            </div>
                            <div id="nextBtnContainer">
                                <button type="button" id="nextBtn" onclick="goSuivant()"
                                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full text-white text-sm font-medium transition-all duration-200"
                                    style="background-color:#00AEEF;box-shadow:0 3px 12px rgba(0, 174, 239, 0.25)">{{ __('get-quote.x_next') }}<svg
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-arrow-right w-3.5 h-3.5" aria-hidden="true">
                                        <path d="M5 12h14"></path>
                                        <path d="m12 5 7 7-7 7"></path>
                                    </svg></button>
                            </div>
                        </div>

                        <p class="text-[11px] text-center text-[var(--text-secondary)] mt-4">
                            {{ __('get-quote.text_15') }} <a href="{{ route('privacy-policy') }}"
                                class="text-[#00AEEF] hover:text-[#0071BC] underline">{{ __('get-quote.text_153') }}</a>
                        </p>
                    </form>

                    {{-- Success message (hidden by default) --}}
                    <div id="successMessage" class="hidden text-center py-4">
                        <div
                            class="w-14 h-14 rounded-full bg-[#22C55E]/10 flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="w-7 h-7 text-[#22C55E]">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-[var(--text-primary)] mb-2">
                            {{ __('get-quote.text_16') }}</h2>
                        <p class="text-sm text-[var(--text-secondary)] mb-5">{{ __('get-quote.text_17') }}</p>
                        <button onclick="resetForm()"
                            class="inline-flex items-center gap-2 px-5 py-2 bg-[#00AEEF] text-white rounded-full text-sm font-medium hover:bg-[#0071BC] transition-colors">{{ __('get-quote.text_18') }}</button>
                    </div>

                </div>
            </div>
            {{-- FAQ devis (balises <details> natives : fonctionne sans JS sur cette page autonome) --}}
            <section class="w-full max-w-3xl mx-auto mt-10 space-y-3" aria-labelledby="quote-faq-title">
                <h2 id="quote-faq-title" class="text-xl font-bold text-[var(--text-primary)] mb-6 text-center" style="font-family:var(--font-heading)">{{ __('get-quote.faq_title') }}</h2>
                @foreach ([1, 2] as $i)
                    <details class="group bg-[#F8F8F8] rounded-xl border border-[#E8E8E8] transition-colors duration-200 hover:border-[#DCDCDC] open:bg-white">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer px-5 sm:px-6 py-4 sm:py-5 text-left list-none [&amp;::-webkit-details-marker]:hidden">
                            <h3 class="text-base sm:text-lg font-semibold text-[#0F0F0F] leading-snug mb-0">{{ __("get-quote.faq_q{$i}") }}</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#0F0F0F]/40 flex-shrink-0 transition-transform duration-200 group-open:rotate-180" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                        </summary>
                        <div class="px-5 sm:px-6 pt-4 pb-5 sm:pb-6 border-t border-[#E8E8E8]">
                            <p class="text-[15px] text-[#0F0F0F]/60 leading-[1.7]">{!! __("get-quote.faq_a{$i}") !!}</p>
                        </div>
                    </details>
                @endforeach
            </section>

        </main>
    </div>

    <script>
        (function() {
            // Animate in header and card
            var header = document.getElementById('quoteHeader');
            var card = document.getElementById('quoteCard');
            if (header) {
                setTimeout(function() {
                    header.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    header.style.opacity = '1';
                    header.style.transform = 'translateY(0)';
                }, 100);
            }
            if (card) {
                setTimeout(function() {
                    card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 200);
            }
            // Animate step 1 in
            var step1 = document.getElementById('step1');
            if (step1) {
                setTimeout(function() {
                    step1.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                    step1.style.opacity = '1';
                    step1.style.transform = 'translateX(0)';
                }, 350);
            }
        })();

        var currentStep = 1;
        var selectedFeatures = [];
        var checkSvg =
            '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5"><path d="M20 6 9 17l-5-5"></path></svg>';

        function isValidURL(str) {
            try {
                var url = new URL(str);
                return url.protocol === 'http:' || url.protocol === 'https:';
            } catch (e) {
                return false;
            }
        }

        // Error styling: .cs-invalid / .cs-field-error (components.css →
        // "Form field errors"). The Tailwind red utilities used before were
        // never compiled into main.css, so errors showed grey and borderless.
        function clearFieldError(inputEl) {
            if (!inputEl) return;
            var errorEl = document.getElementById('error-' + inputEl.id);
            if (errorEl) {
                errorEl.classList.add('hidden');
                errorEl.textContent = '';
            }
            inputEl.classList.remove('cs-invalid');
            inputEl.removeAttribute('aria-invalid');
        }

        function clearErrors() {
            document.querySelectorAll('#quoteForm input, #quoteForm select, #quoteForm textarea').forEach(clearFieldError);
        }

        function showError(fieldId, message) {
            var errorEl = document.getElementById('error-' + fieldId);
            var inputEl = document.getElementById(fieldId);
            if (errorEl) {
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
            }
            if (inputEl) {
                inputEl.classList.add('cs-invalid');
                inputEl.setAttribute('aria-invalid', 'true');
                if (errorEl) inputEl.setAttribute('aria-describedby', errorEl.id);
            }
        }

        // Focus (and reveal) the first flagged field of the visible step.
        function focusFirstError() {
            var step = document.getElementById('step' + currentStep);
            var first = step && step.querySelector('.cs-invalid');
            if (!first) return;
            first.focus({ preventScroll: true });
            first.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // Map a Laravel 422 validation payload back onto the form fields, and
        // bring the visitor back to the earliest step that holds one of them.
        function showFieldErrors(errors) {
            var firstStep = null;
            Object.keys(errors).forEach(function(field) {
                var msg = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
                var id = field.split('.')[0];
                showError(id, msg);
                var el = document.getElementById(id);
                var stepEl = el && el.closest('.quote-step');
                var n = stepEl ? parseInt(stepEl.id.replace('step', ''), 10) : null;
                if (n && (firstStep === null || n < firstStep)) firstStep = n;
            });
            if (firstStep && firstStep !== currentStep) {
                showStep(firstStep, -1);
                setTimeout(focusFirstError, 300);
            } else {
                focusFirstError();
            }
        }

        // Live feedback: once a step has been attempted, re-check it as the
        // visitor corrects it; a flagged field clears as soon as it is edited.
        var attemptedSteps = {};
        (function() {
            var form = document.getElementById('quoteForm');
            if (!form) return;

            function onEdit(e) {
                var el = e.target;
                if (!el || !el.id || !el.classList) return;
                if (el.classList.contains('cs-invalid')) clearFieldError(el);
            }
            form.addEventListener('input', onEdit);
            form.addEventListener('change', onEdit);
            form.addEventListener('focusout', function(e) {
                if (attemptedSteps[currentStep] && e.target && e.target.id) {
                    validateStep(currentStep, true);
                }
            });
        })();

        /**
         * Mirrors App\Rules\BusinessEmail. Returns an error message, or null
         * when the address is acceptable. The server re-validates regardless —
         * this only spares the visitor a round-trip.
         */
        var DISPOSABLE_DOMAINS = [
            'mailinator.com', 'guerrillamail.com', 'guerrillamail.info', 'sharklasers.com',
            '10minutemail.com', '10minutemail.net', 'tempmail.com', 'temp-mail.org',
            'throwawaymail.com', 'yopmail.com', 'yopmail.fr', 'trashmail.com',
            'getnada.com', 'dispostable.com', 'maildrop.cc', 'fakeinbox.com',
            'mailnesia.com', 'mytemp.email', 'spamgourmet.com', 'mohmal.com',
            'emailondeck.com', 'tempinbox.com', 'discard.email', 'mailcatch.com',
            'inboxbear.com', 'moakt.com', 'tempmailo.com', 'burnermail.io',
            'grr.la', 'spam4.me', 'byom.de', 'einrot.com', 'harakirimail.com'
        ];

        function checkEmail(email) {
            if (!/^[^\s@]+@[^\s@.]+(\.[^\s@.]+)+$/.test(email)) {
                return @json(__('get-quote.x_err_email_invalid'));
            }

            var domain = email.split('@').pop().toLowerCase();

            if (DISPOSABLE_DOMAINS.indexOf(domain) !== -1) {
                return @json(__('get-quote.x_err_email_disposable'));
            }

            return null;
        }

        // silent: re-check while the visitor edits (no focus jump).
        function validateStep(step, silent) {
            clearErrors();
            var valid = true;
            if (!silent) attemptedSteps[step] = true;

            if (step === 1) {
                var fullName = document.getElementById('fullName').value.trim();
                var email = document.getElementById('email').value.trim();
                var phone = document.getElementById('phone').value.trim();
                var companyName = document.getElementById('companyName').value.trim();

                if (!fullName) {
                    showError('fullName', @json(__('get-quote.x_err_name_required')));
                    valid = false;
                } else if (fullName.length < 2) {
                    showError('fullName', @json(__('get-quote.x_err_name_min')));
                    valid = false;
                }

                if (!email) {
                    showError('email', @json(__('get-quote.x_err_email_required')));
                    valid = false;
                } else {
                    var emailProblem = checkEmail(email);
                    if (emailProblem) {
                        showError('email', emailProblem);
                        valid = false;
                    }
                }

                if (!phone) {
                    showError('phone', @json(__('get-quote.x_err_phone_required')));
                    valid = false;
                } else if (phone.length < 10) {
                    showError('phone', @json(__('get-quote.x_err_phone_invalid')));
                    valid = false;
                }

                if (!companyName) {
                    showError('companyName', @json(__('get-quote.x_err_company_required')));
                    valid = false;
                } else if (companyName.length < 2) {
                    showError('companyName', @json(__('get-quote.x_err_company_min')));
                    valid = false;
                }
            }

            if (step === 2) {
                var ref1 = document.getElementById('referenceWebsite1').value.trim();
                var ref2 = document.getElementById('referenceWebsite2').value.trim();
                var currentSite = document.getElementById('currentWebsite').value.trim();

                if (!ref1) {
                    showError('referenceWebsite1', @json(__('get-quote.x_err_ref_required')));
                    valid = false;
                } else if (!isValidURL(ref1)) {
                    showError('referenceWebsite1', @json(__('get-quote.x_err_url_example')));
                    valid = false;
                }

                if (ref2 && !isValidURL(ref2)) {
                    showError('referenceWebsite2', @json(__('get-quote.x_err_url_example')));
                    valid = false;
                }
                if (currentSite && !isValidURL(currentSite)) {
                    showError('currentWebsite', @json(__('get-quote.x_err_url')));
                    valid = false;
                }
            }

            if (!valid && !silent) focusFirstError();
            return valid;
        }

        function updateStepIndicators() {
            for (var i = 1; i <= 3; i++) {
                var badge = document.getElementById('stepBadge' + i);
                var label = document.getElementById('stepLabel' + i);
                var line = document.getElementById('stepLine' + i);

                if (i < currentStep) {
                    // Completed step
                    badge.className =
                        'relative z-10 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 bg-[#00AEEF] text-white';
                    badge.innerHTML = checkSvg;
                    label.className = 'mt-1.5 text-[10px] font-medium text-[#00AEEF]';
                    if (line) line.style.backgroundColor = '#00AEEF';
                } else if (i === currentStep) {
                    // Active step
                    badge.className =
                        'relative z-10 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 bg-[#00AEEF] text-white ring-[3px] ring-[#00AEEF]/20';
                    badge.textContent = i;
                    label.className = 'mt-1.5 text-[10px] font-medium text-[#00AEEF]';
                    if (line) line.style.backgroundColor = '#E5E7EB';
                } else {
                    // Future step
                    badge.className =
                        'relative z-10 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 bg-gray-100 text-gray-400 border border-gray-200';
                    badge.textContent = i;
                    label.className = 'mt-1.5 text-[10px] font-medium text-gray-400';
                    if (line) line.style.backgroundColor = '#E5E7EB';
                }
            }
        }

        function updateButtons() {
            var backContainer = document.getElementById('backBtnContainer');
            var nextContainer = document.getElementById('nextBtnContainer');

            // Back button
            if (currentStep > 1) {
                backContainer.innerHTML =
                    '<button type="button" onclick="goBack()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gray-200 text-[var(--text-secondary)] text-sm font-medium hover:bg-gray-50 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg>' + @json(__('get-quote.x_back')) + '</button>';
            } else {
                backContainer.innerHTML = '';
            }

            // Suivant / Envoyer button
            if (currentStep < 3) {
                nextContainer.innerHTML =
                    '<button type="button" id="nextBtn" onclick="goSuivant()" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full text-white text-sm font-medium transition-all duration-200" style="background-color:#00AEEF;box-shadow:0 3px 12px rgba(0, 174, 239, 0.25)">' + @json(__('get-quote.x_next')) + '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-3.5 h-3.5" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></button>';
            } else {
                nextContainer.innerHTML =
                    '<button type="button" id="submitBtn" onclick="submitForm()" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full text-white text-sm font-medium transition-all duration-200" style="background-color:#00AEEF;box-shadow:0 3px 12px rgba(0, 174, 239, 0.25)">{{ __('get-quote.text_154') }}<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path><path d="m21.854 2.147-10.94 10.939"></path></svg></button>';
            }
        }

        function showStep(step, direction) {
            var oldStep = document.getElementById('step' + currentStep);
            var newStep = document.getElementById('step' + step);

            // Slide out current step
            oldStep.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
            oldStep.style.opacity = '0';
            oldStep.style.transform = 'translateX(' + (direction > 0 ? '-200px' : '200px') + ')';

            setTimeout(function() {
                oldStep.style.display = 'none';

                currentStep = step;
                updateStepIndicators();
                updateButtons();

                // Prepare new step off-screen
                newStep.style.display = '';
                newStep.style.opacity = '0';
                newStep.style.transform = 'translateX(' + (direction > 0 ? '200px' : '-200px') + ')';
                newStep.style.transition = 'none';

                // Force reflow
                newStep.offsetHeight;

                // Slide in new step
                newStep.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                newStep.style.opacity = '1';
                newStep.style.transform = 'translateX(0)';
            }, 200);
        }

        function goSuivant() {
            if (!validateStep(currentStep)) return;
            if (currentStep < 3) {
                showStep(currentStep + 1, 1);
            }
        }

        function goBack() {
            if (currentStep > 1) {
                showStep(currentStep - 1, -1);
            }
        }

        function toggleFeature(btn) {
            var feature = btn.getAttribute('data-feature');
            var idx = selectedFeatures.indexOf(feature);
            var box = btn.querySelector('div');
            var svg = btn.querySelector('svg');

            if (idx > -1) {
                // Deselect
                selectedFeatures.splice(idx, 1);
                btn.className =
                    'feature-btn flex items-center gap-1.5 px-2.5 py-1.5 border text-xs font-medium transition-all duration-150 border-gray-200 bg-white text-gray-600 hover:border-gray-300';
                box.className =
                    'w-3.5 h-3.5 rounded flex-shrink-0 flex items-center justify-center transition-colors bg-gray-100';
                svg.classList.add('hidden');
            } else {
                // Select
                selectedFeatures.push(feature);
                btn.className =
                    'feature-btn flex items-center gap-1.5 px-2.5 py-1.5 border text-xs font-medium transition-all duration-150 border-[#00AEEF] bg-[#00AEEF]/5 text-[#00AEEF]';
                box.className =
                    'w-3.5 h-3.5 rounded flex-shrink-0 flex items-center justify-center transition-colors bg-[#00AEEF]';
                svg.classList.remove('hidden');
            }
        }

        function submitForm() {
            if (!validateStep(currentStep)) return;

            // Anti-bot gate. With the visible checkbox (v2) the visitor must
            // tick it before we send anything; v3 has no widget, so this is a
            // no-op there and the hidden token is read below.
            var captcha = (window.csRecaptcha || {})['quote'];
            if (captcha && !captcha.isSolved()) {
                captcha.showError();
                return;
            }

            clearErrors();

            var submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.7';
            submitBtn.style.cursor = 'not-allowed';
            submitBtn.innerHTML =
                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 animate-spin"><path d="M21 12a9 9 0 1 1-6.219-8.56"></path></svg>' + @json(__('get-quote.x_sending'));

            var data = {
                fullName: document.getElementById('fullName').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                companyName: document.getElementById('companyName').value,
                referenceWebsite1: document.getElementById('referenceWebsite1').value,
                referenceWebsite2: document.getElementById('referenceWebsite2').value || undefined,
                projectType: document.getElementById('projectType').value || undefined,
                industry: document.getElementById('industry').value || undefined,
                currentWebsite: document.getElementById('currentWebsite').value || undefined,
                estimatedPages: document.getElementById('estimatedPages').value || undefined,
                keyFeatures: selectedFeatures.length ? selectedFeatures : undefined,
                description: document.getElementById('description').value || undefined,
                budgetRange: document.getElementById('budgetRange').value || undefined,
                startTimeline: document.getElementById('startTimeline').value || undefined,
                howFoundUs: document.getElementById('howFoundUs').value || undefined,
                // Anti-spam: honeypot (must stay empty) + reCAPTCHA v3 token.
                website: (document.getElementById('website') || {}).value || undefined,
                // v2 reads the token from the widget, v3 from the hidden input.
                'g-recaptcha-response': (captcha ? captcha.token() :
                    (document.getElementById('recaptchaToken-quote') || {}).value) || undefined,
                // Analytics interne : relie la demande au parcours du visiteur (admin « Trafic & leads »).
                cs_vid: (window.csAnalytics || {}).visitorId || undefined,
                cs_sid: (window.csAnalytics || {}).sessionId || undefined
            };

            fetch('/api/get-quote', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                })
                .then(function(res) {
                    // Parse defensively: a 500/419/502 may return an HTML page, not JSON.
                    return res.text().then(function(body) {
                        var json = null;
                        try {
                            json = body ? JSON.parse(body) : null;
                        } catch (e) {
                            json = null;
                        }

                        if (!res.ok) {
                            var msg;
                            if (res.status === 419) {
                                msg =
                                    @json(__('get-quote.x_err_session'));
                            } else if (res.status === 429) {
                                msg =
                                    @json(__('get-quote.x_err_throttle'));
                            } else if (res.status === 422 && json && json.errors) {
                                showFieldErrors(json.errors);
                                msg = json.message ||
                                    @json(__('get-quote.x_err_fix_fields'));
                            } else if (json && json.error) {
                                msg = json.error;
                            } else {
                                msg = @json(__('get-quote.x_err_send_status')) + res.status +
                                    @json(__('get-quote.x_err_send_status_end'));
                            }
                            throw new Error(msg);
                        }

                        // A 2xx that is not the expected JSON payload is NOT a success.
                        if (!json || json.success !== true) {
                            throw new Error(
                                @json(__('get-quote.x_err_unexpected'))
                            );
                        }

                        // Show success
                        toastr.success(@json(__('get-quote.x_toast_success')), @json(__('get-quote.x_toast_success_title')));
                        document.getElementById('quoteForm').classList.add('hidden');
                        document.getElementById('successMessage').classList.remove('hidden');
                    });
                })
                .catch(function(err) {
                    // A reCAPTCHA token is single-use: once spent on a failed
                    // attempt it can never be verified again, so the widget has
                    // to be reset or the retry is guaranteed to fail too.
                    if (captcha) captcha.reset();

                    // TypeError from fetch() means the request never reached the server.
                    var msg = (err instanceof TypeError) ?
                        @json(__('get-quote.x_err_network')) :
                        (err.message || @json(__('get-quote.x_err_send')));
                    toastr.error(msg, @json(__('get-quote.x_toast_error')));
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                    submitBtn.innerHTML =
                        @json(__('get-quote.x_submit_retry')) + '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path><path d="m21.854 2.147-10.94 10.939"></path></svg>';
                });
        }

        function resetForm() {
            document.getElementById('quoteForm').reset();
            selectedFeatures = [];
            document.querySelectorAll('.feature-btn').forEach(function(btn) {
                btn.className =
                    'feature-btn flex items-center gap-1.5 px-2.5 py-1.5 border text-xs font-medium transition-all duration-150 border-gray-200 bg-white text-gray-600 hover:border-gray-300';
                var box = btn.querySelector('div');
                box.className =
                    'w-3.5 h-3.5 rounded flex-shrink-0 flex items-center justify-center transition-colors bg-gray-100';
                btn.querySelector('svg').classList.add('hidden');
            });
            currentStep = 1;
            document.getElementById('step2').style.display = 'none';
            document.getElementById('step3').style.display = 'none';
            document.getElementById('step1').style.display = '';
            document.getElementById('step1').style.opacity = '1';
            document.getElementById('step1').style.transform = 'translateX(0)';
            updateStepIndicators();
            updateButtons();
            document.getElementById('successMessage').classList.add('hidden');
            document.getElementById('quoteForm').classList.remove('hidden');
            clearErrors();
        }

        // Clear field errors on input
        document.querySelectorAll('#quoteForm input, #quoteForm select, #quoteForm textarea').forEach(function(el) {
            el.addEventListener('input', function() {
                var errorEl = document.getElementById('error-' + el.name);
                if (errorEl) {
                    errorEl.classList.add('hidden');
                    errorEl.textContent = '';
                }
                el.classList.remove('border-red-400');
            });
        });
    </script>
    @include('frontoffice.partials.floating-actions')

    {{-- Toastr (notifications) — jQuery 3.7.1 + toastr 2.1.4 auto-hébergés (épinglés) --}}
    <script src="{{ asset_v('vendor/jquery/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset_v('vendor/toastr/toastr-2.1.4.min.js') }}"></script>
    <script src="{{ asset_v('js/toastr-init.js') }}"></script>

    {{-- #projectType=… (envoyé par les choix du pop-up d'offre) présélectionne
         le type de projet ; ?projectType=… reste lu pour les anciens liens.
         Seules les valeurs existantes du <select> sont acceptées ; l'événement
         change resynchronise le custom-select. --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var wanted = new URLSearchParams(window.location.hash.slice(1)).get('projectType')
                || new URLSearchParams(window.location.search).get('projectType');
            var select = document.getElementById('projectType');
            if (!wanted || !select) return;
            for (var i = 0; i < select.options.length; i++) {
                if (select.options[i].value && select.options[i].value === wanted) {
                    select.selectedIndex = i;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    break;
                }
            }
        });
    </script>
    <script src="{{ asset_v('js/app.js') }}" defer></script>
    <script src="{{ asset_v('js/custom-select.js') }}" defer></script>

    {{-- This page is standalone (no layout), so it must render the stack
         itself — the reCAPTCHA partial pushes its loader here. --}}
    @stack('scripts')
</body>

</html>
