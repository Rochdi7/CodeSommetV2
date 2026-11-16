# CodeSommet English SEO: Final Launch Readiness

**Audit date:** 2026-11-09 · **Scope:** English pages, keyword map, 3 draft service pages · **Nothing was committed, pushed, deployed or enabled.** No Semrush units were spent in this audit.

## 1. Executive summary

**Overall decision: CONDITIONAL GO.** The technical implementation is sound, and the existing English pages are safe. Publication of the draft pages depends on the owner confirmations in `OWNER-DECISIONS.md`.

| Draft page | Decision |
|---|---|
| `/en/services/custom-software-development` | **READY FOR OWNER APPROVAL** |
| `/en/services/website-redesign-services` | **READY FOR OWNER APPROVAL** |
| `/en/services/website-maintenance-services` | **NEEDS CONTENT CHANGES** (the real scope of the offer must come from the owner) |

Main results:

- Technical SEO on all 149 English URLs passed: 0 broken internal links, 0 missing assets, 0 invalid JSON-LD, hreflang reciprocal on every page.
- **One live problem matters more than anything on the drafts:** every city page presents the same named testimonials and case studies as coming from "businesses in" that city. It predates this work, and I did not rewrite it (section 15, owner decision 1).
- I removed or softened claims in the drafts that had no evidence, including data migration, team training, accounting integrations, security hardening, technical SEO maintenance and platform migration.
- No keyword cannibalization requires a URL change.
- Tests: 651 total, 636 passing, 15 failing. **0 new failures.** The 15 failures are the same French city snapshot tests as before this work.

## 2. Repository state before and after

| | Before audit | After audit |
|---|---|---|
| Branch | `main` | `main` |
| HEAD | `a024477` | `a024477` (no commit made) |
| Status entries | 32 (23 modified, 9 untracked) | 35 (24 modified, 11 untracked) |

New in this audit: `structured-data.blade.php` modified; 2 test files and `docs/seo/english/` added. The 3 draft language files, 2 English language files and the `docs/seo/en` reports were edited.

**`public/css/components.css` and `components.min.css`:** confirmed not part of the SEO work, and left untouched. Evidence: both files are dated 2026-11-08 20:15, before the English research began on 2026-11-09. The only source change is the 5-line `.max-w-[900px]` rule, used by `blog/show` and `blog/preview`. A fresh esbuild of the source matches the `.min` file exactly, apart from line endings.

### Claims from the previous report, re-verified

| Claim | Result |
|---|---|
| 149 indexable English URLs | Confirmed |
| 7 `/en/blog/*` French, canonical to FR | Confirmed |
| 112 of 156 URLs have keyword targets | **Corrected to 109.** Three primaries were removed as unreliable or unattainable (section 3). |
| 347 keywords, 475 measurements | Confirmed from `docs/seo/en/raw/all-keywords.csv` |
| 5,710 units, 26 calls | Confirmed from `storage/app/seo/semrush-usage.jsonl` |
| 18 pages optimized, 58 value edits | Confirmed |
| Drafts 404 with flag off | Confirmed (section 7) |
| CSS change unrelated | Confirmed (above) |
| 647 tests, 15 failures | Confirmed then; now 651 after adding 4 tests |
| Map's "no data" entries | **Report error found.** Measured keywords from broad and question reports were shown as "no data". Fixed. |

## 3. Keyword strategy audit

The strategy holds: English buyers search by service or for offshore help, not for "Morocco" (US volume 0 to 70).

| Check | Finding | Action |
|---|---|---|
| One clear primary per page | Yes. No primary keyword is used on two pages. | None |
| Generic head terms | Not targeted as primaries. KD 54 to 67 in most markets. | None |
| "custom software development services" KD 9 | Misleading. The US top 10 is enterprise vendors (Itransition, Luxoft, Intellias, Chetu, Simform) plus listicles. Expect long-tail queries first. | Documented |
| `website cost calculator` on Get Quote | Intent mismatch: the page has no calculator. | Removed from map |
| `woocommerce development company` on Ecommerce | Weak support: 2 passing mentions, no WooCommerce case study. | Removed from map |
| `dental website design` on Telemedicine Website | Not satisfied. Dental Pro is an ecommerce store, not a practice website. | Removed from map |
| `remove duplicate lines` on Text Editor | A feature of the tool, not the page's topic. | Moved to secondary |
| `page speed checker` | KD 100. Not a realistic target. | Primary removed |
| `bulk url editor` | 0 US searches. | Primary removed |
| `web design case studies` on Our Work | Page is about web development. | Swapped with `web development case studies` |
| Very large tool terms (QR code, word counter, JSON formatter, lorem ipsum, image compressor) | KD 69 to 100 and little buying intent. Technically relevant, commercially irrelevant. | Keep as is, expect little |
| City keywords with 0 or no data | Riyadh, Cairo, Madrid, Barcelona (0); Paris, Brussels, Zurich, Stockholm, Lisbon, Rome, Milan, Tunis, Lagos (no data); Berlin 10, Copenhagen 20 | Flagged as unreliable (section 11) |

Important commercial terms still without a page: web application development, MVP development, Shopify, white-label, international SEO. These are covered in `OWNER-DECISIONS.md` or sections 9 and 10.

## 4. Keyword cannibalization findings

No conflict requires merging or changing a URL.

| URL A | URL B | Shared keyword or intent | Conflict? | Recommended action | Evidence |
|---|---|---|---|---|---|
| `/en/services/saas-platform-development` | draft custom software | custom web applications | No, if kept distinct | SaaS page sells products; draft covers internal systems. Link them when published. | Different primaries (1,900 / 28 vs 5,400 / 9). SaaS FAQ 10 mentions non-SaaS apps. |
| `/en/services/healthcare-website-development` | `/en/services/telemedicine-website-development` | medical websites | **Mild, real** | Keep both, watch Search Console for both pages appearing on the same queries. | Healthcare H1 says "Medical and Telehealth Websites"; the other title says "Medical Practice & Telemedicine Website Design". |
| `/en/services/elearning-platform-development` | `/en/services/edtech-platform-development` | LMS | Mild | Elearning owns LMS terms. No change. | EdTech description mentions "sellable LMS products", in a B2B product sense. |
| `/en/services/elearning-platform-development` | `/en/services/online-course-platform-development` | online learning | No | None | Training organizations vs selling courses. |
| `/en/services/fintech-website-development` | `/en/services/fintech-platform-development` | fintech | No | None | Marketing site vs software; separate primaries. |
| `/en` | `/en/web-development-company/worldwide` | web development in Morocco | No | None | Custom vs offshore intent; "web development morocco" has 0 US searches. |
| `/en/locations` | `/en/web-development-company/worldwide` | Morocco and worldwide | Low | Keep the hub as navigation. | Hub has no keyword target. |
| `/en/tools` | `/en/tools/website-analyzer` | seo audit tool | Low | Analyzer owns it. | Both mapped; the index has its own primary (free seo tools). |
| `/en/tools/robots-txt-tester` | `/en/tools/robots-validator` | robots.txt | No | Keep both. | Different functions. |
| `/en/tools/html-minifier` | `/en/tools/css-minifier` | CSS minification | Low | None. | HTML title mentions CSS as a feature; primaries differ. |
| 30 international city pages | each other | template content | **No keyword conflict, but thin duplication** | See section 11. | Unique content 7.2% to 30.6%, median 13.1%. |
| English pages | French pages | same topics | No | None | Reciprocal hreflang on all 149. |

## 5. Review of the three draft service pages

Every draft explains what is delivered, the process and how to request a quote, and uses the existing site design. Copy was changed where claims lacked support. Classification follows your VERIFIED / UNVERIFIED / FALSE OR MISLEADING scale. Marketing copy elsewhere on the site does not count as verification, because earlier audits found it unreliable.

### Custom software development: READY FOR OWNER APPROVAL

Proof: Hssabek, Mon Asso and GLS Sprachenzentrum, all real case studies.

| Statement | Class | Evidence | Action |
|---|---|---|---|
| Custom CRM, back-office systems, multi-tenant SaaS, workflow automation | VERIFIED | GLS (CRM, automated payroll, attendance, payments), Hssabek, Mon Asso | Kept, wording narrowed to what those projects show |
| Laravel and React | VERIFIED | 4 Laravel case studies, Akoubri in React | Kept |
| Next.js | UNVERIFIED | No case study uses it | Removed from all 3 drafts |
| "We migrate your data" | UNVERIFIED | Only marketing copy on EdTech and eLearning pages | Removed |
| "Train your team" | UNVERIFIED | Only marketing copy on Healthcare and Education pages | Removed |
| Accounting and email integrations | UNVERIFIED | Accounting only in the Copenhagen page copy | Removed; payment gateways kept |
| Client portals | UNVERIFIED | SaaS FAQ only | Removed |
| Code and data ownership | VERIFIED as advice only | Terms of Service: rights to final deliverables pass on full payment | Kept as buyer advice, no guarantee made |
| Staged delivery, remote work, 24-hour quote | VERIFIED | Site process pages, Worldwide FAQ, quote form | Kept |

### Website redesign services: READY FOR OWNER APPROVAL

| Statement | Class | Evidence | Action |
|---|---|---|---|
| Redesigns are offered | VERIFIED | Quote form option; SEO FAQ 4; 2 case studies | Kept |
| Authentic Morocco Adventures | VERIFIED | Case study: "complete redesign", old site described, client quote | **Added**; it is the strongest proof |
| GlamWorlds as a redesign | VERIFIED | Case study: "existing storefront", "This Shopify redesign" | Kept, relabelled |
| Redirect plan and URL preservation | VERIFIED | SEO FAQ 4 | Kept |
| H1 "That Keep Your Rankings" | FALSE OR MISLEADING | Contradicted by the FAQ on the same page: rankings cannot be guaranteed | Changed to "Planned Around Your SEO" |
| "Rankings carry over" | FALSE OR MISLEADING | Same | Removed |
| Moving clients to another platform | UNVERIFIED | AMA was rebuilt on Laravel, previous platform unknown | Rewritten as something checked during scoping |

Added on request: redesign versus rebuild, and what changes when switching platform.

### Website maintenance services: NEEDS CONTENT CHANGES

Maintenance is genuinely offered (homepage banner, contact and quote form options, Worldwide FAQ 6). What is missing is any record of what a plan includes, so the page cannot yet answer the buyer's main question with authority.

| Statement | Class | Evidence | Action |
|---|---|---|---|
| Maintenance is offered | VERIFIED | Homepage, contact form, quote form, Worldwide FAQ | Kept |
| Software updates, security updates, content updates, bug fixes | UNVERIFIED | Banner and city FAQ wording only | Kept in plain terms, "agreed in your quote"; owner to confirm |
| Security hardening and access review | UNVERIFIED | No evidence | Removed |
| Continuous performance monitoring | UNVERIFIED | City FAQ only | Reworded to performance fixes, which delivered projects do show |
| Technical SEO maintenance | UNVERIFIED | No evidence as a maintenance service | Removed; replaced by hosting support (site-stated) |
| Maintaining sites built by other agencies | UNVERIFIED | No evidence | Promise removed; page now says it must be checked first |

## 6. Review of the 18 optimized pages

All 18 keep unique, natural titles, accurate descriptions and one H1. No URL, canonical, hreflang or French translation changed (`lang/fr` shows no changes).

Corrected in this audit:

- **eLearning H1** read "...Development: LMS for schools", repeating LMS. Now "Custom LMS and eLearning Platform Development for Schools, Training Centers and Companies".
- **Website Readiness H1** did not match its title. Now "Free Website Launch Checklist and Readiness Checker".

Keyword density is low everywhere: the highest primary-keyword density is under 2%. Internal links on these pages all resolve.

## 7. Technical SEO verification

| Check (all 149 English sitemap URLs unless noted) | Result |
|---|---|
| HTTP status | 149 × 200, plus 7 blog URLs × 200 |
| `<html lang="en">` | All |
| Self-canonical | All 149 |
| hreflang fr, en, x-default | All 149, reciprocal with the French page, matching the sitemap |
| Robots | `index, follow` on all 149 |
| Sitemap | All 149 present; 0 draft pages |
| Internal link targets | 311 checked: 0 broken, 0 redirecting |
| Links from English pages to French pages | Only the language switcher |
| Local assets | 174 checked, 0 missing |
| Duplicate titles, descriptions, H1 | 0 |
| JSON-LD | Valid on all pages |
| Trailing slash (live) | `/en/about/` → 301 → `/en/about` |
| Old URLs | `/about` → 301 → `/a-propos` |

**The 7 `/en/blog/*` URLs:** intentional and technically correct. `fr_content_prefixes` in `config/localization.php` gives them a canonical to the French article, no hreflang and no sitemap entry. They must stay that way until real English articles exist.

**Bug fixed:** 51 English pages had the title's tagline in their schema name and breadcrumb (e.g. "Free Broken Link Checker – Find 404 Errors"). The title parser now also handles ` – ` and `: ` in English only. French output is unchanged.

### Draft page behaviour

| State | `/en/services/<draft>` | `/services/<draft>` | Sitemap |
|---|---|---|---|
| Flag off (default) | 404 | 404 | Absent |
| Flag on (local process only) | 200, `noindex, follow`, no hreflang link | 404 | Absent |

The flag is not set in `.env`, and the drafts have no internal links.

## 8. English blog recommendation

`/en/blog` has English navigation but French article cards and a French featured article. It is in the sitemap and gets a link from the footer of every English page. An English visitor lands on French content, which is a poor experience.

**Recommendation:** publish a small number of real English articles, and until then remove `/en/blog` from the English navigation and set it to `noindex`. Do not machine-translate the French articles. Most are about Morocco, which English buyers do not search for. Needs owner decision.

## 9. Website pricing guide recommendation

**Yes: one high-quality English article**, targeting `how much does a website cost` (US 2,900 / KD 20; UK 1,300 / KD 5). The UK figure is the more attractive. Grouped questions: cost to build, small business cost, what affects price.

Content: project types, cost factors, recurring costs, how to compare quotes, and a path to `/en/get-quote`. No CodeSommet prices or packages.

Constraint: the blog cannot host an English article today, because `/en/blog/<slug>` canonicalizes to French. It needs either a static English page or blog language support. That second option is a schema change, so it is out of scope here.

## 10. MVP development recommendation

**No new URL.** The SaaS page already mentions MVPs in FAQ 8 and 9, and its pricing FAQ explains what affects cost. A dedicated section with "MVP development cost" (US 320 / KD 13) and "MVP development services" (2,400 / 24) is the right next step. Create a separate page only if Search Console shows MVP queries reaching the SaaS page in volume.

The section needs an English-only block in a Blade file shared with French, so I did not add it during this audit.

## 11. City-page consolidation recommendation

Nothing was deleted or redirected.

The 30 international pages are mostly template variations: unique 5-word sequences range from 7.2% to 30.6% (median 13.1%), and every page reuses the same set of case studies and testimonials. Real local value is limited to some industry framing. They are well linked internally, so link equity is spread across many thin pages.

- **Tier A (8):** measured demand. Keep and add real local substance.
- **Tier B (7):** some demand, weaker or harder. Keep and review with Search Console in 4 to 8 weeks.
- **Tier C (15):** no measurable English demand. Candidates to noindex or consolidate into `/en/web-development-company/worldwide`.

Paris and Brussels are in Tier C only for English: their French pages are a separate question.

| City | DB | Volume | KD | Unique % | Closest page similarity | Closest page | In-body inbound links | Tier |
|---|---|---|---|---|---|---|---|---|
| abudhabi | ae | 390 | 18 | 30.6 | 0.43 | berlin | 3 | A: keep, add real local substance |
| chicago | us | 590 | 32 | 13.5 | 0.74 | denver | 7 | A: keep, add real local substance |
| denver | us | 320 | 31 | 13.4 | 0.74 | chicago | 7 | A: keep, add real local substance |
| dubai | ae | 1,600 | 31 | 10.3 | 0.74 | lagos | 20 | A: keep, add real local substance |
| london | uk | 880 | 37 | 13.8 | 0.69 | paris | 23 | A: keep, add real local substance |
| los-angeles | us | 480 | 33 | 13.6 | 0.7 | new-york | 7 | A: keep, add real local substance |
| new-york | us | 720 | 35 | 14.7 | 0.7 | los-angeles | 7 | A: keep, add real local substance |
| toronto | ca | 1,000 | 33 | 10.3 | 0.8 | vancouver | 7 | A: keep, add real local substance |
| amsterdam | nl | 260 | 14 | 15.0 | 0.71 | berlin | 7 | B: keep for now, review with Search Console |
| austin | us | 260 | 70 | 15.7 | 0.71 | denver | 7 | B: keep for now, review with Search Console |
| boston | us | 140 | 55 | 14.4 | 0.72 | chicago | 7 | B: keep for now, review with Search Console |
| dublin | ie | 260 | 58 | 14.8 | 0.66 | london | 7 | B: keep for now, review with Search Console |
| san-francisco | us | 90 | 27 | 12.7 | 0.71 | vancouver | 23 | B: keep for now, review with Search Console |
| seattle | us | 140 | 34 | 11.4 | 0.78 | vancouver | 7 | B: keep for now, review with Search Console |
| vancouver | ca | 260 | 46 | 9.5 | 0.8 | toronto | 7 | B: keep for now, review with Search Console |
| barcelona | es | 0 | n/a | 8.4 | 0.78 | madrid | 6 | C: consolidation candidate |
| berlin | de | 10 | n/a | 13.1 | 0.72 | copenhagen | 7 | C: consolidation candidate |
| brussels | be | no data | n/a | 16.0 | 0.65 | dublin | 7 | C: consolidation candidate |
| cairo | eg | 0 | n/a | 10.2 | 0.73 | lagos | 3 | C: consolidation candidate |
| copenhagen | dk | 20 | n/a | 15.6 | 0.72 | berlin | 7 | C: consolidation candidate |
| lagos | ng | no data | n/a | 9.2 | 0.74 | dubai | 3 | C: consolidation candidate |
| lisbon | pt | no data | n/a | 8.4 | 0.8 | madrid | 5 | C: consolidation candidate |
| madrid | es | 0 | n/a | 7.2 | 0.8 | lisbon | 5 | C: consolidation candidate |
| milan | it | no data | n/a | 7.6 | 0.72 | rome | 5 | C: consolidation candidate |
| paris | fr | no data | n/a | 15.5 | 0.69 | london | 23 | C: consolidation candidate |
| riyadh | sa | 0 | n/a | 10.7 | 0.74 | tunis | 3 | C: consolidation candidate |
| rome | it | no data | n/a | 7.6 | 0.72 | milan | 5 | C: consolidation candidate |
| stockholm | se | no data | n/a | 12.3 | 0.71 | zurich | 7 | C: consolidation candidate |
| tunis | tn | no data | n/a | 8.3 | 0.74 | riyadh | 4 | C: consolidation candidate |
| zurich | ch | no data | n/a | 16.2 | 0.71 | stockholm | 7 | C: consolidation candidate |

## 12. Business claims requiring owner confirmation

See `OWNER-DECISIONS.md`. Summary: city testimonials, maintenance scope, sites built by others, data migration and training, integrations, platform migration, Marrakech office, HIPAA / BAA / ISO, CMI.

## 13. Bugs discovered and fixes applied

| # | Issue | Origin | Fix |
|---|---|---|---|
| 1 | 51 English schema names and breadcrumbs included the tagline | Pre-existing | Locale-gated line in `structured-data.blade.php`, test added |
| 2 | Redesign H1 promised rankings, contradicting its FAQ | My draft | Rewritten |
| 3 | Unsupported claims in the 3 drafts | My draft | Removed or softened (section 5) |
| 4 | Authentic Morocco Adventures missing as redesign proof | My draft | Added |
| 5 | eLearning H1 repeated "LMS" | My earlier edit | Fixed |
| 6 | Website Readiness H1 did not match title | My earlier edit | Fixed |
| 7 | Keyword map showed "no data" for measured broad and question keywords | My report | Fixed, reports regenerated |
| 8 | SEO page questions looked up in the wrong database | My report | Fixed |
| 9 | 7 weak or unreliable keyword mappings | My report | Corrected (section 3) |
| 10 | Earlier message said 42 browser runs (it was 14) | My summary | Corrected earlier in the session |

Tests added: `EnDraftServicePagesEnabledTest` (3 tests) and `EnglishSchemaNamesTest` (1 test).

## 14. Tests and browser verification

| Check | Result |
|---|---|
| Total tests | 651 |
| Passed | 636 |
| Failed | 15 |
| New failures | 0 |
| Existing failures | 15: `RenderSnapshotTest` for French cities agadir, barcelona, cairo, casablanca, dubai, lagos, lisbon, madrid, marrakech, milan, rabat, riyadh, rome, tangier, tunis |
| PHP syntax on changed language files | Clean |
| `view:cache` | Pass |
| Build | No build run (it would rewrite tracked files). `components.min.css` matches its source. |
| TypeScript | Not used in this project |

**The suite is not clean.** The 15 failures remain, were not modified and were not investigated. They are unrelated to English pages.

Browser (Selenium, drafts on in one local process): 20 pages × desktop 1440 and mobile 390 = 40 runs.

| Check | Result |
|---|---|
| Horizontal overflow | 0 |
| Broken images | 0 |
| Exactly one H1 | All |
| Heading-level skips | 0 |
| Invalid JSON-LD | 0 |
| FAQs opening | All, on both sizes |
| Console errors | 1: `ERR_INCOMPLETE_CHUNKED_ENCODING` on `/en` mobile, a local `php artisan serve` issue. It loaded cleanly on retry. |

## 15. Remaining risks

1. **City testimonials (live, high).** All 35 city pages say "Hear from businesses in {city}" above the same named testimonials, and "helped businesses in {city}" above the same case studies. At most one city can be true. It affects trust and could be treated as misleading. I did not rewrite it: the text is split across more than 100 translation fragments and Blade files shared with French, so a mechanical edit would break grammar. Suggested wording: "What our clients say" and "See how we have helped businesses achieve their digital goals."
2. **Marrakech office contradiction** on `/en/about` versus the city FAQs (live).
3. **HIPAA, BAA and ISO 27001** mentions on 6 live English pages, not verified.
4. **Thin international city pages** (section 11).
5. **`/en/blog`** serves French cards.
6. **Authority.** Low domain authority limits every target. Low KD does not mean easy.
7. **Semrush data limits.** KD 0 means not calculated, intent labels are unreliable, SERPs were checked for only 4 keywords, and no Search Console data exists yet for English pages.
8. **15 snapshot failures** remain unexplained.

## 16. Final launch decision

| Item | Decision |
|---|---|
| Custom software page | READY FOR OWNER APPROVAL |
| Website redesign page | READY FOR OWNER APPROVAL |
| Website maintenance page | NEEDS CONTENT CHANGES |
| **Overall** | **CONDITIONAL GO** |

Technically ready. Before publishing: complete the owner decisions, then follow the publish checklist in `docs/seo/en/04-english-implementation-report.md` (section 4). I recommend fixing the city testimonials first, since the new pages will link into the same site.
