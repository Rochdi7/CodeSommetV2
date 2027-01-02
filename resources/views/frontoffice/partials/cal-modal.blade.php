{{-- Cal.com Element-Click Embed (new-client-meeting) — chargé à la première
     interaction (scroll/pointeur/clavier) ou au survol d'un bouton de
     réservation, au lieu de chaque pageview : l'embed (~24 KB + sous-ressources)
     sort de la trace Lighthouse et du chemin critique.

     Ce script est le seul à ouvrir la fenêtre : un clic sur [data-cal-link]
     annule toujours la navigation du lien (href="#", nouvel onglet) puis ouvre
     une seule fenêtre, tout de suite si l'embed est prêt, sinon dès qu'il l'est.
     L'écouteur de clic de Cal est neutralisé (voir guard), sinon il en ouvrirait
     une deuxième. Si l'embed ne charge pas, le clic mène à la page de réservation.

     Langue : Cal choisit la langue du calendrier d'après celle du navigateur
     (Accept-Language). Aucun paramètre d'URL ni option de l'embed ne la change ;
     seul le réglage « Interface language » du type d'événement, dans Cal, peut
     la fixer. $calLinks permet donc un type d'événement par langue du site. --}}
@php
    $calLinks = [
        'fr' => 'code-sommet/new-client-meeting',
        'en' => 'code-sommet/new-client-meeting',
    ];
    $calLink = $calLinks[app()->getLocale()] ?? $calLinks['fr'];
@endphp
<script type="text/javascript">
    (function() {
        var ORIGIN = "https://app.cal.eu";
        var SRC = ORIGIN + "/embed/embed.js";
        var NS = "new-client-meeting";
        var LINK = @json($calLink);
        var started = false;
        var ready = false;
        var failed = false;
        var pending = null; // bouton cliqué avant que l'embed soit prêt
        var calApi = null;

        function loadCal() {
            if (started) return;
            started = true;

            (function(C, A, L) {
                let p = function(a, ar) {
                    a.q.push(ar);
                };
                let d = C.document;
                C.Cal = C.Cal || function() {
                    let cal = C.Cal;
                    let ar = arguments;
                    if (!cal.loaded) {
                        cal.ns = {};
                        cal.q = cal.q || [];
                        d.head.appendChild(d.createElement("script")).src = A;
                        cal.loaded = true;
                    }
                    if (ar[0] === L) {
                        const api = function() {
                            p(api, arguments);
                        };
                        const namespace = ar[1];
                        api.q = api.q || [];
                        if (typeof namespace === "string") {
                            cal.ns[namespace] = cal.ns[namespace] || api;
                            p(cal.ns[namespace], ar);
                            p(cal, ["initNamespace", namespace]);
                        } else p(cal, ar);
                        return;
                    }
                    p(cal, ar);
                };
            })(window, SRC, "init");
            Cal("init", NS, {
                origin: ORIGIN
            });
            calApi = Cal.ns[NS];
            calApi("ui", {
                "hideEventTypeDetails": false,
                "layout": "month_view"
            });

            // L'écouteur de clic de Cal passe par Cal.ns[NS]('modal') : on ignore
            // cet appel-là, openModal() utilise calApi directement.
            var guard = function() {
                if (arguments[0] !== "modal") calApi.apply(null, arguments);
            };
            guard.q = calApi.q;
            Cal.ns[NS] = guard;

            var s = document.head.querySelector('script[src="' + SRC + '"]');
            s.addEventListener('load', function() {
                ready = true;
                if (pending) openModal(pending);
                pending = null;
            });
            s.addEventListener('error', function() {
                failed = true;
                if (pending) goToBookingPage();
            });
        }

        // Embed bloqué ou indisponible : page de réservation, même onglet.
        function goToBookingPage() {
            window.location.assign(ORIGIN + "/" + LINK);
        }

        function openModal(btn) {
            // Double clic : une fenêtre est déjà ouverte. Une fenêtre fermée reste
            // dans la page, masquée : on la retire avant d'en ouvrir une autre.
            var boxes = document.querySelectorAll('cal-modal-box');
            for (var i = 0; i < boxes.length; i++) {
                if (window.getComputedStyle(boxes[i]).visibility !== 'hidden') return;
                boxes[i].remove();
            }
            var config = {};
            try {
                config = JSON.parse(btn.getAttribute('data-cal-config')) || {};
            } catch (e) { /* configuration absente ou invalide */ }
            calApi("modal", {
                calLink: LINK,
                config: config
            });
        }

        function warm() {
            loadCal();
            ['pointerdown', 'touchstart', 'keydown', 'scroll'].forEach(function(ev) {
                window.removeEventListener(ev, warm);
            });
        }
        ['pointerdown', 'touchstart', 'keydown', 'scroll'].forEach(function(ev) {
            window.addEventListener(ev, warm, { passive: true });
        });

        // Pré-chauffe au survol / focus d'un bouton de réservation.
        document.addEventListener('pointerover', function(e) {
            if (e.target && e.target.closest && e.target.closest('[data-cal-link]')) loadCal();
        }, { passive: true });

        function calButton(e) {
            return e.target && e.target.closest ? e.target.closest('[data-cal-link]') : null;
        }

        document.addEventListener('click', function(e) {
            var btn = calButton(e);
            if (!btn) return;
            e.preventDefault();
            if (ready) return openModal(btn);
            if (failed) return goToBookingPage();
            pending = btn;
            loadCal();
        }, true);

        // Clic molette : sans cela, href="#" ouvre une copie de la page.
        document.addEventListener('auxclick', function(e) {
            if (e.button === 1 && calButton(e)) e.preventDefault();
        }, true);
    })();
</script>
