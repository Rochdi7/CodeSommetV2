# Semrush Research: New Data, Competitors, API Usage (13 Dec 2026)

**Retrieved:** 2026-12-13 12:47 UTC, live (not cached). The exact update date of the underlying search-volume data was not available. Volumes are per database and are never added across databases.

## 1. Why so little was bought

**Already in the repository:**
- 1,774 keywords across 23 databases (30 Oct)
- 328 English seeds (9 Nov)
- SERP top-10 data for 7 Moroccan seeds
- 23 Moroccan competitors benchmarked (30 Oct)

**Coverage check:**
- **The user's seed list (sections A-D of the brief) plus city variants:** 41 of 51 lookups were already in the workbook, mostly in `ma`, so nothing was re-bought.
- **Never measured:** the whole Laravel / full-stack cluster.
- **Missing:**
  - current rankings (the 2 Dec snapshot was kept only as a summary)
  - 7 Moroccan variants
  - SERP features

The batch below fills exactly those gaps.

## 2. API usage

| Job | Report | DB | Rows | Units |
|---|---|---|---|---|
| ma-rankings-codesommet | resource_organic (top 50 by position) | ma | 2 | 20 |
| fr-rankings-codesommet-nontools | resource_organic, URL filter excluding `outils` and `/tools/` | fr | 19 | 190 |
| ma-gap-seeds | phrase_these (16 kw) | ma | 6 (10 no data, not billed) | 60 |
| fr-laravel | phrase_these (8 kw) | fr | 6 | 60 |
| us-laravel | phrase_these (6 kw) | us | 6 | 60 |
| **Total** | 5 live calls | | | **390** |

- **Cap:** the run was capped at 1,300 units (estimated worst case) and used 390.
- **Raw responses:** saved in `raw/*-2026-12-13.json`.
- **Re-runs:** the runner `raw/run_semrush.php` skips any job whose file exists, so this data is never paid for twice.
- **Logging:** every call is logged in `storage/app/seo/semrush-usage.jsonl`.

**Cumulative project spend:**
- Usage log: 27,180 units
- Plus the 2 Dec MCP traffic snapshot (1,550, not in the log)
- Total: about 28,730

**Remaining balance:** not exposed by the API. The last known figure was about 40,350 on 2 Dec. Check Semrush → Subscription info.

**Not bought, and why:**

| Report | Cost | Why skipped |
|---|---|---|
| `phrase_organic` SERP re-pulls | 100 units per keyword | The 30 Oct top 10s are 6 weeks old, and the 13 Dec ranking check shows CodeSommet still absent from `ma`, so a new SERP would not change a decision. |
| `phrase_kdi` | 50/kw | KD and intent already come with `phrase_these`. |
| Backlink refdomains | About 40/row | Recommended in the action plan before any link building, not needed for keyword decisions. |
| SERP features for keywords the site does not rank for | — | `phrase_these` does not return them (schema checked). They would need one `phrase_organic` per keyword. |

## 3. New keyword data

### 3.1 Laravel / full-stack (first measurement ever)

| Keyword | DB | Vol | KD | CPC $ | 12-month trend (oldest → newest) | Fit |
|---|---|---|---|---|---|---|
| laravel development company | us | 1,300 | 31 | 29.16 | 0.84 … 0.52, **0.07, 0.05, 0.05** | Commercial; trend collapse |
| laravel development services | us | 1,000 | 20 | 35.00 | 0.62 … 0.62, **0.06, 0.06, 0.06** | Commercial; trend collapse |
| hire laravel developer | us | 880 | 15 | 38.13 | 1.00 … 0.55, 0.36, 0.36 | **Best fit:** offshore hire intent, steady decline |
| laravel developers | us | 170 | 49 | 48.96 | low, flat | Listing intent |
| outsource laravel development | us | 140 | **5** | 0 | 0.26-0.80 | **Exact offshore intent**, very low KD |
| laravel agency | us | 110 | 13 | 0 | flat | Small |
| agence laravel | fr | 720 | 24 | 11.77 | 1.00 … 1.00, **0.15 ×5** | Commercial; down to about 15 % of peak for 5 months |
| développement laravel | fr | 140 | 10 | 6.49 | 0.42-1.00 | Commercial, low KD |
| développeur full stack freelance | fr | 90 | 13 | 2.23 | flat | Freelancer intent: exclude |
| développeur laravel | fr | 70 | 16 | 1.88 | variable | Hiring a person |
| freelance laravel / développeur laravel freelance | fr | 30 / 10 | — | — | — | Freelancer intent: exclude |
| développeur laravel maroc / laravel maroc | ma | 0 / 0 | — | — | — | **No Moroccan demand** |
| application laravel sur mesure, société de développement laravel | fr | no data | | | | |

**Reading:**
- Laravel buyers exist in the US and France with high CPCs ($29-38 US), so the commercial value is real.
- Three of the head terms show a recent collapse in Semrush's trend array.
- Treat the annual average as an upper bound: build a section first, not a page.
- Laravel is a proven capability: 4 case studies name it.

**Assumption:** Semrush returns 12 monthly values, read here oldest → newest. Verify the decline in Google Keyword Planner or Trends before investing in a dedicated page.

### 3.2 Moroccan gap seeds (`ma`)

| Keyword | Vol | Note |
|---|---|---|
| développeur web freelance maroc | 210 | Competition 0.02, intent not returned. Mixed: buyers looking for a freelancer and freelancers looking for work. At most an FAQ "freelance ou agence ?" on `/`. |
| développement site web maroc | 20 | Homepage variant |
| agence seo agadir | 20 | Too small |
| agence création site web maroc | 10 | Homepage variant |
| entreprise développement web maroc, société développement web maroc, agence laravel maroc, développeur full stack maroc, agence référencement naturel maroc, agence web el jadida, création application web maroc, création site web professionnel maroc, agence seo tanger, référencement google maroc | **no data** | The Semrush `ma` database is too thin. This is not proof of zero, but no number can be used. |

### 3.3 Seeds from the brief that were already measured (reused)

| Keyword | ma vol / KD | Where |
|---|---|---|
| création site web maroc | 1,000 / 22 | `/` |
| agence web casablanca | 1,000 / 52 | Casablanca |
| agence seo maroc | 880 / 44 | SEO page |
| création site web marrakech | 590 / 19 | Marrakech |
| agence web maroc | 480 / 53 | `/` (secondary) |
| seo maroc / agence seo marrakech | 320 / 41 · 320 / 20 | SEO page |
| creation site web tanger | 320 / 11 | Tanger |
| agence web rabat | 260 / — | Rabat |
| création site web casablanca | 210 | Casablanca |
| agence seo casablanca | 170 | SEO page |
| création site web rabat | 140 | Rabat |
| agence web fes / création site web fes | 90 / 70 | No page (plan only, `docs/seo/05`) |
| développeur web maroc / consultant seo maroc | 70 / 70 | `/` / SEO page (secondary) |
| création site internet maroc, référencement naturel maroc | 30 / 30 | Variants |
| agence de développement web | ma 20 · **fr 1,300 / 32** | Offshore page (fr) |
| création site e-commerce maroc, expert seo maroc, référencement site web maroc | 20 | Variants |
| développement application web maroc, optimisation seo site web | 0 | — |
| développement web maroc, référencement google maroc | no data | — |

**Trend flag (30 Oct calculation):** création site web maroc, agence web casablanca and agence seo maroc were all "declining" over 12 months. Agence web rabat and agence web marrakech were "rising". This does not change any decision: they remain the largest Moroccan commercial queries.

## 4. Current rankings (13 Dec)

| DB | Domain-wide | Commercial pages |
|---|---|---|
| ma | 2 keywords, both tools (domain extractor pos 31, da checker pos 59) | **none** |
| fr (non-tool URLs) | 19 rows | e-commerce page pos 24 and 33 (sur-mesure queries); SaaS page pos 53; blog SaaS/LMS posts pos 30-68; `/outils` hub pos 18-81 |

- **Old URLs in Semrush:** Semrush still lists the pre-8-Nov URLs (`/services/ecommerce-website-development`, `/tools`). Its crawl has not refreshed since the French slugs went live. The 301s are single-hop, so equity should carry over.
- **Previous position = position** on every row: no movement since the previous Semrush update.

**SERP features** (only available for the keywords the site ranks for), as raw Semrush codes:
- Most common: 7, 9, 21, 36, 52.
- The code-to-feature table is not exposed by this integration, so the codes are not decoded here.
- Every commercial "sur mesure" SERP carries 4 features (7, 9, 21, 52), so the organic top 10 is pushed down the page.

## 5. Competitors (reused from 30 Oct, 0 new units)

The 5 most relevant direct competitors, chosen because they sell the same services in Morocco and rank on CodeSommet's money keywords. Hosting brands and communication agencies are excluded.

| Competitor | AS | MA traffic (est.) | Where it wins | Gap CodeSommet can use |
|---|---|---|---|---|
| rhillane.com | 31 | 849 | #1 agence web maroc, #1 agence web casablanca (dedicated city page), price blog #3 | Same model as CodeSommet. Wins on authority (2,888 ref. domains). |
| adk-media.com | 29 | 3,220 | Exact-match service pages (`creation-site-web-maroc`), #7 head term | Exact-match pages, which CodeSommet now also has |
| energiedin.com | 26 | 775 | Service × city pages; #5 agence seo marrakech; #2 agence web casablanca | Has a dedicated SEO-Marrakech page. CodeSommet answers this with a section on the SEO page, so deepen it. |
| urikacloud.com | **14** | 744 | #1 seo maroc, #1 agence web marrakech with old .htm pages | **Proof that modest authority wins with exact-match pages:** closest reachable benchmark |
| website.ma | **9** | 231 | #1 creation site web maroc (homepage, exact-match domain) | Head term winnable at AS 9 |

**What is weak across all of them** (30 Oct, still valid):
- No free audit tool linked from the SEO pages. CodeSommet has one.
- Almost no CMI payment content. CodeSommet now has an FAQ.
- City pages are templated.

Full 23-competitor table: `docs/seo/2026/competitor-benchmark.csv`.

## 6. International (no new spend; separate databases)

| Market | Best measured opportunity | Status |
|---|---|---|
| France (fr) | développement web sur mesure 1,600/KD 10 · agence de développement web 1,300/32 · devis création site internet 880/16 · agence laravel 720/24 | Offshore page + devis secondaries in place; Laravel = new |
| Belgium (be) | création site web bruxelles 140/KD 5 | Brussels page in place |
| Canada (ca) | refonte site web 390/KD 6 · conception de site web 1,900/34 | No FR redesign page |
| US (us) | custom software development services 5,400/KD 9 · website redesign services 3,600/26 · hire laravel developer 880/15 | 2 drafts ready; Laravel = new |
| UK (uk) | how much does a website cost 1,300/KD 5 | No English blog (noindexed by owner decision, 2 Dec) |

Moroccan buyers do not search in English: us/ma English volumes for "… morocco" queries are 0-90.
