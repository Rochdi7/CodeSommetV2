# Keyword-to-Page Mapping (13 Dec 2026)

- **Changes to existing assignments:** none. Rows marked **+** are proposed additions, for owner approval.
- **Rules applied:**
  - one primary intent per page
  - no commercial keyword is primary on two pages
  - existing URLs are kept
  - a section comes before a new page
- **Full row-level data:** `keyword-research-master.csv` (996 rows).
- **Abbreviations:** Vol = Semrush volume in the stated database; KD = keyword difficulty; "—" = not returned.

## 1. Morocco (`ma`, French)

| URL | Type | Primary | Secondary (existing; **+ proposed**) | Intent | Vol | KD | Priority | Action | Reason |
|---|---|---|---|---|---|---|---|---|---|
| `/` | Homepage | création site web maroc | agence web maroc 480, agence digitale maroc 320, agence web 480, développeur web maroc 70; **+ FAQ "freelance ou agence ?" (développeur web freelance maroc 210)** | Commercial | 1000 | 22 | High | Keep / improve (off-page) | Lowest-KD head; on-page done; 0 ma rankings → authority |
| `/devis-site-web` | Conversion | devis site web | création site web prix maroc 30, prix création site web 30; devis création site internet (fr 880/16) | Transactional | 30 | — | High | Keep | Conversion endpoint |
| `/services/agence-seo-maroc` | Service | agence seo maroc | seo maroc 320/41, agence seo marrakech 320/20, agence seo casablanca 170, consultant seo maroc 70, expert seo maroc 20 | Commercial | 880 | 44 | High | Keep / improve (Marrakech SEO block) | Highest CPC cluster (2.48; Marrakech 6.43) |
| `/services/creation-site-ecommerce-maroc` | Service | création site e-commerce maroc | boutique en ligne maroc 140, site de vente en ligne maroc 140, cmi paiement en ligne 170 (FAQ); **+ site e-commerce sur mesure (fr 140/KD 7, pos 33)**, **+ e commerce sur mesure (fr 70/KD 9, pos 24)** | Commercial | 20 | — | High | Expand | Page already ranks for the "+" terms |
| `/agence-web-casablanca` | Location | agence web casablanca | agence digitale casablanca 260, création site web casablanca 210 | Commercial | 1000 | 52 | High | Keep / improve (local proof, links) | Largest local query |
| `/creation-site-web-marrakech` | Location | création site web marrakech | agence web marrakech 320/33, création site internet marrakech 170, agence digitale marrakech 140 | Commercial | 590 | 19 | High | Keep | Office city |
| `/creation-site-web-tanger` | Location | creation site web tanger | création site web tanger 260, agence web tanger 40 | Commercial | 320 | 11 | High | Keep | Lowest KD |
| `/agence-web-rabat` | Location | agence web rabat | agence digitale rabat 170, création site web rabat 140 | Commercial | 260 | — | Medium | Keep | |
| `/agence-web-agadir` | Location | agence web agadir | création site web agadir 90 | Commercial | 140 | — | Medium | Keep | |
| `/agence-web-maroc` | Hub | (none commercial) | — | Navigational | — | — | Low | Monitor | Must not compete with `/` on agence web maroc |
| `/blog/prix-site-web-maroc-…` | Blog | création site web prix maroc | prix site web maroc 20 | Informational → commercial | 30 | — | Medium | Keep | Price guides own 4/10 of the head SERP |
| `/blog/e-commerce-maroc-guide-…` | Blog | e-commerce maroc | — | Informational | 480 | 11 | Medium | Keep | Feeds the e-commerce page |
| *(proposed, not now)* `/agence-web-fes` | Location | agence web fes | création site web fes 70 | Commercial | 90 | — | Low | Create **only** if Search Console shows Fès impressions | 160 combined. Plan exists in `docs/seo/05`. |

## 2. Francophone abroad (`fr`, `be`, `ca`; never mixed with `ma`)

| URL | Type | Primary (db) | Secondary (existing; **+ proposed**) | Intent | Vol | KD | Priority | Action |
|---|---|---|---|---|---|---|---|---|
| `/agence-web-offshore-maroc` | Location / offshore | agence web offshore (fr) | développement web sur mesure 1,600/10, agence de développement web 1,300/32, développement web offshore 210/12; **+ agence laravel 720/24, développement laravel 140/10** (one paragraph with case-study proof) | Commercial | 480 | 19 | Medium | Keep & expand |
| `/services/developpement-saas` | Service | développement saas (fr) | agence saas 320/16, application web sur mesure 480/14, logiciel saas sur mesure 170/13; **+ faire développer une plateforme saas 70/14 (pos 53)** | Commercial | 170 | 11 | Medium | Keep & expand |
| `/services/plateforme-e-learning-sur-mesure` | Service | plateforme e-learning (fr) | plateforme lms 1,000/37, logiciel lms 170/31 | Commercial | 2400 | 31 | Medium | Keep |
| `/services/agence-web-sante` | Service | agence web santé (fr) | portail patient 390/23 | Commercial | 590 | 28 | Medium | Keep |
| `/services/site-web-cabinet-medical` | Service | site web cabinet médical (fr) | création site internet médecin 90/6 | Commercial | 20 | — | Low | Keep |
| `/services/logiciel-teleconsultation` | Service | logiciel téléconsultation (fr) | logiciel télémédecine 140/21 | Commercial | 210 | 29 | Medium | Keep |
| `/services/creation-site-immobilier` | Service | création site immobilier (fr) | agence web immobilier 260/29 | Commercial | 390 | 19 | Medium | Keep |
| `/services/plateforme-formation-en-ligne` | Service | vendre des formations en ligne (fr) | — | Commercial | 260 | 10 | Medium | Keep |
| `/creation-site-web-bruxelles` | Location | création site web bruxelles (be) | création site internet bruxelles 390/15 | Commercial | 140 | 5 | Medium | Keep |
| `/developpement-web-paris` | Location | développement web paris (fr) | création site web paris 320/28 | Commercial | 260 | 31 | Low | Keep |
| 6 sector pages + 2 fintech pages | Service | see `EXISTING_KEYWORD_AUDIT.md` §2 | — | Commercial | 0-30 | — | Low | Monitor |
| 26 other international FR city pages | Location | développement web {ville} | — | Commercial | ≈0 FR | — | Low | Monitor; F-02 owner decision |

## 3. English (`us`/`uk`, `/en`)

The full map is unchanged: `docs/seo/en/02-english-keyword-to-page-map.csv`. Proposed additions only:

| URL | Type | Primary | **+ Proposed secondary** | Intent | Vol (us) | KD | Priority | Action |
|---|---|---|---|---|---|---|---|---|
| `/en/services/custom-software-development` (draft) | Service | custom software development services (5,400/9) | laravel development services 1,000/20, hire laravel developer 880/15, laravel development company 1,300/31 | Commercial | 5,400 | 9 | **High** | Publish after owner confirms copy; add a Laravel section |
| `/en/web-development-company/worldwide` | Offshore | offshore web development company (210/8) | outsource laravel development 140/**5** | Commercial | 210 | 8 | Medium | Keep & expand |
| *(proposed, later)* `/en/services/laravel-development` | Service | laravel development services | hire laravel developer, laravel development company, outsource laravel development | Commercial | 1,000 | 20 | Medium | Create **only if** the section above earns impressions and the trend decline is not real |
| `/en/services/website-redesign-services` (draft) | Service | website redesign services (3,600/26) | — | Commercial | 3,600 | 26 | High | Publish after owner confirms |

## 4. Cannibalization risks

| Risk | Pages | Level | Guard |
|---|---|---|---|
| agence web maroc | `/` vs `/agence-web-maroc` | Medium | Point "agence web maroc" anchors to `/` only. Retitle the hub if Search Console shows both. |
| Laravel terms | offshore (FR), SaaS (FR), custom software (EN), worldwide (EN) | Medium (proposed) | **FR:** "agence laravel" goes on the offshore page only; the SaaS page gets proof, not the keyword. **EN:** "laravel development services" goes on custom software only; worldwide gets "outsource laravel development" only. |
| "sur mesure" | e-commerce (site e-commerce sur mesure) vs offshore (développement web sur mesure) vs SaaS (application web sur mesure) | Low | Three distinct modifiers. Never place "développement web sur mesure" on the e-commerce page. |
| analyse / audit site gratuit | `/outils` vs analyzer | Low | No change |
| site web médical | santé vs cabinet médical | Low-Medium | Audience split kept |

## 5. New page opportunities, ranked

| # | Page | Evidence | Verdict |
|---|---|---|---|
| 1 | Publish EN custom software (draft) | us 5,400/KD 9; copy ready | **Yes** (owner copy check) |
| 2 | Publish EN website redesign (draft) | us 3,600/KD 26 | **Yes** (owner copy check) |
| 3 | FR "Refonte de site web" page | fr 1,900/KD 24, ca 390/KD 6; ma only 20; service is in the quote form | **Maybe.** FR-market only. Medium priority, after #1-2. Twin of the EN draft. |
| 4 | EN Laravel development page | us 1,000-1,300, CPC $29-38, but trend collapse | **Not yet.** Section first. |
| 5 | Agence web Fès | ma 90 + 70 | **Not yet.** Search Console first. |
| 6 | Dedicated "agence seo marrakech" page | ma 320/KD 20; energiedin wins with one | **No.** It would split the SEO page. Deepen the section instead. |
| 7 | Separate pages for el jadida, meknès, kénitra, oujda | ma 20 or no data | **No** |
| 8 | Marketing digital, communication, hosting | Not offered | **No** |
