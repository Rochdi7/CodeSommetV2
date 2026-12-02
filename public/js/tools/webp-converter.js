/**
 * Convertisseur WebP — /tools/webp-converter
 * WebP → JPG / PNG et JPG / PNG → WebP par le moteur canvas du navigateur :
 * aucune image n'est envoyée au serveur.
 */
(function (root) {
    'use strict';
    var csT = (typeof window !== 'undefined' && window.csT) || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };

    var MAX_FILES = 50;
    var MAX_BYTES = 30 * 1024 * 1024;
    var ACCEPTED = /^image\/(webp|jpeg|png|gif|bmp|avif)$/;
    var EXT = { 'image/webp': 'webp', 'image/jpeg': 'jpg', 'image/png': 'png' };

    /** Nom du fichier converti : même nom, nouvelle extension. */
    function outputName(name, mime) {
        return String(name || 'image').replace(/\.[^.\/]+$/, '') + '.' + (EXT[mime] || 'img');
    }

    /** Format de sortie par défaut selon les fichiers choisis (WebP → JPG, sinon → WebP). */
    function suggestFormat(types) {
        if (!types.length) return 'image/jpeg';
        return types.every(function (t) { return t === 'image/webp'; }) ? 'image/jpeg' : 'image/webp';
    }

    function formatBytes(n) {
        if (n < 1024) return n + csT(' o');
        if (n < 1048576) return (n / 1024).toFixed(1).replace('.', ',') + csT(' Ko');
        return (n / 1048576).toFixed(2).replace('.', ',') + csT(' Mo');
    }

    if (typeof module !== 'undefined' && module.exports) { module.exports = { outputName: outputName, suggestFormat: suggestFormat, formatBytes: formatBytes }; }
    if (typeof root.document === 'undefined' || !root.ToolsV2) return;

    var T = root.ToolsV2;
    var $ = T.$;
    var esc = T.escapeHtml;
    var last = null;
    var objectUrls = [];
    var formatTouched = false;

    function convert(file, mime, quality, background) {
        return new Promise(function (resolve, reject) {
            var url = URL.createObjectURL(file);
            var img = new Image();
            img.onload = function () {
                var canvas = document.createElement('canvas');
                canvas.width = img.naturalWidth;
                canvas.height = img.naturalHeight;
                var ctx = canvas.getContext('2d');
                // JPEG n'a pas de transparence : fond uni sous les zones transparentes.
                if (mime === 'image/jpeg') { ctx.fillStyle = background; ctx.fillRect(0, 0, canvas.width, canvas.height); }
                ctx.drawImage(img, 0, 0);
                URL.revokeObjectURL(url);
                canvas.toBlob(function (blob) {
                    resolve({ blob: blob, width: canvas.width, height: canvas.height });
                }, mime, mime === 'image/png' ? undefined : quality);
            };
            img.onerror = function () { URL.revokeObjectURL(url); reject(new Error(csT('Image illisible ou format non pris en charge par ce navigateur'))); };
            img.src = url;
        });
    }

    function run() {
        var files = Array.prototype.slice.call($('wc-files').files || []);
        if (!files.length) throw new Error(csT('Sélectionnez au moins une image.'));
        if (files.length > MAX_FILES) throw new Error(csT('Maximum {n} images par lot.', { n: MAX_FILES }));
        var mime = $('wc-format').value;
        var quality = parseFloat($('wc-quality').value);
        var background = $('wc-bg').value || '#ffffff';
        objectUrls.forEach(function (u) { URL.revokeObjectURL(u); });
        objectUrls = [];

        return files.reduce(function (chain, file) {
            return chain.then(function (rows) {
                if (!ACCEPTED.test(file.type)) { rows.push({ name: file.name, before: file.size, error: csT('Format non pris en charge (WebP, JPG, PNG, GIF, BMP ou AVIF)') }); return rows; }
                if (file.size > MAX_BYTES) { rows.push({ name: file.name, before: file.size, error: csT('Fichier trop lourd (30 Mo maximum)') }); return rows; }
                return convert(file, mime, quality, background).then(function (r) {
                    if (!r.blob || (r.blob.type && r.blob.type !== mime)) { rows.push({ name: file.name, before: file.size, error: csT('Ce navigateur ne sait pas produire ce format') }); return rows; }
                    var url = URL.createObjectURL(r.blob);
                    objectUrls.push(url);
                    rows.push({ name: file.name, from: EXT[file.type] || file.type.replace('image/', ''), out: outputName(file.name, mime), before: file.size, after: r.blob.size, url: url, width: r.width, height: r.height });
                    return rows;
                }, function (e) { rows.push({ name: file.name, before: file.size, error: e.message }); return rows; });
            });
        }, Promise.resolve([])).then(function (rows) {
            var ok = rows.filter(function (r) { return !r.error; });
            var before = ok.reduce(function (s, r) { return s + r.before; }, 0);
            var after = ok.reduce(function (s, r) { return s + r.after; }, 0);
            last = { rows: rows, before: before, after: after, mime: mime };
            T.stat('wc-stat-count', ok.length);
            T.stat('wc-stat-before', formatBytes(before));
            T.stat('wc-stat-after', formatBytes(after));
            T.stat('wc-stat-diff', before ? (after <= before ? '−' : '+') + Math.abs(Math.round((1 - after / before) * 100)) + ' %' : '—');
            $('wc-table').innerHTML = T.table([
                { key: 'name', label: 'Image', render: function (r) { return '<span class="tv-break">' + esc(r.name) + '</span>' + (r.width ? '<div class="text-xs text-gray-500">' + r.width + '×' + r.height + '</div>' : ''); } },
                { key: 'before', label: csT('Avant'), render: function (r) { return formatBytes(r.before); } },
                { key: 'after', label: csT('Après'), render: function (r) {
                    if (r.error) return T.badge('fail', r.error);
                    return esc(r.out) + '<div class="text-xs text-gray-500">' + formatBytes(r.after) + '</div>';
                } },
                { key: 'dl', label: csT('Fichier'), render: function (r) { return r.url ? '<a class="text-[#00AEEF] font-semibold hover:underline" href="' + r.url + '" download="' + esc(r.out) + '">' + csT('Télécharger') + '</a>' : ''; } }
            ], rows, csT('Aucune image convertie.'));
            return last;
        });
    }

    T.onReady(function () {
        $('wc-format').addEventListener('change', function () { formatTouched = true; });
        $('wc-files').addEventListener('change', function () {
            var list = Array.prototype.slice.call($('wc-files').files || []);
            $('wc-picked').textContent = list.length ? csT('{n} image(s) sélectionnée(s). Elles restent sur votre appareil.', { n: list.length }) : csT('Aucun fichier sélectionné. Les images restent sur votre appareil.');
            if (!formatTouched && list.length) $('wc-format').value = suggestFormat(list.map(function (f) { return f.type; }));
        });
        T.register({
            slug: 'webp-converter',
            usageText: csT('images converties'),
            run: run,
            fileHint: function () { return 'conversion-webp'; },
            summary: function () {
                return last ? last.rows.map(function (r) { return r.name + ' → ' + (r.error ? r.error : r.out + ' (' + formatBytes(r.after) + ')'); }).join('\n') : '';
            },
            rows: function () {
                return last ? last.rows.map(function (r) { return { image: r.name, fichier: r.out || '', avant_octets: r.before, apres_octets: r.after || '', erreur: r.error || '' }; }) : [];
            }
        });
    });
})(typeof window !== 'undefined' ? window : globalThis);
