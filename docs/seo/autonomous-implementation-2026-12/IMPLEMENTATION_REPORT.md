# CodeSommet: autonomous SEO implementation (13 Dec 2026)

- **Branch:** `seo/autonomous-2026-12`, created from `main` at 8204af5.
- **Research this builds on:** `docs/seo/keyword-research-2026-12/`, written the same day. That folder covers the keyword audit, the Semrush data and the keyword map.
- **Languages:** FR at the root, EN under `/en`.
- **Scope:** CodeSommet only. Local Morocco Tours and Morocco Quest are handled in their own repositories (see `MASTER_SUMMARY.md`).

---

## 1. Initial SEO condition

| Signal | Value | Source |
|---|---|---|
| Indexable URLs in sitemap | 328 (164 FR, 164 EN) | local crawl of `/sitemap.xml` |
| Technical health | All 200, self-canonical, one H1 each, titles ≤ 60, descriptions 70-155, no duplicates | local crawl, 13 Dec |
| Commercial keywords ranked, `ma` | **0** (only 2 tool keywords) | Semrush organic, 13 Dec |
| Best commercial ranking, `fr` | Position 24 and 33 for "(site) e-commerce sur mesure" | Semrush organic, 13 Dec |
| Authority Score | 8 | Semrush backlinks_overview, 13 Dec |
| Backlinks | 5,691 from 1,710 referring domains | Semrush backlinks_overview, 13 Dec |
| Search Console | **Not accessible.** The connected service account sees only local-morocco-tours.com and morocco-quest.com. | GSC API `sites.list`, 13 Dec |

**Diagnosis:** the keywords and pages are right; what is missing is authority and measurement. This pass therefore fixed what code can fix (unpublished commercial pages, on-page gaps, trust and compliance wording, schema gaps, broken hops). It also prepared the authority work as a plan, without carrying out any outreach.

## 2. Existing keyword strategy

The strategy is kept as it is: the 13 Dec audit found 0 keywords to replace. Primary targets are unchanged:

- **Home:** création site web maroc
- **City pages:** agence web / création site web + ville
- **Service pages:** their head terms
- **EN:** web development company morocco and service terms

Full map: `docs/seo/keyword-research-2026-12/KEYWORD_TO_PAGE_MAPPING.md`.

## 3. Issues discovered

| # | Issue | Severity | Evidence |
|---|---|---|---|
| I-1 | Two finished EN commercial pages were held behind `EN_DRAFT_PAGES` (noindex, 404 in production): custom software development and website redesign | High | us 5,400/KD 9 and 3,600/KD 26; Laravel cluster us 1,000/KD 20 + 880/KD 15 |
| I-2 | Those two drafts linked to a third draft (maintenance), which returns 404 | Medium | local link check |
| I-3 | SaaS page H2s glued words together: "B2BLes", "SoftwareBusinesses" | Medium | rendered HTML |
| I-4 | Compliance claims stated as facts: "conforme HIPAA", "HIPAA-compliant", "compliant… in 2-5 days" (fintech), BAAs implied as signed | High (legal) | healthcare, telemedicine, fintech, home alt text |
| I-5 | The 4 Moroccan city pages attributed the shared testimonials and case studies to "{city} businesses/clients" ("Ce que nos clients de Casablanca disent de nous"), plus glued words ("Casablancaqui", "Rabatà") | High (trust) | rendered HTML, FR + EN |
| I-6 | The homepage shows 6-7 FAQ questions but emitted **no FAQPage schema** | Medium | `structured-data.blade.php` had no `home` case |
| I-7 | EN FAQ answers linked to FR blog slugs, which caused 3 internal 301 hops | Low | full crawl |
| I-8 | No page answered "freelance vs agence" (développeur web freelance maroc, ma 210, competition 0.02) | Medium | Semrush 13 Dec |
| I-9 | The Laravel stack had no commercial copy anywhere, despite case studies built with it (Hssabek Laravel 12, Mon Asso) | Medium | site search |

## 4. Implemented changes

| Change | Fixes | Action plan ref. |
|---|---|---|
| Published the EN **custom software development** and **website redesign** pages: always routed, indexable, self-canonical, in the sitemap, no FR URL. Maintenance stays a draft. | I-1 | H1, H2 |
| Swapped the related links that pointed to the maintenance draft so each page links to the other one | I-2 | — |
| Rewrote the 4 composed SaaS H2s as whole sentences (FR + EN). Added "faire développer une plateforme SaaS" to the process H2. | I-3 | Q4 |
| Reworded compliance claims to "conçu selon les exigences HIPAA/RGPD" / "designed around HIPAA and GDPR requirements". BAAs are now "planned with you during scoping". Removed "compliant in 2-5 days" from fintech. | I-4 | OWNER-DECISIONS #8 |
| City pages (Casablanca, Marrakech, Rabat, Tangier; FR + EN): testimonial and case-study headings and intros now say "nos clients" / "our clients" instead of attributing them to one city. The glued words disappear with the rewrite. Service claims about each city are unchanged. | I-5 | OWNER-DECISIONS #1 |
| The homepage now emits FAQPage schema built from the same `home.faq_qN` keys as the visible FAQ | I-6 | — |
| EN FAQ blog links now point to the final `/en/blog/<en-slug>` URLs | I-7 | — |
| Homepage FAQ Q7 "Faut-il passer par un développeur web freelance ou une agence au Maroc ?" / "Should I hire a freelance web developer or a web development agency?", linking to the quote page | I-8 | Q5 |
| Laravel content (FR + EN): SaaS FAQ answer, worldwide/offshore FAQ Q9, and a "Laravel development services" guide block plus FAQ Q9 on the EN custom-software page. Proof comes from existing case studies only. | I-9 | Q4, H1, H5 |
| E-commerce: H2 "Site E-commerce sur Mesure, Tarification Transparente"; the intro paragraph opens with "Chaque boutique est développée sur mesure" | — | Q2 |
| SEO Maroc: the local paragraph now covers Google Business Profile, service + city pages, structured data, Marrakech tourism and Casablanca B2B | — | Q3 (the Marrakech → "agence SEO à Marrakech" anchor already existed) |
| Industries hub and worldwide page: EN-only cards link to the 2 new pages, so they are not orphans | I-1 | — |

## 5. Pages modified

**Code and configuration**
- `config/pages.php`: new `en_only_services` (published) separate from `en_draft_services` (flag-gated)
- `routes/web.php`
- `app/Support/Localizer.php`
- `app/Http/Controllers/SitemapController.php`
- `resources/views/frontoffice/partials/structured-data.blade.php`

**Views**
- `services/custom-software-development.blade.php`, `services/website-redesign-services.blade.php`: noindex removed
- `services/saas-platform-development.blade.php`
- `industries.blade.php`
- `locations/web-development-company-{worldwide,casablanca,marrakech,rabat,tangier}.blade.php`

**Language files (FR and/or EN)**
- `home`
- services: `custom-software-development`, `website-redesign-services`, `saas-platform-development`, `ecommerce-website-development`, `seo-maroc`, `healthcare-website-development`, `telemedicine-platform-development`, `fintech-platform-development`, `elearning-platform-development` (EN), `real-estate-website-development` (EN)
- locations: `web-development-company-{worldwide,casablanca,marrakech,rabat,tangier}`

**Tests (new)**
- `tests/Feature/EnOnlyServicePagesTest.php`
- `tests/Feature/HomeFaqSchemaTest.php`

**Public URLs affected (rendered changes)**
- `/`, `/en`
- `/en/services/custom-software-development` (new in sitemap), `/en/services/website-redesign-services` (new in sitemap)
- `/services/developpement-saas`, `/services/creation-site-ecommerce-maroc`, `/services/agence-seo-maroc`, `/services/agence-web-sante`, `/services/logiciel-teleconsultation`, `/services/developpement-fintech`, each with its EN twin
- `/agence-web-casablanca`, `/creation-site-web-marrakech`, `/agence-web-rabat`, `/creation-site-web-tanger`, `/agence-web-offshore-maroc`, each with its EN twin
- `/en/industries`

## 6. Keywords targeted

| Keyword | Database: volume / KD | Page |
|---|---|---|
| custom software development (+ company/services) | us 5,400 / 9 | `/en/services/custom-software-development` |
| laravel development services | us 1,000 / 20 | same page (guide block + FAQ) |
| hire laravel developer | us 880 / 15 | same page; worldwide EN FAQ |
| website redesign services | us 3,600 / 26 | `/en/services/website-redesign-services` |
| site e-commerce sur mesure / e commerce sur mesure | fr 140 / 7 (pos 33); fr 70 / 9 (pos 24) | `/services/creation-site-ecommerce-maroc` |
| agence seo marrakech | ma 320 / 20 | `/services/agence-seo-maroc` |
| faire développer une plateforme saas | fr 70 / 14 (pos 53) | `/services/developpement-saas` |
| agence laravel / développement laravel | fr 720 / 24; fr 140 / 10 | worldwide FR FAQ, SaaS FAQ |
| développeur web freelance maroc | ma 210, competition 0.02 | `/` FAQ Q7 |

All volumes come from Semrush on 13 Dec 2026 (`keyword-research-2026-12/keyword-research-master.csv`). Volumes are never added across databases.

## 7. Technical SEO improvements

- The sitemap grows from 328 to **330** URLs. Each new page appears exactly once; the maintenance draft stays out.
- FAQPage schema on the homepage (FR 7 questions, EN 7). The schema matches the visible `<summary>` count and the language of the page.
- FAQPage counts after the changes: worldwide 9, SaaS 10, e-commerce 12, SEO 11, custom software 9, redesign 7.
- Internal 301 hops: from 3 to **0**.
- Final crawl of all 330 sitemap URLs (164 FR + 166 EN):
  - 330 × 200
  - 0 noindex
  - one H1 each
  - titles ≤ 60, descriptions 70-155
  - 0 duplicate titles or descriptions
  - 0 non-2xx internal link targets

## 8. Content improvements

- Laravel proof paragraphs cite only existing case studies (Hssabek, Mon Asso). No new clients, numbers or certifications were added.
- The freelance vs agency answer is neutral advice (ask for live work, a detailed quote, ownership of code and domain). It does not disparage freelancers.
- Compliance and testimonial wording now makes only claims the business can stand behind (see §4).

## 9. Conversion improvements

- Two new commercial EN landing pages are live in the code, each with 12 quote links, Cal.com booking (11 hooks) and WhatsApp.
- The homepage FAQ Q7 ends with a quote CTA aimed at buyers still comparing options.
- Checked the money pages: home, city pages, e-commerce and SEO each have 12-16 quote links, 3-5 contact links, 3 WhatsApp links and Cal.com booking. No change was needed.
- Conversion tracking is unchanged. Leads are already attributed through first-party analytics (`cs_vid`/`cs_sid` → admin "Trafic & leads").
- No page has a `tel:` link. Adding one needs the owner to confirm which number to publish.

## 10. Tests executed and results

| Test | Result |
|---|---|
| `php -l` on every changed PHP/lang file | Clean |
| Targeted suites: EnOnlyServicePages (new), HomeFaqSchema (new), EnDraftServicePages, EnDraftServicePagesEnabled, Localization, SeoMetadata, SitemapIntegrity | **67 passed** (1,217 assertions) |
| Full PHPUnit | **574 passed, 102 failed**. All 102 failures are `RenderSnapshotTest` fixture comparisons, the same count as before this branch (fixture drift predates it). The fixtures were **not** regenerated, because regenerating them would also approve unrelated older drift. No other test fails. |
| Full local crawl of 330 sitemap URLs | 0 issues (see §7) |
| Attribution scan of the city pages | No remaining heading or intro that ties testimonials or case studies to one city |
| FR/EN key parity on new keys | No FR-only or EN-only new key, except on the 2 intentionally EN-only pages. This check caught and fixed a missing EN homepage Q7 that would have shown French text on `/en`. |
| `npm run minify` / build | Not needed: no file in `public/` changed |

## 11. Git commits

See `MASTER_SUMMARY.md` for the commit hash. One commit on `seo/autonomous-2026-12`, without Claude attribution, staging only the files listed in §5 plus this folder and `docs/seo/keyword-research-2026-12/`. `docs/seo/2026/prompt-analyzer-leads-and-audit-fixes.md` was already untracked and is not part of this work, so it was not committed.

## 12. Deployment status

**Not deployed.** Production is Hostinger, which deploys from `main` only (`git pull` + `deploy.sh` over SSH). This session has no verified SSH access to the server and cannot set up or verify a rollback. Under the brief's rules, that means no deployment.

Steps for the owner:
1. Review and merge `seo/autonomous-2026-12` into `main`. The branch is based on the current `origin/main`.
2. On the server, run the usual `git pull` + `deploy.sh`, then `php artisan config:clear && php artisan view:clear`. No migration and no asset build are needed.
3. Verify on the live site:
   - `/en/services/custom-software-development` and `/en/services/website-redesign-services` return 200 and are `index, follow`
   - `/sitemap.xml` has 330 `<loc>`
   - `/services/custom-software-development` returns 404
4. Rollback: `git checkout <previous main hash>` and run `deploy.sh` again. There is no database change.

`EN_DRAFT_PAGES` no longer needs to be set for the 2 published pages. Leave it off: it now only controls the maintenance draft.

## 13. Remaining opportunities

**Owner action needed:**
1. Add `claude-seo@claude-seo-509618.iam.gserviceaccount.com` as a user on the codesommet.com Search Console property. This unlocks the action plan's Q1, M3, M4 and M5.
2. F-12: confirm whether there is a Marrakech office. This blocks the Google Business Profile (H3).
3. Maintenance page: confirm the real scope and pricing, then publish it the same way.
4. Send the backlink outreach (`BACKLINK_PLAN.md`). The drafts are ready; nothing has been sent.
5. CMI delivery (owner fact), and a phone number for `tel:` links.
6. Laravel demand: Semrush shows the trend collapsing in recent months. Check it in Google Keyword Planner before building a dedicated Laravel page (M2).

**After Search Console access:**
- Decide on the 26 international FR city pages (F-02, language mismatch).
- Their testimonial wording has the same city-attribution pattern as I-5. It was left alone until F-02 decides whether those pages stay.

**Later:**
- FR "Refonte de site web" page (M1), after the EN page shows impressions.

## 14. Risks and limitations

- There is no Search Console data for codesommet.com, so every priority rests on Semrush estimates and on-page evidence. No ranking or click figure in this report is real performance data.
- Semrush shows a 10-25 % drop in Laravel interest in recent months. The Laravel content was added to existing pages rather than a new page to limit that risk.
- Referring domains rose from 1,080 to 1,710 in a few weeks, mostly from SEO-tool and scraper domains. This does not look like an attack, and Google ignores such links. No disavow is recommended (see `BACKLINK_PLAN.md`).
- The render-snapshot suite stays red (102, pre-existing) until someone deliberately regenerates the fixtures after `npm run minify`.
- **Semrush units used for this pass:** 640 (backlinks_overview 40 + refdomains 15 rows × 40). The keyword research earlier the same day used 390. The account balance after these calls was 27,740, shared with the LMT and MQ sessions.
