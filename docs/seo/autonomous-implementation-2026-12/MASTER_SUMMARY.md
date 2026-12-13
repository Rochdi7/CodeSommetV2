# Master summary: autonomous SEO pass, December 2026

This summary covers three separate projects. Their keyword data, content, reports and implementation files are kept apart; nothing was copied from one project to another.

Each project was handled by its own Claude session in its own repository:

| | Project | Repository / branch | Owner session |
|---|---|---|---|
| A | CodeSommet (FR + EN) | `pikassostudio.com` / `seo/autonomous-2026-12` | this session |
| B | Local Morocco Tours (EN + ES) | `Projects/localmoroccotours html/public_html` / `feature/spanish-language` | "Bilingual SEO keyword research for Local Morocco Tours" |
| C | Morocco Quest (EN) | `Projects/public_html` / `seo/mq-implementation-2026-12` | "Morocco Quest English SEO keyword research" |

This file is written from project A. For B and C, the authoritative record is that project's own report; the snapshot below was read from git on 13 Dec 2026 and is not a review of their work.

---

## A. CodeSommet

> **Update, second pass (13 Dec 2026):**
> - What changed: internal links to the new EN pages; invented case studies and figures removed from 6 city pages; city attribution of testimonials removed on all 35 city pages; wrong case-study cards fixed; remaining HIPAA/BAA/PCI claims reworded.
> - Status: release-ready, **not merged or deployed**. SSH port 65002 is reachable, but no local key is authorized. Run `scripts/verify-release.sh` after the deploy (see `REMAINING_BLOCKERS.md` §1).
> - Details: `FINAL_IMPLEMENTATION_REPORT.md`, `RELEASE_CHECKLIST.md`, `REMAINING_BLOCKERS.md`, `SEO_NEXT_90_DAYS.md`.

**Work completed** (details in `IMPLEMENTATION_REPORT.md`):
- Published 2 EN commercial pages that had been held back as drafts:
  - custom software development, with a Laravel section (us 5,400 / KD 9; Laravel 1,000 + 880)
  - website redesign (us 3,600 / KD 26)
- Compliance wording: HIPAA, GDPR, PCI-DSS and BAA are now described as design goals, not as certified facts.
- City pages no longer attribute the shared testimonials to one city (FR + EN, 4 cities).
- Homepage FAQPage schema, plus a "freelance vs agence" FAQ.
- Laravel copy, e-commerce "sur mesure" copy, SEO Marrakech copy.
- Fixed the SaaS glued-word headings and 3 internal 301 hops.

**Work not completed:**
- Search Console analysis: no access.
- Google Business Profile: blocked by F-12.
- Maintenance page: needs the real scope.
- Outreach: drafted, not sent.
- International city pages (F-02): waiting for Search Console data.

**Important changes:**
- The sitemap goes from 328 to 330 URLs.
- New config split between `en_only_services` (published) and `en_draft_services` (flag-gated).

**SEO risks:**
- No real performance baseline exists.
- The Laravel trend is falling.
- The 102 render-snapshot fixtures are stale; this predates the branch.

**Remaining priorities:**
1. Search Console access.
2. Deploy this branch.
3. Client credit links and profiles (`BACKLINK_PLAN.md`).
4. F-12 → Google Business Profile.

**Semrush units consumed:** 390 for keyword research and 640 for backlinks, so 1,030 for project A on 13 Dec.

**Git status:**
- One commit on `seo/autonomous-2026-12`, not pushed and not merged.
- `docs/seo/2026/prompt-analyzer-leads-and-audit-fixes.md` was already untracked before this work and was left untracked.

**Production status:** not deployed. There is no verified SSH or rollback from this session. The exact steps are in `IMPLEMENTATION_REPORT.md` §12.

## B. Local Morocco Tours (snapshot only; see that repository)

- **Branch:** `feature/spanish-language`. The latest commit on 13 Dec is `24dc66b`: "retarget 17 Spanish hubs to measured Spanish search demand; remove unverified licence claim from DMC JSON-LD".
- **Uncommitted files:** 3 when read.
- **Reports:** that repository's `docs/seo/autonomous-implementation-2026-12/README.md` and `docs/seo/keyword-research-bilingual-2026-12/`.
- **Semrush units:** that session reported about 950 units for its research.
- **Production status:** see that session's report; not verified from here.

## C. Morocco Quest (snapshot only; see that repository)

- **Branch:** `seo/mq-implementation-2026-12`. The latest commits on 13 Dec:
  - `17557f1`: "301 legacy product URLs, topic-correct blog links, hub comparison tables"
  - `aff9cd4`: keyword research and implementation report
- **Uncommitted files:** 7 when read.
- **Reports:** that repository's `docs/seo/autonomous-implementation-2026-12/` and `docs/seo/keyword-research-2026-12/`.
- **Search Console:** the Search Console property is accessible to the service account and was used by that session.
- **Production status:** see that session's report; not verified from here.

---

## Shared resources

- **Semrush:** one account shared by all three sessions. The balance read by this session after its last call was **27,740 units**. No credits were purchased.
- **Search Console service account:** `claude-seo@claude-seo-509618.iam.gserviceaccount.com`. It sees LMT and MQ, but **not** codesommet.com.
