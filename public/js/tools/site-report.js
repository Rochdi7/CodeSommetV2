/**
 * Analyseur de site — rapport « grand public » progressif.
 *
 * 1. Pendant l'analyse de la page : les 10 points s'affichent « Vérification… ».
 * 2. Résultat de l'analyse : 9 points se remplissent (clé `groups` renvoyée par
 *    App\Services\Tools\SiteReportGroups) ; « Chargement rapide » reste en
 *    vérification pendant la mesure Google (PageSpeed / CrUX, mobile).
 * 3. Mesure Google reçue (ou indisponible → on garde la mesure statique du
 *    serveur, en le disant) : score santé, CTA de conversion.
 *
 * Aucune progression simulée : un point n'est « vérifié » que lorsque la
 * donnée réelle est arrivée. Styles : .srp-* dans public/css/tool-results.css.
 */
(function () {
    'use strict';
    var csT = window.csT || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var CAL_ATTRS = 'data-cal-link="code-sommet/new-client-meeting" data-cal-namespace="new-client-meeting" ' +
        'data-cal-config=\'{"layout":"month_view","useSlotsViewOnSmallScreen":"true"}\'';
    var WA_PHONE = '212632582096';
    var PSI_TIMEOUT_MS = 60000;

    var GROUPS = [
        { key: 'speed', title: csT('Chargement rapide'), icon: 'gauge' },
        { key: 'mobile', title: csT('Adapté aux mobiles'), icon: 'phone' },
        { key: 'secure', title: csT('Connexion sécurisée'), icon: 'lock' },
        { key: 'google', title: csT('Bien présenté sur Google'), icon: 'search' },
        { key: 'indexable', title: csT('Google peut lire votre site'), icon: 'globe' },
        { key: 'address', title: csT('Une seule adresse web'), icon: 'link' },
        { key: 'business', title: csT('Infos entreprise pour Google'), icon: 'building' },
        { key: 'pages', title: csT('Les pages clés'), icon: 'grid' },
        { key: 'reach', title: csT('Facile à vous joindre'), icon: 'mail' },
        { key: 'hosting', title: csT('Hébergement moderne'), icon: 'zap' }
    ];

    var MANUAL_CHECKS = [
        csT('Chaque formulaire envoyé pour de vrai, jusqu\'à la boîte de réception'),
        csT('Le parcours d\'achat ou de réservation testé de bout en bout'),
        csT('Navigation complète au clavier et contrastes lisibles'),
        csT('Textes relus : fautes, promesses floues, appels à l\'action'),
        csT('Vitesse mesurée sur un vrai téléphone en 4G'),
        csT('Affichage vérifié sur iPhone, Android, tablette et ordinateur'),
        csT('E-mails automatiques (confirmation, mot de passe) bien délivrés'),
        csT('Bandeau cookies et consentement conformes'),
        csT('Google Analytics et Search Console correctement reliés'),
        csT('Page 404 utile et redirections des anciennes adresses'),
        csT('Aperçus de partage WhatsApp, Facebook et LinkedIn'),
        csT('Sauvegardes automatiques et mises à jour de sécurité en place')
    ];

    var ICONS = {
        gauge: '<path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/>',
        phone: '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>',
        lock: '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        search: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        globe: '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
        link: '<path d="M9 17H7A5 5 0 0 1 7 7h2"/><path d="M15 7h2a5 5 0 1 1 0 10h-2"/><line x1="8" x2="16" y1="12" y2="12"/>',
        building: '<rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
        grid: '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
        mail: '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        zap: '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>',
        check: '<path d="M20 6 9 17l-5-5"/>',
        wrench: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        spin: '<path d="M21 12a9 9 0 1 1-6.219-8.56"/>',
        user: '<path d="M2 21a8 8 0 0 1 13.292-6"/><circle cx="10" cy="8" r="5"/><path d="m16 19 2 2 4-4"/>',
        chevron: '<path d="m6 9 6 6 6-6"/>',
        call: '<path d="M13 2a9 9 0 0 1 9 9"/><path d="M13 6a5 5 0 0 1 5 5"/><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/>',
        arrow: '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        whatsapp: '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>'
    };

    var current = null; // rapport actif (un nouveau scan invalide l'ancien)

    function svg(name, cls) {
        return '<svg class="' + (cls || 'srp-i') + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" ' +
            'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
            (ICONS[name] || '') + '</svg>';
    }

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function hostOf(url) {
        try { return new URL(url).hostname.replace(/^www\./, ''); } catch (e) { return String(url || ''); }
    }

    function seconds(ms) {
        return (Math.round(ms / 100) / 10).toString().replace('.', window.CS_LOCALE === 'en' ? '.' : ',') + ' s';
    }

    function csrf() {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }

    /* ── Cartes ─────────────────────────────────────────────────────────── */

    function pendingCard(g) {
        return '<article class="srp-card srp-card--pending" data-srp-card="' + g.key + '" aria-busy="true">' +
            '<div class="srp-card-top"><span class="srp-card-ico">' + svg('spin', 'srp-i srp-spin') + '</span>' +
            '<span class="srp-badge srp-badge--pending">' + csT('Vérification…') + '</span></div>' +
            '<h3 class="srp-card-title">' + esc(g.title) + '</h3>' +
            '<span class="srp-skel"></span><span class="srp-skel srp-skel--short"></span></article>';
    }

    function filledCard(def, g, index) {
        var good = g.status === 'good';
        return '<article class="srp-card srp-card--' + (good ? 'good' : 'work') + ' srp-in" style="animation-delay:' + (index * 45) + 'ms" data-srp-card="' + def.key + '">' +
            '<div class="srp-card-top"><span class="srp-card-ico">' + svg(def.icon) + '</span>' +
            '<span class="srp-badge srp-badge--' + (good ? 'good' : 'work') + '">' +
            svg(good ? 'check' : 'wrench', 'srp-i-xs') + (good ? csT('Bon point') : csT('À corriger')) + '</span></div>' +
            '<h3 class="srp-card-title">' + esc(def.title) + '</h3>' +
            '<p class="srp-card-label">' + esc(g.label) + '</p>' +
            '<p class="srp-card-text">' + esc(g.text) + '</p></article>';
    }

    function setCard(r, key, g, index) {
        var def = GROUPS.filter(function (d) { return d.key === key; })[0];
        var el = r.root.querySelector('[data-srp-card="' + key + '"]');
        if (!def || !el) return;
        r.groups[key] = g;
        el.outerHTML = filledCard(def, g, index || 0);
    }

    /* ── Progression ────────────────────────────────────────────────────── */

    function pendingKeys(r) {
        return GROUPS.filter(function (d) { return !r.groups[d.key]; });
    }

    function renderProgress(r) {
        var box = r.root.querySelector('[data-srp-progress]');
        if (!box) return;
        var left = pendingKeys(r);
        if (!left.length) { box.remove(); return; }

        var done = GROUPS.length - left.length;
        var title = done === 0
            ? csT('Vérification de {n} points en cours', { n: GROUPS.length })
            : (left.length > 1 ? csT('Encore {n} vérifications en cours', { n: left.length }) : csT('Encore {n} vérification en cours', { n: left.length }));
        var msg = done === 0
            ? csT('Nous analysons votre page, chacun de ses fichiers et de ses liens (environ 15 secondes). Les résultats s\'affichent ici au fur et à mesure.')
            : csT('Vos premiers résultats et l\'audit complet sont ci-dessous. Google mesure maintenant la vitesse réelle de votre site sur mobile.');

        box.innerHTML = '<p class="srp-progress-t">' + esc(title) + '</p>' +
            '<p class="srp-progress-m">' + esc(msg) + '</p>' +
            '<div class="srp-pills">' + left.map(function (d) {
                return '<span class="srp-pill"><span class="srp-pill-dot"></span>' + esc(d.title) + '</span>';
            }).join('') + '</div>' +
            '<div class="srp-bar' + (done === 0 ? ' srp-bar--indeterminate' : '') + '" role="progressbar" aria-label="' + esc(csT('Progression de l\'analyse')) + '" ' +
            'aria-valuemin="0" aria-valuemax="' + GROUPS.length + '" aria-valuenow="' + done + '">' +
            '<span style="width:' + (done === 0 ? 30 : Math.round(done / GROUPS.length * 100)) + '%"></span></div>';
    }

    /* ── Rendu initial ─────────────────────────────────────────────────── */

    function start(url) {
        cancel();
        var anchor = findAnchor();
        if (!anchor) return null;

        var host = hostOf(url);
        var html = '<div id="site-report" class="srp" role="region" aria-label="' + esc(csT('Rapport de votre site')) + '" tabindex="-1">' +
            '<div class="srp-hero">' +
            '<span class="srp-hero-ico">' + svg('globe') + '</span>' +
            '<p class="srp-eyebrow">' + csT('Rapport de votre site') + '</p>' +
            '<h2 class="srp-domain">' + esc(host) + '</h2>' +
            '<p class="srp-sub" data-srp-sub>' + csT('Nous vérifions encore votre site. Voici ce que nous avons déjà.') + '</p></div>' +
            '<div class="srp-progress" data-srp-progress aria-live="polite"></div>' +
            '<div data-srp-summary></div>' +
            '<div class="srp-grid">' + GROUPS.map(pendingCard).join('') + '</div>' +
            '<div data-srp-audit></div>' +
            '<div data-srp-cta></div>' +
            manualBlock() +
            '<div data-srp-tech></div>' +
            '</div>';

        anchor.insertAdjacentHTML('afterend', html);
        var root = document.getElementById('site-report');
        current = { root: root, url: url, host: host, groups: {}, data: null, id: Date.now() };
        renderProgress(current);
        root.scrollIntoView({ behavior: 'smooth', block: 'start' });
        return current;
    }

    function findAnchor() {
        var btn = document.getElementById('tool-action-btn');
        if (!btn) return null;
        return btn.closest('.rounded-2xl') || btn.parentElement;
    }

    function cancel() {
        var old = document.getElementById('site-report');
        if (old) old.remove();
        var oldTech = document.getElementById('tool-results');
        if (oldTech) oldTech.remove();
        removeSticky();
        current = null;
    }

    /* Échec de l'analyse : on retire le rapport, l'erreur s'affiche sous le formulaire. */
    function fail() { cancel(); }

    /* ── Résultat de l'analyse de page ─────────────────────────────────── */

    function complete(data, renderTech) {
        var r = current;
        if (!r) return;
        r.data = data;
        var groups = {};
        (data.groups || []).forEach(function (g) { if (g && g.key) groups[g.key] = g; });

        // Repli : réponse sans `groups` (ancien serveur) → rapport technique seul.
        if (!data.groups || !data.groups.length) {
            r.root.querySelector('.srp-grid').remove();
            r.root.querySelector('[data-srp-progress]').remove();
            r.root.querySelector('[data-srp-sub]').textContent = csT('Voici le résultat de l\'analyse de votre page.');
            renderTechInto(r, renderTech, true);
            return;
        }

        var i = 0;
        GROUPS.forEach(function (d) {
            if (d.key === 'speed' || !groups[d.key]) return;
            setCard(r, d.key, groups[d.key], i++);
        });
        renderProgress(r);

        // Audit complet (≈ 100 contrôles par rubrique) : remplace le rapport
        // technique brut, qui reste disponible pour une réponse sans `audit`.
        var auditMount = r.root.querySelector('[data-srp-audit]');
        if (data.audit && auditMount && window.CodeSommetSiteAudit) {
            window.CodeSommetSiteAudit.render(auditMount, data, r.host);
        } else {
            renderTechInto(r, renderTech, false);
        }

        measureSpeed(r, data.analyzedUrl || r.url, groups.speed || null);
    }

    function renderTechInto(r, renderTech, open) {
        var mount = r.root.querySelector('[data-srp-tech]');
        if (!mount || typeof renderTech !== 'function') return;
        var count = (r.data && r.data.checks) ? r.data.checks.length : 0;
        mount.innerHTML = '<details class="srp-tech"' + (open ? ' open' : '') + '><summary>' +
            '<span>' + csT('Voir le rapport technique détaillé') + (count ? ' ' + csT('({n} contrôles)', { n: count }) : '') + '</span>' +
            svg('chevron', 'srp-i srp-chev') + '</summary><div class="srp-tech-body"></div></details>';
        renderTech(mount.querySelector('.srp-tech-body'));
    }

    /* ── Vitesse réelle : Google PageSpeed Insights (mobile) ──────────── */

    function measureSpeed(r, url, fallback) {
        var ctrl = window.AbortController ? new AbortController() : null;
        var timer = setTimeout(function () { if (ctrl) ctrl.abort(); }, PSI_TIMEOUT_MS);

        fetch('/api/tools/core-web-vitals-checker', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
            body: JSON.stringify({ url: url, strategy: 'mobile' }),
            signal: ctrl ? ctrl.signal : undefined
        })
            .then(function (res) {
                return res.json().catch(function () { return {}; }).then(function (j) { return { ok: res.ok, json: j }; });
            })
            .then(function (resp) { return resp.ok ? speedFromPsi(resp.json) : null; })
            .catch(function () { return null; })
            .then(function (g) {
                clearTimeout(timer);
                if (current !== r) return; // nouveau scan entre-temps
                if (!g) g = estimatedSpeed(r.data) || staticSpeed(fallback);
                setCard(r, 'speed', g, 0);
                renderProgress(r);
                finish(r);
            });
    }

    function speedFromPsi(j) {
        var f = j && j.fieldData && j.fieldData.LCP;
        var l = j && j.labData && j.labData.LCP;
        var value = null, field = false, verdict = null;
        if (f && typeof f.value === 'number') { value = f.value; field = true; verdict = f.verdict; }
        else if (l && typeof l.value === 'number') { value = l.value; }
        if (value === null) return null;

        var good = verdict ? verdict === 'good' : value <= 2500;
        var label = field ? csT('Visiteurs réels : {s}', { s: seconds(value) }) : csT('Test Google : {s}', { s: seconds(value) });
        var where = field ? csT('chez vos vrais visiteurs') : csT('lors du test mobile de Google');
        var text = good
            ? csT('Google mesure l\'arrivée du contenu principal en {s} {where} : c\'est rapide.', { s: seconds(value), where: where })
            : csT('Google mesure l\'arrivée du contenu principal en {s} {where} (objectif : 2,5 s). Les pages lentes perdent des clients.', { s: seconds(value), where: where });
        return { key: 'speed', title: csT('Chargement rapide'), status: good ? 'good' : 'work', label: label, text: text, source: field ? 'field' : 'lab' };
    }

    /* Repli sans Google : estimation de l'audit (simulation 4G à partir
     * des mesures réelles du serveur et des poids des fichiers). */
    function estimatedSpeed(data) {
        var s = data && data.audit && data.audit.speed;
        if (!s || typeof s.lcpMs !== 'number') return null;
        var good = s.lcpMs <= 2500;
        return {
            key: 'speed', title: csT('Chargement rapide'), status: good ? 'good' : 'work',
            label: csT('Estimation : {s}', { s: seconds(s.lcpMs) }),
            text: (good
                ? csT('Le contenu principal s\'afficherait en {s} sur un mobile en 4G : c\'est rapide.', { s: seconds(s.lcpMs) })
                : csT('Le contenu principal s\'afficherait en {s} sur un mobile en 4G (objectif : 2,5 s). Les pages lentes perdent des clients.', { s: seconds(s.lcpMs) })) +
                ' ' + csT('(Estimation à partir de la réponse réelle du serveur et du poids de vos fichiers.)'),
            source: 'estimate'
        };
    }

    function staticSpeed(fallback) {
        if (!fallback) {
            return { key: 'speed', status: 'work', label: csT('Non mesuré'), text: csT('La mesure Google n\'a pas répondu à temps. Relancez l\'analyse dans quelques minutes.'), source: 'none' };
        }
        var g = {};
        for (var k in fallback) if (Object.prototype.hasOwnProperty.call(fallback, k)) g[k] = fallback[k];
        g.text = g.text + ' ' + csT('(Mesure Google indisponible : estimation à partir de la réponse du serveur.)');
        return g;
    }

    /* ── Synthèse + CTA ─────────────────────────────────────────────────── */

    function finish(r) {
        var data = r.data || {};
        var score = typeof data.score === 'number' ? Math.max(0, Math.min(100, Math.round(data.score))) : null;
        var work = GROUPS.filter(function (d) { return r.groups[d.key] && r.groups[d.key].status !== 'good'; });
        var goodCount = GROUPS.length - work.length;

        var sub = r.root.querySelector('[data-srp-sub]');
        var checksRun = (data.stats && data.stats.checksRun) || (data.checks ? data.checks.length : 0);
        if (sub) sub.textContent = csT('Nous avons vérifié les {n} points qui comptent le plus pour vos visiteurs et pour Google', { n: GROUPS.length }) +
            (data.audit && checksRun ? csT(', puis {n} contrôles techniques détaillés ci-dessous.', { n: checksRun }) : '.');

        var sumMount = r.root.querySelector('[data-srp-summary]');
        var weak = weakest(data);
        var wa = waLink(r, score, weak);
        if (sumMount && score !== null) sumMount.innerHTML = summaryHtml(r, score, work, goodCount);

        // Bloc lead juste sous le score : rapport complet par e-mail (+ WhatsApp
        // facultatif, report-capture.js) ou correction par un expert sur WhatsApp.
        if (sumMount) {
            sumMount.insertAdjacentHTML('beforeend', leadHtml(r, score, work, weak, wa));
            var formMount = sumMount.querySelector('[data-srp-lead-form]');
            if (formMount && window.CodeSommetReportCapture) {
                window.CodeSommetReportCapture.mount(formMount, 'beforeend', {
                    slug: 'website-analyzer',
                    url: data.analyzedUrl || r.url,
                    phone: true,
                    title: csT('Ou recevez le rapport complet en PDF'),
                    button: csT('Recevoir le PDF'),
                    track: 'Analyseur : rapport complet par e-mail',
                    whatsapp: false,
                    onSuccess: function () { leadDone(r); }
                });
            }
        }
        stickyBar(r, wa);

        var ctaMount = r.root.querySelector('[data-srp-cta]');
        if (ctaMount) ctaMount.innerHTML = ctaHtml(r, score, work, wa);

        // La carte « On corrige ça pour vous » de bas de page fait doublon ici.
        var pageCta = document.querySelector('[data-tool-fix-cta]');
        if (pageCta) pageCta.hidden = true;
    }

    function summaryHtml(r, score, work, goodCount) {
        var tone = score >= 80 ? 'good' : score >= 50 ? 'mid' : 'bad';
        var rad = 42, circ = 2 * Math.PI * rad, off = circ - (score / 100) * circ;
        var headline = score >= 80 ? csT('Votre site est en bonne forme.')
            : score >= 50 ? csT('Votre site peut travailler beaucoup plus pour vous.')
            : csT('Votre site a une vraie marge de progression.');
        var top = work[0] ? r.groups[work[0].key] : null;

        return '<section class="srp-summary srp-in">' +
            '<div class="srp-ring srp-ring--' + tone + '" role="img" aria-label="' + esc(csT('Santé du site : {score} sur 100', { score: score })) + '">' +
            '<svg viewBox="0 0 100 100"><circle class="srp-ring-track" cx="50" cy="50" r="' + rad + '" fill="none" stroke-width="9"/>' +
            '<circle class="srp-ring-val" cx="50" cy="50" r="' + rad + '" fill="none" stroke-width="9" stroke-linecap="round" ' +
            'stroke-dasharray="' + circ.toFixed(1) + '" stroke-dashoffset="' + off.toFixed(1) + '"/></svg>' +
            '<div class="srp-ring-c"><span class="srp-ring-n">' + score + '</span><span class="srp-ring-s">' + csT('Santé') + '</span></div></div>' +
            '<div class="srp-summary-body">' +
            '<p class="srp-summary-h">' + esc(headline) + '</p>' +
            (top ? '<p class="srp-summary-fix">' + csT('Plus gros chantier : {title} ({label}).', { title: esc(work[0].title), label: esc(top.label) }) + '</p>' : '') +
            '<p class="srp-summary-count">' + csT('<strong>{good} sur {total}</strong> points sont bons', { good: goodCount, total: GROUPS.length }) +
            (work.length ? ' ' + csT('et <strong class="srp-warn">{n} demandent votre attention</strong>.', { n: work.length }) : '.') + '</p>' +
            '</div></section>';
    }

    /* Rubrique la plus faible de l'audit complet (clé `audit.sections`).
     * Les rubriques qui parlent à un dirigeant (SEO, vitesse, sécurité…)
     * passent avant les rubriques annexes (réseaux, mesure, console). */
    var CORE_SECTIONS = ['onpage', 'performance', 'security', 'technical', 'content', 'accessibility', 'links', 'images'];

    function weakest(data) {
        var secs = ((data && data.audit && data.audit.sections) || []).filter(function (s) {
            return s && s.score !== null && s.score !== undefined && isFinite(Number(s.score));
        });
        var pick = function (list) {
            var w = null;
            list.forEach(function (s) { if (!w || Number(s.score) < Number(w.score)) w = s; });
            return w;
        };
        var core = secs.filter(function (s) { return CORE_SECTIONS.indexOf(s.key) !== -1 && Number(s.score) < 100; });
        return pick(core.length ? core : secs);
    }

    function waLink(r, score, weak) {
        var txt = csT('Bonjour CodeSommet ! Je viens d\'analyser {url} avec votre analyseur : score {score}/100.', {
            url: (r.data && r.data.analyzedUrl) || r.url,
            score: score === null ? '?' : score
        });
        if (weak) txt += ' ' + csT('Point le plus faible : {cat} ({s}/100).', { cat: weak.title, s: Math.round(Number(weak.score)) });
        txt += ' ' + csT('Pouvez-vous corriger les problèmes détectés ?');
        return 'https://api.whatsapp.com/send?phone=' + WA_PHONE + '&text=' + encodeURIComponent(txt);
    }

    function leadHtml(r, score, work, weak, wa) {
        var title;
        if (weak) {
            var e = Number(weak.errors) || 0, w = Number(weak.warnings) || 0;
            var issues = e > 0 ? (e > 1 ? csT('{n} problèmes critiques', { n: e }) : csT('{n} problème critique', { n: e }))
                : w > 0 ? (w > 1 ? csT('{n} points à améliorer', { n: w }) : csT('{n} point à améliorer', { n: w })) : '';
            title = csT('Votre score « {cat} » : {score}/100', { cat: weak.title, score: Math.round(Number(weak.score)) }) + (issues ? ' — ' + issues : '');
        } else if (score !== null) {
            title = csT('Votre score : {score}/100', { score: score }) +
                (work.length ? ' — ' + (work.length > 1 ? csT('{n} points à corriger', { n: work.length }) : csT('{n} point à corriger', { n: work.length })) : '');
        } else {
            title = csT('Votre rapport est prêt');
        }

        return '<section class="srp-lead srp-in" id="srp-lead" aria-labelledby="srp-lead-t">' +
            '<p class="srp-eyebrow">' + csT('Étape suivante') + '</p>' +
            '<p class="srp-lead-t" id="srp-lead-t">' + esc(title) + '</p>' +
            '<p class="srp-lead-sub">' + csT('Un expert CodeSommet corrige ces points pour vous, ou recevez le rapport complet en PDF.') + '</p>' +
            '<div class="srp-lead-grid">' +
            // WhatsApp en premier : meilleure conversion que l'e-mail.
            '<div class="srp-lead-col srp-lead-col--wa">' +
            '<p class="srp-lead-or">' + csT('Le plus rapide : on corrige pour vous') + '</p>' +
            '<a class="srp-lead-wa" href="' + esc(wa) + '" target="_blank" rel="noopener noreferrer" data-track="Analyseur : corriger avec un expert (WhatsApp)">' +
            svg('whatsapp') + '<span>' + csT('Corriger avec un expert sur WhatsApp') + '</span></a>' +
            '<p class="srp-lead-note">' + csT('Votre URL et votre score sont déjà dans le message. Devis gratuit, sans engagement.') + '</p>' +
            '</div>' +
            '<div class="srp-lead-col srp-lead-col--mail" data-srp-lead-form></div>' +
            '</div></section>';
    }

    /* E-mail envoyé : le bouton « rapport » de la barre mobile n'a plus d'objet. */
    function leadDone(r) {
        var mail = document.querySelector('[data-srp-sticky] .srp-sticky-mail');
        if (mail) mail.remove();
        if (r && r.root) r.root.setAttribute('data-srp-lead-sent', '1');
    }

    /* ── Barre mobile fixe (après les résultats, refermable) ───────────── */

    var STICKY_OFF = 'cs_srp_sticky_off';

    function removeSticky() {
        var old = document.querySelector('[data-srp-sticky]');
        if (old) {
            if (old._srpObs) old._srpObs.disconnect();
            old.remove();
        }
        document.documentElement.classList.remove('srp-sticky-on');
    }

    function stickyBar(r, wa) {
        removeSticky();
        try { if (window.sessionStorage.getItem(STICKY_OFF) === '1') return; } catch (e) { /* stockage bloqué */ }

        document.body.insertAdjacentHTML('beforeend',
            '<div class="srp-sticky" data-srp-sticky role="region" aria-label="' + esc(csT('Actions sur votre rapport')) + '" hidden>' +
            '<a class="srp-sticky-wa" href="' + esc(wa) + '" target="_blank" rel="noopener noreferrer" data-track="Analyseur : barre mobile WhatsApp">' +
            svg('whatsapp', 'srp-i-xs') + '<span>' + csT('Expert WhatsApp') + '</span></a>' +
            '<a class="srp-sticky-mail" href="#srp-lead" data-track="Analyseur : barre mobile e-mail">' +
            svg('mail', 'srp-i-xs') + '<span>' + csT('Rapport PDF') + '</span></a>' +
            '<button type="button" class="srp-sticky-x" aria-label="' + esc(csT('Fermer la barre')) + '" data-track="Analyseur : fermer la barre mobile">' +
            '<svg class="srp-i-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>' +
            '</div>');
        var bar = document.querySelector('[data-srp-sticky]');
        if (r.root.getAttribute('data-srp-lead-sent') === '1') leadDone(r);

        bar.addEventListener('click', function (e) {
            if (e.target.closest('.srp-sticky-x')) {
                try { window.sessionStorage.setItem(STICKY_OFF, '1'); } catch (err) { /* ignore */ }
                removeSticky();
                return;
            }
            if (e.target.closest('.srp-sticky-mail')) {
                var lead = document.getElementById('srp-lead');
                if (!lead) return;
                e.preventDefault();
                lead.scrollIntoView({ behavior: 'smooth', block: 'center' });
                var input = lead.querySelector('input[type="email"]');
                if (input) setTimeout(function () { input.focus({ preventScroll: true }); }, 450);
            }
        });

        // Masquée tant que le bloc lead est à l'écran (pas de doublon visible).
        var lead = document.getElementById('srp-lead');
        var show = function (visible) {
            bar.hidden = !visible;
            document.documentElement.classList.toggle('srp-sticky-on', visible);
        };
        if (lead && 'IntersectionObserver' in window) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) { show(!en.isIntersecting && en.boundingClientRect.top < 0); });
            });
            obs.observe(lead);
            bar._srpObs = obs;
        } else {
            show(true);
        }
    }

    function ctaHtml(r, score, work, wa) {
        var low = score === null || score < 80;
        var title = score === null
            ? csT('Des points freinent votre site.')
            : low ? csT('Votre site obtient {score} sur 100. Cela vous coûte des clients chaque semaine.', { score: score })
                : csT('Votre site obtient {score} sur 100. Allons chercher les derniers points.', { score: score });
        var sub = low
            ? csT('À ce niveau, corriger un point à la fois change rarement les résultats. Écrivez-nous sur WhatsApp : nous vous disons ce que nous referions en premier, et en combien de temps.')
            : csT('Les derniers points sont souvent les plus rentables. Écrivez-nous sur WhatsApp : nous vous disons quoi corriger en premier.');
        wa = wa || waLink(r, score, null);

        var audit = r.data && r.data.audit;
        var topIssues = [];
        if (audit && r.data.checks) {
            r.data.checks.forEach(function (c) { if (c.status === 'fail' && topIssues.length < 5) topIssues.push(c.name); });
            r.data.checks.forEach(function (c) { if (c.status === 'warning' && Number(c.max) > 0 && topIssues.length < 5) topIssues.push(c.name); });
        }
        var chips = (topIssues.length ? topIssues : work.slice(0, 3).map(function (d) { return d.title; })).map(function (t) {
            return '<li class="srp-cta-chip">' + esc(t) + '</li>';
        }).join('');
        if (audit && audit.totals) {
            var n = (audit.totals.errors || 0) + (audit.totals.warnings || 0);
            if (n > 0) {
                var auditE = (audit.totals.errors || 0), auditW = (audit.totals.warnings || 0);
                sub = csT('Notre audit a relevé {errors} et {warnings} possibles.', {
                    errors: auditE > 1 ? csT('{n} problèmes critiques', { n: auditE }) : csT('{n} problème critique', { n: auditE }),
                    warnings: auditW > 1 ? csT('{n} améliorations', { n: auditW }) : csT('{n} amélioration', { n: auditW })
                }) + ' ' + sub;
            }
        }

        return '<section class="srp-cta srp-in" aria-label="' + esc(csT('Faire corriger votre site')) + '">' +
            '<h3 class="srp-cta-t">' + esc(title) + '</h3>' +
            '<p class="srp-cta-sub">' + esc(sub) + '</p>' +
            (chips ? '<p class="srp-cta-eyebrow">' + csT('À corriger sur {host}', { host: esc(r.host) }) + '</p><ul class="srp-cta-chips">' + chips + '</ul>' : '') +
            '<p class="srp-cta-q">' + csT('Vous voulez qu\'on corrige tout ça ?') + '</p>' +
            // WhatsApp = bouton principal (message pré-rempli : URL, score, point faible) ;
            // l'appel Cal.com reste proposé en lien secondaire.
            '<a class="srp-cta-btn srp-cta-btn--wa" href="' + esc(wa) + '" target="_blank" rel="noopener noreferrer" data-track="Analyseur : corriger sur WhatsApp (fin du rapport)">' +
            svg('whatsapp') + '<span>' + csT('Discuter sur WhatsApp') + '</span>' + svg('arrow', 'srp-i srp-arrow') + '</a>' +
            '<p class="srp-cta-note">' + csT('Votre rapport est déjà dans le message. Réponse rapide, sans engagement.') + '</p>' +
            '<a href="#" class="srp-cta-wa" ' + CAL_ATTRS + ' data-track="Analyseur : réserver un appel (fin du rapport)">' +
            svg('call', 'srp-i-xs') + csT('Vous préférez un appel ? Réservez un créneau') + '</a>' +
            '</section>';
    }

    function manualBlock() {
        return '<details class="srp-manual"><summary>' +
            '<span class="srp-manual-ico">' + svg('user') + '</span>' +
            '<span class="srp-manual-t">' + csT('Sur chaque site que nous créons, notre équipe vérifie {n} points de plus à la main', { n: MANUAL_CHECKS.length }) + '</span>' +
            svg('chevron', 'srp-i srp-chev') + '</summary>' +
            '<ul class="srp-manual-list">' + MANUAL_CHECKS.map(function (t) {
                return '<li>' + svg('check', 'srp-i-xs') + esc(t) + '</li>';
            }).join('') + '</ul>' +
            '<p class="srp-manual-note">' + csT('Ces points demandent un humain : aucun outil automatique ne les mesure de façon fiable.') + '</p>' +
            '</details>';
    }

    window.CodeSommetSiteReport = { start: start, complete: complete, fail: fail };
})();

/**
 * Analyseur de site — audit complet (clé `audit` de la réponse,
 * App\Services\Tools\WebsiteAnalyzerTool::auditPayload).
 *
 * Synthèse par rubrique, aperçu Google, vitesse estimée, console du
 * navigateur, mots-clés, technologies, puis chaque contrôle avec sa
 * correction. Toutes les valeurs viennent du serveur et sont échappées.
 * Styles : .sra-* dans public/css/tool-results.css.
 */
(function () {
    'use strict';
    var csT = window.csT || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var SECTION_ICONS = {
        onpage: '<path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/>',
        content: '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h5"/>',
        technical: '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
        links: '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        images: '<rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21"/>',
        performance: '<path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/>',
        console: '<path d="m4 17 6-6-6-6"/><path d="M12 19h8"/>',
        security: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        social: '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98"/><path d="m15.41 6.51-6.82 3.98"/>',
        accessibility: '<circle cx="12" cy="4" r="2"/><path d="M4 8l8 2 8-2"/><path d="M12 10v5l-3 6"/><path d="M12 15l3 6"/>',
        tracking: '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>'
    };
    var ICON = {
        x: '<path d="M18 6 6 18M6 6l12 12"/>',
        alert: '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
        check: '<path d="M20 6 9 17l-5-5"/>',
        info: '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
        chevron: '<path d="m6 9 6 6 6-6"/>',
        search: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        layers: '<path d="m12 2 10 5-10 5L2 7l10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/>',
        list: '<path d="M8 6h13"/><path d="M8 12h13"/><path d="M8 18h13"/><path d="M3 6h.01"/><path d="M3 12h.01"/><path d="M3 18h.01"/>'
    };
    var TECH_LABEL = {
        cms: 'CMS', ecommerce: 'E-commerce', builder: csT('Constructeur'), framework: 'Framework', library: csT('Bibliothèque'),
        analytics: csT('Mesure'), marketing: csT('Publicité'), consent: 'Cookies', chat: csT('Contact'), security: csT('Anti-spam'),
        payment: csT('Paiement'), media: csT('Média'), booking: csT('Réservation'), server: csT('Serveur')
    };
    var WEIGHT_LABEL = { html: 'HTML', script: 'JavaScript', style: 'CSS', image: 'Images', font: csT('Polices'), other: csT('Autres') };

    function ico(paths, cls) {
        return '<svg class="' + (cls || 'sra-i') + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" ' +
            'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + paths + '</svg>';
    }
    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function num(v) { var n = Number(v); return isFinite(n) ? n : 0; }
    function kb(bytes) {
        bytes = num(bytes);
        if (bytes >= 1000000) return (Math.round(bytes / 104857.6) / 10).toString().replace('.', window.CS_LOCALE === 'en' ? '.' : ',') + ' ' + csT('Mo');
        return Math.max(1, Math.round(bytes / 1024)) + ' ' + csT('Ko');
    }
    function sec(ms) { return (Math.round(num(ms) / 100) / 10).toString().replace('.', window.CS_LOCALE === 'en' ? '.' : ',') + ' s'; }
    function tone(score) { return score === null || score === undefined ? 'mid' : (score >= 80 ? 'good' : score >= 50 ? 'mid' : 'bad'); }

    /* ── En-tête : totaux + navigation par rubrique ─────────────────────── */

    function header(audit, data, host) {
        var t = audit.totals || {};
        var nav = (audit.sections || []).map(function (s) {
            var bad = num(s.errors) + num(s.warnings);
            return '<a class="sra-chip sra-chip--' + tone(s.score) + '" href="#sra-sec-' + esc(s.key) + '" data-sra-jump="' + esc(s.key) + '">' +
                ico(SECTION_ICONS[s.key] || ICON.list, 'sra-i-xs') + '<span>' + esc(s.title) + '</span>' +
                (bad ? '<span class="sra-chip-n">' + bad + '</span>' : ico(ICON.check, 'sra-i-xs sra-ok')) + '</a>';
        }).join('');
        var checks = (data.checks || []).filter(function (c) { return num(c.max) > 0 || c.status !== 'pass'; }).length;

        return '<header class="sra-head">' +
            '<p class="srp-eyebrow">' + csT('Audit complet') + '</p>' +
            '<h3 class="sra-title">' + csT('{n} contrôles sur {host}', { n: checks, host: esc(host) }) + '</h3>' +
            '<p class="sra-lead">' + csT('SEO, contenu, vitesse, erreurs console, sécurité, réseaux sociaux, accessibilité : tout ce que nous avons vérifié, et comment corriger chaque point.') + '</p>' +
            '<div class="sra-totals">' +
            '<span class="sra-tot sra-tot--err">' + (num(t.errors) > 1 ? csT('<strong>{n}</strong> problèmes critiques', { n: num(t.errors) }) : csT('<strong>{n}</strong> problème critique', { n: num(t.errors) })) + '</span>' +
            '<span class="sra-tot sra-tot--warn">' + (num(t.warnings) > 1 ? csT('<strong>{n}</strong> améliorations', { n: num(t.warnings) }) : csT('<strong>{n}</strong> amélioration', { n: num(t.warnings) })) + '</span>' +
            '<span class="sra-tot sra-tot--ok">' + (num(t.passed) > 1 ? csT('<strong>{n}</strong> points validés', { n: num(t.passed) }) : csT('<strong>{n}</strong> point validé', { n: num(t.passed) })) + '</span>' +
            '</div>' +
            '<nav class="sra-nav" aria-label="' + esc(csT('Rubriques de l\'audit')) + '">' + nav + '</nav>' +
            '</header>';
    }

    /* ── Aperçu Google ──────────────────────────────────────────────────── */

    function serpCard(serp) {
        if (!serp) return '';
        var tOk = !serp.titleTruncated && serp.title;
        var dOk = !serp.descriptionTruncated && serp.description;
        return '<section class="sra-card sra-card--serp" aria-label="' + esc(csT('Aperçu dans Google')) + '">' +
            '<h4 class="sra-card-t">' + ico(ICON.search) + csT('Votre page dans Google') + '</h4>' +
            '<div class="sra-serp">' +
            '<div class="sra-serp-site"><span class="sra-serp-fav">' + esc((serp.host || '?').replace(/^www\./, '').charAt(0).toUpperCase()) + '</span>' +
            '<span><span class="sra-serp-host">' + esc((serp.host || '').replace(/^www\./, '')) + '</span>' +
            '<span class="sra-serp-url">' + esc(serp.displayUrl || '') + '</span></span></div>' +
            '<p class="sra-serp-title">' + (serp.titleDisplay ? esc(serp.titleDisplay) : '<em>' + csT('Titre absent : Google en invente un') + '</em>') + '</p>' +
            '<p class="sra-serp-desc">' + (serp.descriptionDisplay ? esc(serp.descriptionDisplay) : '<em>' + csT('Aucune description : Google choisit un extrait de la page.') + '</em>') + '</p>' +
            '</div>' +
            '<div class="sra-meters">' +
            meter(csT('Titre'), num(serp.titlePx), num(serp.titleMaxPx), tOk) +
            meter('Description', num(serp.descriptionPx), num(serp.descriptionMaxPx), dOk) +
            '</div></section>';
    }

    function meter(label, px, max, ok) {
        var pct = max > 0 ? Math.min(100, Math.round(px / max * 100)) : 0;
        var state = px === 0 ? 'bad' : (ok ? 'good' : 'bad');
        return '<div class="sra-meter"><div class="sra-meter-top"><span>' + esc(label) + '</span>' +
            '<span class="sra-meter-v sra-t-' + state + '">' + px + ' / ' + max + ' px' + (px > max ? ' · ' + csT('coupé') : '') + '</span></div>' +
            '<div class="sra-meter-bar"><span class="sra-b-' + state + '" style="width:' + pct + '%"></span></div></div>';
    }

    /* ── Vitesse estimée ────────────────────────────────────────────────── */

    function speedCard(s) {
        if (!s) return '';
        var t = s.timing || {};
        var score = Math.max(0, Math.min(100, Math.round(num(s.score))));
        var parts = [['dns', 'DNS'], ['tcp', csT('Connexion')], ['tls', csT('Chiffrement')], ['server', csT('Serveur')]];
        var total = parts.reduce(function (a, p) { return a + num(t[p[0]]); }, 0);
        var bar = total > 0 ? '<div class="sra-timing" role="img" aria-label="' + esc(csT('Décomposition du temps de réponse')) + '">' + parts.map(function (p) {
            var v = num(t[p[0]]);
            return v > 0 ? '<span class="sra-tm sra-tm--' + p[0] + '" style="flex:' + v + '" title="' + esc(p[1]) + ' : ' + v + ' ms"></span>' : '';
        }).join('') + '</div><div class="sra-timing-leg">' + parts.map(function (p) {
            return num(t[p[0]]) > 0 ? '<span><i class="sra-tm--' + p[0] + '"></i>' + esc(p[1]) + ' ' + num(t[p[0]]) + ' ms</span>' : '';
        }).join('') + '</div>' : '';

        var weights = s.weights || {};
        var maxW = 0;
        Object.keys(weights).forEach(function (k) { maxW = Math.max(maxW, num(weights[k].bytes)); });
        var wRows = ['html', 'script', 'style', 'image', 'font', 'other'].filter(function (k) { return weights[k]; }).map(function (k) {
            var w = weights[k];
            var pct = maxW > 0 ? Math.max(2, Math.round(num(w.bytes) / maxW * 100)) : 0;
            return '<div class="sra-w"><span class="sra-w-l">' + esc(WEIGHT_LABEL[k] || k) + ' <small>×' + num(w.count) + '</small></span>' +
                '<span class="sra-w-bar"><span style="width:' + pct + '%"></span></span><span class="sra-w-v">' + (num(w.bytes) ? kb(w.bytes) : '—') + '</span></div>';
        }).join('');

        var heavy = (s.heaviest || []).slice(0, 6).map(function (h) {
            return '<li><span class="sra-mono">' + esc(h.url) + '</span><span>' + kb(h.bytes) + '</span></li>';
        }).join('');

        return '<section class="sra-card sra-card--speed" aria-label="' + esc(csT('Vitesse estimée')) + '">' +
            '<h4 class="sra-card-t">' + ico(SECTION_ICONS.performance) + csT('Vitesse estimée') + ' <small>' + csT('mobile 4G') + '</small>' +
            '<span class="sra-score sra-score--' + tone(score) + '">' + score + '</span></h4>' +
            '<div class="sra-kpis">' +
            kpi(csT('Premier affichage'), sec(s.fcpMs), num(s.fcpMs) <= 1800 ? 'good' : num(s.fcpMs) <= 3000 ? 'mid' : 'bad') +
            kpi(csT('Contenu principal'), sec(s.lcpMs), num(s.lcpMs) <= 2500 ? 'good' : num(s.lcpMs) <= 4000 ? 'mid' : 'bad') +
            kpi(csT('Réponse serveur'), t.server != null ? num(t.server) + ' ms' : '—', t.server == null ? 'mid' : num(t.server) <= 400 ? 'good' : num(t.server) <= 1000 ? 'mid' : 'bad') +
            kpi(csT('Poids mesuré'), kb(s.totalBytes), num(s.totalBytes) <= 1500000 ? 'good' : num(s.totalBytes) <= 3000000 ? 'mid' : 'bad') +
            kpi(csT('Fichiers'), String(num(s.requests)), num(s.requests) <= 50 ? 'good' : num(s.requests) <= 100 ? 'mid' : 'bad') +
            kpi('Compression', s.compression ? String(s.compression).toUpperCase() : (s.compression === '' ? csT('Aucune') : '—'), s.compression ? 'good' : (s.compression === '' ? 'bad' : 'mid')) +
            '</div>' + bar +
            (wRows ? '<div class="sra-weights">' + wRows + '</div>' : '') +
            (heavy ? '<details class="sra-more"><summary>' + csT('Fichiers les plus lourds') + ico(ICON.chevron, 'sra-i-xs sra-chev') + '</summary><ul class="sra-heavy">' + heavy + '</ul></details>' : '') +
            '<p class="sra-note">' + esc(s.model || '') + (num(s.unknownSizes) ? ' ' + csT('{n} fichier(s) non mesuré(s).', { n: num(s.unknownSizes) }) : '') +
            ' ' + csT('La carte « Chargement rapide » affiche la mesure Google lorsqu\'elle est disponible.') + '</p>' +
            '</section>';
    }

    function kpi(label, value, state) {
        return '<div class="sra-kpi"><span class="sra-kpi-v sra-t-' + state + '">' + esc(value) + '</span><span class="sra-kpi-l">' + esc(label) + '</span></div>';
    }

    /* ── Console du navigateur ──────────────────────────────────────────── */

    function consoleCard(items, rendered) {
        items = items || [];
        var errors = items.filter(function (i) { return i.level === 'error'; }).length;
        var warns = items.filter(function (i) { return i.level === 'warning'; }).length;
        var rows = items.length ? items.map(function (i) {
            var lvl = i.level === 'error' ? 'err' : i.level === 'warning' ? 'warn' : 'info';
            return '<li class="sra-con sra-con--' + lvl + '">' +
                ico(lvl === 'err' ? ICON.x : lvl === 'warn' ? ICON.alert : ICON.info, 'sra-i-xs') +
                '<div><code>' + esc(i.message) + '</code>' +
                '<p>' + esc(i.explain) + (i.certainty === 'probable' ? ' <span class="sra-tag">probable</span>' : '') + '</p></div></li>';
        }).join('') : '<li class="sra-con sra-con--ok">' + ico(ICON.check, 'sra-i-xs') + '<div><code>' + csT('Aucune erreur détectée') + '</code>' +
            '<p>' + csT('Fichiers introuvables, contenu mixte, politique CSP, préchargements et API dépréciées : rien à signaler.') + '</p></div></li>';

        return '<section class="sra-card sra-card--console" aria-label="' + esc(csT('Console du navigateur')) + '">' +
            '<h4 class="sra-card-t">' + ico(SECTION_ICONS.console) + csT('Console du navigateur') +
            '<span class="sra-con-count"><span class="sra-t-bad">' + (errors > 1 ? csT('{n} erreurs', { n: errors }) : csT('{n} erreur', { n: errors })) + '</span> · <span class="sra-t-mid">' + (warns > 1 ? csT('{n} avertissements', { n: warns }) : csT('{n} avertissement', { n: warns })) + '</span></span></h4>' +
            '<ul class="sra-console">' + rows + '</ul>' +
            '<p class="sra-note">' + (rendered
                ? csT('Erreurs réelles relevées dans un navigateur, complétées par l\'analyse des fichiers et des en-têtes.')
                : csT('Ce que Chrome affichera à chaque visite, déduit des fichiers, des en-têtes et du code de la page. Les erreurs produites par l\'exécution même de vos scripts demandent un test dans un vrai navigateur.')) +
            '</p></section>';
    }

    /* ── Mots-clés ──────────────────────────────────────────────────────── */

    function keywordsCard(k) {
        if (!k || !num(k.totalWords)) return '';
        var tabs = [['words', csT('1 mot')], ['bigrams', csT('2 mots')], ['trigrams', csT('3 mots')]].filter(function (t) { return (k[t[0]] || []).length; });
        if (!tabs.length) return '';
        var yes = function (b, label) { return '<span class="sra-yn ' + (b ? 'sra-yn--y' : 'sra-yn--n') + '" title="' + (b ? csT('{label} : présent', { label: esc(label) }) : csT('{label} : absent', { label: esc(label) })) + '">' + (b ? '✓' : '–') + '</span>'; };
        var tables = tabs.map(function (t, idx) {
            return '<div class="sra-kw-panel" data-sra-kw="' + t[0] + '"' + (idx ? ' hidden' : '') + '><table class="sra-kw"><thead><tr>' +
                '<th>' + csT('Expression') + '</th><th>' + csT('Nb') + '</th><th>' + csT('Densité') + '</th><th title="' + esc(csT('Dans le titre')) + '">' + csT('Titre') + '</th><th title="' + esc(csT('Dans le H1')) + '">H1</th><th title="' + esc(csT('Dans la description')) + '">' + csT('Desc.') + '</th></tr></thead><tbody>' +
                k[t[0]].slice(0, 10).map(function (w) {
                    return '<tr><td>' + esc(w.term) + '</td><td>' + num(w.count) + '</td><td>' + String(num(w.density)).replace('.', window.CS_LOCALE === 'en' ? '.' : ',') + ' %</td>' +
                        '<td>' + yes(w.inTitle, csT('Titre')) + '</td><td>' + yes(w.inH1, 'H1') + '</td><td>' + yes(w.inDescription, 'Description') + '</td></tr>';
                }).join('') + '</tbody></table></div>';
        }).join('');

        return '<section class="sra-card sra-card--kw" aria-label="' + esc(csT('Mots-clés')) + '">' +
            '<h4 class="sra-card-t">' + ico(SECTION_ICONS.content) + csT('Mots-clés de la page') + '</h4>' +
            '<div class="sra-kw-stats"><span>' + csT('<strong>{n}</strong> mots', { n: num(k.totalWords) }) + '</span><span>' + csT('<strong>{n}</strong> uniques', { n: num(k.uniqueWords) }) + '</span>' +
            '<span>' + csT('<strong>{n} min</strong> de lecture', { n: num(k.readingMinutes) }) + '</span>' +
            (num(k.sentences) ? '<span>' + csT('<strong>{n}</strong> mots/phrase', { n: String(num(k.avgSentenceWords)).replace('.', window.CS_LOCALE === 'en' ? '.' : ',') }) + '</span>' : '') + '</div>' +
            (k.primary ? '<p class="sra-kw-main">' + csT('Expression principale détectée : <strong>« {term} »</strong>', { term: esc(k.primary.term) }) + '</p>' : '') +
            '<div class="sra-tabs" role="tablist">' + tabs.map(function (t, idx) {
                return '<button type="button" role="tab" class="sra-tab' + (idx ? '' : ' is-on') + '" aria-selected="' + (idx ? 'false' : 'true') + '" data-sra-tab="' + t[0] + '">' + esc(t[1]) + '</button>';
            }).join('') + '</div>' + tables + '</section>';
    }

    /* ── Technologies + structure des titres ────────────────────────────── */

    function techCard(tech, headings) {
        var chips = (tech || []).map(function (t) {
            return '<li><span class="sra-tech-c">' + esc(TECH_LABEL[t.category] || t.category) + '</span>' + esc(t.name) + (t.version ? ' <small>' + esc(t.version) + '</small>' : '') + '</li>';
        }).join('');
        var outline = (headings || []).map(function (h) {
            var level = Math.min(6, Math.max(1, parseInt(h.level, 10) || 1));
            return '<li style="padding-left:' + ((level - 1) * 0.9) + 'rem"><span class="sra-h sra-h--' + level + '">H' + level + '</span>' + esc(h.text || csT('(vide)')) + '</li>';
        }).join('');

        return '<section class="sra-card sra-card--tech" aria-label="' + esc(csT('Technologies détectées')) + '">' +
            '<h4 class="sra-card-t">' + ico(ICON.layers) + csT('Technologies détectées') + '</h4>' +
            (chips ? '<ul class="sra-tech">' + chips + '</ul>' : '<p class="sra-empty">' + csT('Aucune technologie identifiable dans le code public.') + '</p>') +
            (outline ? '<details class="sra-more"><summary>' + csT('Structure des titres') + ' (' + headings.length + ')' + ico(ICON.chevron, 'sra-i-xs sra-chev') + '</summary><ul class="sra-outline">' + outline + '</ul></details>' : '') +
            '</section>';
    }

    /* ── Rubriques et contrôles ─────────────────────────────────────────── */

    function sectionBlock(s, checks) {
        var mine = checks.filter(function (c) { return c.category === s.key; });
        var fails = mine.filter(function (c) { return c.status === 'fail'; });
        var warns = mine.filter(function (c) { return c.status === 'warning'; });
        var passes = mine.filter(function (c) { return c.status === 'pass'; });
        var score = s.score === null || s.score === undefined ? null : Math.round(num(s.score));

        var badges = (fails.length ? '<span class="sra-badge sra-badge--err">' + fails.length + '</span>' : '') +
            (warns.length ? '<span class="sra-badge sra-badge--warn">' + warns.length + '</span>' : '') +
            '<span class="sra-badge sra-badge--ok">' + passes.length + '</span>';

        return '<details class="sra-sec" id="sra-sec-' + esc(s.key) + '"' + (fails.length ? ' open' : '') + '>' +
            '<summary><span class="sra-sec-ico sra-sec-ico--' + tone(score) + '">' + ico(SECTION_ICONS[s.key] || ICON.list) + '</span>' +
            '<span class="sra-sec-t">' + esc(s.title) + '</span><span class="sra-badges">' + badges + '</span>' +
            (score !== null ? '<span class="sra-sec-score sra-t-' + tone(score) + '">' + score + '</span>' : '') +
            ico(ICON.chevron, 'sra-i sra-chev') + '</summary>' +
            '<ul class="sra-list">' + fails.concat(warns).map(item).join('') + '</ul>' +
            (passes.length ? '<details class="sra-passed"><summary>' + ico(ICON.check, 'sra-i-xs sra-ok') + (passes.length > 1 ? csT('{n} contrôles réussis', { n: passes.length }) : csT('{n} contrôle réussi', { n: passes.length })) + ico(ICON.chevron, 'sra-i-xs sra-chev') + '</summary>' +
                '<ul class="sra-list sra-list--ok">' + passes.map(item).join('') + '</ul></details>' : '') +
            '</details>';
    }

    function item(c) {
        var st = c.status === 'fail' ? 'err' : c.status === 'warning' ? 'warn' : 'ok';
        var icon = ico(st === 'err' ? ICON.x : st === 'warn' ? ICON.alert : ICON.check, 'sra-i-xs');
        var head = '<span class="sra-dot sra-dot--' + st + '">' + icon + '</span>' +
            '<span class="sra-item-b"><span class="sra-item-n">' + esc(c.name) + '</span><span class="sra-item-m">' + esc(c.message) + '</span></span>';
        var body = '';
        if (c.fix) body += '<p class="sra-fix"><strong>' + csT('Comment corriger :') + '</strong> ' + esc(c.fix) + '</p>';
        if (c.details && c.details.length) {
            body += '<ul class="sra-details">' + c.details.map(function (d) { return '<li>' + esc(d) + '</li>'; }).join('') +
                (num(c.detailsMore) ? '<li class="sra-more-n">+ ' + csT('{n} autre(s)', { n: num(c.detailsMore) }) + '</li>' : '') + '</ul>';
        }
        if (!body) return '<li class="sra-item sra-item--' + st + '"><div class="sra-item-row">' + head + '</div></li>';

        return '<li class="sra-item sra-item--' + st + '"><details><summary class="sra-item-row">' + head + ico(ICON.chevron, 'sra-i-xs sra-chev') + '</summary>' +
            '<div class="sra-item-body">' + body + '</div></details></li>';
    }

    /* ── Rendu ──────────────────────────────────────────────────────────── */

    function render(mount, data, host) {
        var audit = data.audit;
        if (!mount || !audit) return;
        var checks = data.checks || [];

        mount.innerHTML = '<section class="sra srp-in" aria-label="' + esc(csT('Audit complet du site')) + '">' +
            header(audit, data, host) +
            '<div class="sra-panels">' +
            // Deux piles équilibrées (Google · console · techno | vitesse · mots-clés) :
            // plus de trous entre cartes de hauteurs différentes. Sous 900px, les
            // piles s'effacent (display: contents) et l'ordre CSS rétablit le fil.
            '<div class="sra-col">' +
            serpCard(audit.serp) +
            consoleCard(audit.console, audit.consoleRendered) +
            techCard(audit.tech, audit.headings) +
            '</div><div class="sra-col">' +
            speedCard(audit.speed) +
            keywordsCard(audit.keywords) +
            '</div>' +
            '</div>' +
            '<div class="sra-secs">' + (audit.sections || []).map(function (s) { return sectionBlock(s, checks); }).join('') + '</div>' +
            '</section>';

        // Navigation : ouvre la rubrique et la fait défiler.
        mount.addEventListener('click', function (e) {
            var jump = e.target.closest('[data-sra-jump]');
            if (jump) {
                var sec = mount.querySelector('#sra-sec-' + jump.getAttribute('data-sra-jump'));
                if (sec) {
                    e.preventDefault();
                    sec.open = true;
                    sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                return;
            }
            var tab = e.target.closest('[data-sra-tab]');
            if (tab) {
                var card = tab.closest('.sra-card');
                var key = tab.getAttribute('data-sra-tab');
                card.querySelectorAll('[data-sra-tab]').forEach(function (b) {
                    var on = b === tab;
                    b.classList.toggle('is-on', on);
                    b.setAttribute('aria-selected', on ? 'true' : 'false');
                });
                card.querySelectorAll('[data-sra-kw]').forEach(function (p) { p.hidden = p.getAttribute('data-sra-kw') !== key; });
            }
        });
    }

    window.CodeSommetSiteAudit = { render: render };
})();
