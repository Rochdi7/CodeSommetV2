/**
 * Comparateur de textes — /tools/text-compare
 * Différences ligne par ligne ou mot par mot (algorithme de Myers).
 * Traitement 100 % local : aucun texte n'est envoyé au serveur.
 */
(function (root) {
    'use strict';
    var csT = (typeof window !== 'undefined' && window.csT) || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var MAX_TOKENS = 60000;
    var MAX_EDITS = 2500; // au-delà, le bloc central est affiché comme remplacé

    function tokenize(text, mode) {
        text = String(text || '').replace(/\r\n?/g, '\n');
        if (mode === 'word') return text.split(/(\s+)/).filter(function (t) { return t !== ''; });
        if (text === '') return [];
        return text.split('\n');
    }

    function keyOf(token, o) {
        var k = token;
        if (o.ignoreSpace) k = k.replace(/\s+/g, ' ').trim();
        if (o.ignoreCase) k = k.toLowerCase();
        return k;
    }

    /** Myers O(ND) sur deux tableaux de clés ; renvoie null si la limite d'éditions est dépassée. */
    function myers(a, b, limit) {
        var n = a.length, m = b.length;
        var max = Math.min(n + m, limit);
        var off = max + 1;
        var v = new Int32Array(2 * max + 3);
        var trace = [];
        for (var d = 0; d <= max; d++) {
            trace.push(v.slice(off - d - 1, off + d + 2));
            for (var k = -d; k <= d; k += 2) {
                var x = (k === -d || (k !== d && v[off + k - 1] < v[off + k + 1])) ? v[off + k + 1] : v[off + k - 1] + 1;
                var y = x - k;
                while (x < n && y < m && a[x] === b[y]) { x++; y++; }
                v[off + k] = x;
                if (x >= n && y >= m) return backtrack(trace, n, m);
            }
        }
        return null;
    }

    function backtrack(trace, n, m) {
        var ops = [];
        var x = n, y = m;
        for (var d = trace.length - 1; d >= 0; d--) {
            var t = trace[d];
            var at = function (k) { return t[k + d + 1]; };
            var k = x - y;
            var prevK = (k === -d || (k !== d && at(k - 1) < at(k + 1))) ? k + 1 : k - 1;
            var prevX = d === 0 ? 0 : at(prevK);
            var prevY = d === 0 ? 0 : prevX - prevK;
            while (x > prevX && y > prevY) { ops.push({ t: '=', a: x - 1, b: y - 1 }); x--; y--; }
            if (d > 0) {
                if (x === prevX) ops.push({ t: '+', b: y - 1 });
                else ops.push({ t: '-', a: x - 1 });
            }
            x = prevX; y = prevY;
        }
        return ops.reverse();
    }

    /** Diff de deux listes de clés : préfixe/suffixe communs retirés avant Myers. */
    function diffKeys(a, b) {
        var start = 0;
        while (start < a.length && start < b.length && a[start] === b[start]) start++;
        var endA = a.length, endB = b.length;
        while (endA > start && endB > start && a[endA - 1] === b[endB - 1]) { endA--; endB--; }
        var ops = [];
        var i;
        for (i = 0; i < start; i++) ops.push({ t: '=', a: i, b: i });
        var midA = a.slice(start, endA), midB = b.slice(start, endB);
        var mid = myers(midA, midB, MAX_EDITS);
        var approx = false;
        if (!mid) {
            approx = true;
            mid = [];
            for (i = 0; i < midA.length; i++) mid.push({ t: '-', a: i });
            for (i = 0; i < midB.length; i++) mid.push({ t: '+', b: i });
        }
        mid.forEach(function (op) {
            ops.push({ t: op.t, a: op.a === undefined ? undefined : op.a + start, b: op.b === undefined ? undefined : op.b + start });
        });
        for (i = 0; i < a.length - endA; i++) ops.push({ t: '=', a: endA + i, b: endB + i });
        return { ops: ops, approx: approx };
    }

    /**
     * @param {string} left   texte d'origine
     * @param {string} right  texte modifié
     * @param {{mode?: string, ignoreCase?: boolean, ignoreSpace?: boolean}} o
     */
    function compare(left, right, o) {
        o = o || {};
        var mode = o.mode === 'word' ? 'word' : 'line';
        var ta = tokenize(left, mode), tb = tokenize(right, mode);
        if (ta.length > MAX_TOKENS || tb.length > MAX_TOKENS) throw new Error(csT('Texte trop long : {n} éléments maximum par texte.', { n: MAX_TOKENS }));
        var ka = ta.map(function (t) { return keyOf(t, o); });
        var kb = tb.map(function (t) { return keyOf(t, o); });
        var res = diffKeys(ka, kb);
        var stats = { added: 0, removed: 0, same: 0 };
        var ops = res.ops.map(function (op) {
            if (op.t === '=') stats.same++;
            else if (op.t === '+') stats.added++;
            else stats.removed++;
            return { t: op.t, a: op.a, b: op.b, text: op.t === '+' ? tb[op.b] : ta[op.a] };
        });
        if (mode === 'word') {
            // Les espaces ne comptent pas dans les statistiques mot à mot.
            stats = { added: 0, removed: 0, same: 0 };
            ops.forEach(function (op) { if (/\S/.test(op.text)) stats[op.t === '=' ? 'same' : (op.t === '+' ? 'added' : 'removed')]++; });
        }
        var total = (stats.same * 2) + stats.added + stats.removed;
        return {
            mode: mode, ops: ops, stats: stats, approx: res.approx,
            identical: stats.added === 0 && stats.removed === 0,
            similarity: total ? Math.round((stats.same * 2 / total) * 1000) / 10 : 100
        };
    }

    /** Texte au format diff unifié simplifié (préfixes « - », « + », « 2 espaces »). */
    function unified(result) {
        if (result.mode === 'word') {
            return result.ops.map(function (op) { return op.t === '=' ? op.text : (op.t === '+' ? '{+' + op.text + '+}' : '[-' + op.text + '-]'); }).join('');
        }
        return result.ops.map(function (op) { return (op.t === '=' ? '  ' : op.t + ' ') + op.text; }).join('\n');
    }

    if (typeof module !== 'undefined' && module.exports) { module.exports = { compare: compare, unified: unified, tokenize: tokenize }; }
    if (typeof root.document === 'undefined' || !root.ToolsV2) return;

    var T = root.ToolsV2;
    var $ = T.$;
    var esc = T.escapeHtml;
    var last = null;
    var DEL = 'background:#FEE2E2;color:#991B1B;text-decoration:line-through;border-radius:3px';
    var INS = 'background:#DCFCE7;color:#166534;text-decoration:none;border-radius:3px';

    function options() {
        return { mode: $('tc-mode').value, ignoreCase: $('tc-case').checked, ignoreSpace: $('tc-space').checked };
    }

    /** Surlignage mot à mot à l'intérieur d'une ligne modifiée. */
    function inlinePair(oldLine, newLine, o) {
        if (oldLine.length + newLine.length > 4000) return null;
        var r = compare(oldLine, newLine, { mode: 'word', ignoreCase: o.ignoreCase, ignoreSpace: false });
        var left = '', right = '';
        r.ops.forEach(function (op) {
            if (op.t === '=') { left += esc(op.text); right += esc(op.text); }
            else if (op.t === '-') left += '<del style="' + DEL + '">' + esc(op.text) + '</del>';
            else right += '<ins style="' + INS + '">' + esc(op.text) + '</ins>';
        });
        return { left: left, right: right };
    }

    function renderLines(result, o) {
        var rows = [];
        var ops = result.ops;
        var i = 0;
        while (i < ops.length) {
            if (ops[i].t === '=') { rows.push({ t: '=', a: ops[i].a, b: ops[i].b, html: esc(ops[i].text) }); i++; continue; }
            var dels = [], adds = [];
            while (i < ops.length && ops[i].t !== '=') { (ops[i].t === '-' ? dels : adds).push(ops[i]); i++; }
            var pairs = Math.min(dels.length, adds.length);
            var j;
            var delRows = [], addRows = [];
            for (j = 0; j < dels.length; j++) {
                var p = j < pairs ? inlinePair(dels[j].text, adds[j].text, o) : null;
                delRows.push({ t: '-', a: dels[j].a, html: p ? p.left : esc(dels[j].text) });
                if (j < pairs) addRows.push({ t: '+', b: adds[j].b, html: p ? p.right : esc(adds[j].text) });
            }
            for (j = pairs; j < adds.length; j++) addRows.push({ t: '+', b: adds[j].b, html: esc(adds[j].text) });
            rows = rows.concat(delRows, addRows);
        }
        var bg = { '=': '', '-': 'background:#FEF2F2', '+': 'background:#F0FDF4' };
        var sign = { '=': ' ', '-': '−', '+': '+' };
        var html = rows.map(function (r) {
            return '<tr style="' + bg[r.t] + '">'
                + '<td class="px-2 text-right text-xs text-gray-400 tv-select-none" style="width:1%;white-space:nowrap;vertical-align:top">' + (r.a === undefined ? '' : r.a + 1) + '</td>'
                + '<td class="px-2 text-right text-xs text-gray-400 tv-select-none" style="width:1%;white-space:nowrap;vertical-align:top">' + (r.b === undefined ? '' : r.b + 1) + '</td>'
                + '<td class="px-2 text-xs font-bold tv-select-none" style="width:1%;vertical-align:top;color:' + (r.t === '-' ? '#B91C1C' : (r.t === '+' ? '#15803D' : '#9CA3AF')) + '">' + sign[r.t] + '</td>'
                + '<td class="px-2 tv-mono text-sm" style="white-space:pre-wrap;word-break:break-word">' + (r.html || '&nbsp;') + '</td></tr>';
        }).join('');
        return '<div style="overflow-x:auto"><table class="w-full" style="border-collapse:collapse">' + html + '</table></div>';
    }

    function renderWords(result) {
        return '<div class="p-4 tv-mono text-sm leading-relaxed" style="white-space:pre-wrap;word-break:break-word">' + result.ops.map(function (op) {
            if (op.t === '=') return esc(op.text);
            return op.t === '-' ? '<del style="' + DEL + '">' + esc(op.text) + '</del>' : '<ins style="' + INS + '">' + esc(op.text) + '</ins>';
        }).join('') + '</div>';
    }

    function run() {
        var left = $('tc-left').value, right = $('tc-right').value;
        if (!left.trim() && !right.trim()) throw new Error(csT('Collez les deux textes à comparer.'));
        var o = options();
        last = compare(left, right, o);
        T.stat('tc-stat-added', last.stats.added);
        T.stat('tc-stat-removed', last.stats.removed);
        T.stat('tc-stat-same', last.stats.same);
        T.stat('tc-stat-similarity', String(last.similarity).replace('.', ',') + ' %');
        var note = $('tc-note');
        if (last.identical) {
            note.textContent = csT('Les deux textes sont identiques (avec les options choisies).');
            note.classList.remove('hidden');
        } else if (last.approx) {
            note.textContent = csT('Textes très différents : la partie centrale est affichée comme entièrement remplacée.');
            note.classList.remove('hidden');
        } else {
            note.classList.add('hidden');
        }
        $('tc-diff').innerHTML = last.mode === 'word' ? renderWords(last) : renderLines(last, o);
        return last;
    }

    T.onReady(function () {
        $('tc-swap').addEventListener('click', function () {
            var l = $('tc-left').value;
            $('tc-left').value = $('tc-right').value;
            $('tc-right').value = l;
        });
        T.register({
            slug: 'text-compare',
            usageText: csT('textes comparés'),
            run: run,
            fileHint: function () { return 'comparaison'; },
            summary: function () { return last ? unified(last) : ''; },
            rows: function () {
                return last ? last.ops.map(function (op) {
                    return { type: op.t === '=' ? 'identique' : (op.t === '+' ? 'ajout' : 'suppression'), position_a: op.a === undefined ? '' : op.a + 1, position_b: op.b === undefined ? '' : op.b + 1, texte: op.text };
                }) : [];
            }
        });
    });
})(typeof window !== 'undefined' ? window : globalThis);
