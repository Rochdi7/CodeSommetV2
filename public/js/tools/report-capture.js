/**
 * « Recevez ce rapport par e-mail » — encart affiché à la fin d'une analyse,
 * sur toutes les pages outils qui interrogent le serveur.
 *
 * Le navigateur n'envoie que l'adresse (et le nom, facultatif) : le contenu de
 * l'e-mail est le résumé que le serveur a gardé lors de l'analyse
 * (App\Http\Middleware\RememberToolReport → POST /tools/report-email).
 *
 * API : CodeSommetReportCapture.mount(target, position, { slug, url })
 *       CodeSommetReportCapture.isReportable(data)
 * Styles : .rcap-* dans public/css/tool-results.css.
 */
(function () {
    'use strict';

    var csT = window.csT || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };
    var ENDPOINT = '/tools/report-email';
    var seq = 0;

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function hostOf(url) {
        if (!url) return '';
        try { return new URL(/^https?:\/\//i.test(url) ? url : 'https://' + url).hostname.replace(/^www\./, ''); } catch (e) { return ''; }
    }

    function csrf() {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }

    /* Un résultat « rapport » : score, contrôles, problèmes ou recommandations. */
    function isReportable(d) {
        if (!d || typeof d !== 'object') return false;
        var obj = function (v) { return v && typeof v === 'object' && !Array.isArray(v) && Object.keys(v).length > 0; };
        return typeof d.score === 'number' ||
            obj(d.stats) || obj(d.summary) || typeof d.total === 'number' ||
            (Array.isArray(d.rows) && d.rows.length > 0) ||
            (Array.isArray(d.warnings) && d.warnings.length > 0) ||
            (Array.isArray(d.groups) && d.groups.length > 0) ||
            (Array.isArray(d.checks) && d.checks.length > 0) ||
            (Array.isArray(d.issues) && d.issues.length > 0) ||
            (Array.isArray(d.recommendations) && d.recommendations.length > 0);
    }

    function html(id, host, opts) {
        opts = opts || {};
        var pdfIco = '<svg class="rcap-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>';
        // WhatsApp d'abord (meilleure conversion), sauf si la page l'affiche déjà
        // à côté (bloc lead de l'Analyseur : opts.whatsapp === false).
        var waBlock = opts.whatsapp === false ? '' :
            '<div class="rcap-wa-row">' +
            '<p class="rcap-wa-t">' + csT('Le plus rapide : un expert corrige ces points pour vous.') + '</p>' +
            '<a class="rcap-wa" href="' + esc(waLink(opts, host)) + '" target="_blank" rel="noopener noreferrer" data-track="Outils : corriger avec un expert (WhatsApp)">' +
            WA_ICO + '<span>' + csT('Corriger avec un expert sur WhatsApp') + '</span></a>' +
            '</div>' +
            '<p class="rcap-or"><span>' + csT('ou recevez le rapport complet en PDF') + '</span></p>';
        return '<section class="rcap" data-rcap aria-labelledby="' + id + '-t">' +
            waBlock +
            '<p class="rcap-t" id="' + id + '-t">' + esc(opts.title || csT('Téléchargez le rapport complet en PDF, avec la correction de chaque point. Gratuit.')) + '</p>' +
            '<form class="rcap-form" novalidate>' +
            '<label class="rcap-sr" for="' + id + '-e">' + csT('Votre adresse e-mail') + '</label>' +
            '<input class="rcap-input" id="' + id + '-e" type="email" name="email" required autocomplete="email" inputmode="email" ' +
            'placeholder="' + esc(csT('vous')) + '@' + esc(host || csT('votre-site.ma')) + '" />' +
            (opts.phone ? '<label class="rcap-sr" for="' + id + '-p">' + csT('Votre numéro WhatsApp (facultatif)') + '</label>' +
                '<input class="rcap-input rcap-input--phone" id="' + id + '-p" type="tel" name="phone" autocomplete="tel" inputmode="tel" maxlength="32" ' +
                'placeholder="' + esc(csT('WhatsApp (facultatif)')) + '" />' : '') +
            '<input class="rcap-hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" />' +
            '<button class="rcap-btn" type="submit" data-track="' + esc(opts.track || 'Outils : rapport PDF par e-mail') + '">' + pdfIco + '<span>' + esc(opts.button || csT('Recevoir le PDF')) + '</span></button>' +
            '</form>' +
            '<p class="rcap-note">' + csT('Le PDF arrive par e-mail et se télécharge ici. En le demandant, vous vous inscrivez à nos conseils SEO (1 e-mail par mois maximum, désinscription sur simple réponse).') + '</p>' +
            '<p class="rcap-msg" role="status" aria-live="polite" hidden></p>' +
            '<p class="rcap-dl" hidden><a class="rcap-btn rcap-btn--dl" href="#" download data-track="Outils : télécharger le rapport PDF">' + pdfIco + '<span>' + csT('Télécharger le PDF') + '</span></a></p>' +
            '</section>';
    }

    var WA_PHONE = '212632582096';
    var WA_ICO = '<svg class="rcap-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.75-.72 2-1.41.25-.69.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.05 21.5h-.01a9.4 9.4 0 0 1-4.8-1.31l-.34-.2-3.57.93.95-3.48-.22-.36a9.4 9.4 0 0 1-1.44-5.02c0-5.2 4.24-9.43 9.44-9.43 2.52 0 4.89.98 6.67 2.77a9.36 9.36 0 0 1 2.76 6.67c0 5.2-4.24 9.43-9.44 9.43m8.03-17.46A11.3 11.3 0 0 0 12.04.7C5.79.7.69 5.8.69 12.06c0 2 .52 3.95 1.52 5.67L.6 23.3l5.7-1.5a11.3 11.3 0 0 0 5.74 1.47h.01c6.26 0 11.35-5.1 11.35-11.36 0-3.03-1.18-5.89-3.32-8.03"/></svg>';

    /* Message WhatsApp pré-rempli : outil, site analysé et score s'ils sont connus. */
    function waLink(opts, host) {
        var tool = (document.querySelector('h1') || {}).textContent || '';
        var txt = csT('Bonjour CodeSommet ! J\'ai utilisé votre outil « {tool} » sur {site}.', {
            tool: tool.trim().replace(/\s+/g, ' ').slice(0, 80),
            site: opts.url || host || csT('mon site')
        });
        if (typeof opts.score === 'number' && isFinite(opts.score)) txt += ' ' + csT('Score : {score}/100.', { score: Math.round(opts.score) });
        txt += ' ' + csT('Pouvez-vous corriger les points relevés ?');
        return 'https://api.whatsapp.com/send?phone=' + WA_PHONE + '&text=' + encodeURIComponent(txt);
    }

    function mount(target, position, opts) {
        if (!target || !opts || !opts.slug) return null;
        var old = document.querySelector('[data-rcap]');
        if (old) old.remove();

        var id = 'rcap-' + (++seq);
        target.insertAdjacentHTML(position || 'beforeend', html(id, hostOf(opts.url), opts));
        var box = document.querySelector('[data-rcap]');
        bind(box, opts);
        return box;
    }

    function bind(box, opts) {
        var form = box.querySelector('form');
        var input = box.querySelector('input[type="email"]');
        var phone = box.querySelector('input[name="phone"]');
        var btn = box.querySelector('button[type="submit"]');
        var msg = box.querySelector('.rcap-msg');
        var busy = false;

        function say(text, ok) {
            msg.textContent = text;
            msg.hidden = !text;
            msg.className = 'rcap-msg' + (ok ? ' rcap-msg--ok' : ' rcap-msg--err');
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (busy) return;
            var email = input.value.trim();
            if (!email || !input.checkValidity()) {
                input.setAttribute('aria-invalid', 'true');
                say(csT('Saisissez une adresse e-mail valide.'), false);
                input.focus();
                return;
            }
            input.removeAttribute('aria-invalid');
            var tel = phone ? phone.value.trim() : '';
            if (tel && !/^\+?[0-9][0-9 ().-]{5,30}$/.test(tel)) {
                phone.setAttribute('aria-invalid', 'true');
                say(csT('Numéro WhatsApp invalide : chiffres uniquement, avec l\'indicatif (ex. +212 6…).'), false);
                phone.focus();
                return;
            }
            if (phone) phone.removeAttribute('aria-invalid');

            // analytics.js ajoute cs_vid / cs_sid au formulaire (phase de capture).
            var fd = new FormData(form);
            var body = {
                email: email,
                slug: opts.slug,
                url: opts.url || null,
                phone: tel || undefined,
                website: fd.get('website') || '',
                cs_vid: fd.get('cs_vid') || undefined,
                cs_sid: fd.get('cs_sid') || undefined
            };

            busy = true;
            btn.disabled = true;
            say(csT('Envoi en cours…'), true);

            fetch(ENDPOINT, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
                credentials: 'same-origin',
                body: JSON.stringify(body)
            })
                .then(function (res) {
                    return res.json().catch(function () { return {}; }).then(function (j) { return { status: res.status, json: j }; });
                })
                .then(function (r) {
                    var j = r.json || {};
                    if (r.status === 429 && !j.message) j.message = csT('Trop de demandes. Réessayez dans quelques minutes.');
                    if (r.status === 419) j.message = csT('La page a expiré. Rechargez-la, puis réessayez.');
                    if (j.success) {
                        form.hidden = true;
                        box.querySelector('.rcap-note').hidden = true;
                        say(j.message || csT('C\'est envoyé !'), true);
                        var dl = box.querySelector('.rcap-dl');
                        if (dl && j.pdf_url && /^https?:\/\//.test(j.pdf_url)) {
                            dl.querySelector('a').href = j.pdf_url;
                            dl.hidden = false;
                        }
                        if (typeof window.csTrack === 'function') {
                            window.csTrack('form_submit', { label: 'rapport-outil:' + opts.slug, kind: 'tool_report' });
                        }
                        if (typeof opts.onSuccess === 'function') opts.onSuccess({ phone: !!tel });
                    } else {
                        say(j.message || csT('L\'envoi a échoué. Réessayez.'), false);
                    }
                })
                .catch(function () { say(csT('Connexion interrompue. Vérifiez votre réseau et réessayez.'), false); })
                .then(function () { busy = false; btn.disabled = false; });
        });
    }

    window.CodeSommetReportCapture = { mount: mount, isReportable: isReportable };
})();
