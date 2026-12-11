# Nityanand — Personal Branding Website

PHP 8+ personal brand website for Nityanand, web & app developer and founder of 2nd Code. It ranks for his name and developer skills; all local service keywords belong to 2ndcode.com. Black-and-white editorial styling, 19 portfolio entries, contact form and database-free JSON lead management.

## Deploy
1. Upload repository contents to the PHP document root.
2. Use PHP 8.1+ with json and mbstring, Apache/LiteSpeed with mod_rewrite, and HTTPS.
3. Ensure PHP can create a private directory one level above the document root. Otherwise storage/ is used; verify direct HTTP access is denied.
4. Visit /admin/ to create your own username and password (minimum 14 characters). No default credentials are included.
5. Submit a test enquiry and confirm it appears in /admin/.

Leads and password hashes are stored in JSON files, not SQL. The app uses password_hash, CSRF tokens, secure HttpOnly SameSite session cookies, session regeneration, server-side validation, a honeypot and restrictive file permissions. Maintain server backups and verify storage permissions.

## Routes
/, /about, /portfolio (Websites I built / Apps I built), /work/{slug}, /blog, /blog/{slug}, /contact, /privacy, /thank-you, /admin/. Local-service, pricing, area and agency URLs 301-redirect to 2ndcode.com (see $moved in index.php).

## Before launch
Replace the portrait placeholder with Nityanand's approved locally hosted photo. Confirm the canonical domain; sitemap and robots currently use nityanand.dev. Verify rewrite rules, PHP extensions, private storage permissions, HTTPS and admin access on the actual host. Configure Analytics/Search Console only after the correct properties and privacy details are in place.

Client names and trademarks belong to their owners; shown as examples of my work.