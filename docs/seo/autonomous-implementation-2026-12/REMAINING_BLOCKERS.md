# Remaining blockers: CodeSommet (13 Dec 2026)

Only items that need the owner or infrastructure access are listed here. Everything else on the branch is done and tested.

## 1. Production deployment (production safety)

| Item | Status |
|---|---|
| Release ready | Yes: `seo/autonomous-2026-12`, tested (see `RELEASE_CHECKLIST.md` §A) |
| SSH from the development PC | **Not reachable.** `u587379925@92.113.24.57` times out on ports 65002 and 22. There is no Hostinger entry in `~/.ssh/config`; a known-hosts entry exists for :65002 only. The domain now resolves to Hostinger CDN IPs, so the SSH host or IP may have changed, or SSH access may be restricted. |
| Backup and rollback | Cannot be set up or verified from here. The steps are written in `RELEASE_CHECKLIST.md` §B and §D. |
| Decision | **Not deployed.** The brief forbids deploying without verified access, backup and rollback. |
| Owner action | Merge into `main`, then run `RELEASE_CHECKLIST.md` §B and §C (about 10 minutes). To let a future session deploy, add the working Hostinger SSH host and port to `~/.ssh/config` (key-based access, no password in files). |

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
