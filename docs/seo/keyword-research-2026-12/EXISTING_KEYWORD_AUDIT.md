# Existing Keyword Audit (13 Dec 2026)

**Scope:** every existing primary keyword, French and English. Row-level detail: `keyword-research-master.csv`. It keeps all 725 rows of the 30 Oct workbook mapping, the 161 rows of the English map, the 2 blog guides, and the 13 Dec data.

**Inputs reused (not re-bought):**
- 30 Oct workbook (15,340 units)
- 26-27 Oct Morocco waves (3,010 units)
- 9 Nov English research (5,710 units)
- 2 Dec validation and tool pass (480 units)

**New data:** 390 units (see `SEMRUSH_RESEARCH.md`).

**Has anything changed since the last validation (2 Dec)?** No service, city or core page changed. Diff `49998a5..HEAD` on `lang/fr` and `lang/en` touches only tool pages, which are the deployed 2 Dec tool pass.

## 0. Verdict

| Classification | FR primaries | EN primaries | Meaning here |
|---|---|---|---|
| KEEP | 100 | 151 (incl. 49 "no target" proof pages) | Right keyword, right page, on-page done |
| KEEP & IMPROVE | 3 | 0 | Right keyword, but it does not rank yet. Mostly off-page work. |
| EXPAND | 1 | 0 | Add measured secondaries that the page already ranks for |
| KEEP & EXPAND | 2 | 1 (draft) | Keep the primary and add one measured cluster |
| MONITOR | 37 | 0 | Low or no demand. No better keyword exists, so no change. |
| MERGE | 0 (2 watch items) | 0 | No proven cannibalization. 2 pairs to check in Search Console. |
| **REPLACE** | **0** | **0** | No keyword is demonstrably wrong |

**No existing primary keyword should be replaced.** Every money page targets the best measured keyword for its intent. The pages do not rank because of authority (Authority Score 7 vs 14-31) and because the site is recent in Semrush's index, not because of keyword choice. Replacing keywords now would throw away work deployed on 1 Nov and 8 Nov before Google has had time to evaluate it.

## 1. French money pages (Morocco market, `ma`)

| Current URL | Primary (db, vol/KD) | Title / H1 | 13 Dec ranking | Decision | Evidence |
|---|---|---|---|---|---|
| `/` | création site web maroc (ma 1000/22) | ✔ / variant | not in top 100 | **KEEP & IMPROVE** | Lowest-KD Moroccan head term. On-page complete: title, H1, slug-less homepage, price guide linked. Improve = authority + links. Do not retarget. |
| `/agence-web-casablanca` | agence web casablanca (ma 1000/52) | ✔ / ✔ | not in top 100 | **KEEP & IMPROVE** | Largest local query; KD 52 is the barrier (rhillane #1, AS 31). Needs local proof and links. |
| `/services/agence-seo-maroc` | agence seo maroc (ma 880/44) | ✔ / ✔ | not in top 100 | **KEEP & IMPROVE** | On-page complete: 11 FAQs incl. price + free audit, 6 links to the analyzer. Improve the Marrakech SEO block (agence seo marrakech 320/KD 20, CPC 6.43; page names Marrakech 5×) and authority. |
| `/creation-site-web-marrakech` | création site web marrakech (ma 590/19) | ✔ / ✔ | not in top 100 | **KEEP** | Office city; only legitimate Google Business Profile location. |
| `/creation-site-web-tanger` | creation site web tanger (ma 320/11) | ✔ / ✔ | not in top 100 | **KEEP** | Lowest KD of the city heads. |
| `/agence-web-rabat` | agence web rabat (ma 260) | ✔ / ✔ | — | **KEEP** | Rising trend (30 Oct). |
| `/agence-web-agadir` | agence web agadir (ma 140) | ✔ / ✔ | — | **KEEP** | + création site web agadir 90 |
| `/devis-site-web` | devis site web (ma 30) | ✔ / variant | — | **KEEP** | Conversion page. FR: devis création site internet 880/KD 16 is already a secondary. |
| `/services/creation-site-ecommerce-maroc` | création site e-commerce maroc (ma 20) | ✔ / variant | **fr pos 24 and 33** (see right) | **EXPAND** | The page's only rankings are FR "e commerce sur mesure" (fr 70/KD 9, pos 24) and "site e-commerce sur mesure" (fr 140/KD 7, pos 33). Make them explicit secondaries. Keep the primary: it is the exact service + slug, and Moroccan e-commerce demand is spread over boutique en ligne maroc 140, site de vente en ligne maroc 140 and cmi paiement 170, all already covered by FAQs. |
| `/blog/prix-site-web-maroc-…` | création site web prix maroc (ma 30) | ✔ | — | **KEEP** | Price guides take 4 of the top 10 for the head term. |
| `/blog/e-commerce-maroc-guide-…` | e-commerce maroc (ma 480/11) | ✔ | — | **KEEP** | Feeds the e-commerce page. |

## 2. French pages for francophone markets (`fr`, `be`)

| Current URL | Primary | Decision | Evidence |
|---|---|---|---|
| `/agence-web-offshore-maroc` | agence web offshore (fr 480/19) | **KEEP & EXPAND** | "développement web sur mesure" (fr 1,600/KD 10) is already in the copy 8×. Laravel candidate paragraph (agence laravel fr 720/KD 24, see SEMRUSH_RESEARCH §2). |
| `/services/developpement-saas` | développement saas (fr 170/11) | **KEEP & EXPAND** | Ranks pos 53 for "faire développer une plateforme saas" (fr 70/14). Expand: application web sur mesure (fr 480/KD 14, existing secondary) + Laravel proof (Hssabek, Mon Asso). |
| `/services/plateforme-e-learning-sur-mesure` | plateforme e-learning (fr 2400/31) | **KEEP** | Blog LMS article ranks 31-45 for related terms: healthy support, not cannibalization. |
| `/services/agence-web-sante` | agence web santé (fr 590/28) | **KEEP** | Watch overlap with cabinet médical. |
| `/services/site-web-cabinet-medical` | site web cabinet médical (fr 20) | **KEEP** | Different audience (private practice). |
| `/services/logiciel-teleconsultation` | logiciel téléconsultation (fr 210/29) | **KEEP** | |
| `/services/creation-site-immobilier` | création site immobilier (fr 390/19) | **KEEP** | |
| `/services/plateforme-formation-en-ligne` | vendre des formations en ligne (fr 260/10) | **KEEP** | |
| `/creation-site-web-bruxelles` | création site web bruxelles (be 140/5) | **KEEP** | |
| `/developpement-web-paris` | développement web paris (fr 260/31) | **KEEP** | F-02 Keep |
| `/services/developpement-fintech` | développement fintech (fr 0) | **MONITOR** | No alternative with evidence: "plateforme de paiement" means payment providers. |
| `/services/creation-site-web-fintech` | site web fintech (fr 30) | **MONITOR** | |
| EdTech, école, université, école de langues, études à l'étranger, cabinet immigration (6 pages) | fr 0-20 | **MONITOR** | Relevance anchors backed by case studies. The EN siblings carry the demand (edtech software development us 590/KD 4, school website design us 720/KD 7). |

## 3. Hubs, core, blog, case studies, tools

| Group | Count | Decision | Note |
|---|---|---|---|
| `/agence-web-maroc` (hub) | 1 | **MONITOR (merge watch)** | Exact-match slug for the homepage secondary "agence web maroc" (ma 480/53). If Search Console shows both URLs on that query, retitle the hub "Zones d'intervention". Do not change the URL. |
| `/outils` (hub) | 1 | **KEEP (watch)** | New on 13 Dec: the hub ranks 43-81 for "analyse/audit site gratuit" queries that belong to `/outils/analyseur-site-web` (HARD KEEP). Low risk. |
| Core (`/a-propos`, `/contact`, `/realisations`, `/secteurs`, `/blog`) | 5 | **KEEP** | Brand and navigation pages |
| Blog articles (SaaS, immobilier, LMS, télémédecine, fintech) | 5 | **KEEP** | Supporting long-tail; they rank 30-68 for informational SaaS/LMS terms |
| Case studies + video pages | 18 | **KEEP** | Proof pages. "mon asso facile" (fr 260) pos 52 is the client's brand query: no target. |
| Tools | 72 | **KEEP** | Retuned and deployed 2 Dec (2c8d872). All the current traffic. Do not touch. |
| International city pages (27, French copy) | 27 | **MONITOR** | French demand is about 0. The EN siblings carry the local-language demand. F-02 per-city recommendations still stand (Keep 5 / Localize 3 / Consolidate 10 / Redirect 9) and remain an owner decision. Not REPLACE: no rankings to lose, but a change needs 301s and hreflang-pair handling. |

## 4. English pages

The 9 Nov map was validated on 2 Dec (0 title drift) and approved by the owner. Nothing has changed since. **All KEEP.**

| Page | Primary (us vol/KD) | Decision |
|---|---|---|
| `/en` | custom web development company (2,400/31) | KEEP |
| `/en/web-development-company/worldwide` | offshore web development company (210/8) | KEEP. New candidate secondary: outsource laravel development (us 140/KD 5). |
| `/en/services/saas-platform-development` | saas development company (1,900/28) | KEEP |
| `/en/services/ecommerce-website-development` | custom ecommerce development (1,300/21) | KEEP |
| `/en/services/healthcare-website-development` | healthcare website design (1,900/21) | KEEP |
| `/en/services/telemedicine-website-development` | medical website design (2,400/32) | KEEP |
| `/en/services/real-estate-website-development` | real estate website design (1,900/43) | KEEP |
| `/en/services/fintech-platform-development` | fintech software development company (2,400/35) | KEEP |
| `/en/services/elearning-platform-development` | custom lms development (720/14) | KEEP |
| `/en/services/edtech-platform-development` | edtech software development (590/4) | KEEP |
| other EN services, cities, tools | see `docs/seo/en/02` | KEEP |
| Draft: custom software development | custom software development services (5,400/9) | **KEEP & EXPAND** (draft). Add a Laravel section: laravel development services us 1,000/KD 20, hire laravel developer 880/KD 15. |
| Drafts: redesign, maintenance | 3,600/26 · 4,400/21 | KEEP (draft; owner decisions pending) |

## 5. Cannibalization check

| Pair | Shared intent | Risk | Evidence | Action |
|---|---|---|---|---|
| `/` vs `/agence-web-maroc` | agence web maroc | MEDIUM | Hub slug is the exact match since 8 Nov | Watch in Search Console. Retitle the hub if both URLs appear. |
| `/outils` vs `/outils/analyseur-site-web` | analyse / audit site gratuit | LOW | Hub ranks 43-81 (13 Dec) | None. The analyzer is the stronger page (pos 9-20 on 2 Dec). |
| `/services/agence-web-sante` vs `/services/site-web-cabinet-medical` | site web médical | LOW-MEDIUM | Titles now split by audience | Watch |
| `/services/agence-seo-maroc` vs `/creation-site-web-marrakech` | agence seo marrakech | LOW | Assigned to the SEO page; Marrakech page links to it 2× | None |
| e-learning vs formation en ligne vs EdTech | plateforme de formation | LOW | Distinct primaries (LMS vs vendre des formations vs B2B product) | None |
| FR ↔ EN pairs | — | none | hreflang pairs, different languages | None |

No HIGH-risk cannibalization remains. The 30 Oct HIGH pair (robots-txt-tester vs robots-validator) belongs to the tools pass and is out of this audit's commercial scope.
