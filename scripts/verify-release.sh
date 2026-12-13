#!/usr/bin/env bash
# Read-only live checks after deploying seo/autonomous-2026-12 (see
# docs/seo/autonomous-implementation-2026-12/RELEASE_CHECKLIST.md §C).
# Usage: bash scripts/verify-release.sh [base_url] [expected_sitemap_count]
# Optional: CANONICAL_BASE=<app url> when canonicals use a different host (local runs).
# Only sends GET requests. Exit code = number of failed checks.

B="${1:-https://codesommet.com}"
EXPECTED_LOCS="${2:-332}"
CB="${CANONICAL_BASE:-$B}"
FAIL=0

ok()   { printf '  OK    %s\n' "$1"; }
bad()  { printf '  FAIL  %s\n' "$1"; FAIL=$((FAIL + 1)); }
code() { curl -s -o /dev/null -w '%{http_code}' --max-time 30 "$B$1"; }
body() { curl -s --max-time 30 "$B$1"; }

echo "Status codes (expect 200, no redirect):"
for u in / /en /en/services/custom-software-development /en/services/website-redesign-services \
         /services/creation-site-ecommerce-maroc /services/agence-seo-maroc /services/developpement-saas \
         /agence-web-casablanca /creation-site-web-marrakech /agence-web-offshore-maroc \
         /en/web-development-company/chicago /en/web-development-company/toronto \
         /en/our-work/hssabek /outils /en/tools /sitemap.xml; do
  c=$(code "$u"); [ "$c" = 200 ] && ok "$c $u" || bad "$c $u"
done

echo "EN-only pages have no FR URL (expect 404):"
for u in /services/custom-software-development /services/website-redesign-services; do
  c=$(code "$u"); [ "$c" = 404 ] && ok "$c $u" || bad "$c $u"
done

echo "Maintenance draft stays unpublished (expect 404):"
c=$(code /en/services/website-maintenance-services); [ "$c" = 404 ] && ok "$c" || bad "$c /en/services/website-maintenance-services"

echo "Sitemap:"
SM=$(body /sitemap.xml)
n=$(printf '%s' "$SM" | grep -c '<loc>')
[ "$n" = "$EXPECTED_LOCS" ] && ok "$n <loc> entries" || bad "$n <loc> entries (expected $EXPECTED_LOCS)"
for p in /en/services/custom-software-development /en/services/website-redesign-services; do
  k=$(printf '%s' "$SM" | grep -c "$p</loc>"); [ "$k" = 1 ] && ok "listed once: $p" || bad "listed $k times: $p"
done

echo "Metadata on the new EN pages:"
for p in /en/services/custom-software-development /en/services/website-redesign-services; do
  c=$(code "$p"); [ "$c" = 200 ] || { bad "$p returned $c, metadata not checked"; continue; }
  H=$(body "$p")
  printf '%s' "$H" | grep -q 'noindex' && bad "noindex present on $p" || ok "indexable $p"
  printf '%s' "$H" | grep -q "<link rel=\"canonical\" href=\"$CB$p\"" && ok "self-canonical $p" || bad "canonical not self on $p"
  printf '%s' "$H" | grep -q '"FAQPage"' && ok "FAQPage schema $p" || bad "no FAQPage schema on $p"
done

echo "Homepage FAQ schema:"
for p in / /en; do
  body "$p" | grep -q '"FAQPage"' && ok "FAQPage on $p" || bad "no FAQPage on $p"
done

echo "Removed claims are gone:"
for pair in "/en/web-development-company/chicago|Billion" "/en/web-development-company/toronto|Series B" \
            "/en/web-development-company/stockholm|10M Players" "/en/web-development-company/toronto|What our clients in <!-- -->Toronto"; do
  p=${pair%%|*}; s=${pair#*|}
  body "$p" | grep -q "$s" && bad "'$s' still on $p" || ok "no '$s' on $p"
done

echo "Footer links the new pages on EN:"
body /en | grep -q 'href="[^"]*/en/services/custom-software-development"' && ok "footer link present on /en" || bad "footer link missing on /en"

echo
[ "$FAIL" = 0 ] && echo "ALL CHECKS PASSED" || echo "$FAIL CHECK(S) FAILED"
exit "$FAIL"
