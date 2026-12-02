/**
 * Encodeur / décodeur URL — /tools/url-encoder
 * Encodage pourcent (RFC 3986), décodage et décomposition d'URL.
 * Traitement 100 % local.
 */
(function (root) {
    'use strict';
    var csT = (typeof window !== 'undefined' && window.csT) || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var MAX_CHARS = 2000000;

    /** encodeURIComponent strict RFC 3986 (encode aussi ! ' ( ) *). */
    function encodeStrict(s) {
        return encodeURIComponent(s).replace(/[!'()*]/g, function (c) { return '%' + c.charCodeAt(0).toString(16).toUpperCase(); });
    }

    /** Décodage tolérant : les séquences % invalides sont laissées telles quelles. */
    function decodeLoose(s, plus) {
        if (plus) s = s.replace(/\+/g, ' ');
        try { return decodeURIComponent(s); } catch (e) {
            return s.replace(/(%[0-9a-f]{2})+/gi, function (seq) { try { return decodeURIComponent(seq); } catch (x) { return seq; } });
        }
    }

    /**
     * @param {string} text
     * @param {{mode: string, perLine?: boolean, plus?: boolean}} o
     *   mode : component | full | decode
     */
    function transform(text, o) {
        text = String(text || '');
        if (text.length > MAX_CHARS) throw new Error(csT('Texte trop long (2 millions de caractères maximum).'));
        var one = function (s) {
            if (o.mode === 'decode') return decodeLoose(s, o.plus);
            if (o.mode === 'full') return encodeURI(s);
            var out = encodeStrict(s);
            return o.plus ? out.replace(/%20/g, '+') : out;
        };
        return o.perLine ? text.split(/\r?\n/).map(one).join('\n') : one(text);
    }

    /** Décompose une URL : protocole, hôte, chemin, paramètres décodés, ancre. */
    function parts(input) {
        var s = String(input || '').trim();
        if (!/^[a-z][a-z0-9+.-]*:\/\//i.test(s) || /\s/.test(s)) return null;
        var u;
        try { u = new URL(s); } catch (e) { return null; }
        var params = [];
        u.searchParams.forEach(function (v, k) { params.push({ key: k, value: v }); });
        return { protocol: u.protocol.replace(':', ''), host: u.host, path: decodeLoose(u.pathname), params: params, hash: u.hash ? decodeLoose(u.hash.slice(1)) : '' };
    }

    if (typeof module !== 'undefined' && module.exports) { module.exports = { transform: transform, parts: parts, encodeStrict: encodeStrict, decodeLoose: decodeLoose }; }
    if (typeof root.document === 'undefined' || !root.ToolsV2) return;

    var T = root.ToolsV2;
    var $ = T.$;
    var esc = T.escapeHtml;
    var last = null;

    function run() {
        var text = $('uc-input').value;
        if (!text) throw new Error(csT('Collez un texte ou une URL.'));
        var o = { mode: $('uc-mode').value, perLine: $('uc-lines').checked, plus: $('uc-plus').checked };
        var output = transform(text, o);
        var p = o.perLine ? null : (parts(text) || parts(output));
        last = { input: text, output: output, mode: o.mode, parts: p };
        $('uc-output').value = output;
        var box = $('uc-parts');
        if (p) {
            var rows = [
                { k: csT('Protocole'), v: p.protocol }, { k: csT('Hôte'), v: p.host }, { k: csT('Chemin'), v: p.path }
            ].concat(p.params.map(function (x) { return { k: '?' + x.key, v: x.value }; }));
            if (p.hash) rows.push({ k: '#', v: p.hash });
            box.innerHTML = '<h3 class="text-base font-semibold text-gray-900 mb-2">' + csT('Décomposition de l\'URL') + '</h3>' + T.table([
                { key: 'k', label: csT('Élément'), render: function (r) { return '<span class="tv-mono">' + esc(r.k) + '</span>'; } },
                { key: 'v', label: csT('Valeur décodée'), render: function (r) { return '<span class="tv-mono tv-break">' + esc(r.v) + '</span>'; } }
            ], rows, '');
            box.classList.remove('hidden');
        } else {
            box.innerHTML = '';
            box.classList.add('hidden');
        }
        return last;
    }

    T.onReady(function () {
        $('uc-swap').addEventListener('click', function () {
            $('uc-input').value = $('uc-output').value;
            $('uc-mode').value = $('uc-mode').value === 'decode' ? 'component' : 'decode';
        });
        T.register({
            slug: 'url-encoder',
            usageText: csT('URL encodées ou décodées'),
            run: run,
            fileHint: function () { return 'url-encodee'; },
            summary: function () { return last ? last.output : ''; },
            rows: function () {
                if (!last) return [];
                var a = last.input.split(/\r?\n/), b = last.output.split(/\r?\n/);
                return a.length === b.length ? a.map(function (x, i) { return { entree: x, sortie: b[i] }; }) : [{ entree: last.input, sortie: last.output }];
            }
        });
    });
})(typeof window !== 'undefined' ? window : globalThis);
