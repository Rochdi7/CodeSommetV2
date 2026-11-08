/**
 * Testeur robots.txt — /tools/robots-txt-tester
 */
(function () {
    'use strict';
    var csT = window.csT || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var T = window.ToolsV2;
    var $ = T.$;
    var esc = T.escapeHtml;
    var last = null;

    function agents() {
        var list = [];
        document.querySelectorAll('input[name="agents"]:checked').forEach(function (cb) { list.push(cb.value); });
        var custom = $('rt-custom').value.trim();
        if (custom) list.push(custom);
        return list;
    }

    function run() {
        var site = $('rt-site').value.trim();
        var content = $('rt-content').value;
        if (!site && !content.trim()) throw new Error(csT('Indiquez l\'adresse du site ou collez le contenu d\'un robots.txt.'));
        var payload = { content: content, urls: $('rt-urls').value, agents: agents() };
        if (site) {
            var parsed = T.normalizeUrl(site);
            if (parsed.error) throw new Error(parsed.error);
            payload.site = parsed.url;
        }
        if (!payload.agents.length) throw new Error(csT('Cochez au moins un robot.'));
        return T.call('robots-txt-tester', payload).then(render);
    }

    function render(data) {
        last = data;
        T.stat('rt-stat-urls', data.summary.urls);
        T.stat('rt-stat-blocked', data.summary.blocked);
        T.stat('rt-stat-groups', data.summary.groups);
        T.stat('rt-stat-warnings', data.summary.warnings);

        var src = $('rt-source');
        if (data.fetched) {
            var f = data.fetched;
            src.classList.remove('hidden');
            src.innerHTML = f.error
                ? T.badge('warn', 'robots.txt : ' + f.error + (f.status ? ' (HTTP ' + f.status + ')' : '')) + ' <span class="ml-2">' + csT('Aucune règle appliquée : tout est permis.') + '</span>'
                : f.status === 200
                    ? T.badge('ok', csT('robots.txt récupéré')) + ' <span class="ml-2">' + esc(f.url) + ' · ' + csT('{n} octets', { n: T.fmt(data.content.length) }) + ' · ' + f.timeMs + ' ms</span>'
                    : T.badge(f.status >= 500 ? 'fail' : 'warn', 'HTTP ' + f.status) + ' <span class="ml-2">' + (f.status === 404 ? csT('Fichier absent : tout est permis.') : csT('Google traite une erreur serveur comme un blocage total.')) + '</span>';
        } else {
            src.classList.remove('hidden');
            src.innerHTML = T.badge('info', csT('Contenu collé')) + ' <span class="ml-2">' + csT('{n} octets', { n: T.fmt(data.content.length) }) + '</span>';
        }

        var columns = [{ key: 'url', label: 'URL', cls: 'tv-break', render: function (r) {
            return '<span class="text-gray-900">' + esc(r.url) + '</span>' + (r.sameHost ? '' : '<div class="text-xs text-orange-600">' + csT('Hôte différent du site testé') + '</div>');
        } }];
        data.agents.forEach(function (a) {
            columns.push({ key: a.token, label: a.token === '*' ? csT('Tous (*)') : a.token, render: function (r) {
                var d = r.agents[a.token];
                return T.badge(d.allowed ? 'ok' : 'fail', d.allowed ? csT('Autorisée') : csT('Bloquée')) +
                    '<div class="text-xs text-gray-500 mt-1 tv-mono">' + (d.rule ? esc(d.rule) : csT('aucune règle')) + '</div>' +
                    '<div class="text-xs text-gray-400">' + (d.source === 'specific' ? csT('groupe dédié') : d.source === 'wildcard' ? csT('groupe *') : '') + '</div>';
            } });
        });
        $('rt-table').innerHTML = T.table(columns, data.results, csT('Aucune URL testée.'));

        var groups = data.inspection.groups;
        $('rt-groups').innerHTML = groups.length ? groups.map(function (g) {
            return '<div class="rounded-lg border border-gray-100 p-3"><div class="font-semibold text-gray-900">User-agent : ' + g.agents.map(esc).join(', ') + '</div>' +
                '<ul class="mt-1 tv-mono text-xs text-gray-700 space-y-0.5">' +
                (g.rules.length ? g.rules.map(function (r) { return '<li>' + (r.allow ? '<span class="text-green-700">Allow</span>' : '<span class="text-red-700">Disallow</span>') + ': ' + esc(r.pattern || csT('(vide)')) + '</li>'; }).join('') : '<li class="text-gray-400">' + csT('aucune règle') + '</li>') +
                (g.crawlDelay ? '<li class="text-gray-500">Crawl-delay: ' + esc(g.crawlDelay) + '</li>' : '') + '</ul></div>';
        }).join('') : '<p class="text-gray-500">' + csT('Aucun groupe User-agent trouvé.') + '</p>';
        var sm = data.inspection.sitemaps;
        $('rt-sitemaps').innerHTML = sm.length ? '<div class="font-semibold text-gray-900 mb-1">' + csT('Sitemaps déclarés') + '</div><ul class="space-y-0.5">' + sm.map(function (s) { return '<li class="tv-break text-gray-700">' + esc(s) + '</li>'; }).join('') + '</ul>' : '<p class="text-gray-500">' + csT('Aucun sitemap déclaré (ligne « Sitemap: » recommandée).') + '</p>';

        var w = data.inspection.warnings;
        $('rt-warnings').innerHTML = w.length ? T.checks(w.map(function (m) { return { status: 'warn', title: m }; })) : T.checks([{ status: 'pass', title: csT('Aucun problème de syntaxe détecté') }]);
        $('rt-raw').textContent = data.content || csT('(vide)');
        return data;
    }

    T.onReady(function () {
        T.register({
            slug: 'robots-txt-tester',
            usageText: csT('tests effectués'),
            run: run,
            target: function () { return $('rt-site').value.trim(); },
            fileHint: function () { return $('rt-site').value.trim() || 'colle'; },
            summary: function () {
                var lines = [csT('Test robots.txt') + (last.site ? ' — ' + last.site : ''), csT('{u} URL × {a} robots, {b} blocage(s)', { u: last.summary.urls, a: last.summary.agents, b: last.summary.blocked }), ''];
                last.results.forEach(function (r) {
                    lines.push(r.url);
                    last.agents.forEach(function (a) { var d = r.agents[a.token]; lines.push('  ' + a.token + ' : ' + (d.allowed ? csT('autorisée') : csT('BLOQUÉE')) + (d.rule ? ' (' + d.rule + ')' : '')); });
                });
                if (last.inspection.warnings.length) lines.push('', csT('Avertissements :'), last.inspection.warnings.map(function (x) { return '- ' + x; }).join('\n'));
                return lines.join('\n');
            },
            rows: function () {
                var rows = [];
                last.results.forEach(function (r) {
                    last.agents.forEach(function (a) {
                        var d = r.agents[a.token];
                        rows.push({ url: r.url, agent: a.token, allowed: d.allowed ? csT('oui') : csT('non'), rule: d.rule || '', source: d.source });
                    });
                });
                return rows;
            }
        });
    });
})();
