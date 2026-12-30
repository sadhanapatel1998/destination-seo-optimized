<?php
/*
 * Central <head> content. Each page sets $seo before including this file:
 *   title, description, path (canonical path e.g. '/about-us'), robots, crumbs
 */
require_once __DIR__ . '/config.php';
$seo = isset($seo) && is_array($seo) ? $seo : [];
$seo_title  = isset($seo['title']) ? $seo['title'] : 'Destination VISA & Passport';
$seo_desc   = isset($seo['description']) ? $seo['description'] : '';
$seo_path   = isset($seo['path']) ? $seo['path'] : '/';
$seo_robots = isset($seo['robots']) ? $seo['robots'] : 'index, follow, max-image-preview:large';
if (!empty($IS_STAGING)) { $seo_robots = 'noindex, nofollow'; }
$seo_url    = $SITE_URL . ($seo_path === '/' ? '/' : $seo_path);
$seo_crumbs = isset($seo['crumbs']) ? $seo['crumbs'] : [];
$seo_h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
?>
    <!-- meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $seo_h($seo_desc); ?>">
    <meta name="robots" content="<?php echo $seo_h($seo_robots); ?>">
    <meta name="theme-color" content="#ec1a22">

    <!-- title -->
    <title><?php echo $seo_h($seo_title); ?></title>

    <!-- canonical -->
    <link rel="canonical" href="<?php echo $seo_h($seo_url); ?>">

    <!-- social / open graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Destination VISA &amp; Passport">
    <meta property="og:title" content="<?php echo $seo_h($seo_title); ?>">
    <meta property="og:description" content="<?php echo $seo_h($seo_desc); ?>">
    <meta property="og:url" content="<?php echo $seo_h($seo_url); ?>">
    <meta property="og:image" content="<?php echo $seo_h($SITE_URL); ?>/assets/img/logo/logo.png">
    <meta property="og:locale" content="en_IN">
    <meta name="twitter:card" content="summary">

    <!-- favicon -->
    <link rel="icon" type="image/png" href="<?= $BASE ?>/assets/img/logo/favicon.png">
    <link rel="apple-touch-icon" href="<?= $BASE ?>/assets/img/logo/favicon.png">

<?php if (!empty($seo['preload'])) { echo '    <link rel="preload" as="image" href="' . $seo_h($BASE . $seo['preload']) . '">' . "\n"; } ?>
    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- css -->
    <link rel="stylesheet" href="<?= $BASE ?>/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $BASE ?>/assets/css/all-fontawesome.min.css">
    <link rel="stylesheet" href="<?= $BASE ?>/assets/css/flaticon.css">
    <link rel="stylesheet" href="<?= $BASE ?>/assets/css/animate.min.css">
    <link rel="stylesheet" href="<?= $BASE ?>/assets/css/magnific-popup.min.css">
    <link rel="stylesheet" href="<?= $BASE ?>/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= $BASE ?>/assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?>">

<?php
// ---- Structured data (JSON-LD) ----
$ld = [];
if ($seo_path === '/') {
    $ld[] = [
        '@context' => 'https://schema.org',
        '@type'    => ['LocalBusiness', 'TravelAgency'],
        'name'     => $BUSINESS['name'],
        'url'      => $SITE_URL . '/',
        'logo'     => $SITE_URL . '/assets/img/logo/logo.png',
        'image'    => $SITE_URL . '/assets/img/logo/logo.png',
        'telephone'=> $BUSINESS['phone'],
        'email'    => $BUSINESS['email'],
        'address'  => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $BUSINESS['street'],
            'addressLocality' => $BUSINESS['city'],
            'addressRegion'   => $BUSINESS['state'],
            'postalCode'      => $BUSINESS['zip'],
            'addressCountry'  => $BUSINESS['country'],
        ],
        'openingHoursSpecification' => [[
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
            'opens'     => '10:30',
            'closes'    => '18:30',
        ]],
    ];
}
if (!empty($seo_crumbs)) {
    $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $SITE_URL . '/']];
    $pos = 2;
    foreach ($seo_crumbs as $name => $cpath) {
        $items[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $name, 'item' => $SITE_URL . $cpath];
    }
    $ld[] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}
foreach ($ld as $block) {
    echo '    <script type="application/ld+json">' . json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}
?>
