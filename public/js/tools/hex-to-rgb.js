/**
 * Convertisseur HEX ↔ RGB — /tools/hex-to-rgb
 * HEX, RGB(A), HSL(A) et CMJN, avec contraste WCAG. Traitement 100 % local.
 */
(function (root) {
    'use strict';
    var csT = (typeof window !== 'undefined' && window.csT) || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var MAX_LINES = 500;

    function clamp(n, lo, hi) { return Math.min(hi, Math.max(lo, n)); }
    function round(n, d) { var f = Math.pow(10, d || 0); return Math.round(n * f) / f; }

    function hslToRgb(h, s, l) {
        h = ((h % 360) + 360) % 360; s /= 100; l /= 100;
        var c = (1 - Math.abs(2 * l - 1)) * s, x = c * (1 - Math.abs((h / 60) % 2 - 1)), m = l - c / 2;
        var p = h < 60 ? [c, x, 0] : h < 120 ? [x, c, 0] : h < 180 ? [0, c, x] : h < 240 ? [0, x, c] : h < 300 ? [x, 0, c] : [c, 0, x];
        return p.map(function (v) { return Math.round((v + m) * 255); });
    }

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        var max = Math.max(r, g, b), min = Math.min(r, g, b), l = (max + min) / 2, h = 0, s = 0, d = max - min;
        if (d) {
            s = d / (1 - Math.abs(2 * l - 1));
            h = max === r ? ((g - b) / d) % 6 : max === g ? (b - r) / d + 2 : (r - g) / d + 4;
            h *= 60; if (h < 0) h += 360;
        }
        return [Math.round(h), Math.round(s * 100), Math.round(l * 100)];
    }

    function rgbToCmyk(r, g, b) {
        var k = 1 - Math.max(r, g, b) / 255;
        if (k >= 1) return [0, 0, 0, 100];
        return [r, g, b].map(function (v) { return Math.round((1 - v / 255 - k) / (1 - k) * 100); }).concat([Math.round(k * 100)]);
    }

    /** Luminance relative WCAG 2.x. */
    function luminance(rgb) {
        var c = rgb.map(function (v) { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); });
        return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
    }

    function contrast(a, b) {
        var la = luminance(a), lb = luminance(b);
        return round((Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05), 2);
    }

    function num(v, max) {
        v = String(v).trim();
        return /%$/.test(v) ? parseFloat(v) / 100 * max : parseFloat(v);
    }

    /** Couleur saisie → {r, g, b, a} ou null. */
    function parse(input) {
        var s = String(input || '').trim().toLowerCase().replace(/;$/, '');
        var m;
        if ((m = /^#?([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/.exec(s))) {
            var h = m[1];
            if (h.length <= 4) h = h.split('').map(function (c) { return c + c; }).join('');
            return { r: parseInt(h.slice(0, 2), 16), g: parseInt(h.slice(2, 4), 16), b: parseInt(h.slice(4, 6), 16), a: h.length === 8 ? parseInt(h.slice(6, 8), 16) / 255 : 1 };
        }
        if ((m = /^rgba?\(\s*([^)]+)\)$/.exec(s)) || (m = /^(\d{1,3}\s*[,\s]\s*\d{1,3}\s*[,\s]\s*\d{1,3})$/.exec(s))) {
            var p = m[1].split(/\s*[,\/]\s*|\s+/).filter(Boolean);
            if (p.length < 3 || p.length > 4) return null;
            var rgb = p.slice(0, 3).map(function (v) { return num(v, 255); });
            if (rgb.some(function (v) { return isNaN(v) || v < 0 || v > 255; })) return null;
            var a = p[3] !== undefined ? num(p[3], 1) : 1;
            if (isNaN(a) || a < 0 || a > 1) return null;
            return { r: Math.round(rgb[0]), g: Math.round(rgb[1]), b: Math.round(rgb[2]), a: round(a, 2) };
        }
        if ((m = /^hsla?\(\s*([^)]+)\)$/.exec(s))) {
            var q = m[1].split(/\s*[,\/]\s*|\s+/).filter(Boolean);
            if (q.length < 3 || q.length > 4) return null;
            var hh = parseFloat(q[0]), ss = parseFloat(q[1]), ll = parseFloat(q[2]);
            if ([hh, ss, ll].some(isNaN) || ss < 0 || ss > 100 || ll < 0 || ll > 100) return null;
            var c = hslToRgb(hh, ss, ll);
            var al = q[3] !== undefined ? num(q[3], 1) : 1;
            if (isNaN(al) || al < 0 || al > 1) return null;
            return { r: c[0], g: c[1], b: c[2], a: round(al, 2) };
        }
        return null;
    }

    function hex2(n) { return ('0' + clamp(Math.round(n), 0, 255).toString(16)).slice(-2).toUpperCase(); }

    /** Toutes les notations d'une couleur. */
    function convert(input) {
        var c = parse(input);
        if (!c) return { input: String(input).trim(), error: csT('Couleur non reconnue') };
        var hsl = rgbToHsl(c.r, c.g, c.b), cmyk = rgbToCmyk(c.r, c.g, c.b), rgb = [c.r, c.g, c.b];
        var alpha = c.a < 1;
        var ad = round(c.a, 2);
        return {
            input: String(input).trim(),
            hex: '#' + hex2(c.r) + hex2(c.g) + hex2(c.b) + (alpha ? hex2(c.a * 255) : ''),
            rgb: alpha ? 'rgba(' + c.r + ', ' + c.g + ', ' + c.b + ', ' + ad + ')' : 'rgb(' + c.r + ', ' + c.g + ', ' + c.b + ')',
            hsl: alpha ? 'hsla(' + hsl[0] + ', ' + hsl[1] + '%, ' + hsl[2] + '%, ' + ad + ')' : 'hsl(' + hsl[0] + ', ' + hsl[1] + '%, ' + hsl[2] + '%)',
            cmyk: 'cmyk(' + cmyk.join('%, ') + '%)',
            values: { r: c.r, g: c.g, b: c.b, a: ad },
            contrastWhite: contrast(rgb, [255, 255, 255]),
            contrastBlack: contrast(rgb, [0, 0, 0])
        };
    }

    function convertAll(text) {
        var lines = String(text || '').split(/\r?\n/).map(function (l) { return l.trim(); }).filter(Boolean);
        if (lines.length > MAX_LINES) throw new Error(csT('Maximum {n} lignes.', { n: MAX_LINES }));
        return lines.map(convert);
    }

    if (typeof module !== 'undefined' && module.exports) { module.exports = { parse: parse, convert: convert, convertAll: convertAll, contrast: contrast }; }
    if (typeof root.document === 'undefined' || !root.ToolsV2) return;

    var T = root.ToolsV2;
    var $ = T.$;
    var esc = T.escapeHtml;
    var last = null;

    function wcag(ratio) {
        if (ratio >= 7) return T.badge('pass', 'AAA ' + String(ratio).replace('.', ','));
        if (ratio >= 4.5) return T.badge('pass', 'AA ' + String(ratio).replace('.', ','));
        if (ratio >= 3) return T.badge('warn', csT('AA grand texte') + ' ' + String(ratio).replace('.', ','));
        return T.badge('fail', String(ratio).replace('.', ','));
    }

    function run() {
        var text = $('hr-input').value;
        if (!text.trim()) throw new Error(csT('Saisissez au moins un code couleur.'));
        last = convertAll(text);
        $('hr-table').innerHTML = T.table([
            { key: 'swatch', label: '', render: function (r) { return r.error ? '' : '<span aria-hidden="true" style="display:inline-block;width:40px;height:40px;border-radius:8px;border:1px solid #E5E7EB;background:' + esc(r.rgb) + '"></span>'; } },
            { key: 'input', label: csT('Entrée'), render: function (r) { return '<span class="tv-mono tv-break">' + esc(r.input) + '</span>'; } },
            { key: 'hex', label: 'HEX / RGB', render: function (r) { return r.error ? T.badge('fail', r.error) : '<div class="tv-mono">' + esc(r.hex) + '</div><div class="tv-mono">' + esc(r.rgb) + '</div>'; } },
            { key: 'hsl', label: csT('HSL / CMJN'), render: function (r) { return r.error ? '' : '<div class="tv-mono text-sm">' + esc(r.hsl) + '</div><div class="tv-mono text-sm text-gray-500">' + esc(r.cmyk) + '</div>'; } },
            { key: 'contrast', label: csT('Contraste texte blanc / noir'), render: function (r) { return r.error ? '' : wcag(r.contrastWhite) + ' ' + wcag(r.contrastBlack); } }
        ], last, csT('Aucune couleur convertie.'));
        return last;
    }

    T.onReady(function () {
        $('hr-picker').addEventListener('input', function () {
            var input = $('hr-input');
            input.value = (input.value.trim() ? input.value.replace(/\s+$/, '') + '\n' : '') + $('hr-picker').value.toUpperCase();
        });
        T.register({
            slug: 'hex-to-rgb',
            usageText: csT('couleurs converties'),
            run: run,
            fileHint: function () { return 'couleurs'; },
            summary: function () {
                return last ? last.map(function (r) { return r.error ? r.input + ' : ' + r.error : [r.hex, r.rgb, r.hsl, r.cmyk].join(' | '); }).join('\n') : '';
            },
            rows: function () {
                return last ? last.map(function (r) { return { entree: r.input, hex: r.hex || '', rgb: r.rgb || '', hsl: r.hsl || '', cmjn: r.cmyk || '', contraste_blanc: r.contrastWhite || '', contraste_noir: r.contrastBlack || '', erreur: r.error || '' }; }) : [];
            }
        });
    });
})(typeof window !== 'undefined' ? window : globalThis);
