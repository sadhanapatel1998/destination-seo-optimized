<?php
$seo = [
    'title' => 'Country | Destination VISA & Passport',
    'description' => 'Countries served by Destination VISA & Passport.',
    'path' => '/country',
    'robots' => 'noindex, follow',
    'crumbs' => ['Country' => '/country'],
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
                <h1 class="breadcrumb-title"> Country  </h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active"> Country </li>
                </ul>
            </div>
        </div>
        <!-- breadcrumb end -->




    </main>

    <!-- Footer  Start -->

    <?php include("include/footer.php") ?>

    <!-- Footer  End -->

    <!-- Footer link  Start -->

    <?php include("include/footer-link.php") ?>

    <!-- Footer link End -->

</body>

</html>