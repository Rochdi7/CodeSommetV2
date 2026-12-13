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
- [x] Remote check (13 Dec 2026): `origin/seo/autonomous-2026-12` matches the local branch, `origin/main` is still 8204af5, and `git merge-tree` reports no conflict. The merge can be a fast-forward.
- [x] `scripts/verify-release.sh` (the §C checks, read-only) passes with 0 failures against the branch served locally. Against production today it reports 15 failures, which are exactly the changes this release brings.
- [ ] **Owner:** review and merge `seo/autonomous-2026-12` into `main`. Either open the PR (https://github.com/Rochdi7/CodeSommetV2/pull/new/seo/autonomous-2026-12) or fast-forward from the PC:

```bash
git fetch origin
git checkout main
git merge --ff-only origin/seo/autonomous-2026-12   # refuses if main moved; then use the PR instead
git push origin main                                # plain push, never --force
```

## B. Deploy (owner, on the server)

The server layout below is from the deploy notes of 2026-10-28: Laravel in `~/domains/codesommet.com/app`, web root in `~/domains/codesommet.com/public_html`, and `deploy.sh` one level above `app/`.

```bash
# 1. Connect: ssh -p 65002 u587379925@92.113.24.57 (hPanel > SSH Access confirms host/port).
#    13 Dec 2026, later check: port 65002 is reachable from the development PC, but the server refuses every
#    local key (publickey). Use the login that works for you, or add a key in hPanel > SSH Access first.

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

Run the script from the repo root. It only sends GET requests. It prints OK or FAIL per check, and its exit code is the number of failures. Expected after deploy: `ALL CHECKS PASSED`.

```bash
bash scripts/verify-release.sh                 # defaults: https://codesommet.com, 332 sitemap URLs
```

It covers:
- status codes for 16 key URLs
- 404s for the FR versions of the EN-only pages and for the maintenance draft
- the sitemap count, with each new page listed once
- indexable + self-canonical + FAQPage on the new pages
- FAQPage on `/` and `/en`
- removal of the "Billion", "Series B" and "10M Players" claims and of the Toronto client attribution
- the EN footer link

Same checks by hand:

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

Prefer a revert on `main` (from the PC, then a plain push, then pull + `deploy.sh` on the server) over a reset. After a fast-forward merge, run `git revert --no-edit 8204af5..<release tip>`. After a merge commit, run `git revert -m 1 <merge-commit>`. The reset above is only the emergency path, and it must be followed by fixing `main` on GitHub so the next pull doesn't re-apply the release.

## E. After deploy

- [ ] Google Search Console: resubmit `https://codesommet.com/sitemap.xml`.
- [ ] Request indexing for the 2 new EN pages.
- [ ] Owner: add the service account to Search Console (`REMAINING_BLOCKERS.md` §2) so the next pass can use real query data.
