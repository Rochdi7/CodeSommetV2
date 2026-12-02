/**
 * Unit tests for the pure logic of the converter tools added in December 2026
 * (text compare, WebP, SVG to PNG, timestamp, HEX/RGB, URL encoder).
 * Run: node --test tests/js/converter-tools.test.cjs
 */
const test = require('node:test');
const assert = require('node:assert/strict');
const path = require('node:path');
const fs = require('node:fs');
const vm = require('node:vm');

// Same loader as free-tools.test.cjs: the package is "type": "module", so the
// classic browser scripts are evaluated with a CommonJS-style `module` object.
const load = (name) => {
    const file = path.join(__dirname, '../../public/js/tools', name + '.js');
    const sandbox = { module: { exports: {} }, URL, console, Int32Array, Intl };
    vm.runInNewContext(fs.readFileSync(file, 'utf8'), sandbox, { filename: file });
    const api = {};
    for (const [key, fn] of Object.entries(sandbox.module.exports)) {
        api[key] = (...args) => {
            const out = fn(...args);
            return out === undefined ? out : JSON.parse(JSON.stringify(out));
        };
    }
    return api;
};

const diff = load('text-compare');
const webp = load('webp-converter');
const svg = load('svg-to-png');
const ts = load('timestamp-converter');
const color = load('hex-to-rgb');
const url = load('url-encoder');

test('text compare: line diff, stats and similarity', () => {
    const r = diff.compare('a\nb\nc\nd', 'a\nB\nc\ne\nf', {});
    assert.equal(diff.unified(r), '  a\n- b\n+ B\n  c\n- d\n+ e\n+ f');
    assert.deepEqual(r.stats, { added: 3, removed: 2, same: 2 });
    assert.equal(r.similarity, 44.4);
    assert.equal(diff.compare('A\n  b ', 'a\nb', { ignoreCase: true, ignoreSpace: true }).identical, true);
});

test('text compare: word mode ignores whitespace in stats', () => {
    const r = diff.compare('Le chat noir dort', 'Le chien noir dort bien', { mode: 'word' });
    assert.equal(diff.unified(r), 'Le [-chat-]{+chien+} noir dort{+ +}{+bien+}');
    assert.deepEqual(r.stats, { added: 2, removed: 1, same: 3 });
});

test('text compare: every edit script rebuilds both texts', () => {
    let seed = 7;
    const rnd = (n) => { seed = (seed * 1103515245 + 12345) % 2147483648; return seed % n; };
    const text = () => Array.from({ length: rnd(25) }, () => 'abcd'[rnd(4)]).join('\n');
    for (let i = 0; i < 200; i++) {
        const a = text(), b = text();
        const ops = diff.compare(a, b, {}).ops;
        assert.equal(ops.filter((o) => o.t !== '+').map((o) => o.text).join('\n'), a);
        assert.equal(ops.filter((o) => o.t !== '-').map((o) => o.text).join('\n'), b);
    }
});

test('text compare: very different texts fall back to a full replacement', () => {
    const a = Array.from({ length: 3000 }, (_, i) => 'a' + i).join('\n');
    const b = Array.from({ length: 3000 }, (_, i) => 'b' + i).join('\n');
    const r = diff.compare(a, b, {});
    assert.equal(r.approx, true);
    assert.deepEqual(r.stats, { added: 3000, removed: 3000, same: 0 });
});

test('webp converter: names and default format', () => {
    assert.equal(webp.outputName('photo.final.webp', 'image/jpeg'), 'photo.final.jpg');
    assert.equal(webp.outputName('logo.png', 'image/webp'), 'logo.webp');
    assert.equal(webp.suggestFormat(['image/webp', 'image/webp']), 'image/jpeg');
    assert.equal(webp.suggestFormat(['image/png', 'image/webp']), 'image/webp');
});

test('svg to png: intrinsic size, output size and prepared markup', () => {
    assert.deepEqual(svg.svgSize('<svg viewBox="0 0 24 12"/>'), { width: 24, height: 12 });
    assert.deepEqual(svg.svgSize('<svg width="2in" height="1in">'), { width: 192, height: 96 });
    assert.deepEqual(svg.svgSize('<svg width="100" viewBox="0,0,50,25">'), { width: 100, height: 50 });
    assert.deepEqual(svg.svgSize('<svg>'), { width: 512, height: 512 });
    assert.equal(svg.svgSize('<div></div>'), null);
    assert.deepEqual(svg.outputSize({ width: 24, height: 12 }, 4, 0), { width: 96, height: 48 });
    assert.deepEqual(svg.outputSize({ width: 24, height: 12 }, 1, 1000), { width: 1000, height: 500 });
    assert.deepEqual(svg.outputSize({ width: 5000, height: 2500 }, 4, 0), { width: 8192, height: 4096 });
    const out = svg.prepare('<svg width="10" height="20"><g/></svg>', 20, 40);
    assert.match(out, /^<svg width="20" height="40" viewBox="0 0 10 20" xmlns="http:\/\/www\.w3\.org\/2000\/svg">/);
    assert.equal(svg.outputName('icon.svg', 'image/png'), 'icon.png');
});

test('timestamp: unit detection and conversions', () => {
    assert.equal(ts.detectUnit(1764671400), 's');
    assert.equal(ts.detectUnit(1764671400000), 'ms');
    assert.equal(ts.detectUnit(1764671400000000), 'us');
    const rows = ts.convert('1764671400\n1764671400000\n2026-12-02T10:30:00Z\nhello', { timeZone: 'UTC', now: Date.UTC(2026, 11, 2) });
    assert.equal(rows[0].iso, '2025-12-02T10:30:00.000Z');
    assert.equal(rows[1].seconds, 1764671400);
    assert.equal(rows[2].seconds, 1796207400);
    assert.ok(rows[3].error);
});

test('hex to rgb: parsing and every notation', () => {
    const c = color.convert('#00AEEF');
    assert.equal(c.rgb, 'rgb(0, 174, 239)');
    assert.equal(c.hsl, 'hsl(196, 100%, 47%)');
    assert.equal(c.cmyk, 'cmyk(100%, 27%, 0%, 6%)');
    assert.equal(color.convert('rgb(255 128 0)').hex, '#FF8000');
    assert.equal(color.convert('255,128,0').hex, '#FF8000');
    assert.equal(color.convert('#0f08').hex, '#00FF0088');
    assert.equal(color.convert('rgba(255,0,0,.5)').hex, '#FF000080');
    assert.equal(color.convert('hsl(0, 100%, 50%)').hex, '#FF0000');
    assert.ok(color.convert('#12').error);
    assert.ok(color.convert('rgb(300,0,0)').error);
    assert.equal(color.contrast([0, 0, 0], [255, 255, 255]), 21);
});

test('url encoder: encode, decode and breakdown', () => {
    assert.equal(url.transform("café & thé (bio)!", { mode: 'component' }), 'caf%C3%A9%20%26%20th%C3%A9%20%28bio%29%21');
    assert.equal(url.transform('a b', { mode: 'component', plus: true }), 'a+b');
    assert.equal(url.transform('https://ex.com/a b?q=é', { mode: 'full' }), 'https://ex.com/a%20b?q=%C3%A9');
    assert.equal(url.transform('caf%C3%A9+cr%C3%A8me 100%', { mode: 'decode', plus: true }), 'café crème 100%');
    assert.equal(url.transform('a b\nc&d', { mode: 'component', perLine: true }), 'a%20b\nc%26d');
    const p = url.parts('https://ex.com/p%C3%A9?utm_source=a%20b#top');
    assert.equal(p.path, '/pé');
    assert.deepEqual(p.params, [{ key: 'utm_source', value: 'a b' }]);
    assert.equal(url.parts('not a url'), null);
});
