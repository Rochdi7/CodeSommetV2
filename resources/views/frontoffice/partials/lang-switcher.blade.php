{{--
    Sélecteur de langue FR / EN (bouton globe + menu à drapeaux seuls, public/images/flags/).
    Chaque lien pointe vers la MÊME page dans l'autre langue (slug traduit),
    ou vers l'accueil de cette langue si la page n'y existe pas (blog FR).
    $variant : 'desktop' (bouton détaché à droite de la barre) | 'mobile' (dans la barre).
--}}
@php
    $lsVariant = $variant ?? 'desktop';
    $lsId = $lsVariant === 'mobile' ? 'mobile-lang' : 'lang';
    $lsCurrent = app()->getLocale();
    $lsLocales = [
        'fr' => ['name' => config('localization.locales.fr.name'), 'flag' => 'images/flags/fr.svg'],
        'en' => ['name' => config('localization.locales.en.name'), 'flag' => 'images/flags/us.svg'],
    ];
@endphp
<div class="relative" id="{{ $lsId }}-switcher" data-lang-switcher>
    <button type="button" data-lang-toggle aria-haspopup="true" aria-expanded="false" aria-controls="{{ $lsId }}-dropdown"
        aria-label="{{ __('header.change_language') }}"
        @if ($lsVariant === 'mobile')
            class="h-11 w-11 rounded-full flex items-center justify-center text-[var(--text-secondary)] transition hover:bg-[var(--bg-secondary)]"
        @else
            class="w-11 h-11 rounded-full flex items-center justify-center bg-white/90 backdrop-blur-xl border border-[var(--border-light)] shadow-[0_4px_12px_rgba(0,0,0,0.05),0_2px_6px_rgba(0,0,0,0.03)] hover:shadow-[0_6px_16px_rgba(0,0,0,0.08)] transition-all duration-200 hover:-translate-y-0.5"
        @endif
        >
        <svg class="w-5 h-5 {{ $lsVariant === 'mobile' ? '' : 'text-[var(--text-secondary)]' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10A15.3 15.3 0 0 1 12 2z" />
        </svg>
    </button>

    <div id="{{ $lsId }}-dropdown" data-lang-dropdown
        class="hidden absolute right-0 top-full mt-2 rounded-2xl bg-white/95 backdrop-blur-xl border border-[var(--border-light)] shadow-[0_8px_30px_rgba(0,0,0,0.1)] py-2 z-50 transition-all duration-200 origin-top-right" style="width:72px">
        @foreach ($lsLocales as $lsCode => $lsLocale)
            <a href="{{ \App\Support\Localizer::switchUrl($lsCode) }}" hreflang="{{ $lsCode }}" lang="{{ $lsCode }}"
                @if ($lsCode === $lsCurrent) aria-current="true" @endif
                class="flex items-center justify-center px-3 py-2.5 hover:bg-gray-50 transition-colors {{ $lsCode === $lsCurrent ? 'bg-gray-50' : '' }}">
                <img src="{{ asset_v($lsLocale['flag']) }}" alt="{{ $lsLocale['name'] }}" width="32" height="22" loading="lazy" decoding="async"
                    style="width:32px;height:22px;max-width:none;object-fit:cover;border-radius:3px;box-shadow:{{ $lsCode === $lsCurrent ? '0 0 0 2px #fff,0 0 0 4px var(--color-primary-orange)' : '0 0 0 1px rgba(0,0,0,.12)' }}" />
            </a>
        @endforeach
    </div>
</div>

@once
    <style>
        .lang-dropdown-open {
            animation: langDropIn 0.2s ease-out forwards;
        }

        @keyframes langDropIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-4px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
    </style>
    <script>
        (function () {
            function close(sw) {
                var dd = sw.querySelector('[data-lang-dropdown]');
                var bt = sw.querySelector('[data-lang-toggle]');
                if (dd) { dd.classList.add('hidden'); dd.classList.remove('lang-dropdown-open'); }
                if (bt) { bt.setAttribute('aria-expanded', 'false'); }
            }
            document.addEventListener('click', function (e) {
                var toggle = e.target.closest ? e.target.closest('[data-lang-toggle]') : null;
                document.querySelectorAll('[data-lang-switcher]').forEach(function (sw) {
                    if (toggle && sw.contains(toggle)) {
                        var dd = sw.querySelector('[data-lang-dropdown]');
                        var open = dd.classList.contains('hidden');
                        dd.classList.toggle('hidden', !open);
                        dd.classList.toggle('lang-dropdown-open', open);
                        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                    } else if (!sw.contains(e.target)) {
                        close(sw);
                    }
                });
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { document.querySelectorAll('[data-lang-switcher]').forEach(close); }
            });
        })();
    </script>
@endonce
