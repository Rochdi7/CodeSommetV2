/**
 * Convertisseur de timestamp Unix — /tools/timestamp-converter
 * Timestamp → date et date → timestamp, unité détectée automatiquement.
 * Traitement 100 % local.
 */
(function (root) {
    'use strict';
    var csT = (typeof window !== 'undefined' && window.csT) || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var MAX_LINES = 1000;
    var EN = root.CS_LOCALE === 'en';

    /** Unité d'un timestamp numérique selon son ordre de grandeur. */
    function detectUnit(n) {
        var a = Math.abs(n);
        if (a >= 1e17) return 'ns';
        if (a >= 1e14) return 'us';
        if (a >= 1e11) return 'ms';
        return 's';
    }

    var DIV = { s: 1 / 1000, ms: 1, us: 1000, ns: 1e6 };

    /**
     * Une ligne : timestamp (s, ms, µs, ns) ou date lisible (ISO 8601, RFC 2822…).
     * @returns {{input: string, kind: string, unit?: string, ms: number}|{input: string, error: string}}
     */
    function parseLine(line, forcedUnit) {
        var input = String(line || '').trim();
        if (input === '') return null;
        if (/^-?\d+(\.\d+)?$/.test(input)) {
            var n = parseFloat(input);
            var unit = forcedUnit && forcedUnit !== 'auto' ? forcedUnit : detectUnit(n);
            var ms = n / DIV[unit];
            if (!isFinite(ms) || Math.abs(ms) > 8.64e15) return { input: input, error: csT('Hors de la plage des dates') };
            return { input: input, kind: 'timestamp', unit: unit, ms: Math.round(ms) };
        }
        // « 2026-12-02 10:30 » : séparateur espace accepté comme le T de l'ISO 8601.
        var normalized = /^\d{4}-\d{2}-\d{2} \d{2}:\d{2}/.test(input) ? input.replace(' ', 'T') : input;
        var t = Date.parse(normalized);
        if (isNaN(t)) return { input: input, error: csT('Ni un timestamp ni une date reconnue') };
        return { input: input, kind: 'date', ms: t };
    }

    /** Durée relative lisible (« il y a 3 jours », « dans 2 heures »). */
    function relative(ms, now) {
        var diff = (ms - now) / 1000;
        var a = Math.abs(diff);
        var steps = [[60, 'second', 1], [3600, 'minute', 60], [86400, 'hour', 3600], [2592000, 'day', 86400], [31536000, 'month', 2592000], [Infinity, 'year', 31536000]];
        for (var i = 0; i < steps.length; i++) {
            if (a < steps[i][0]) {
                var v = Math.round(diff / steps[i][2]);
                try { return new Intl.RelativeTimeFormat(EN ? 'en' : 'fr', { numeric: 'auto' }).format(v, steps[i][1]); } catch (e) { return v + ' ' + steps[i][1]; }
            }
        }
        return '';
    }

    function formatIn(ms, timeZone) {
        try {
            return new Intl.DateTimeFormat(EN ? 'en-US' : 'fr-FR', { timeZone: timeZone || undefined, year: 'numeric', month: 'long', day: 'numeric', weekday: 'long', hour: '2-digit', minute: '2-digit', second: '2-digit', timeZoneName: 'short' }).format(new Date(ms));
        } catch (e) {
            return new Date(ms).toString();
        }
    }

    function convert(text, o) {
        o = o || {};
        var now = o.now || Date.now();
        var lines = String(text || '').split(/\r?\n/).filter(function (l) { return l.trim() !== ''; });
        if (lines.length > MAX_LINES) throw new Error(csT('Maximum {n} lignes.', { n: MAX_LINES }));
        return lines.map(function (l) {
            var p = parseLine(l, o.unit);
            if (p.error) return p;
            var d = new Date(p.ms);
            return {
                input: p.input, kind: p.kind, unit: p.unit || '',
                seconds: Math.floor(p.ms / 1000), milliseconds: p.ms,
                iso: d.toISOString(), utc: d.toUTCString(),
                local: formatIn(p.ms, o.timeZone), relative: relative(p.ms, now)
            };
        });
    }

    if (typeof module !== 'undefined' && module.exports) { module.exports = { detectUnit: detectUnit, parseLine: parseLine, convert: convert }; }
    if (typeof root.document === 'undefined' || !root.ToolsV2) return;

    var T = root.ToolsV2;
    var $ = T.$;
    var esc = T.escapeHtml;
    var last = null;
    var UNIT = { s: 's', ms: 'ms', us: 'µs', ns: 'ns' };

    function run() {
        var text = $('ts-input').value;
        if (!text.trim()) throw new Error(csT('Saisissez un timestamp ou une date.'));
        var tz = $('ts-zone').value;
        last = convert(text, { unit: $('ts-unit').value, timeZone: tz === 'local' ? '' : tz });
        $('ts-table').innerHTML = T.table([
            { key: 'input', label: csT('Entrée'), render: function (r) { return '<span class="tv-mono tv-break">' + esc(r.input) + '</span>' + (r.unit ? '<div class="text-xs text-gray-500">' + csT('timestamp en {u}', { u: UNIT[r.unit] }) + '</div>' : ''); } },
            { key: 'seconds', label: 'Timestamp', render: function (r) { return r.error ? T.badge('fail', r.error) : '<span class="tv-mono">' + r.seconds + '</span><div class="text-xs text-gray-500 tv-mono">' + r.milliseconds + ' ms</div>'; } },
            { key: 'iso', label: csT('Date (ISO 8601, UTC)'), render: function (r) { return r.error ? '' : '<span class="tv-mono tv-break">' + esc(r.iso) + '</span>'; } },
            { key: 'local', label: csT('Date dans le fuseau choisi'), render: function (r) { return r.error ? '' : esc(r.local) + '<div class="text-xs text-gray-500">' + esc(r.relative) + '</div>'; } }
        ], last, csT('Aucune ligne convertie.'));
        return last;
    }

    function tick() {
        var now = Date.now();
        $('ts-now').textContent = Math.floor(now / 1000);
    }

    T.onReady(function () {
        tick();
        setInterval(tick, 1000);
        $('ts-insert-now').addEventListener('click', function () {
            var input = $('ts-input');
            input.value = (input.value.trim() ? input.value.replace(/\s+$/, '') + '\n' : '') + Math.floor(Date.now() / 1000);
        });
        T.register({
            slug: 'timestamp-converter',
            usageText: csT('dates converties'),
            run: run,
            fileHint: function () { return 'timestamps'; },
            summary: function () {
                return last ? last.map(function (r) { return r.input + ' → ' + (r.error ? r.error : r.seconds + ' | ' + r.iso + ' | ' + r.local); }).join('\n') : '';
            },
            rows: function () {
                return last ? last.map(function (r) { return { entree: r.input, timestamp_s: r.error ? '' : r.seconds, timestamp_ms: r.error ? '' : r.milliseconds, iso_8601: r.iso || '', date: r.local || '', erreur: r.error || '' }; }) : [];
            }
        });
    });
})(typeof window !== 'undefined' ? window : globalThis);
