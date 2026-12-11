<?php
/**
 * SAMPLE ONLY. On the server, copy this to the PRIVATE folder as db-config.php:
 *   ../nityanand-private/db-config.php   (one level above public_html)
 *   or, if that folder could not be created, public_html/storage/db-config.php
 * Never put the real password in Git.
 *
 * OPTIONAL. Without this file the site uses 2ndcode.com's server config automatically (see nd_db_config_paths).
 * Use a SEPARATE MySQL user for this site with INSERT-only rights on the shared `leads` table:
 *   CREATE USER 'u750810714_ndev'@'localhost' IDENTIFIED BY '<strong password>';
 *   GRANT INSERT ON u750810714_2ndcode.leads TO 'u750810714_ndev'@'localhost';
 * (On Hostinger shared hosting, if GRANT is not allowed in phpMyAdmin, ask Hostinger support to set it.)
 * With INSERT-only rights the site can add leads (site = 'nityanand.dev') but cannot read, change or delete them;
 * the /admin inbox then shows this site's JSON backup, and all leads are read in the 2nd Code admin.
 */
return [
    'db_host' => 'localhost',
    'db_name' => 'u750810714_2ndcode',
    'db_user' => 'u750810714_ndev',
    'db_pass' => 'PUT-THE-DATABASE-PASSWORD-HERE',
];
