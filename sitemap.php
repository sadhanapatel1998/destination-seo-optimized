<?php
// Served as /sitemap.xml (see .htaccess). Lists ONLY canonical, indexable URLs.
// To add a page: add one line below. Pages set to noindex must NOT be listed.
require_once __DIR__ . '/include/config.php';

$pages = [
    '/'                => 'index.php',
    '/study-abroad'    => 'study-abroad.php',
    '/about-us'        => 'about-us.php',
    '/passport'        => 'passport.php',
    '/business-visa'   => 'business-visa.php',
    '/student-visa'    => 'student-visa.php',
    '/job-seeker-visa' => 'job-seeker-visa.php',
    '/tourist-visa'    => 'tourist-visa.php',
    '/transit-visa'    => 'transit-visa.php',
    '/migrate-visa'    => 'migrate-visa.php',
    '/gallery'         => 'gallery.php',
    '/contact-us'      => 'contact-us.php',
];

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $path => $file) {
    $f = __DIR__ . '/' . $file;
    if (!is_file($f)) { continue; }
    $loc = $SITE_URL . ($path === '/' ? '/' : $path);
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . gmdate('Y-m-d', filemtime($f)) . "</lastmod>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
