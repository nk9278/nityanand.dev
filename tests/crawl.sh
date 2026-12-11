#!/usr/bin/env bash
# Crawl every sitemap URL on a running local server and fail on any internal link that is not 200/301.
# Usage: tests/crawl.sh http://127.0.0.1:8080
set -euo pipefail
base=${1:-http://127.0.0.1:8080}
urls=$(curl -s "$base/sitemap.xml" | grep -o '<loc>[^<]*' | sed 's#<loc>https://nityanand.dev##')
links=$( { echo "$urls"; for u in $urls; do curl -s "$base$u" | grep -o 'href="/[^"#?]*' | cut -c7-; done; } | sort -u)
bad=0
for l in $links; do
  code=$(curl -s -o /dev/null -w '%{http_code}' "$base$l")
  case "$code" in 200|301) ;; *) echo "BROKEN $code $l"; bad=1;; esac
done
echo "checked $(echo "$links" | wc -l) internal URLs"
exit $bad
