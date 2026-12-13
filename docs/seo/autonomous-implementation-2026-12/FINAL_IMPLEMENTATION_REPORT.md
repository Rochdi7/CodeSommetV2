# CodeSommet: final SEO implementation report (13 Dec 2026)

**Branch:** `seo/autonomous-2026-12`, based on `origin/main` 8204af5, with 0 commits behind.

**Earlier report:** `IMPLEMENTATION_REPORT.md` covers commit 00cbe43. This report covers everything since.

**Release status:** ready for merge and deploy, but **not deployed** (see `REMAINING_BLOCKERS.md` §1).

---

## 1. Already completed (commits 00cbe43 and a37d6ab)

- **Two new EN service pages are published:** `/en/services/custom-software-development` (with a Laravel section) and `/en/services/website-redesign-services`. Both are indexable and in the sitemap.
- **Compliance wording:** HIPAA, GDPR and PCI are described as design requirements on the healthcare, telemedicine and fintech pages, not as certifications.
- **Moroccan city pages** (Casablanca, Marrakech, Rabat, Tangier): testimonial headings now say "our clients" instead of "clients in {city}".
- **Homepage:** FAQPage schema added, plus a freelance vs agency question (FR + EN).
- **Copy:** Laravel, e-commerce "sur mesure" and SEO Marrakech. The SaaS H2s were fixed and 3 internal redirects removed.

## 2. Implemented in this pass

### 2.1 Internal linking to the new EN pages

Before this pass, the two pages had **3 and 2** internal links.

| Change | Effect |
|---|---|
| The footer Industries column on EN pages now has "Custom Software" and "Website Redesign" (`partials/footer.blade.php`, inside the existing list). | Each page is now linked from **all 163 EN pages** |
| The EN homepage FAQ (cost question) links "custom platform" to the custom software page | Contextual link from `/en` |
| The Hssabek case study (EN) adds "See our custom software and Laravel development services" | Contextual link from the strongest Laravel proof page |

An extra link from the EN SEO FAQ was tried and then reverted. That FAQ prints its HTML as text, so the link would have shown up as raw markup.

### 2.2 Invented case studies removed from the international city pages (trust and legal)

Six city pages showed "How We Built…" case studies with invented figures. There is no such project in the real portfolio of 9 case studies.

| Page | Invented claim (EN + FR) | Now |
|---|---|---|
| Chicago | "Trading Dashboard Processing **$2 Billion** in Daily Volume" | "How We Design Real-Time Trading Dashboards" |
| Toronto | "AI Shopping Platform Processing **CAD 500M**"; impact list "**Series B funding (CAD 45M)** secured", "Email campaign revenue **up 2.8x**" | "How We Design AI-Powered E-Commerce Platforms"; the impact list now names design goals |
| Stockholm | "Gaming Platform Serving **10M Players in 50 Countries**" | "How We Design Web Platforms That Complement Mobile Games" |
| Dublin | image alt "Healthtech Platform Serving **200 Hospitals**" | Neutral description |
| Los Angeles | hardcoded image alt "Creator Platform Serving **50,000+ Influencers**" | Uses the section title |
| Boston | "How We Built a **HIPAA-Compliant** Patient Portal" | "How We Approach a Patient Portal with Online Appointment Booking" |
| Seattle | "How We Built an Enterprise Dashboard…" | "How We Design Enterprise Dashboards…" |

Two related fixes on the same sections:
- **Badges:** on 22 cities, "Success Story" / "Case Study" became "Our Approach" / "Notre approche".
- **Durations:**
  - 13 duration keys ("12 months", "16 months"…) now read "Timeline matched to project scope" / "Délai adapté à la portée du projet". This is the wording the Moroccan pages already used.
  - 9 blades had the duration **hardcoded in English**, so it also showed in English on the FR pages. They now use the new key `shared.x_timeline_scope`.

### 2.3 City attribution of testimonials, on all city pages

This extends the earlier Moroccan-city fix to the **30 international cities and Agadir**, in FR and EN.

| Before | After |
|---|---|
| "What our clients in Toronto say about us" | "What Our Clients Say About Us" |
| "Hear from businesses in Paris who…" | "Hear from clients who…" |
| "Success Stories from Dubai" | "Case Studies & Success Stories" |
| "See how we helped Chicago businesses…" | "See how we helped our clients…" |
| "See why Casablanca businesses choose CodeSommet…" | "See why clients choose CodeSommet…" |

- **Scale:** 142 elements across 35 city blades.
- **Method:** each element was replaced only when its whole rendered sentence matched one of these templates. Each now uses one `att_*` key per city.
- **What stays:** service claims ("Serving businesses in X", "Why Choose CodeSommet in X?") and FAQ questions are unchanged.
- **Testimonial cards:** they show real client names (Mohammed Chajia, Mounira Kajia, Samir from Dental Pro, GLS) with no city label, so the page is now consistent.

### 2.4 Case-study cards with the wrong facts

- **Worldwide page:** the cards described Mon Asso and Morocco Quest as "study-abroad platforms" in Germany, and GlamWorlds as a "corporate website" in the UAE. They now use the facts from the case studies:
  - Mon Asso: Laravel SaaS for nonprofits
  - GlamWorlds: Shopify sunglasses store
  - Morocco Quest: luxury travel agency, Laravel + Filament
- **Dental Pro:** labelled "India" on 17 city pages and "Morocco" on another. Neither fact appears in the case study, so the label now reads "E-commerce" (FR + EN).
- **New York FR:** "Financial Technologie" became "Technologie financière", and the missing FR subtitle was added (it was showing in English).

### 2.5 Remaining compliance claims (OWNER-DECISIONS §8, finished)

These claims, written as facts about CodeSommet's own work, now describe a design target (FR + EN):

| Before | After |
|---|---|
| Telemedicine: "Built in with a signed BAA" | "Built for HIPAA, BAA planned during scoping" |
| Telemedicine: "We build HIPAA-compliant video platforms… signed business associate agreements" | "…video platforms designed for HIPAA… we plan the business associate agreements with you and your providers during scoping" |
| Telemedicine: "HIPAA-compliant HD video calls", "HIPAA-compliant telemedicine platform" | "designed for HIPAA" |
| Healthcare: "HIPAA-compliant video consultations" | "Video consultations designed for HIPAA" |
| Fintech platform: "PCI-DSS compliant architecture" | "Architecture designed for PCI-DSS" |

**Kept on purpose:**
- Stripe's PCI-DSS compliance in the privacy policy, which is true of Stripe.
- Statements about what a client needs ("you need PCI-DSS Level 1 infrastructure").
- Statements that generic builders are not HIPAA-compliant.
- Meta keywords.

### 2.6 Checks that needed no change

- **Phone number:** +212 6 32 58 20 96 is **already published** as a `tel:` link on `/contact`, in the Organization schema `contactPoint`, on every legal page, and as the WhatsApp number. That answers "which number": no new number was added.
- **Conversion tracking:** already complete. `public/js/analytics.js` records phone, email, WhatsApp, Cal, CTA and form-submit events, links them to leads (`cs_vid`/`cs_sid`), and forwards them to GA4, GTM, Pixel and Clarity from the admin. Nothing to change.
- **Client credit links:**
  - Already in place on local-morocco-tours.com, morocco-quest.com, authenticmoroccoadventures.com, mednoukhal.com and gls-sprachzentrum.ma (`nofollow`).
  - **Missing on akoubri.com.** `BACKLINK_PLAN.md` is updated.
- **Tool pages:** 72 FR + 72 EN, all 200. No tool file changed on this branch.

## 3. Keywords

No keyword target changed. The FR and EN maps in `docs/seo/keyword-research-2026-12/KEYWORD_TO_PAGE_MAPPING.md` still apply. This pass added links and trust fixes and did not touch titles, H1s or meta descriptions.

## 4. Search Console

**Still not accessible.** As of 13 Dec, the service account `claude-seo@claude-seo-509618.iam.gserviceaccount.com` lists only local-morocco-tours.com and morocco-quest.com. No query, CTR or position data exists for codesommet.com, and none is invented here. Priorities still rest on Semrush (13 Dec) and on-page evidence.

## 5. Tests

| Check | Result |
|---|---|
| Targeted SEO suites (CityTestimonialAttribution, HomeFaqSchema, EnOnlyServicePages, EnDraftServicePages ×2, Localization, SeoMetadata, SitemapIntegrity) | **70 passed** (2,306 assertions), including the 3 tests in the new file |
| New `CityTestimonialAttributionTest` | 3 tests: no city attribution (EN, FR) and no "delivered project" framing |
| Full PHPUnit | **578 passed, 102 failed**. The 102 are `RenderSnapshotTest` fixtures, and the failing set is **identical** (case by case) to the baseline before this branch. Fixtures were not regenerated. |
| Full crawl of 330 sitemap URLs | All 200, 0 noindex, all self-canonical, one H1 each, titles ≤ 60, descriptions 70-155, 0 duplicate titles or descriptions, **0 non-2xx internal link targets** |
| JSON-LD on all 330 pages | 0 invalid blocks. FAQPage on 180 pages with no empty or markup-polluted Q&A. Organization and WebSite on 330. |
| EN-only pages | Self-canonical, no hreflang alternates, in the sitemap once |
| Frontend build | `vite build` into a scratch directory succeeds (56 modules). `npm run minify` produces content-identical `.min` files. No asset in `public/` changed. |
| `php -l` on every changed lang file | Clean |

## 6. Remaining

See `REMAINING_BLOCKERS.md` (owner decisions and the deploy blocker) and `SEO_NEXT_90_DAYS.md` (plan).
