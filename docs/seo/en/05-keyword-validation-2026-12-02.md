# CodeSommet: French Keyword Validation and English Keyword Map (2 Dec 2026)

**Branch:** `seo-analyzer-leads-2026-11-29` · **State:** committed locally (see §8). Not pushed, not deployed.
**Semrush spent today:** 40 units, 1 call. Everything else reuses earlier research.

## 0. Verdict

| Area | Decision |
|---|---|
| French keywords | **Keep all.** 0 replacements and 0 new secondary keywords. The 30 Oct strategy is still in place on every priority page. |
| English keywords | **The 9 Nov map stays valid.** 151 English URLs, all mapped. Med Noukhal (2 URLs) has been added. One safe English-only fix was applied to the homepage FAQ. |
| Multilingual technical SEO | **Clean.** 309 local sitemap URLs and a live spot-check: lang, canonical, hreflang, x-default, switcher and sitemap are all correct. |
| Main new risk | A **production-only** blog post (`/blog/vet-morocco-tour-companies`) is in English, served as `lang="fr"`, and has 10+ followed links to a tour operator. Owner decision 1 below. |

## 1. What was reused

| Source | Date | Units | Reused for |
|---|---|---|---|
| `docs/seo/2026/` workbook + report (French, 23 databases) | 30 Oct 2026 | 15,340 | French validation |
| `docs/seo/01-06` (Morocco waves 1-2) | 26-27 Oct 2026 | 3,010 | French validation |
| `docs/seo/en/` (English, us/uk/ca/au/ma + city databases) | 9 Nov 2026 | 5,710 | English map |
| `docs/seo/english/` final audit + owner decisions | 9 Nov 2026 | 0 | Open items |

The French data is one month old and was gathered for the same market and pages. Paying for it again would not change any decision.

## 2. French SEO

### 2.1 Priority pages checked (live render, 2 Dec)

The primary keyword appears in the title of 18 of the 19 priority pages, and in the H1 of 14. The others use a natural variant ("Création Site Web **au** Maroc", "Logiciel **de** Téléconsultation", "Devis Gratuit pour Votre Site Web"). The French slugs added in November now contain the keyword too, which strengthens the strategy.

| FR URL | Primary (db, vol/KD) | Title / H1 | Decision |
|---|---|---|---|
| `/` | création site web maroc (ma 1000/22) | ✔ / variant | KEEP |
| `/devis-site-web` | devis site web (ma 30) | ✔ / variant | KEEP |
| `/services/agence-seo-maroc` | agence seo maroc (ma 880/44) | ✔ / ✔ | KEEP |
| `/services/creation-site-ecommerce-maroc` | création site e-commerce maroc (ma 20) | ✔ / variant | KEEP |
| `/agence-web-casablanca` | agence web casablanca (ma 1000/52) | ✔ / ✔ | KEEP |
| `/creation-site-web-marrakech` | création site web marrakech (ma 590/19) | ✔ / ✔ | KEEP |
| `/creation-site-web-tanger` | création site web tanger (ma 320/11) | ✔ / ✔ | KEEP |
| `/agence-web-rabat` | agence web rabat (ma 260) | ✔ / ✔ | KEEP |
| `/agence-web-agadir` | agence web agadir (ma 140) | ✔ / ✔ | KEEP |
| `/agence-web-offshore-maroc` | agence web offshore (fr 480/19) | ✔ / ✔ | KEEP |
| `/creation-site-web-bruxelles` | création site web bruxelles (be 140/5) | ✔ / variant | KEEP |
| `/services/agence-web-sante` | agence web santé (fr 590/28) | ✔ / ✔ | KEEP |
| `/services/site-web-cabinet-medical` | site web cabinet médical (fr 20) | ✔ / ✔ | KEEP |
| `/services/logiciel-teleconsultation` | logiciel téléconsultation (fr 210/29) | variant / variant | KEEP |
| `/services/developpement-saas` | développement saas (fr 170/11) | ✔ / ✔ | KEEP |
| `/services/creation-site-immobilier` | création site immobilier (fr 390/19) | ✔ / ✔ | KEEP |
| `/services/plateforme-formation-en-ligne` | vendre des formations en ligne (fr 260/10) | ✔ / ✔ | KEEP |
| `/services/plateforme-e-learning-sur-mesure` | plateforme e-learning (fr 2400/31) | ✔ / ✔ | KEEP |
| `/outils/analyseur-site-web` | analyseur de site web / audit seo gratuit | ✔ / ✔ | **HARD KEEP** (the page is gaining positions; see the 29 Nov report) |

**Pages needing no change:** all other French pages (tools, case studies, international cities, legal, hubs). Their 30 Oct assignment still holds. International cities remain under owner decision F-02.

### 2.2 French watch items (no change made)

| Item | Why | Action |
|---|---|---|
| `/agence-web-maroc` (hub, formerly `/locations`) vs `/` on "agence web maroc" (ma 480) | The November FR slug made the hub an exact match for the homepage's secondary keyword. The hub is thin (505 words). | Keep the URL. Point "agence web maroc" anchors to `/` only. If Search Console shows both pages for this query, retitle the hub "Zones d'intervention". |
| `/realisations` title contains "Agence Web Maroc" | Low risk (30 Oct cannibalization list) | None |
| `/plateforme-formation-en-ligne` slug vs the 30 Oct rule that "plateforme de formation en ligne" belongs to e-learning | The slug uses that wording, but the title, H1 and copy target "vendre des formations en ligne". | None. Do not change the URL. |

### 2.3 French secondary keywords

None added. The 30 Oct implementation already placed the measured secondary keywords (see `docs/seo/2026/SEO_IMPLEMENTATION_REPORT.md` §3). The content gaps found then (price guide, e-commerce in Morocco guide) are now blog articles.

## 3. English SEO

### 3.1 Pages

151 indexable English URLs in the sitemap: 66 tools, 36 cities, 17 services, 9 case studies, 9 case-study videos, 7 core pages, 5 legal, 1 homepage, 1 blog index. The full map is `02-english-keyword-to-page-map.csv` (now 161 rows, including 7 French-content `/en/blog/*` rows and 3 drafts).

**Changes since 9 Nov:** only `/en/our-work/mednoukhal` and its `/video` page are new. Every English title still matches the map (0 drift).

### 3.2 Commercial pages: primary keyword (US vol / KD) and secondaries

| URL | Primary | Main secondaries | Intent | Lead potential |
|---|---|---|---|---|
| `/en` | custom web development company (2,400 / 31) | web development company 14,800/64 · web development agency 9,900/55 | Commercial | High |
| `/en/get-quote` | website quote (110 / 15) | — | Transactional | High |
| `/en/web-development-company/worldwide` | offshore web development company (210 / 8) | outsource web development 1,000/20 · web development outsourcing 320/9 · offshore web development 390/16 | Commercial | High |
| `/en/services/ecommerce-website-development` | custom ecommerce development (1,300 / 21) | ecommerce website development 5,400/41 · ecommerce development services 2,900/33 | Commercial | High |
| `/en/services/saas-platform-development` | saas development company (1,900 / 28) | saas development services 2,400/23 · mvp development services 2,400/24 · mvp development company 1,900/23 | Commercial | High |
| `/en/services/fintech-platform-development` | fintech software development company (2,400 / 35) | fintech app development 880/24 | Commercial | High |
| `/en/services/fintech-website-development` | fintech website design (140 / 7) | fintech website development 50/7 | Commercial | Medium |
| `/en/services/healthcare-website-development` | healthcare website design (1,900 / 21) | healthcare website development 720/22 | Commercial | High |
| `/en/services/telemedicine-website-development` | medical website design (2,400 / 32) | doctor website design 720/22 | Commercial | High |
| `/en/services/telemedicine-platform-development` | telemedicine software development (590 / 14) | telemedicine app development 720/18 | Commercial | High |
| `/en/services/elearning-platform-development` | custom lms development (720 / 14) | lms development company 720/18 | Commercial | High |
| `/en/services/edtech-platform-development` | edtech software development (590 / 4) | edtech development company 260/54 | Commercial | High |
| `/en/services/education-website-development` | school website design (720 / 7) | education website development 210/17 | Commercial | Medium |
| `/en/services/university-website-development` | university website design (210 / 13) | — | Commercial | Medium |
| `/en/services/real-estate-website-development` | real estate website design (1,900 / 43) | real estate website development 320/35 | Commercial | High |
| `/en/services/seo-maroc` | seo morocco (ma 90) | — | Commercial | Medium |
| `/en/services/online-course-platform-development`, language-school, study-abroad, immigration | no measurable English demand (0-90) | — | Commercial | Low (referral and proof) |
| `/en/web-development-company/{casablanca, marrakech, agadir}` | web design {city} (ma 10-30) | — | Commercial | Medium (expats, foreign buyers) |
| 27 international city pages | web development company {city} (0-1,600, mostly unreliable) | — | Commercial | Low (F-02) |
| 66 tools | one tool term each (e.g. broken link checker 8,100/28, utm builder 12,100) | see CSV | Informational | Low to medium (fix-CTA → quote) |
| 9 case studies + 9 videos, about, contact, industries, locations, legal | no target: proof and navigation pages | — | Navigational | Indirect |

**Med Noukhal (new, measured today, US):** website design for photographers 70/KD 35, photographer website design 30/38, videography website design 30, videographer website design 20. Too small to target. The page stays a proof page, like the other case studies. The current title is kept.

### 3.3 Implemented today (English only, safe)

`lang/en/home.php`: the homepage FAQ used "in Morocco" wording, which English buyers do not search (9 Nov finding). The 9 Nov roadmap (`03` §5) asked for broader wording.

| Key | Before | After | Data |
|---|---|---|---|
| `faq_title` | …About Website Development in Morocco | …About Custom Website Development | matches the page primary |
| `faq_q1` | How much does website development cost in Morocco? | How much does a website cost? | US 2,900/KD 20 · UK 1,300/KD 5 · AU 320 · CA 260 |
| `faq_a1` | "The cost of building a website in Morocco depends…" | "The cost of a website depends…" | rest of the answer unchanged |
| `faq_q6` | How do I choose a web agency in Morocco? | How do I choose a web development company? | US 110/KD 17 |

Title, meta, H1, URL, layout and French: unchanged. The rendered page shows the new text.

### 3.4 Missing English keywords and content opportunities (ranked)

| # | Opportunity | Data (US / UK) | Status | Needs |
|---|---|---|---|---|
| 1 | Publish the 3 draft pages: custom software development services, website redesign services, website maintenance services | 5,400/9 · 3,600/26 · 4,400/21 (UK 1,300 / 590 / 1,900) | Built 9 Nov, behind `EN_DRAFT_PAGES`, noindex | Owner answers in `docs/seo/english/OWNER-DECISIONS.md` §2-4 |
| 2 | English pricing guide "how much does a website cost" | 2,900/KD 20 · **UK 1,300/KD 5** | Not built. The blog is French-only (`fr_content_prefixes`). | Decision: English articles or not (owner decision 3 below) |
| 3 | White-label web development / design | 1,000/9 · 1,600/15 (UK 590/9 · 720/7) | No page | Owner: is white-label sold? |
| 4 | Shopify development agency | 1,900/8 (UK 1,600/22) | Stays on ecommerce page | Owner: more Shopify proof than GlamWorlds? |
| 5 | Technical / international SEO agency | 3,600/9 · 3,600/13 | SEO page is Morocco-only | Owner: sell SEO abroad? |

Already done since 9 Nov, so not repeated here: MVP section on the SaaS page, time-zone and outsourcing FAQs on the offshore page, and the Shopify/WooCommerce/custom FAQ on the ecommerce page.

## 4. Technical SEO (multilingual)

Local crawl of all 309 sitemap URLs (158 FR, 151 EN) plus a live spot-check of 8 URLs, the live sitemap and robots.txt.

| Check | Result |
|---|---|
| HTTP status | 309/309 = 200 |
| `<html lang>` matches language | 309/309 |
| Self-canonical (EN never canonicalizes to FR) | 309/309 |
| hreflang self + reciprocal + x-default = FR | 302/302 pages that carry hreflang |
| French blog articles (7) | No hreflang, by design (FR-only content) |
| Language switcher | Points to the equivalent page (e.g. EN healthcare → `/services/agence-web-sante`) |
| Titles > 60 / descriptions > 155 / H1 ≠ 1 / heading skips | 0 / 0 / 0 / 0 |
| Duplicate titles or descriptions (per language) | 0 |
| French words in EN titles/H1 | 0 |
| Prices/currency on EN pages | None shown (no MAD/EUR mismatch) |
| Live vs repo | Same tags. Live sitemap has 310 URLs: the extra one is the post below. |

### Issues

| Severity | Issue | Where | Fix |
|---|---|---|---|
| **High** | English article served as `lang="fr"`, on a French URL, with 10+ followed links to `local-morocco-tours.com`, and a topic (tourists vetting tour companies) that is not a CodeSommet buyer | Production DB only: `/blog/vet-morocco-tour-companies` (published 8 Nov) | Owner decision 1 |
| Medium | `/en/blog` is indexable and in the sitemap, but lists French article cards | `/en/blog` | Owner decision 3 |
| Low | Draft EN pages not live | 3 URLs | `OWNER-DECISIONS.md` |

### Cannibalization

- **Between languages:** none. Each FR/EN pair is tied together by hreflang and targets a different language.
- **English:** no change since the 9 Nov audit. There is one mild overlap, healthcare vs telemedicine-website. Watch it in Search Console.
- **French:** see §2.2. The new item is the `/agence-web-maroc` hub vs the homepage.

## 5. API usage

| | Units | Calls |
|---|---|---|
| Today | **40** | 1 (`phrase_these`, us, 5 keywords, 4 rows) |
| Reused, not re-bought | 24,060 | — |

Raw response: `raw/us-validate-gap-2026-12-02.json`, job file `raw/jobs-2026-12-02.json`. Logged in `storage/app/seo/semrush-usage.jsonl`.

**Remaining data gaps:** Semrush has almost no English data for Morocco (`ma`), and returns no data for most English city queries. No Search Console data was used: no GSC connector is configured in this session. Per-page GSC queries are the next real validation step, especially for the hub-vs-homepage and healthcare-vs-telemedicine pairs.

## 6. Owner decisions

1. **`/blog/vet-morocco-tour-companies`:** is it a paid or sponsored post (Linkuma/Linkavista verification tags were added recently)? If it is paid, Google requires `rel="sponsored"` on those links, or it can apply a site-wide manual action. In every case, the article is English on a `lang="fr"` page. **Recommended:** if paid, add `rel="sponsored"` and keep it out of internal linking; if not, unpublish it. It is admin content, so I did not change it.
2. **Draft EN pages:** answer `docs/seo/english/OWNER-DECISIONS.md` §2-4 to publish custom software and redesign first.
3. **English blog:** either write English articles (start with the pricing guide, opportunity #2), or noindex `/en/blog` and remove it from the sitemap and from `/blog`'s hreflang.
4. Still open from earlier: city-page testimonials attributed to "businesses in {city}", F-02, F-12, F-13.

## 7. Files changed today

- `lang/en/home.php`: 4 FAQ strings (§3.3)
- `docs/seo/en/02-english-keyword-to-page-map.csv`: +2 rows (Med Noukhal)
- `docs/seo/en/raw/jobs-2026-12-02.json`, `raw/us-validate-gap-2026-12-02.json`: new
- this report

Tests: `LocalizationTest` 36/36 OK; `SeoMetadataTest` + `SitemapIntegrityTest` OK; `RenderSnapshotTest` 102/104 failing **before and after** the change (French fixture drift, pre-existing, no EN route).

---

## 8. Owner decisions applied (2 Dec 2026, second pass)

Owner approved: the French keywords, the English map, the homepage FAQ wording and the 2 Med Noukhal rows. No further Semrush units were spent.

### 8.1 `/blog/vet-morocco-tour-companies` (production database only)

| Finding | Evidence |
|---|---|
| Compensated relationship | The article says: "CodeSommet developed this Local Morocco Tours website and has worked on its SEO". The links help a paying SEO client, so Google treats them as compensated links. |
| Not a marketplace sale (as far as the site shows) | Published 8 Nov. The Linkuma/Linkavista verification tags arrived later, on 29 Nov. |
| Link volume | 22 followed links to `local-morocco-tours.com` in about 2,500 words, with keyword-rich anchors |
| Wrong language | English text on a `lang="fr"` page, `inLanguage: fr`, `og:locale fr_FR` |

**Repo change (this commit):** two settings per article in the admin:
- **Langue du contenu:** `fr`/`en`. When it differs from the interface language, it sets `lang` on the article title, excerpt and body. It also sets `inLanguage` and `og:locale`.
- **Liens externes rémunérés:** adds `rel="sponsored noopener"` to every outbound link at display time, and keeps any existing `rel` values. Internal links are untouched. Because the attribute is added at render time, editing the post in the editor cannot remove it.

The article is kept, unchanged. **Production data change (separate, after deploy):** in `/admin/blog`, edit this post, set *Langue du contenu = Anglais*, tick *Liens externes rémunérés* and save. No SQL needed.

### 8.2 Draft English pages (no change, not published)

All three services are actually offered: the quote form lists "Refonte de site web" and "Maintenance de site web", and the homepage has a "Website maintenance and support" banner. The 9 Nov audit (`docs/seo/english/FINAL-LAUNCH-READINESS.md` §5) still holds:

| Page | Content | Recommendation | Missing from owner |
|---|---|---|---|
| Custom software development (5,400/KD 9) | Original, about 1,700 words, proof from Hssabek, Mon Asso and GLS | **Publish** once you confirm the copy | Optional: data migration and team training (OWNER-DECISIONS §4), integrations actually delivered (§5) |
| Website redesign services (3,600/KD 26) | Original, about 1,650 words, proof from Authentic Morocco Adventures and GlamWorlds | **Publish** once you confirm the copy | Optional: platform migrations (§6) |
| Website maintenance services (4,400/KD 21) | Original, about 1,350 words | **Hold** | Required: what a plan includes, how urgent requests are handled, whether hosting is included (§2), and whether you take over sites built by others (§3) |

To publish, follow `04-english-implementation-report.md` §4 (remove the noindex line, add a sitemap entry and internal links, set `EN_DRAFT_PAGES=true`).

### 8.3 `/en/blog` kept out of the index

- `config/localization.php` → `noindex_translations: ['/blog']`. `/en/blog` stays available to visitors (and the language switcher still links to it), with `noindex, follow`.
- `/en/blog` has been removed from the sitemap, and `/blog` no longer declares an `en` hreflang alternate. Leaving it would have pointed hreflang at a noindexed page.
- Layout fix: `<meta name="googlebot">` was hard-coded to `index, follow` and contradicted page-level noindex (on the drafts and on `/blog/preview` too). It now repeats the robots value when that value is noindex.
- **Undo:** remove `/blog` from `noindex_translations` once English articles exist. Start with the pricing guide.

### 8.4 Deliberately not changed

The French homepage, `/agence-web-maroc` and the healthcare / medical-practice mapping stay as they are until Search Console shows real overlap.

### 8.5 Validation

| Check | Result |
|---|---|
| Full PHPUnit | 661 tests. Only failures: the 102 `RenderSnapshotTest` cases, **pre-existing** (same 102 before any change today; French fixture drift, no relation to this work) |
| New `BlogPostLanguageAndSponsoredLinksTest` | 5/5 (defaults unchanged, EN marking, sponsored only on external links, admin save and clear, invalid language rejected) |
| `LocalizationTest` (updated for `/en/blog`), `SeoMetadataTest`, `SitemapIntegrityTest`, `EnDraftServicePagesTest`, `BlogSecurityTest` | Pass |

### 8.6 Deploy checklist (needs approval)

1. Merge to `main`, then pull on the server and run `deploy.sh`.
2. `php artisan migrate --force`: new columns `blog_posts.language` and `has_sponsored_links`. Defaults are `fr` and off, so existing posts are unchanged.
3. `php artisan view:clear` and `config:clear`.
4. Admin: update `/blog/vet-morocco-tour-companies` (§8.1).
5. Check: `/en/blog` shows `noindex`; the sitemap no longer lists `/en/blog`; the article's outbound links show `rel="sponsored noopener"`.
