# Tool pages: traffic plan and changes (2 Dec 2026)

**Why tools:** in the 2 Dec 2026 Semrush snapshot, almost all organic traffic lands on tool pages. Base64 alone is 54% of FR traffic, and the service pages get close to zero. So the cheapest growth is (a) better on-page targeting for tools that already rank on page 1 or 2, and (b) new free tools for low-difficulty, high-volume queries.

Semrush spent on this pass: 440 units. The raw data is in `raw/` (`fr-new-tools-2026-12-02.json`, `us-new-tools-2026-12-02.json`).

## 1. New tools (6)

All six run entirely in the browser (nothing is uploaded). Each one has FR and EN pages, a FAQ (now also emitted as FAQPage JSON-LD), a catalog card and cross-links.

| Tool | FR URL | EN URL | Main targets (volume / KD) |
|---|---|---|---|
| Text compare | /outils/comparer-deux-textes | /en/tools/text-compare | us "text compare" 27,100 / KD 2; fr "comparer deux textes" 320 / KD 19 |
| WebP converter | /outils/convertisseur-webp | /en/tools/webp-converter | fr "webp en jpg" 2,900 / 31, "webp en png" 1,900 / 9, "png en webp" 720, "jpg en webp" 590; us "webp to jpg" 90,500 / 58 |
| SVG to PNG | /outils/convertir-svg-en-png | /en/tools/svg-to-png | fr "svg en png" 6,600 / 22; us "svg to png" 33,100 / 54 |
| Unix timestamp | /outils/convertisseur-timestamp-unix | /en/tools/timestamp-converter | us "unix timestamp converter" 18,100 / KD 0; fr "timestamp unix" 320 |
| HEX to RGB | /outils/convertisseur-hex-rgb | /en/tools/hex-to-rgb | us "hex to rgb" 6,600 / 13; fr "code couleur hex" 590 |
| URL encoder/decoder | /outils/encodeur-decodeur-url | /en/tools/url-encoder | fr "url decode" 2,400, "url encode" 1,900 / 31; us 6,600 (KD 59-75) |

These were left out on purpose: password generator and image resizer (too competitive), and UUID, SHA-256, MD5 and CSV-to-JSON (smaller; candidates for the next batch).

## 2. Existing pages tuned

| Page | Change | Target |
|---|---|---|
| FR image compressor | New title, H1, meta and intro. Added 2 FAQ items ("compresser une photo", "réduire la taille en Ko"). Related cards now link to the WebP and SVG converters. | compresser image 22,200 / 28; compresser photo 9,900; réduire taille image 8,100 |
| FR word counter | Title, H1 and meta now lead with "compteur de caractères". **Fixed a corrupted og:title.** Added a link to text compare. | compteur de caractères 9,900 / 29 |
| FR invisible character | Retargeted from "nettoyeur" to the real search intent, which is copying an invisible character. Added 4 "copy" buttons (U+3164, U+2800, U+200B, U+00A0) plus a FAQ item. | caractère invisible 6,600 / KD 16 |
| FR + EN base64 | **Title and H1 untouched** (54% of FR traffic). Added one contextual link to the URL encoder. | internal links only |
| Color palette | Replaced the unrelated Lorem Ipsum card with HEX to RGB. | topical linking |
| EN UTM builder | Title and H1 now include "UTM maker" (currently at #12). | utm maker 1,600 |

Pages deliberately left alone:
- The website analyzer (281 FR keywords; the 301 migration is still in progress).
- The EN page speed analyzer (already at #6).

## 3. Technical

- **Structured data:** v2 tool pages now emit `FAQPage` from the visible `faq` array, on 46 pages plus the 6 new ones. The schema matches the visible text exactly.
- **applicationCategory:** set for the new tools.
- **Tests:**
  - New `tests/js/converter-tools.test.cjs` (9 tests).
  - RenderSnapshot inventory is now 72 tools (108 routes), with fixtures for the 6 new tools.
  - The remaining 102 snapshot failures are the same pre-existing fixture drift, unchanged by this pass.
  - Everything else passes: 557 PHP tests and 18 JS tests.
- Headless Chromium smoke test: all 6 tools run end-to-end with no console errors.

## 4. After deploy

1. Submit the 6 new FR URLs and 6 new EN URLs in Search Console (URL inspection → request indexing).
2. In 4 to 6 weeks, compare in GSC: image compressor (the "compresser image" cluster), word counter ("compteur de caractères") and invisible character.
3. If the FR image compressor drops on "compressor image" (it was #10), restore the old title. The previous value is in git history.
