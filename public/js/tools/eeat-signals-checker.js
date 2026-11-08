/**
 * Vérificateur de signaux E-E-A-T — /tools/eeat-signals-checker
 *
 * Analyse côté serveur (EeatSignalsCheckerTool, API d'exécution /api/v2) ;
 * ce script affiche les vérifications groupées et les signaux trouvés.
 */
(function () {
    'use strict';
    var csT = window.csT || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var T = window.ToolsV2;
    var $ = T.$;
    var esc = T.escapeHtml;
    var GROUPS = [
        { key: 'trust', label: csT('Confiance') },
        { key: 'authority', label: csT('Autorité') },
        { key: 'expertise', label: csT('Expertise') },
        { key: 'experience', label: csT('Expérience') },
        { key: 'content', label: csT('Contenu') }
    ];
    var last = null;

    function link(url) {
        return url ? '<a class="text-[#00AEEF] hover:underline tv-break" href="' + esc(url) + '" target="_blank" rel="noopener nofollow">' + esc(url) + '</a>' : T.badge('muted', csT('Non trouvé'));
    }

    function list(items) {
        return items && items.length ? esc(items.join(', ')) : T.badge('muted', csT('Aucun'));
    }

    function run() {
        var url = T.normalizeUrl($('rt-url').value);
        if (url.error) throw new Error(url.error);
        return window.ToolRuns.start('eeat-signals-checker', { url: url.url }).then(function (data) {
            last = data;
            window.SignalChecks.render('ea', data, GROUPS);
            var s = data.signals;
            var rows = [
                [csT('Page « À propos »'), link(s.aboutUrl)],
                [csT('Page contact'), link(s.contactUrl)],
                [csT('Confidentialité'), link(s.privacyUrl)],
                [csT('Mentions légales / CGV'), link(s.termsUrl)],
                [csT('Réalisations / avis'), link(s.experienceUrl)],
                [csT('Téléphone / e-mail cliquables'), T.fmt(s.phoneLinks) + ' / ' + T.fmt(s.emailLinks)],
                [csT('Type d\'organisation (schema)'), list(s.organizationTypes)],
                [csT('Profils externes'), list(s.profiles)],
                [csT('Domaines cités'), list(s.citedDomains)],
                [csT('Auteur(s)'), list(s.authors)],
                [csT('Publication / mise à jour'), esc((s.dates.published || '—') + ' / ' + (s.dates.modified || '—'))],
                [csT('Type de page'), s.isArticle ? csT('Article') : csT('Page (pas un article)')],
                [csT('Mots visibles'), T.fmt(s.wordCount)]
            ];
            $('ea-signals').innerHTML = T.table([
                { key: 0, label: csT('Signal'), render: function (r) { return esc(r[0]); } },
                { key: 1, label: csT('Trouvé'), render: function (r) { return r[1]; } }
            ], rows);
            return data;
        });
    }

    T.onReady(function () {
        T.register({
            slug: 'eeat-signals-checker',
            usageText: csT('pages analysées'),
            run: run,
            fileHint: function () { return 'eeat'; },
            summary: function () { return last ? window.SignalChecks.text(last, csT('Signaux E-E-A-T')) : ''; },
            rows: function () { return last ? window.SignalChecks.rows(last, GROUPS) : []; }
        });
    });
})();
