<?php
// Legacy endpoint: same handling as the /contact form (lib/leads.php).
require __DIR__.'/bootstrap.php';
require __DIR__.'/lib/leads.php';
nd_handle_enquiry();
