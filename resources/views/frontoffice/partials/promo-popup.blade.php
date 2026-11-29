{{-- Pop-up d'offre : -30% sur le premier projet.
     S'ouvre après un court délai. Fermé, il ne réapparaît qu'après
     5 nouvelles pages visitées (compteur en sessionStorage) — jamais deux
     fois d'affilée. La date limite est calculée en PHP (fin du mois courant)
     et n'est donc jamais réinitialisée artificiellement.

     Mise en page : carte à deux panneaux —
       1. panneau sombre « marque » : badge, -30 %, avantages, compte à
          rebours en tuiles, conditions ;
       2. panneau blanc « choix » : chaque type de projet ouvre le devis avec
          le type présélectionné (#projectType=…, lu par get-quote.blade.php),
          puis CTA + refus.
     Empilé sous 900px ; bottom sheet (poignée, CTA collant) sous 560px.
     Styles : public/css/components.css → « 1b. Offer pop-up ».
     Comportement : public/js/app.js → initPopup() / initCountdown(). --}}
@php
    $promoNow = \Carbon\Carbon::now();
    $promoEnd = $promoNow->copy()->endOfMonth();
    $promoEndIso = $promoEnd->toIso8601String();
    $promoEndLabel = $promoEnd->locale(app()->getLocale())->isoFormat(__('shared.x_promo_date_format'));

    // Types de projet = valeurs du <select name="projectType"> du devis.
    // Icônes : tracés Lucide (stroke 2, viewBox 24).
    $promoProjects = [
        'New Website' => [__('shared.x_pp_new_website'), '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>'],
        'E-commerce Store' => [__('shared.x_pp_ecommerce'), '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>'],
        'Web Application' => [__('shared.x_pp_webapp'), '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 9h20M6 6.5h.01M9 6.5h.01"/><path d="m9 13-2 2 2 2M15 13l2 2-2 2"/>'],
        'SaaS Platform' => [__('shared.x_pp_saas'), '<path d="m12 2 10 5-10 5L2 7l10-5Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/>'],
        'Website Redesign' => [__('shared.x_pp_redesign'), '<path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16"/><path d="M8 16H3v5"/>'],
        'Landing Page' => [__('shared.x_pp_landing'), '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>'],
    ];

    $promoCheck = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
@endphp

<div class="promo-modal" id="promoModal" data-promo-deadline="{{ $promoEndIso }}" role="dialog" aria-modal="true"
    aria-labelledby="promo-modal-title" aria-describedby="promo-modal-desc" hidden>

    <div class="promo-modal__overlay" data-promo-close></div>

    <div class="promo-modal__frame">
        {{-- Hors de la zone défilante : reste visible quand le contenu défile. --}}
        <button type="button" class="promo-modal__close" data-promo-close aria-label="{{ __('shared.x_promo_close') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
            </svg>
        </button>

        <div class="promo-modal__dialog" role="document" tabindex="-1">

            {{-- 1. L'offre (panneau sombre) --}}
            <div class="promo-modal__col promo-modal__col--offer">
                <span class="promo-modal__grab" aria-hidden="true"></span>

                <div class="promo-modal__head">
                    <img src="{{ asset('logo-white.svg') }}" alt="{{ __('shared.x_pp_logo_alt') }}" width="44" height="30"
                        class="promo-modal__logo" />
                    <span class="promo-modal__badge"><span class="promo-modal__dot" aria-hidden="true"></span>{{ __('shared.x_promo_launch_offer') }}</span>
                </div>

                <div class="promo-modal__hero">
                    <p class="promo-modal__figure" aria-label="{{ __('shared.x_pp_minus30_aria') }}">
                        <span class="promo-modal__minus" aria-hidden="true">-</span><span aria-hidden="true">30</span><span
                            class="promo-modal__pct" aria-hidden="true">%</span>
                    </p>

                    {{-- role/aria-level plutôt qu'un <h2> : le titre nomme toujours la
                         boîte de dialogue pour les lecteurs d'écran, sans injecter un
                         titre marketing dans le plan de titres de chaque page. --}}
                    <p id="promo-modal-title" role="heading" aria-level="2" class="promo-modal__title">
                        {{ __('shared.x_pp_title') }}
                    </p>
                </div>

                <ul class="promo-modal__meta">
                    <li class="promo-modal__meta-item--deal">{!! $promoCheck !!}<span id="promo-modal-desc">{!! __('shared.x_pp_desc') !!}</span></li>
                    <li>{!! $promoCheck !!}<span>{!! __('shared.x_pp_free_quote') !!}</span></li>
                    <li>{!! $promoCheck !!}<span>{{ __('shared.x_pp_no_commitment') }}</span></li>
                    <li class="promo-modal__meta-item--date">{!! $promoCheck !!}<span>{{ __('shared.x_pp_valid_until', ['date' => $promoEndLabel]) }}</span></li>
                </ul>

                <div class="promo-modal__timer">
                    <p class="promo-modal__timer-label">{{ __('shared.x_pp_ends_in') }}</p>
                    <div class="promo-modal__countdown" data-promo-countdown role="timer"
                        aria-label="{{ __('shared.x_pp_countdown_aria', ['date' => $promoEndLabel]) }}">
                        <span class="promo-modal__cd"><span class="promo-modal__cd-num" data-promo-days>--</span><span
                                class="promo-modal__cd-lbl">{{ __('shared.x_promo_days_cap') }}</span></span>
                        <span class="promo-modal__cd"><span class="promo-modal__cd-num" data-promo-hours>--</span><span
                                class="promo-modal__cd-lbl">{{ __('shared.x_promo_hours_cap') }}</span></span>
                        <span class="promo-modal__cd"><span class="promo-modal__cd-num" data-promo-mins>--</span><span
                                class="promo-modal__cd-lbl">Min</span></span>
                        <span class="promo-modal__cd"><span class="promo-modal__cd-num" data-promo-secs>--</span><span
                                class="promo-modal__cd-lbl">Sec</span></span>
                    </div>
                </div>

                <p class="promo-modal__terms">
                    {{ __('shared.x_pp_terms') }}
                </p>
            </div>

            {{-- 2. Type de projet + action (panneau blanc) --}}
            <div class="promo-modal__col promo-modal__col--actions">
                <p class="promo-modal__col-title">{!! __('shared.x_pp_which_project') !!}</p>
                <p class="promo-modal__col-sub">{!! __('shared.x_pp_which_project_sub') !!}</p>

                <div class="promo-modal__slots">
                    @foreach ($promoProjects as $value => [$label, $icon])
                        {{-- Fragment (#projectType=…), pas de query string : les robots
                             ignorent le fragment, donc un seul /get-quote indexable au lieu
                             de 6 URL canonicalisées (non-indexables dans les crawls). --}}
                        <a class="promo-modal__slot"
                            href="{{ route('get-quote') }}#projectType={{ rawurlencode($value) }}">
                            <span class="promo-modal__slot-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                            </span>
                            <span class="promo-modal__slot-label">{{ $label }}</span>
                        </a>
                    @endforeach
                </div>

                <div class="promo-modal__actions">
                    <a href="{{ route('get-quote') }}" class="promo-modal__cta">
                        <span>{!! __('shared.x_pp_cta') !!}</span>
                        <span class="promo-modal__cta-arrow" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                    <button type="button" class="promo-modal__dismiss" data-promo-close>
                        {{ __('shared.x_pp_dismiss') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
