# Remaining blockers: CodeSommet (13 Dec 2026)

Only items that need the owner or infrastructure access are listed here. Everything else on the branch is done and tested.

## 1. Production deployment (production safety)

| Item | Status |
|---|---|
| Release ready | Yes: `seo/autonomous-2026-12`, tested (see `RELEASE_CHECKLIST.md` §A) |
| Remote branch | `origin/seo/autonomous-2026-12` matches the local branch. `origin/main` is unchanged at 8204af5. The merge is clean and can be a fast-forward. |
| SSH from the development PC | **Reachable, but not authorized.** Earlier on 13 Dec, port 65002 timed out. On the re-check, `92.113.24.57:65002` accepts connections, but the server refuses all three local keys (`id_ed25519`, `id_ed25519_codesommet`, `id_rsa`) with "Permission denied (publickey,password)". It offers password login; that was not used, because a password must not be stored or typed by an agent. |
| Backup and rollback | Written, not executed: `RELEASE_CHECKLIST.md` §B step 2 (record the server commit) and §D. Both need a shell on the server. |
| Live verification | `scripts/verify-release.sh` is ready. Today on production: 15 failures, all of them changes in this release (the new pages give 404, sitemap = 330, old claims still present). Locally on the branch: 0 failures. |
| Decision | **Not deployed and not merged.** Deploying needs verified access and a recorded rollback point, and neither exists from this PC. Merging into `main` is an owner step. |
| Owner action (about 10 min) | 1. Merge (`RELEASE_CHECKLIST.md` §A: PR or `merge --ff-only`). 2. Deploy (§B). 3. Run `bash scripts/verify-release.sh`. |
| To let a future session deploy | In hPanel → Advanced → SSH Access → add the content of `~/.ssh/id_ed25519_codesommet.pub` from this PC as an SSH key. Then add a `Host codesommet` entry (HostName 92.113.24.57, Port 65002, User u587379925, IdentityFile that key) to `~/.ssh/config`. No password in any file. |

## 2. Google Search Console access (measurement)

- **Check on 13 Dec 2026:** the service account `claude-seo@claude-seo-509618.iam.gserviceaccount.com` sees only local-morocco-tours.com and morocco-quest.com.
- **Owner action:** in Search Console → codesommet.com property → Settings → Users and permissions → Add user → that e-mail address, "Restricted" permission is enough.
- **Unlocks:**
  - queries, CTR and positions per page
  - the F-02 decision on international city pages
  - a check of the 8 Nov slug migration
  - Fès and hub decisions

## 3. Marrakech office (F-12): business fact

The site contradicts itself:
- `/a-propos` and `/en/about` say "Notre Bureau à Marrakech" / "Our Office in Marrakech" and "Marrakech (Head Office)".
- The Marrakech page FAQ (FR + EN) says "Nous n'avons pas de bureau à Marrakech".
- The Agadir FAQ says the team works remotely.
- The Organization schema has **no street address**, which is correct while this is open.

**Owner decision:** is there a physical office or registered seat in Marrakech?
- **Yes:** give the exact address. The fix is then to correct the Marrakech FAQ, add the address to the schema and create the Google Business Profile.
- **No:** fix the About page wording. A Google Business Profile can then only be a service-area business, with the address hidden.

No Google Business Profile has been created or prepared with an address.

## 4. Maintenance service (scope and pricing)

- `/en/services/website-maintenance-services` stays a draft (404 unless `EN_DRAFT_PAGES=true`, and noindex even then).
- OWNER-DECISIONS §2-3: what a maintenance plan includes, how requests are handled, and whether you maintain sites built by other agencies.
- Demand: us 4,400, uk 1,900, ca 1,300, au 1,600.
- **Owner action:** answer those questions in a few lines. The page can then be published the same way as the two pages released on this branch.

## 5. Telephone number

**Resolved, no action needed.** +212 6 32 58 20 96 is already published as a `tel:` link on `/contact`, in the Organization schema, on the legal pages and as the WhatsApp number. No other number was added. If a different number should be the main line, the owner must say so.

## 6. Smaller owner confirmations (do not block the release)

| Item | Why |
|---|---|
| CMI payment integration delivered? (OWNER-DECISIONS §9) | The e-commerce FAQ says "we connect" CMI |
| akoubri.com footer credit | The only client site without a credit link (`BACKLINK_PLAN.md`) |
| Laravel demand check in Google Keyword Planner | Semrush shows the trend collapsing. Needed before any dedicated Laravel page. |
| Remaining compliance nouns ("HIPAA compliance audit", "Audit de conformité HIPAA et BAA" on telemedicine) | Describe a service, not a certification. Keep only if you actually deliver such audits. |
