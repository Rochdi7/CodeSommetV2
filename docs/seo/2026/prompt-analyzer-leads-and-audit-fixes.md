# Prompt — Analyzer page → lead machine + Semrush/Ahrefs audit fixes

Paste everything below the line into a fresh Claude Code session at the repo root.

---

You are working on codesommet.com (Laravel 11 Blade, FR at root, EN under /en). Two goals, in this order:

1. **Turn the free website analyzer into a lead generator** for paid SEO and web-dev work: email and WhatsApp leads, not just people running a test and leaving.
2. **Fix the Semrush and Ahrefs site-audit issues listed below**, site-wide, without touching the target keywords.

Read CLAUDE.md and the memory index before starting. Re-check `git status` and `git log -3` before every commit, because a second Claude session may commit to the same checkout. Work on a new branch `seo-analyzer-leads-2026-11-29`. Do not push or deploy; stop and report when done.

## Page in scope

- Live: https://codesommet.com/outils/analyseur-site-web (EN: /en/tools/website-analyzer)
- View: `resources/views/frontoffice/pages/tools/website-analyzer.blade.php` (1,194 lines, ~98 KB)
- Copy: `lang/fr/tools/website-analyzer.php`, `lang/en/tools/website-analyzer.php`
- Fix CTA partial: `resources/views/frontoffice/partials/tool-fix-cta.blade.php`
- JS: `public/js/tools/site-report.js` and the analyzer script in the page's `@push('scripts')`
- Render fixtures: `tests/fixtures/render/tool-website-analyzer.{html,json}`

## Keywords: do not change (hard rule)

Semrush position tracking (Belgium, Google, desktop, 7 days):

| Keyword | Position | Trend |
|---|---|---|
| analyse de site web | 6 | +2 |
| analyse de site | 13 | +1 |
| analyse seo site | 23 | −2 |

Supporting terms already on the page: "analyseur de site web", "audit SEO gratuit".

- **Keep exactly as they are:** `title` ("Analyseur de Site Web - Audit SEO Gratuit | CodeSommet"), `h1_seo` ("Analyseur de Site Web : Audit SEO Gratuit"), `meta_description`, the URL slug, the canonical, and the hreflang pair. The page is climbing. Do not rewrite them for any reason, conversion included.
- Body copy must keep these phrases in natural French: "analyse de site web" and "analyse de site" (in the intro paragraph and at least one H2), and "analyse SEO" (in an H2 or H3).
- Google currently uses this body sentence as the SERP snippet: "Notre système avancé de vision par ordinateur analyse la capture de votre site web pour évaluer la qualité du design…". Find it and rewrite it into a stronger opening line. Keep "analyse" and "site web" in it, and add a benefit and a reason to act, e.g. "Analyse de site web gratuite en 30 secondes : SEO, vitesse, sécurité et design notés sur 100, avec un plan d'action. Un expert CodeSommet peut corriger chaque point pour vous."
- Do not add new keyword targets or create new pages for this keyword set.

## Part 1: conversion redesign of the analyzer page

### Diagnosis (verify it yourself first)

The page has about 1,600 words and 33–35 headings. Word count is fine for ranking, but the structure hurts both SEO and conversion:

- **Duplicate sections.** "Comment fonctionne l'analyseur" (5 steps) and "Ce que nous analysons" (5 cards) repeat the same H3s: Analyse SEO, Métriques de Performance, Analyse de la Qualité du Design. Ahrefs flags these duplicate headings, and 35 headings is too many for the amount of text.
- **"Pourquoi utiliser cet outil gratuit ?"** has 6 feature cards, which is generic filler.
- **Untranslated strings.** "Personalized Improvement Plan" is in English on the FR page, and an FAQ question starts with "? quelle fréquence" (the À is broken).
- **CTAs come too late.** The only paid-service CTAs are at the bottom (tool-fix-cta and the CTA marquee). Nothing converts at the moment of highest intent, right after the score appears.
- Ahrefs also reports 2 images without `alt` and repeated anchor texts.

### Target structure

Aim for about 1,000–1,300 words and at most 15 headings. Keep every visual class, font and animation pattern from the existing design system; reuse components, do not invent a new style.

1. **Hero + form above the fold.** Keep the H1. Write one short subline built around the snippet sentence above. URL input, primary button, and a trust row (free, no sign-up, 40+ checks, result in about 30 s). The form must be visible without scrolling on a 390×844 mobile screen.
2. **Results = the conversion moment.** After the score renders, inject a lead block directly under the score. It should name the weakest category, e.g. "Votre score SEO : 54/100 — 7 problèmes critiques". Offer two CTAs:
   - **"Recevoir le rapport complet par email"**: reuse the existing email-report lead capture (server-cached summary). Fields: email required, WhatsApp number optional.
   - **"Corriger avec un expert sur WhatsApp"**: `https://api.whatsapp.com/send?phone=212632582096&text=…`, with the analysed URL and score prefilled in the text (URL-encoded).

   Add a sticky mobile bar after results (WhatsApp + email) that can be dismissed. Fire analytics events for each CTA using the first-party analytics (`/api/track`, `cs_vid`/`cs_sid`) and the GA4 helper already in the codebase. Each lead must be linked to the visitor.
3. **One merged section, "Ce que l'analyse de site vérifie".** Merge "how it works" and "what we analyze" into a single compact grid of 5 items: SEO, Performance, Design, Sécurité, Santé. Demote the card titles to `<div class="hd-3">` (the existing demoted-heading pattern), so only the section title is a real H2.
4. **Offer block, "Votre site perd des clients ? On s'en occupe."** Three short cards with links (anchors must be unique on the page):
   - Audit SEO + corrections → `/services/seo-maroc` (use `lurl()`)
   - Refonte / création de site → the web-dev service page
   - Vitesse & Core Web Vitals

   Add one proof element: real case studies from `/our-work` (Akoubri, Med Noukhal, …), with real numbers only. **Do not invent testimonials, client counts or results.** If no real proof exists, leave it out and list it in the report as owner-needed.
5. **Comparison table** "Analyseur vs audit manuel": keep it, but add a final row "Audit + corrections par CodeSommet" with a CTA.
6. **FAQ.** Keep 6–7 questions, merge or remove weak ones, fix the broken "À", and add one buyer question: "Pouvez-vous corriger les problèmes détectés ? Combien ça coûte ?". Answer it honestly, using pricing language only if it already appears elsewhere on the site; otherwise say "devis gratuit sous 24 h". FAQPage schema must match the visible FAQ exactly.
7. Keep `tool-fix-cta` and the final CTA band, but do not show three near-identical CTA blocks in a row. Dedupe.

### Conversion rules

- Every CTA must work. Test that the email form really submits and stores the lead, and that the WhatsApp link opens with the right prefilled text.
- **Check prod mail before calling leads "working".** Memory says prod `.env` had `MAIL_MAILER=log` and no reCAPTCHA keys, which means email leads were silently going to a log file. Report this clearly as an owner action if it is still true. Do not edit the prod `.env`.
- Keep the anti-spam stack (reCAPTCHA, SpamDetector, throttles). Do not stack RateLimiter limits on identical `by()` keys.
- Use French copy that is direct and benefit-led, addressed to SMB owners in Morocco and francophone markets. No hype words and no fake urgency.
- Apply every change to EN as well, with natural English copy. EN keeps its own existing title and H1.

## Part 2: site-wide audit fixes

The Semrush data is a **stale crawl from 18 Aug 2026** (export dated 29 Nov). Many items may already be fixed by the November FR/EN work. **Re-verify every item against the current local render (`php artisan serve`) and the live site before fixing it**, and report items that are already fixed as such. The Ahrefs crawl from 24 Nov is fresher, so trust it more.

### Semrush (100 pages crawled, health 87 %, 67 errors, 348 warnings)

| Severity | Issue | Count | Fix direction |
|---|---|---|---|
| Error | Invalid structured data items | 46 | Validate JSON-LD per template (Article, BreadcrumbList, WebApplication, FAQPage, Organization, VideoObject). Typical causes: missing required props, `aggregateRating` without reviews, wrong `@type` nesting. Mind the title-separator schema trap from memory. |
| Error | Broken internal links | 14 | Find them with a local crawl; fix at the source and use `lurl()`. |
| Error | Broken internal images | 5 | Fix paths, use `asset_v()`. |
| Error | 4xx pages | 2 | Find the URLs; either 301 them in the redirect map or remove the links pointing to them. |
| Warning | Broken external links | 140 | Probably a few links repeated site-wide in the footer/partials (e.g. old cal.com, social profiles, wa.me). Fix the partial and remove dead sources. `rel="nofollow"` is not a fix. |
| Warning | Title too long | 24 | Keep titles ≤ 60 chars (~580 px). Do not alter the keyword head of any title; trim only the tail or the brand separator. |
| Warning | Low text-to-HTML ratio | 89 | Cut inline SVG bloat and duplicated markup. Do not pad pages with text. Treat as low priority. |
| Warning | Unminified JS/CSS | 95 | `main.css` is already minified, so do not esbuild it again. Make sure the `.min` builds of `components.css` and the page JS are the files actually served. |
| Notice | No HSTS | 1 | Add the HSTS header in the app middleware or `.htaccess`, but **only report the change**: the owner must confirm the HTTPS-only setup on Hostinger first. |
| Notice | Pages with only 1 internal link | 12 | Add contextual links from the related hub/service pages. |
| Notice | Links with no anchor text | 3 | Add `aria-label` and visible or sr-only text. |
| Notice | Content not optimized (AI search) | 1 | Identify the page and add a direct-answer paragraph. |

### Ahrefs (24 Nov crawl)

| Issue | Count | Fix direction |
|---|---|---|
| Page has links to redirects | 34 | Point links at the final URLs (old /tools → /outils, http → https, trailing slash). |
| 3XX redirects / HTTP→HTTPS / redirect chain | 3 / 2 / 1 | Flatten the chain to a single 301. |
| Page and SERP titles do not match | 2 (new) | Identify them; usually the title is too long or doesn't match the H1. |
| OG URL does not match canonical | 8 | Make `og:url` always equal the canonical, including on the FR/EN localized URLs. |
| Slow page | 3 | Identify them; lazy-load below-fold media and defer non-critical JS. |
| CSS file too large | 1 | Identify it and split the critical CSS if it's safe; otherwise report it. |
| Indexable page not in sitemap | 8 | Add them to the sitemap generator; check that EN pages and `/our-work/{slug}/video` are included. |
| External 3XX / 4XX | 1 / 1 | Update or remove the links. |
| Structured data fails Google rich-results validation | 18 | Same work as Semrush's 46; fix once per template. |

## Constraints (from project memory; read the matching memory files)

- Design must not change: reuse existing classes and components, both CSS builds, Satoshi/Inter/Phudu fonts.
- The repo is LF-only; ignore autocrlf warnings.
- After changing copy or markup, regenerate the affected render fixtures (`tests/fixtures/render/*`) only after you have checked the diffs. Run the test suite and the Playwright tool tests for the analyzer on desktop and mobile.
- Never copy files from `.claude/worktrees`.
- Deploy notes for the report: `composer dump-autoload` (asset_v), `php artisan config:clear` + `view:clear`, plus `migrate` if you add any table.

## Deliverables

1. Code changes on the branch, in logical commits (analyzer page; schema; links and redirects; sitemap and OG; misc).
2. `docs/seo/2026/analyzer-leads-and-audit-fixes-report.md`, containing:
   - a before/after of the analyzer page (word count, heading count, CTA count, where CTAs appear)
   - each audit issue with its status: fixed / already fixed / owner action / won't fix (with the reason)
   - a confirmation that the title, H1, meta description, slug and keyword phrases are unchanged (show a grep)
   - an owner checklist: prod mail settings, reCAPTCHA keys, HSTS, rerunning the Semrush campaign, requesting indexing in GSC for /outils/analyseur-site-web
3. Mobile and desktop screenshots of the analyzer page with results shown and the lead block visible.
