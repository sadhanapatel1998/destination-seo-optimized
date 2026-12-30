<?php
$code = isset($_SERVER['REDIRECT_STATUS']) ? (int) $_SERVER['REDIRECT_STATUS'] : 404;
if (!in_array($code, [403, 404, 410], true)) { $code = 404; }
http_response_code($code);
header('X-Robots-Tag: noindex, nofollow');
$seo = [
    'title' => 'Page Not Found | Destination VISA & Passport',
    'description' => 'The page you requested could not be found.',
    'path' => '/404',
    'robots' => 'noindex, nofollow',
    'crumbs' => ['Page Not Found' => '/404'],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("include/head-link.php") ?>
</head>

<body>

    <!-- Header  Start -->

    <?php include("include/header.php") ?>

    <!-- Header  End -->

    <main class="home-3 main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb" style="background: url(<?= $BASE ?>/assets/img/breadcrumb/breadcrumb.jpg)">
            <div class="container">
                <h1 class="breadcrumb-title"> Page Not Found </h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active"> Page Not Found </li>
                </ul>
            </div>
        </div>
        <!-- breadcrumb end -->

        <div class="py-120">
            <div class="container">
                <div class="text-center">
                    <h2 class="mb-3" style="font-size:28px">Sorry, we could not find that page</h2>
                    <p class="mb-4">The page you are looking for may have been moved or no longer exists.</p>
                    <a href="<?= $BASE ?>/" class="theme-btn">Back to Home<i class="far fa-arrow-right"></i></a>
                </div>

            </div>
        </div>

    </main>

    <!-- Footer  Start -->

    <?php include("include/footer.php") ?>

    <!-- Footer  End -->

    <!-- Footer link  Start -->

    <?php include("include/footer-link.php") ?>

    <!-- Footer link End -->

</body>

</html>
