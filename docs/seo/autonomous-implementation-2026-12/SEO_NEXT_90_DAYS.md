# CodeSommet: SEO plan for the next 90 days (mid-Dec 2026 to mid-Mar 2027)

**Starting point (13 Dec 2026):**
- The pages and keyword map are in place (no keyword changes needed).
- Trust and claim issues are fixed on this branch.
- Authority is low: Semrush Authority Score 8.
- There is no Search Console data.

The plan therefore puts **measurement → authority → data-led decisions** ahead of new pages.

**Rules carried over:**
- Do not change keyword targets, tool titles or URLs without Search Console evidence.
- No bought links, link packages or fake reviews.
- No outreach without the owner sending it.

---

## Weeks 1-2: release and measurement

| # | Action | Owner | Done when |
|---|---|---|---|
| 1 | Merge and deploy `seo/autonomous-2026-12` (`RELEASE_CHECKLIST.md`) | Owner | The live checks in §C pass, and the sitemap lists 332 URLs |
| 2 | Add the service account to Search Console; resubmit the sitemap; request indexing of the 2 new EN pages | Owner | `sites.list` shows codesommet.com |
| 3 | Export 16 months of queries × pages and save them in `docs/seo/gsc/` | Claude | Baseline file saved |
| 4 | F-12 Marrakech office decision (`REMAINING_BLOCKERS.md` §3) | Owner | About page and Marrakech FAQ agree |

## Weeks 3-6: authority (legitimate only)

Plan: `BACKLINK_PLAN.md`.

| # | Action | Owner | Expected value |
|---|---|---|---|
| 5 | Ask akoubri.com for a footer credit (the only client site without one). Optionally ask GLS whether its credit can be a normal link instead of `nofollow`; it's a hint to Google, not required. | Owner sends the drafted message | +1 relevant referring domain |
| 6 | Create about 8-10 genuine profiles with identical company details: Google Business Profile (after F-12), Bing Places, LinkedIn company page, Clutch, GoodFirms, Sortlist, DesignRush, Kerix, Télécontact | Owner | Entity signals; directories that rank for "agence web maroc" |
| 7 | Add the confirmed profile URLs to the Organization `sameAs` in `structured-data.blade.php` | Claude, after #6 | Consistent entity graph |
| 8 | Ask 3-5 real clients for reviews on Google or Clutch through the platforms' own flow. Never draft the reviews. | Owner | Review signals for the local pack |

## Weeks 5-8: use Search Console data

| # | Action | Condition |
|---|---|---|
| 9 | CTR pass: rewrite title and description for pages with impressions but CTR under 1 % at positions 5-20 | Search Console data (#3) |
| 10 | Cannibalization check: `/` vs `/agence-web-maroc` vs city pages on "création site web maroc" / "agence web maroc" | Search Console data |
| 11 | F-02: decide on the 26 international FR city pages. Keep the pages with clicks; noindex or redirect the rest to `/agence-web-offshore-maroc` | Search Console data, plus owner OK for any redirect (URL change) |
| 12 | Publish the maintenance page | Owner gives the scope (`REMAINING_BLOCKERS.md` §4) |

## Weeks 8-12: content where the data points

| # | Action | Condition |
|---|---|---|
| 13 | FR "Refonte de site web" page (fr 1,900 / KD 24) | The EN redesign page gets impressions |
| 14 | Dedicated EN Laravel page | Keyword Planner confirms demand, **and** the custom-software page ranks for Laravel queries |
| 15 | One English article, "How much does a website cost" (UK 1,300 / KD 5), then re-open `/en/blog` for indexing | Owner OK (it was noindexed on 2 Dec) |
| 16 | Semrush recheck (about 200 units): `ma` + `fr` rankings and backlinks overview | 8-10 weeks after deploy |

## Success signals (measured, not forecast)

- Search Console baseline exported and compared month on month.
- The 2 new EN pages are indexed and receive impressions.
- Relevant referring domains grow: count the client credits, profiles and editorial links, not the raw total.
- First commercial `ma` keywords appear in the top 100 (Semrush recheck).
- Quote and contact leads are attributed to organic landing pages in the admin "Trafic & leads" report (`cs_vid`/`cs_sid`).

No traffic or ranking forecast is given: there is no Search Console baseline yet, and inventing one would break the "no fabricated data" rule.
