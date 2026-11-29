# Analyzer → lead machine + Semrush/Ahrefs audit fixes — report

Branch `seo-analyzer-leads-2026-11-29` · 29 Nov 2026 · not pushed, not deployed.

Verification sources: local render (`php artisan serve`, 317 URLs crawled), live crawl of
https://codesommet.com (319 URLs, 29 Nov), live HTTP checks of every external link. The
Semrush export (crawl of 18 Aug) has no project in our Semrush API account, so per-URL issue
lists were not available; items were re-verified from scratch.

---

## 1. Analyzer page — before / after

| | Before (live / HEAD) | After |
|---|---|---|
| Words (content, FR) | ≈2,200 (incl. 40 hidden check descriptions) | **1,087** (EN 1,006) |
| Headings | **75** (1 H1, 8 H2, 26 H3, 40 H4) | **14** (1 H1, 6 H2, 7 H3) |
| Duplicate headings | "Analyse SEO", "Métriques de Performance", "Analyse de la Qualité du Design" ×2 | none |
| HTML size | 259 KB | 163 KB |
| Untranslated / broken | "Personalized Improvement Plan", "2 seconds", "? quelle fréquence" | fixed ("À quelle fréquence…") |
| Unverifiable claims | "vision par ordinateur", "16+ secteurs", "10 000 sites", "500 $" | removed (no such code exists) |
| Form above the fold (390×844) | no | **yes** (button bottom ≈ 570 px) — `screenshots/analyzer-hero-mobile.png` |

**Where CTAs appear**

| Before | After |
|---|---|
| Bottom only: 2 case-study links + "devis refonte" link, FAQ "contact" link, tool-fix-cta (call + WhatsApp), dark band (Cal call). 3 near-identical CTA blocks in a row. | **Right after the score** (lead block): "Recevoir le rapport complet par e-mail" (email + optional WhatsApp) and "Corriger avec un expert sur WhatsApp" (URL + score + weakest category prefilled). **Mobile sticky bar** (WhatsApp + email, dismissible, shown once the lead block is scrolled past, lifts the floating WA/top buttons). End-of-report call card (existing). Page: offer block (3 cards → SEO service, agency hub, quote), 3 real case studies, table row "Audit + corrections par CodeSommet" → quote, buyer FAQ. Bottom: tool-fix-cta (call + WA, auto-hidden once results show) + band now → **quote form** (FAQ contact link removed). |

Lead block headline names the weakest core audit section, e.g. *"Votre score « Contenu & mots-clés » : 29/100 — 1 problème critique"*.
Screenshots: `screenshots/analyzer-lead-desktop.png`, `screenshots/analyzer-lead-mobile.png`, `screenshots/analyzer-sticky-mobile.png`.

**Tracking.** Every CTA carries a `data-track` label → `/api/track` (first-party, `cs_vid`/`cs_sid`) and GA4/GTM `cs_click` via `analytics.js`. Email submit sends `form_submit` (kind `tool_report`). Leads are stored in `tool_report_requests` with `visitor_id` + `analytics_session_id` and attached to the session (`AnalyticsSession::attachLead`). New column `phone` (WhatsApp), shown in admin Leads and in the admin notification e-mail.

**Proven working (local).** Playwright `tests/browser/tools/analyzer-leads.spec.cjs`, desktop 1440×900 + mobile 390×844, FR + EN, real analysis of example.com: 4/4 pass, also on the minified JS. Each run: email POST → 200, lead row stored with phone + cs_vid + cs_sid, `emailed_at` set; WhatsApp href = `api.whatsapp.com/send?phone=212632582096&text=…` containing the analysed URL and `N/100`; sticky bar visible then dismissed; both CTA clicks present in `/api/track` payloads. Anti-spam kept: honeypot, per-recipient daily cap, `throttle:tool-report` (3/min + 10/h, distinct `by()` keys) — the suite actually hit the 3/min limit on its 4th send, as designed.

**Also fixed on the way.** `emails/partials/field-row` silently dropped slot-only rows → the lead's **e-mail address was missing from the admin notifications** for contact, quote and tool-report leads. Now rendered.

### Keyword guard (unchanged)

```
$ git show 32576ed:lang/fr/tools/website-analyzer.php | grep "'title' =>\|'h1_seo' =>\|'meta_description' =>"   # before
$ grep "'title' =>\|'h1_seo' =>\|'meta_description' =>" lang/fr/tools/website-analyzer.php                     # after
'title' => 'Analyseur de Site Web - Audit SEO Gratuit | CodeSommet',
'h1_seo' => 'Analyseur de Site Web : Audit SEO Gratuit',
'meta_description' => 'Auditez votre site gratuitement : plus de 40 vérifications SEO, performance, sécurité et accessibilité, avec un score global et des conseils concrets.',
(identical lines in both)

$ grep "'/tools/website-analyzer'" config/localization.php
'/tools/website-analyzer' => '/outils/analyseur-site-web',          # slug unchanged
canonical = /outils/analyseur-site-web ; hreflang fr / en (/en/tools/website-analyzer) / x-default — unchanged
```

Phrases in the rendered FR body: "analyse de site web" ×4 (intro + H2 *Analyse de site web : outil gratuit ou audit manuel ?*), "analyse de site" ×5 (H2 *Ce que l'analyse de site vérifie*), "analyse SEO" ×2 (H3 *Que vérifie l'analyse SEO de cet analyseur de site web ?*), "analyseur de site web" ×9, "audit SEO gratuit" ×5.
SERP-snippet sentence ("Notre système avancé de vision par ordinateur…") removed; new opening line: *"Analyse de site web gratuite en 30 secondes : SEO, vitesse, sécurité et design notés sur 100, avec un plan d'action. Un expert CodeSommet peut corriger chaque point pour vous."*

FAQPage schema now emitted for tool pages whose FAQ uses `faq_qN/faq_aN` keys (analyzer, crawl-visualizer); questions/answers are the same translation strings as the visible FAQ.

---

## 2. Audit issues — status

Legend: **Fixed** (this branch) · **Already fixed** (repo/live clean) · **Owner** · **Won't fix**.

### Semrush (crawl 18 Aug)

| Issue | Count | Status | Detail |
|---|---|---|---|
| Invalid structured data | 46 | **Fixed** | Case studies emitted `Product` with no `offers`/`review`/`aggregateRating` (Google-invalid; confirmed live on /realisations/akoubri) → `CreativeWork` (creator/publisher = Organization). Tool/legal `Article` author/publisher now carry name/url/logo, not a bare `@id`. Local validation of all 1,407 JSON-LD blocks on 317 URLs against Google required properties: 0 failures. Remaining count from Aug cannot be matched per-URL (no Semrush project access). |
| Broken internal links | 14 | **Already fixed** | 0 non-200 internal targets locally and live. |
| Broken internal images | 5 | **Already fixed** | 0 broken internal assets (185 checked) locally and live. |
| 4xx pages | 2 | **Already fixed** | none found. |
| Broken external links | 140 | **Fixed / false positive** | Real: Cal booking link 307 on 34 pages → 69 hrefs now point to the final `https://app.eu.cal.com/code-sommet/new-client-meeting` (also in the tool-report e-mail); Chrome cookie-help link 404 → `?hl=fr/en` (200). Site-wide count is almost certainly `linkedin.com/in/codesommet`, which answers **999** to every crawler (on all 317 pages) — not broken for humans; owner to confirm the profile URL. `dentalpro.shop` → **Owner** (domain is NXDOMAIN; 2 pages). |
| Title too long | 24 | **Already fixed** | 0 indexable pages > 60 chars locally and live. |
| Low text-to-HTML | 89 | **Won't fix now** | Avg 5.1 %; inline SVG ≈ 26 % of HTML. Analyzer page cut 259 → 163 KB. Site-wide SVG sprite refactor touches every template (design risk) — next pass. |
| Unminified JS/CSS | 95 | **Fixed** | `asset_v()` now serves `foo.min.js/css` when it exists and is not older than the source (stale build → source served, never outdated code). `npm run minify` (scripts/minify-assets.cjs) builds 66 files (−407 KB). Existing builds byte-identical. `main.css` left as is (already compact, per project rule). |
| No HSTS | 1 | **Already fixed** | Live sends `Strict-Transport-Security: max-age=31536000; includeSubDomains` (SecurityHeaders middleware). No change. |
| Pages with only 1 internal link | 12 | **Already fixed** | 0 indexable pages with ≤ 1 internal referrer. |
| Links with no anchor text | 3 | **Already fixed** | 0 empty anchors. |
| Content not optimized (AI search) | 1 | **Owner (data)** | Page not identifiable without the Semrush URL. |

### Ahrefs (crawl 24 Nov)

| Issue | Count | Status | Detail |
|---|---|---|---|
| Links to redirects | 34 | **Fixed** | = the 34 pages linking the Cal URL that 307s (internal links: 0 redirects). |
| 3XX / HTTP→HTTPS / chain | 3 / 2 / 1 | **Owner** | `http://www` → `https://www` → `https://codesommet.com`: the first hop is answered by Hostinger's CDN edge (`server: hcdn`, cache HIT, app never reached). `.htaccess` already sends www → apex in one hop. Fix in hPanel (CDN / force-HTTPS or drop www DNS). |
| Page and SERP titles don't match | 2 | **Owner (data)** | Needs the 2 URLs; all titles ≤ 60 and H1 aligned. |
| OG URL ≠ canonical | 8 | **Already fixed in repo — prod drift** | The 8 `/en/blog/*` pages. Repo: canonical **and** og:url = FR article (by design, `fr_content_prefixes`). Live: canonical = EN URL, og:url = FR → prod serves code that differs from main. See owner check below. |
| Indexable page not in sitemap | 8 | **Same as above** | Same 8 URLs; correct once their canonical points to FR. |
| Slow page | 3 | **Won't fix now** | Heaviest HTML: home 421 KB, service pages ≈ 395 KB. Needs a field-data pass (PSI) per page. |
| CSS file too large | 1 | **Won't fix** | `main.css` 164 KB (extracted original build); splitting risks visual regressions. Home already inlines critical CSS. |
| External 3XX / 4XX | 1 / 1 | **Fixed** | Cal 307 and Chrome help 404 (above). |
| Structured data fails rich results | 18 | **Fixed** | = 9 case studies × FR/EN `Product` without offers. |

---

## 2b. Follow-up: WhatsApp first + PDF report gate (owner request, 29 Nov)

- **WhatsApp is the primary CTA everywhere a report is shown**: end-of-report button ("Discuter sur WhatsApp", call moved to a secondary link), analyzer lead block (WhatsApp column first, filled green), the report box on every tool page (WhatsApp button on top, prefilled with tool name, analysed URL and score), the `tool-fix-cta` card on all 66 tool pages (call = secondary), the report e-mail and the PDF.
- **PDF report gated by e-mail**: the box now reads "Téléchargez le rapport complet en PDF". Submitting the e-mail stores the lead, subscribes the address to the SEO tips list (`newsletter_subscribers.source = tool-report:<slug>`, notice shown under the form), **sends the PDF automatically as an attachment**, and shows a "Télécharger le PDF" button (signed link, valid 7 days, in the visitor's language). If SMTP fails the visitor still gets the download button and the lead is kept (failure logged).
- PDF: `barryvdh/laravel-dompdf` 3.1 (pure PHP, no advisories), view `resources/views/pdf/tool-report.blade.php`, ≈ 45 KB with font subsetting.
- Tests: `ToolReportEmailTest` 11/11 (attachment present, signed link 200 + `%PDF`, unsigned 403, subscription row, mail-failure fallback); Playwright `analyzer-leads` 4/4 incl. PDF download and the end-of-report WhatsApp button.

## 3. Commits

1. `feat(analyzer)` — page, lead block, sticky bar, phone column, FAQ schema, mail field-row fix, Playwright spec.
2. `fix(schema)` — case studies `CreativeWork`, Article author/publisher.
3. `fix(links)` — Cal final URL, Chrome help link.
4. `perf(assets)` — `.min` builds + `asset_v()` preference.
5. `docs` — this report, screenshots, regenerated render fixtures.

Render fixtures: 102 snapshot tests were already failing on HEAD (fixtures still show the old globe icon; `lang-switcher` renders flag images since 32576ed). Fixtures were regenerated after checking that every diff is one of: flag image, `.min` asset paths, Cal URL, schema changes, analyzer page.

Tests run:
- `RenderSnapshotTest` 104/104 after regeneration; `ToolReportEmailTest` + contact/quote suites 68/68 (2 new phone tests).
- Playwright `analyzer-leads.spec.cjs` desktop + mobile, FR + EN: 4/4 (also on minified JS).
- Playwright `audit.spec.cjs` (46 tools, desktop, minified JS): **0 uncaught JS errors**. Every test still reports "failed same-origin requests" because the spec counts the `/api/track` analytics beacon that is aborted on page close (the spec predates first-party analytics), plus a pre-existing `/tools` card-inventory mismatch — both unrelated to this branch, left for a separate fix of the spec.
- Full PHPUnit suite: **655 tests, 0 failures** (after the follow-up below).

## 4. Deploy notes

PuTTY, in order:
```
cd ~/domains/codesommet.com/app && git pull origin main
cd .. && bash deploy.sh                      # runs composer install → installs dompdf
cd app && php artisan migrate --force        # adds tool_report_requests.phone
php artisan config:clear && php artisan view:clear
ls vendor/dompdf/dompdf >/dev/null && echo dompdf-ok
```
After deploy, run one analysis on the live analyzer and request the PDF with your own address: check the attachment arrives and the download button works.
No `composer dump-autoload` on prod (deploy.sh handles it; `asset_v()` lives in an autoloaded file already).

## 5. Owner checklist

- [ ] **Prod code drift**: live `/en/blog/*` canonical differs from main. Run `git status --short` and `git log -1 --oneline` in `app/`; if files are modified on the server, decide before `git pull`.
- [ ] **Prod mail**: memory says SMTP was fixed on 16 Nov and the app password rotated on 27 Nov. Confirm with `grep ^MAIL_MAILER .env` (must not be `log`) and one test report from the live analyzer.
- [ ] **reCAPTCHA keys** present in prod `.env` (`RECAPTCHA_SITE_KEY` / `RECAPTCHA_SECRET_KEY`), then `config:clear`.
- [ ] **HSTS**: already live; nothing to do. Confirm HTTPS-only on Hostinger before ever adding `preload`.
- [ ] **http://www redirect chain**: hPanel → CDN / SSL settings (edge does http→https before the app's www→apex rule).
- [ ] **dentalpro.shop** is NXDOMAIN: give the client's new URL or approve removing the "visit site" button on the Dental Pro case study.
- [ ] **LinkedIn** `linkedin.com/in/codesommet`: confirm it is the right profile (crawlers get 999).
- [ ] **Proof**: no SEO/speed result numbers exist for any case study. A before/after score (e.g. Lighthouse) for one client would make the offer block much stronger.
- [ ] Re-run the **Semrush** site audit (or share the project with the API account) and the Ahrefs crawl after deploy.
- [ ] **Newsletter unsubscribe**: PDF requesters are now added to `newsletter_subscribers`, but the site has no public unsubscribe link yet (the notice says "reply STOP"). Add an unsubscribe link before sending any newsletter campaign, and honour STOP replies by hand meanwhile.
- [ ] **Composer advisories**: `composer audit` lists 35 advisories in existing packages (laravel/framework, symfony/*, guzzle, league/commonmark, flysystem) — unrelated to this branch; plan a `composer update` pass.
- [ ] **GSC**: request indexing for `/outils/analyseur-site-web` and `/en/tools/website-analyzer`.
