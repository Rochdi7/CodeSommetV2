# Prioritized SEO Action Plan (13 Dec 2026)

**Nothing here is implemented. Every item waits for owner approval.**

> **Update, 13 Dec 2026 (same day):** the owner then delegated routine SEO decisions. Status per item:
> - **Implemented** on branch `seo/autonomous-2026-12`: Q2, Q3 (the anchor already existed), Q4, Q5, H1, H2, and the Laravel part of H5.
> - **Blocked on the owner:** Q1 (Search Console access) and H3 (F-12).
> - **Planned, outreach not sent:** H4 (`docs/seo/autonomous-implementation-2026-12/BACKLINK_PLAN.md`).
>
> See `docs/seo/autonomous-implementation-2026-12/IMPLEMENTATION_REPORT.md`.

## 0. The one-line diagnosis

The keywords are right, and the money pages are optimized for them. They do not rank yet:
- `ma`: 0 commercial keywords
- `fr`: best commercial position 24

Two things are missing: **authority** (Authority Score 7 vs 9-31 for the sites that rank) and **measurement** (no Search Console data has ever been used). More keyword work will not create leads until those two move.

## 1. Quick wins: existing pages, low risk, ≤ 1 day each

| # | Action | Page | Keyword evidence | Business value | Effort |
|---|---|---|---|---|---|
| Q1 | **Connect Google Search Console data to the research** (export 16 months of queries per URL) | site | — | Validates every MONITOR/merge decision, and shows whether the 8 Nov slug migration kept its impressions | 1 h (owner access) |
| Q2 | Make "site e-commerce sur mesure" / "e commerce sur mesure" explicit in one H2 and one paragraph | `/services/creation-site-ecommerce-maroc` | fr 140/KD 7 (pos 33), 70/KD 9 (pos 24): the only commercial rankings the site has | Closest commercial terms to page 1 | 1 h |
| Q3 | Deepen the Marrakech SEO block: local examples, link from the Marrakech page with the anchor "agence SEO à Marrakech" | `/services/agence-seo-maroc` | agence seo marrakech ma 320/KD 20, CPC 6.43 (highest CPC measured in `ma`) | Highest-value local lead query; competitor energiedin is #5 with a template page | 2 h |
| Q4 | Laravel proof paragraph (Hssabek Laravel 12, Mon Asso) + "faire développer une plateforme saas" | `/services/developpement-saas` | fr 70/KD 14 (pos 53); application web sur mesure 480/14 | Already ranks; adds stack proof that buyers ask for | 1 h |
| Q5 | Homepage FAQ "Freelance ou agence web ?" | `/` | développeur web freelance maroc ma 210, competition 0.02 | Intercepts buyers comparing a freelancer and an agency | 30 min |

## 2. Highest business value: needs owner input

| # | Action | Evidence | Why it generates clients | Blocker |
|---|---|---|---|---|
| H1 | **Publish EN custom software development** with a Laravel section | us 5,400/KD 9; laravel development services 1,000/20, hire laravel developer 880/15 (CPC $35-38) | Lowest-KD high-volume commercial term in any database; high ticket size | Owner confirms copy (`docs/seo/english/OWNER-DECISIONS.md` §4-5) |
| H2 | **Publish EN website redesign** | us 3,600/26 | Service already sold (quote form) | Owner confirms copy (§6) |
| H3 | **Google Business Profile for Marrakech** | création site web marrakech 590/19, agence web marrakech 320/33 | Local pack for the office city | Resolve F-12 (office vs "pas de bureau") first |
| H4 | **Authority: citations and client credit links** (Sortlist, Clutch, GoodFirms, Kerix, Télécontact, LinkedIn; "réalisé par CodeSommet" on client sites) | urikacloud (AS 14) and website.ma (AS 9) hold #1 on CodeSommet's head terms | Unblocks every `ma` keyword at once | Owner time; audit the 1,080 referring domains first (Semrush refdomains, about 40 units per row: sample 100 = about 4,000 units, ask before running) |
| H5 | FR Laravel paragraph on the offshore page | agence laravel fr 720/24 (trend down to 15 %), développement laravel 140/10 | French buyers outsourcing Laravel work | Confirm Laravel is to be sold as a service |

## 3. Medium term (month 2-3)

| # | Action | Condition |
|---|---|---|
| M1 | FR "Refonte de site web" page (twin of the EN draft) | After H2 is live. fr 1,900/KD 24, ca 390/KD 6. Morocco demand is only 20, so this is for the FR/CA markets. |
| M2 | Dedicated EN Laravel page | Only if the H1 section gets impressions in Search Console and Keyword Planner confirms the trend drop is not real |
| M3 | F-02 decision on 26 international FR city pages | Use the Search Console export from Q1: any page with clicks stays |
| M4 | Fès page | Only if Search Console shows Fès queries |
| M5 | Retitle the `/agence-web-maroc` hub | Only if Search Console shows it competing with `/` |
| M6 | English blog: "how much does a website cost" | UK 1,300/KD 5. Owner had noindexed `/en/blog` on 2 Dec; reopen when one English article exists. |

## 4. Do not do

- **Do not replace** any primary keyword (0 REPLACE in the audit).
- **Do not create** a separate "agence seo marrakech" page, city pages for el jadida, meknès, kénitra or oujda, or marketing/communication pages.
- **Do not change** tool titles or URLs. They are 100 % of current traffic.
- **Do not rename URLs.** The FR slugs are 5 weeks old and Semrush still shows the old URLs.

## 5. Three-month roadmap

| Month | Focus | Items | Success signal |
|---|---|---|---|
| **1 (mid-Dec to mid-Jan)** | Measure + quick wins | Q1-Q5, H1, H2 (owner copy check), F-12 decision | Search Console baseline saved; EN drafts indexed |
| **2** | Authority | H3 (GBP), H4 (refdomain audit, 10+ citations, client credit links), H5 | First `ma` commercial keywords in the top 100 (Semrush recheck ≈ 200 units) |
| **3** | Decide with data | M1-M5 using Search Console | Impressions on money pages; quote-form leads attributed via first-party analytics (cs_vid/cs_sid) |

**Expected value:** no traffic forecast is given, because no baseline exists for the commercial pages. The ranking logic comes from the benchmark: competitors with AS 9-14 hold #1 for création site web maroc and agence web marrakech with exact-match pages. CodeSommet already has the pages, and needs the authority.

**Semrush budget for the plan:**
- **Month 2 recheck:** `resource_organic` ma + fr, about 200-500 units.
- **Refdomain audit:** sample 100 rows, about 4,000 units, ask first.
- **Nothing else** needs new keyword data.
