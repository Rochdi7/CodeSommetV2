/**
 * Convertir SVG en PNG — /tools/svg-to-png
 * Rendu du SVG par le navigateur dans un canvas, à la taille choisie :
 * aucun fichier n'est envoyé au serveur.
 */
(function (root) {
    'use strict';
    var csT = (typeof window !== 'undefined' && window.csT) || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var MAX_FILES = 30;
    var MAX_BYTES = 10 * 1024 * 1024;
    var MAX_SIDE = 8192;
    var DEFAULT_SIDE = 512;
    var EXT = { 'image/png': 'png', 'image/jpeg': 'jpg', 'image/webp': 'webp' };

    function rootTag(svg) {
        var m = /<svg\b[^>]*>/i.exec(String(svg || ''));
        return m ? m[0] : null;
    }

    function attr(tag, name) {
        var m = new RegExp('\\s' + name + '\\s*=\\s*(["\'])(.*?)\\1', 'i').exec(tag);
        return m ? m[2].trim() : null;
    }

    /** Longueur SVG en pixels (px, pt, cm, mm, in ; % et em ignorés). */
    function toPx(value) {
        var m = /^([0-9]*\.?[0-9]+)\s*(px|pt|pc|cm|mm|in)?$/i.exec(String(value || '').trim());
        if (!m) return null;
        var n = parseFloat(m[1]);
        var unit = (m[2] || 'px').toLowerCase();
        var f = { px: 1, pt: 4 / 3, pc: 16, cm: 96 / 2.54, mm: 96 / 25.4, in: 96 }[unit];
        return n > 0 ? n * f : null;
    }

    /** Taille intrinsèque d'un SVG : width/height, sinon viewBox, sinon 512 × 512. */
    function svgSize(svg) {
        var tag = rootTag(svg);
        if (!tag) return null;
        var w = toPx(attr(tag, 'width')), h = toPx(attr(tag, 'height'));
        var vb = (attr(tag, 'viewBox') || '').split(/[\s,]+/).map(parseFloat);
        var vw = vb.length === 4 && vb[2] > 0 ? vb[2] : null, vh = vb.length === 4 && vb[3] > 0 ? vb[3] : null;
        if (w && h) return { width: w, height: h };
        if (w && vw && vh) return { width: w, height: w * vh / vw };
        if (h && vw && vh) return { width: h * vw / vh, height: h };
        if (vw && vh) return { width: vw, height: vh };
        return { width: DEFAULT_SIDE, height: DEFAULT_SIDE };
    }

    /** Taille de sortie : échelle (×1, ×2…) ou largeur imposée, bornée à 8192 px. */
    function outputSize(size, scale, width) {
        var w, h;
        if (width > 0) { w = width; h = size.height * width / size.width; }
        else { w = size.width * (scale || 1); h = size.height * (scale || 1); }
        var k = Math.min(1, MAX_SIDE / Math.max(w, h));
        return { width: Math.max(1, Math.round(w * k)), height: Math.max(1, Math.round(h * k)) };
    }

    /** SVG prêt à dessiner : xmlns présent et taille explicite (sinon le navigateur le rend en 300 × 150). */
    function prepare(svg, w, h) {
        var tag = rootTag(svg);
        var next = tag.replace(/\s(width|height)\s*=\s*(["']).*?\2/gi, '');
        if (!/\sxmlns\s*=/i.test(next)) next = next.replace(/^<svg\b/i, '<svg xmlns="http://www.w3.org/2000/svg"');
        if (!/\sviewBox\s*=/i.test(next)) {
            var s = svgSize(svg);
            next = next.replace(/^<svg\b/i, '<svg viewBox="0 0 ' + s.width + ' ' + s.height + '"');
        }
        next = next.replace(/^<svg\b/i, '<svg width="' + w + '" height="' + h + '"');
        return String(svg).replace(tag, next);
    }

    function outputName(name, mime) {
        return String(name || 'image').replace(/\.svgz?$/i, '') + '.' + (EXT[mime] || 'png');
    }

    if (typeof module !== 'undefined' && module.exports) { module.exports = { svgSize: svgSize, outputSize: outputSize, prepare: prepare, outputName: outputName, toPx: toPx }; }
    if (typeof root.document === 'undefined' || !root.ToolsV2) return;

    var T = root.ToolsV2;
    var $ = T.$;
    var esc = T.escapeHtml;
    var last = null;
    var objectUrls = [];

    function readText(file) {
        return new Promise(function (resolve, reject) {
            var r = new FileReader();
            r.onload = function () { resolve(String(r.result || '')); };
            r.onerror = function () { reject(new Error(csT('Fichier illisible'))); };
            r.readAsText(file);
        });
    }

    function render(svg, o) {
        var size = svgSize(svg);
        if (!size) return Promise.reject(new Error(csT('Ce fichier ne contient pas de balise <svg>.')));
        var out = outputSize(size, o.scale, o.width);
        var blobUrl = URL.createObjectURL(new Blob([prepare(svg, out.width, out.height)], { type: 'image/svg+xml' }));
        return new Promise(function (resolve, reject) {
            var img = new Image();
            img.onload = function () {
                var canvas = document.createElement('canvas');
                canvas.width = out.width;
                canvas.height = out.height;
                var ctx = canvas.getContext('2d');
                if (o.background || o.mime === 'image/jpeg') { ctx.fillStyle = o.background || '#ffffff'; ctx.fillRect(0, 0, out.width, out.height); }
                ctx.drawImage(img, 0, 0, out.width, out.height);
                URL.revokeObjectURL(blobUrl);
                try {
                    canvas.toBlob(function (blob) {
                        if (!blob || (blob.type && blob.type !== o.mime)) { reject(new Error(csT('Ce navigateur ne sait pas produire ce format'))); return; }
                        resolve({ blob: blob, width: out.width, height: out.height });
                    }, o.mime, o.mime === 'image/png' ? undefined : 0.92);
                } catch (e) {
                    reject(new Error(csT('Le SVG charge des ressources externes : le navigateur bloque l\'export.')));
                }
            };
            img.onerror = function () { URL.revokeObjectURL(blobUrl); reject(new Error(csT('SVG invalide : le navigateur n\'a pas pu l\'afficher.'))); };
            img.src = blobUrl;
        });
    }

    function run() {
        var files = Array.prototype.slice.call($('sp-files').files || []);
        var code = $('sp-code').value.trim();
        if (!files.length && !code) throw new Error(csT('Choisissez un fichier SVG ou collez du code SVG.'));
        if (files.length > MAX_FILES) throw new Error(csT('Maximum {n} fichiers par lot.', { n: MAX_FILES }));
        var o = {
            mime: $('sp-format').value,
            scale: parseFloat($('sp-scale').value) || 1,
            width: parseInt($('sp-width').value, 10) || 0,
            background: $('sp-transparent').checked ? '' : ($('sp-bg').value || '#ffffff')
        };
        objectUrls.forEach(function (u) { URL.revokeObjectURL(u); });
        objectUrls = [];

        var sources = files.map(function (f) { return { name: f.name, file: f }; });
        if (code) sources.push({ name: 'code-svg.svg', text: code });

        return sources.reduce(function (chain, src) {
            return chain.then(function (rows) {
                if (src.file && src.file.size > MAX_BYTES) { rows.push({ name: src.name, error: csT('Fichier trop lourd (10 Mo maximum)') }); return rows; }
                var text = src.text !== undefined ? Promise.resolve(src.text) : readText(src.file);
                return text.then(function (svg) { return render(svg, o); }).then(function (r) {
                    var url = URL.createObjectURL(r.blob);
                    objectUrls.push(url);
                    rows.push({ name: src.name, out: outputName(src.name, o.mime), width: r.width, height: r.height, size: r.blob.size, url: url });
                    return rows;
                }, function (e) { rows.push({ name: src.name, error: e.message }); return rows; });
            });
        }, Promise.resolve([])).then(function (rows) {
            last = { rows: rows };
            var ok = rows.filter(function (r) { return !r.error; });
            var preview = $('sp-preview');
            preview.innerHTML = ok.length ? '<img src="' + ok[0].url + '" alt="" style="max-width:100%;max-height:320px;margin:0 auto;display:block;background:repeating-conic-gradient(#f3f4f6 0 25%,#fff 0 50%) 50%/16px 16px">' : '';
            $('sp-table').innerHTML = T.table([
                { key: 'name', label: 'SVG', render: function (r) { return '<span class="tv-break">' + esc(r.name) + '</span>'; } },
                { key: 'size', label: csT('Résultat'), render: function (r) {
                    if (r.error) return T.badge('fail', r.error);
                    return esc(r.out) + '<div class="text-xs text-gray-500">' + r.width + '×' + r.height + ' px · ' + (r.size / 1024).toFixed(1).replace('.', ',') + csT(' Ko') + '</div>';
                } },
                { key: 'dl', label: csT('Fichier'), render: function (r) { return r.url ? '<a class="text-[#00AEEF] font-semibold hover:underline" href="' + r.url + '" download="' + esc(r.out) + '">' + csT('Télécharger') + '</a>' : ''; } }
            ], rows, csT('Aucun SVG converti.'));
            return last;
        });
    }

    T.onReady(function () {
        $('sp-transparent').addEventListener('change', function () { $('sp-bg').disabled = $('sp-transparent').checked; });
        $('sp-bg').disabled = $('sp-transparent').checked;
        T.register({
            slug: 'svg-to-png',
            usageText: csT('SVG convertis'),
            run: run,
            fileHint: function () { return 'svg-en-png'; },
            summary: function () {
                return last ? last.rows.map(function (r) { return r.name + ' → ' + (r.error ? r.error : r.out + ' (' + r.width + '×' + r.height + ' px)'); }).join('\n') : '';
            },
            rows: function () {
                return last ? last.rows.map(function (r) { return { svg: r.name, fichier: r.out || '', largeur: r.width || '', hauteur: r.height || '', octets: r.size || '', erreur: r.error || '' }; }) : [];
            }
        });
    });
})(typeof window !== 'undefined' ? window : globalThis);
