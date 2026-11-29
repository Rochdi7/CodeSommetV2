/**
 * Build the .min sibling of every hand-written CSS/JS file served by the site.
 *
 *   npm run minify
 *
 * asset_v() (app/Support/helpers.php) serves foo.min.js instead of foo.js
 * whenever the .min file exists and is at least as recent as the source, so a
 * forgotten rebuild falls back to the readable file instead of serving stale
 * code. Each file is transformed on its own (no bundling): top-level names
 * stay global, so inline scripts that call them keep working.
 *
 * NOT minified here: public/css/main.css (extracted from the original build,
 * already compact — re-minifying it was ruled out) and vendor files.
 */
const fs = require('fs');
const path = require('path');
const esbuild = require('esbuild');

const ROOT = path.join(__dirname, '..', 'public');
const DIRS = [
    ['js', false],
    ['js/tools', false],
    ['js/i18n', false],
    ['css', false],
    ['css/tools', false],
];
const SKIP = new Set(['css/main.css']);

let count = 0;
let saved = 0;
for (const [dir] of DIRS) {
    const abs = path.join(ROOT, dir);
    if (!fs.existsSync(abs)) continue;
    for (const name of fs.readdirSync(abs)) {
        const rel = `${dir}/${name}`;
        const m = name.match(/^(.*)\.(js|css)$/);
        if (!m || name.includes('.min.') || SKIP.has(rel)) continue;
        if (!/^[A-Za-z0-9_-]+$/.test(m[1]) || (dir === 'css' && /^[0-9a-f]{16}$/.test(m[1]))) continue; // hashed Next.js leftovers
        const src = fs.readFileSync(path.join(abs, name), 'utf8');
        const out = esbuild.transformSync(src, { loader: m[2], minify: true, legalComments: 'none' }).code;
        fs.writeFileSync(path.join(abs, `${m[1]}.min.${m[2]}`), out);
        count++;
        saved += src.length - out.length;
    }
}
console.log(`minified ${count} files, ${Math.round(saved / 1024)} KB saved`);
