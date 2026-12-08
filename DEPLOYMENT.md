# Deployment

1. Upload repository contents to the PHP document root.
2. Use PHP 8.1+ with json and mbstring, Apache/LiteSpeed mod_rewrite and HTTPS.
3. Leads and password hashes are stored in JSON files. The app first tries a private directory one level above the document root; otherwise it uses storage/. Verify HTTP access to storage/ is denied.
4. Visit /admin/ to create your own username and password (minimum 14 characters). No default credentials are included.
5. Submit a test enquiry and confirm it appears in /admin/.

Before production, replace the portrait placeholder with Nityanand's approved locally hosted photo, confirm nityanand.dev is the canonical domain, verify file permissions, backups, HTTPS, rewrite rules and PHP extensions. Client names and trademarks belong to their owners; shown as examples of my work.
