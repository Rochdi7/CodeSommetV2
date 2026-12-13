# Release checklist: `seo/autonomous-2026-12` → production

**Scope:** content (lang files), Blade views, one partial (footer), the sitemap/route config for 2 EN-only pages, and tests.

**Not in scope:** database migrations, `.env` changes, composer or npm dependencies, and assets in `public/`.

## A. Pre-merge (done on the PC, 13 Dec 2026)

- [x] Branch is based on `origin/main` (8204af5) and 0 commits behind.
- [x] No secrets in the diff. Only lang, Blade, config, routes, tests and docs changed.
- [x] Targeted SEO suites green: 70 tests, 2,306 assertions.
- [x] Full PHPUnit: 578 passed. The 102 RenderSnapshot failures are the same set as on `main` before the branch.
- [x] Local crawl: 330 URLs, all 200, self-canonical, no broken internal links, valid JSON-LD.
- [x] `vite build` passes. No file in `public/` changed, so no asset rebuild is needed on the server.
- [ ] **Owner:** review and merge `seo/autonomous-2026-12` into `main` on GitHub. Use a merge commit or fast-forward; no force-push.

## B. Deploy (owner, on the server)

The server layout below is from the deploy notes of 2026-10-28: Laravel in `~/domains/codesommet.com/app`, web root in `~/domains/codesommet.com/public_html`, and `deploy.sh` one level above `app/`.

```bash
# 1. Connect (PuTTY or a terminal you already use for Hostinger). The SSH port was NOT reachable from the
#    development PC on 13 Dec 2026; use the access method that works for you (hPanel > SSH Access shows host/port).

# 2. Backup point (rollback target): note the current commit
cd ~/domains/codesommet.com/app
git rev-parse HEAD > ~/codesommet-before-seo-2026-12.txt
git status --short            # must be empty (no local edits on the server)

# 3. Update code
git pull origin main

# 4. Run the deploy script (copies public/, clears and rebuilds caches). Always run it after the pull.
cd ~/domains/codesommet.com
./deploy.sh
```

- **No `php artisan migrate`:** there is no migration in this release.
- **No `composer dump-autoload`:** `deploy.sh` handles autoload, and the CLI blocks `proc_open`.
- **`EN_DRAFT_PAGES`:** leave it unset or false. The two published pages don't depend on it; it only controls the maintenance draft.

## C. Live verification (from any PC)

```bash
B=https://codesommet.com
for u in / /en /en/services/custom-software-development /en/services/website-redesign-services \
         /services/creation-site-ecommerce-maroc /services/agence-seo-maroc /services/developpement-saas \
         /agence-web-casablanca /creation-site-web-marrakech /agence-web-offshore-maroc \
         /en/web-development-company/chicago /en/web-development-company/toronto /outils /en/tools; do
  printf "%s %s\n" "$(curl -s -o /dev/null -w '%{http_code}' $B$u)" "$u"; done          # expect 200 everywhere

curl -s $B/services/custom-software-development -o /dev/null -w '%{http_code}\n'      # expect 404 (EN-only page)
curl -s $B/sitemap.xml | grep -c '<loc>'                                               # expect 332 (330 today + 2 new pages)
curl -s $B/en/services/custom-software-development | grep -o '<meta name="robots"[^>]*>'   # index, follow
curl -s $B/en/services/custom-software-development | grep -o '<link rel="canonical"[^>]*>' # self
curl -s $B/ | grep -c '"FAQPage"'                                                      # expect 1
curl -s $B/en/web-development-company/chicago | grep -c 'Billion'                     # expect 0
curl -sI $B/en/services/website-redesign-services | head -1                            # HTTP/... 200, no redirect
```

**Expected sitemap count:** production already lists 330 URLs because it has 2 blog posts that the local database does not. With the 2 new EN pages, it should list **332**.

## D. Rollback

There is no database or asset change in this release, so a rollback is code-only:

```bash
cd ~/domains/codesommet.com/app
git checkout main && git reset --hard "$(cat ~/codesommet-before-seo-2026-12.txt)"   # server copy only; GitHub untouched
cd .. && ./deploy.sh
```

On the server, prefer `git revert -m 1 <merge-commit>` on `main` (from the PC, then push) over a reset. The reset above is only the emergency path, and it must be followed by fixing `main` on GitHub so the next pull doesn't re-apply the release.

## E. After deploy

- [ ] Google Search Console: resubmit `https://codesommet.com/sitemap.xml`.
- [ ] Request indexing for the 2 new EN pages.
- [ ] Owner: add the service account to Search Console (`REMAINING_BLOCKERS.md` §2) so the next pass can use real query data.
