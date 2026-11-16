# CodeSommet: English SEO Implementation Report

**Date:** 2026-11-09 · **Branch:** `main` · **State:** local and uncommitted. Nothing was committed, pushed or deployed. French pages and French keyword assignments were not changed (`git status lang/fr` is empty).

> **Updated by the final audit (2026-11-09).** Several statements in the draft pages were later removed or softened, and validation figures have changed. Current status: `docs/seo/english/FINAL-LAUNCH-READINESS.md` and `docs/seo/english/OWNER-DECISIONS.md`.

## 1. What changed

### Existing English pages: 18 optimized (58 value edits in `lang/en`)

Only `title`, `meta_description`, `og_title` and H1 values changed. Keys, URLs, canonicals, hreflang and the sitemap did not. Old and new titles are listed in `03-english-seo-opportunities.md`, section 8.

| Group | Pages | Change |
|---|---|---|
| Homepage | 1 | Targets "custom web development company" instead of "website development in Morocco" |
| Get Quote | 1 | Removed the "in Morocco" restriction, since the page serves all clients |
| Service pages | 5 | Ecommerce, Healthcare, EdTech, eLearning, Real Estate: wording aligned to the higher-value measured term |
| Free tools | 11 | Bot Viewer, Hreflang, HTML Minifier, HTML to Text, Image Alt, Internal Link, Keyword Density, Open Graph, Readability, SERP Preview, Website Readiness |

The other 131 English URLs keep their metadata, because it already matches the best measured term or no keyword justified a change.

Changed titles use ` - ` as the separator, so `structured-data.blade.php` derives short schema names correctly.

### New landing pages: 3 (drafts, not published)

| URL | Primary keyword (US volume / KD) | UK | CA | AU |
|---|---|---|---|---|
| `/en/services/custom-software-development` | custom software development services (5,400 / 9) | 1,300 / 24 | 390 / 27 | 720 / 9 |
| `/en/services/website-maintenance-services` | website maintenance services (4,400 / 21) | 1,900 / 20 | 1,300 / 19 | 1,600 / 24 |
| `/en/services/website-redesign-services` | website redesign services (3,600 / 26) | 590 / 12 | 590 / 4 | 880 / 11 |

They use the existing layout, header, footer, typography, card and CTA styles, and the existing FAQ accordion. All copy is unique to each page.

**How they stay unpublished:**
- Served only when `EN_DRAFT_PAGES=true` (default off). With the flag off, both `/en/...` and the French path return 404, even if this code is deployed.
- `noindex, follow` on each page.
- Not in the sitemap, and no existing page links to them.

**Files added:** `resources/views/frontoffice/partials/en-landing.blade.php`, 3 page views in `pages/services/`, 3 files in `lang/en/services/`, `tests/Feature/EnDraftServicePagesTest.php`.
**Files edited:** `config/pages.php` (draft list and flag), `routes/web.php` (service route accepts drafts in English only), `app/Support/Localizer.php` (English-only page support).

### Other

`public/css/components.css` and `components.min.css` show as modified in the working tree. That change (the `.max-w-[900px]` blog rule) existed before this work and is not part of it.

## 2. Validation results

| Check | Result |
|---|---|
| Full PHPUnit suite, before | 645 tests, 15 failures (the run overlapped with the start of the `lang/en` edits; its 15 failures are all French pages, which those edits do not touch) |
| Full PHPUnit suite, after | 647 tests, 15 failures. **Zero new failures.** 2 new tests pass. |
| The 15 failures | Same 15 `RenderSnapshotTest` city cases before and after (French pages, "normalized DOM differs"). They predate this work and were not investigated or regenerated. |
| `SeoMetadataTest`, `SitemapIntegrityTest`, route baseline | Pass |
| PHP syntax on changed lang files | 21 files, 0 errors |
| All 156 English URLs rendered | HTTP 200 |
| Titles over 60 characters | 0 |
| Descriptions over 155 characters | 0 |
| Pages without exactly one H1 | 0 |
| Duplicate titles or descriptions (English sitemap) | 0 |

### Browser checks: Selenium, flag on, desktop 1440 and mobile 390

7 pages × 2 viewports = 14 runs: the 3 new pages, Homepage, Get Quote, Healthcare, Keyword Density.

| Check | Result |
|---|---|
| Console errors | 0 |
| Horizontal overflow | 0 |
| Broken images | 0 |
| Heading-level skips | 0 |
| FAQ items opening (new and Healthcare pages) | All, on both viewports |
| New pages schema | Organization, WebSite, Service, FAQPage, BreadcrumbList, all valid |
| New pages robots and hreflang | `noindex, follow`, no hreflang (English only) |

The cards at the bottom of the new pages use the site's scroll-reveal, the same as existing service pages.

## 3. Please confirm before publishing

The copy uses verified site facts: remote team in Morocco, the listed stacks (Laravel, React, Next.js, WordPress, Shopify), the 24-hour quote and the real case studies. No prices, guarantees, certifications or response times were invented. These statements go a little beyond what the site already says, so please confirm them:

**Custom software page**
- "We migrate your data, train your team" (process step 4)
- Integrations with accounting tools and email services
- "Ownership of the code and data" is presented as something to check in a contract: confirm your contract covers it

**Maintenance page**
- Security hardening, performance work and technical SEO health checks as parts of a maintenance scope
- Willingness to take over sites built by other agencies

**Redesign page**
- GlamWorlds is described as a rebuild. This is based on its case study ("existing storefront"). Confirm it is fair to present as a redesign.
- "Move you to a platform that fits better"

## 4. To publish a draft page (after your approval)

1. Review the copy, and apply any corrections from section 3.
2. Delete the `@section('robots', 'noindex, follow')` line in the page view.
3. Add the English URL to `SitemapController`. English-only pages are not generated by the current loop.
4. Add links from the homepage, the industries hub and related services.
5. Set `EN_DRAFT_PAGES=true` in the production `.env`, then run `deploy.sh`.

To preview locally, run `EN_DRAFT_PAGES=true php artisan serve` in Git Bash, then open `/en/services/custom-software-development`. In PowerShell, set `$env:EN_DRAFT_PAGES='true'` first.

## 5. Open items

- Earlier owner decisions still apply to English pages: the Marrakech office statement (F-12), the HIPAA, BAA and ISO claims (F-13).
- `/en/blog` lists French article cards.
- 30 international city pages remain near-duplicates (`03`, section 9).
