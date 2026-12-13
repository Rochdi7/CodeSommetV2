# CodeSommet: Brand and Business Analysis (13 Dec 2026)

Research only. Sources: the live render of the local site (branch `seo-analyzer-leads-2026-11-29`, same tags as production on 2 Dec), the `lang/fr` and `lang/en` files, and the earlier SEO reports in `docs/seo/`. Marketing copy on the site is treated as a claim, not as proof.

## 1. Positioning

| Item | What the site says | Evidence |
|---|---|---|
| Identity | "Agence web au Maroc", digital agency since 2018 | `lang/fr/about.php` (title, text_7, text_23) |
| Location | Marrakech, "Bureau principal" / "Siège social" | `about.php` x_hq, text_31-33. **Open conflict F-12:** the Marrakech FAQ says "pas de bureau". Resolve it before building a Google Business Profile. |
| Promise | Custom websites, e-commerce and SaaS "qui génèrent des résultats"; free quote within 24 h | Homepage title, H1 and meta |
| Languages | French at the root, English under `/en` (hreflang pairs since 8 Nov) | Sitemap: about 163 FR and 164 EN URLs |

## 2. What is actually sold

| Service | Proof on the site | Commercial weight |
|---|---|---|
| Website creation (site vitrine, new site, landing page) | Quote form options "Nouveau site web", "Page d'atterrissage"; homepage | **Core** |
| E-commerce (custom, WooCommerce, Shopify) | Dedicated page with 12 FAQs incl. CMI payment; GlamWorlds and Dental Pro case studies | **Core** |
| SaaS / custom web applications / dashboards | SaaS page; Hssabek (Laravel 12, multi-tenant), Mon Asso (Laravel SaaS); quote option "Tableau de bord" | **Core** (highest ticket) |
| SEO / référencement naturel | `/services/agence-seo-maroc` (11 FAQs, price, free audit), 72 free tools, website analyzer with lead capture | **Core** |
| Website redesign | Quote option "Refonte de site web"; EN draft page | Offered; no FR page |
| Website maintenance | Quote option "Maintenance de site web"; EN draft page (on hold: scope not defined) | Offered; scope unclear |
| Sector pages: health, telemedicine, education, e-learning, online courses, EdTech, university, language school, study abroad, immigration, real estate, fintech | 13 service pages; GLS (language school), Akoubri (architect), travel case studies | Relevance and proof; measurable demand is low (see the keyword audit) |
| Laravel / full-stack development | Stack named in 4 case studies (Hssabek, Mon Asso, Authentic Morocco Adventures, Morocco Quest); no page names it | **Real capability, not marketed** |
| Branding, UI/UX, mobile apps | Named in the About meta description and once on the homepage only | **Do not target.** No service page and no case study prove it. |
| Communication / marketing digital, hosting, domains | Not offered | Excluded (30 Oct decision, still valid) |

## 3. Target customers

1. **Moroccan SMEs and professionals** who need a site vitrine or e-commerce store (Casablanca, Marrakech, Rabat, Tanger, Agadir). They search in French: "création site web + ville", "agence web + ville".
2. **Moroccan businesses that need SEO** ("agence seo maroc", "agence seo marrakech").
3. **Francophone clients abroad** (France, Belgium, Canada) who buy offshore custom development: "développement web sur mesure", "agence web offshore".
4. **English-speaking clients abroad** (US/UK) who buy custom software, SaaS, e-commerce and sector platforms from an offshore team.
5. **Sector buyers** (schools, clinics, real-estate agencies, startups): small demand, high relevance, won mostly through case studies and referrals.

## 4. Conversion paths

- `/devis-site-web` quote form ("réponse sous 24 h"), with project type, sector, budget, timeline and source fields
- Cal.com booking, WhatsApp, `/contact`
- Website analyzer: the 10-point report with an email-report lead and a fix-CTA on every tool
- Case studies → quote

## 5. Differentiators the site can prove

- **Custom code, not themes:** Laravel SaaS case studies (Hssabek, Mon Asso)
- **Verifiable work:** 9 case studies, each with a video page
- **Free tool suite:** 72 FR tool pages. These are the site's only real organic traffic today.
- **Remote delivery** for clients abroad: offshore page, English version

Not proven, so not to be used as a keyword or claim: awards, team size, "number 1", HIPAA/ISO compliance (F-13), a physical office outside Marrakech.

## 6. Where the site stands in search today

| Source | Finding |
|---|---|
| Semrush `ma`, 13 Dec (live, 20 units) | codesommet.com ranks for **2 keywords, both tools** ("domain extractor" pos 31, "da checker" pos 59). **0 commercial Moroccan keywords in the top 100.** |
| Semrush `fr`, 13 Dec, excluding tool URLs (live, 190 units) | 19 rankings. Best commercial results: e-commerce page pos 24 ("e commerce sur mesure", 70) and pos 33 ("site e-commerce sur mesure", 140); SaaS page pos 53. Blog posts pos 30-45. |
| Semrush snapshot, 2 Dec (summary only; raw response not saved) | fr 385 keywords / ~179 visits, ca 169, us 123, be 50, ma absent. About 100 % of the traffic comes from tools (base64 alone = 54 % of fr). |
| Authority (30 Oct) | Authority Score 7 vs 14-31 for the Moroccan competitors that rank |

**Business conclusion:** the keyword targeting is in place. What prevents leads is that the money pages do not rank yet. That is an authority problem, and a measurement problem: no Google Search Console data has been used in any research so far.

## 7. Commercial opportunities

1. Win the Moroccan local heads that already have a matching page: Marrakech, Tanger, Casablanca, SEO Maroc.
2. Turn tool traffic into leads (already built: fix-CTA, email report). This is the only traffic that exists today.
3. English offshore market: publish the 2 ready draft pages (custom software 5,400/KD 9, redesign 3,600/KD 26). Add Laravel as a proven, high-CPC niche (us: "hire laravel developer" 880/KD 15, CPC $38).
4. French offshore buyers: "développement web sur mesure" fr 1,600/KD 10, "agence laravel" fr 720/KD 24 (declining).
