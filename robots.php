<?php
// Served as /robots.txt (see .htaccess). Always lists the sitemap; blocks staging/dev sites completely.
require_once __DIR__ . '/include/config.php';
header('Content-Type: text/plain; charset=utf-8');
if (!empty($IS_STAGING)) {
    echo "User-agent: *\nDisallow: /\n";
    exit;
}
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /include/\n";
echo "Disallow: /assets/php/\n";
echo "\n";
echo "Sitemap: {$SITE_URL}/sitemap.xml\n";
