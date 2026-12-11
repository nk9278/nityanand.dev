INDEXING KIT FOR nityanand.dev  (a note for Nityanand, not linked from the site)
Nobody can guarantee indexing or ranking. These files only make the pages easy to find.

FILES IN THE SITE ROOT (already in the repo, deployed by git push)
- sitemap.xml and sitemap-all.xml  -> generated automatically by sitemap.php (new pages and published posts appear on their own)
- robots.txt (served by robots.php) -> one shared group for all bots, both Sitemap lines
- llms.txt                          -> short accurate summary for AI crawlers
- 954baa53559795e8a8588ef02cd0a08d.txt -> IndexNow key file (contains only the key)
Check after deploy: https://nityanand.dev/954baa53559795e8a8588ef02cd0a08d.txt must open with status 200 as plain text.

GOOGLE (Search Console; Google does not use IndexNow)
1. search.google.com/search-console -> Add property -> Domain "nityanand.dev" (DNS TXT record in Hostinger DNS)
   or URL prefix "https://nityanand.dev/" with the HTML tag: put the content="..." value in GSC_VERIFY in index.php.
2. Sitemaps -> submit  sitemap.xml  and  sitemap-all.xml
3. URL Inspection -> "Request indexing" for these, a few per day (daily limit):
   https://nityanand.dev/
   https://nityanand.dev/about
   https://nityanand.dev/portfolio
   https://nityanand.dev/blog
   https://nityanand.dev/work/narayan-jewellers
   https://nityanand.dev/work/the-fortune-pathway
   https://nityanand.dev/work/awadh-tiles-gallery
   https://nityanand.dev/contact
   https://nityanand.dev/white-label
4. After a week: Indexing -> Pages. "Discovered - currently not indexed" is normal for a new site.
5. GA4: create a property, put the G-XXXXXXX ID in GA4_ID in index.php. Events sent: generate_lead, click_call, click_whatsapp, cta_click.

BING / INDEXNOW
1. bing.com/webmasters -> Import from Google Search Console.
2. Run once after upload, and again after each new page or post (only new/changed URLs):

curl:
curl -s -o /dev/null -w "%{http_code}\n" -X POST "https://api.indexnow.org/indexnow" -H "Content-Type: application/json; charset=utf-8" -d '{"host":"nityanand.dev","key":"954baa53559795e8a8588ef02cd0a08d","keyLocation":"https://nityanand.dev/954baa53559795e8a8588ef02cd0a08d.txt","urlList":["https://nityanand.dev/","https://nityanand.dev/about","https://nityanand.dev/portfolio","https://nityanand.dev/blog","https://nityanand.dev/work/narayan-jewellers","https://nityanand.dev/work/the-fortune-pathway","https://nityanand.dev/work/awadh-tiles-gallery","https://nityanand.dev/contact"]}'

PowerShell:
$body = @{ host="nityanand.dev"; key="954baa53559795e8a8588ef02cd0a08d"; keyLocation="https://nityanand.dev/954baa53559795e8a8588ef02cd0a08d.txt"; urlList=@("https://nityanand.dev/","https://nityanand.dev/about","https://nityanand.dev/portfolio","https://nityanand.dev/blog","https://nityanand.dev/work/narayan-jewellers","https://nityanand.dev/work/the-fortune-pathway","https://nityanand.dev/work/awadh-tiles-gallery","https://nityanand.dev/contact") } | ConvertTo-Json
Invoke-RestMethod -Uri "https://api.indexnow.org/indexnow" -Method Post -ContentType "application/json; charset=utf-8" -Body $body

Or on the server (SSH):  php tools/indexnow-cli.php https://nityanand.dev/ https://nityanand.dev/about
200 or 202 = accepted.

CSP: the site sends Content-Security-Policy-Report-Only. After 1-2 weeks with no violations in the browser console (and GA4 working),
change "Content-Security-Policy-Report-Only" to "Content-Security-Policy" in .htaccess.
