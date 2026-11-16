# CodeSommet: English Keyword Research

**Scope:** every English URL on codesommet.com. French research is separate and was not changed.
**Data:** Semrush reports retrieved 2026-11-09 (UTC). The exact update date of the underlying search-volume data was not available.
**API use:** 5,710 Semrush units, 26 live calls. Remaining account balance is not exposed by the API (see Semrush → Subscription info).

## 1. How the English site is built

- French is the default at the root, with French slugs. English lives under `/en`, using the internal English paths (`LocalizeRequest`, `Localizer`, `config/localization.php`).
- Text is per locale: `lang/en/**`, with the same keys as `lang/fr/**`. Metadata and H1 can be changed for English without touching French.
- `<html lang="en">`, self-canonicals and reciprocal hreflang (fr, en, x-default) are present on all 149 English sitemap URLs.
- Exception: the 7 `/en/blog/<article>` URLs show a French article body with a canonical to the French URL and no sitemap entry. They are not English pages.

## 2. Databases

| Database | Used for | Result |
|---|---|---|
| `us` | Benchmark for all 328 seeds | Available |
| `uk` | 42-keyword commercial shortlist | Available (`uk` is the Semrush identifier; `gb` was not needed) |
| `ca` | Same shortlist | Available |
| `au` | Same shortlist | Available |
| `ma` | English queries in Morocco | Very thin: 7 of 16 queries returned a row, highest 90 searches |
| `de`, `es` | English city queries | 3 rows, 0 to 10 searches |
| `fr`, `be`, `ch`, `se`, `pt`, `it`, `tn` | English city queries | `no_data` |

Countries are never added together. **US figures are US figures, not global volume.**

## 3. Reading the data

- **KD n/a:** Semrush returned 0 for difficulty on a keyword with volume, which means not calculated, not "easy".
- **KD can understate competition.** "custom software development services" shows KD 9, yet its top 10 is enterprise vendors (Itransition, Luxoft, Intellias, Chetu, Simform). Treat low KD on head terms with caution.
- **Intent labels are noisy.** Semrush labels "web development company" as informational. Intent in the page map is my own reading of the query.
- **Some rows are noise.** Broad match returned queries such as "garage equipment supplier website redesign case study" (2,900). Those were discarded.

## 4. The main finding

CodeSommet's English pages said "in Morocco" in several titles. That wording has almost no search demand: in the US, "web design agency morocco" has 70 searches, and "web development morocco", "seo agency morocco" and "software development morocco" have 0. Buyers abroad search by service, or for offshore help. So the English strategy targets **service terms that are realistic for a young domain, plus the offshore cluster**, and keeps Morocco as a selling point rather than as the keyword.

Generic head terms (web development company, SEO agency) are large but out of reach for now: KD 54 to 67 in most markets, against a domain with low authority (Semrush Authority Score 7 in October).

## 5. Commercial shortlist by market (volume / KD)

| Keyword | US | UK | CA | AU |
|---|---|---|---|---|
| seo agency | 60,500 / 54 | 27,100 / 60 | 6,600 / 67 | 14,800 / 51 |
| website design company | 18,100 / 20 | 4,400 / 67 | 2,900 / 65 | 1,600 / 48 |
| web development company | 14,800 / 64 | 4,400 / 42 | 1,600 / 39 | 2,400 / 34 |
| website design services | 14,800 / 9 | 3,600 / 47 | 1,600 / 46 | 1,900 / 59 |
| web development agency | 9,900 / 55 | 5,400 / 39 | 1,600 / 37 | 2,400 / 39 |
| custom software development | 9,900 / 48 | 2,900 / 36 | 1,000 / 27 | 1,300 / 11 |
| custom software development company | 6,600 / 35 | 1,900 / 28 | 320 / 39 | 880 / 14 |
| custom software development services | 5,400 / 9 | 1,300 / 24 | 390 / 27 | 720 / 9 |
| ecommerce website development | 5,400 / 41 | 2,400 / 34 | 720 / 41 | 1,600 / 33 |
| website maintenance services | 4,400 / 21 | 1,900 / 20 | 1,300 / 19 | 1,600 / 24 |
| website redesign services | 3,600 / 26 | 590 / 12 | 590 / 4 | 880 / 11 |
| technical seo agency | 3,600 / 9 | 3,600 / 28 | 480 / 27 | 880 / 11 |
| international seo agency | 3,600 / 13 | 2,400 / 15 | 390 / 21 | 880 / 26 |
| web application development company | 2,900 / 32 | 720 / 26 | 210 / 20 | 480 / 11 |
| ecommerce development company | 2,900 / 42 | 590 / 21 | 210 / 23 | 320 / 17 |
| how much does a website cost | 2,900 / 20 | 1,300 / 5 | 260 / 48 | 320 / 39 |
| custom web application development | 2,400 / 27 | 480 / 23 | 320 / 23 | 260 / 6 |
| saas development services | 2,400 / 23 | 210 / 29 | 30 / n/a | 90 / 21 |
| mvp development services | 2,400 / 24 | 480 / 13 | 170 / 13 | 140 / 22 |
| medical website design | 2,400 / 32 | 480 / 22 | 50 / 27 | 590 / 38 |
| fintech software development company | 2,400 / 35 | 210 / 37 | 70 / 23 | 90 / 27 |
| saas development company | 1,900 / 28 | 260 / 19 | 70 / 25 | 260 / 17 |
| mvp development company | 1,900 / 23 | 390 / 14 | 170 / 19 | 110 / 12 |
| software development for startups | 1,900 / 16 | 320 / 16 | 50 / n/a | 30 / n/a |
| shopify development agency | 1,900 / 8 | 1,600 / 22 | 140 / 32 | 210 / 37 |
| healthcare website design | 1,900 / 21 | 480 / 5 | 110 / 23 | 260 / 16 |
| real estate website design | 1,900 / 43 | 260 / 34 | 260 / 38 | 590 / 17 |
| white label web design | 1,600 / 15 | 720 / 7 | 90 / 17 | 260 / 13 |
| custom ecommerce development | 1,300 / 21 | 170 / 24 | 70 / 23 | 110 / 28 |
| api integration services | 1,300 / 22 | 390 / 7 | 90 / 24 | 210 / 14 |
| outsource web development | 1,000 / 20 | 320 / 9 | 70 / 7 | 320 / 14 |
| white label web development | 1,000 / 9 | 590 / 9 | 90 / 22 | 210 / 12 |
| crm development company | 1,000 / 25 | 320 / 11 | 20 / n/a | 50 / 13 |
| website redesign company | 880 / 20 | 110 / 10 | 70 / 27 | 170 / 17 |
| custom lms development | 720 / 14 | 110 / 22 | 20 / n/a | 10 / n/a |
| lms development company | 720 / 18 | 140 / 19 | 30 / n/a | 30 / n/a |
| school website design | 720 / 7 | 720 / 20 | 30 / n/a | 90 / 5 |
| telemedicine software development | 590 / 14 | 40 / n/a | 30 / n/a | 50 / n/a |
| offshore web development | 390 / 16 | 110 / 15 | 50 / n/a | 210 / 7 |
| custom software development cost | 390 / 15 | 110 / 21 | 30 / n/a | 40 / n/a |
| web development outsourcing | 320 / 9 | 140 / 9 | 10 / n/a | 170 / 12 |
| offshore web development company | 210 / 8 | 40 / n/a | 10 / n/a | 40 / n/a |

## 6. Offshore and outsourcing cluster (US)

| Keyword | Volume / KD |
|---|---|
| outsource web development | 1,000 / KD 20 |
| offshore web development | 390 / KD 16 |
| web development outsourcing | 320 / KD 9 |
| offshore web development company | 210 / KD 8 |
| offshore web development services | 170 / KD 19 |
| hire offshore web developers | 140 / KD 20 |
| offshore web application development | 110 / KD 9 |
| nearshore web development | 90 / KD 32 |
| offshore software development | 1,600 / KD 32 |
| offshore software development company | 1,300 / KD 42 |

## 7. Industry and product clusters (US)

| Keyword | Volume / KD |
|---|---|
| custom lms development | 720 / KD 14 |
| lms development company | 720 / KD 18 |
| edtech software development | 590 / KD 4 |
| school website design | 720 / KD 7 |
| university website design | 210 / KD 13 |
| healthcare website design | 1,900 / KD 21 |
| medical website design | 2,400 / KD 32 |
| dental website design | 2,400 / KD 25 |
| doctor website design | 720 / KD 22 |
| telemedicine software development | 590 / KD 14 |
| telemedicine app development | 720 / KD 18 |
| fintech software development company | 2,400 / KD 35 |
| fintech website design | 140 / KD 7 |
| real estate website design | 1,900 / KD 43 |
| real estate website development | 320 / KD 35 |
| hotel website design | 1,000 / KD 33 |
| restaurant website design | 1,300 / KD 34 |
| nonprofit website design | 1,600 / KD 33 |
| logistics software development | 1,300 / KD 18 |
| saas development company | 1,900 / KD 28 |
| saas development services | 2,400 / KD 23 |
| mvp development company | 1,900 / KD 23 |
| mvp development services | 2,400 / KD 24 |
| software development for startups | 1,900 / KD 16 |
| custom business software | 590 / KD 15 |
| crm development company | 1,000 / KD 25 |
| custom crm development | 880 / KD 33 |
| api integration services | 1,300 / KD 22 |
| custom web application development | 2,400 / KD 27 |
| web application development company | 2,900 / KD 32 |

## 8. Files

- `02-english-keyword-to-page-map.csv`: one row per URL.
- `03-english-seo-opportunities.md`: opportunities, proposals and roadmap.
- `04-english-implementation-report.md`: what was changed and how it was validated.
- `raw/`: every Semrush response as JSON, `all-keywords.csv`, the October data reused, and the runner.
