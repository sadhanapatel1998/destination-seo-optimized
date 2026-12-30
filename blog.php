<?php
$seo = [
    'title' => 'Blog | Destination VISA & Passport',
    'description' => 'News and blog from Destination VISA & Passport.',
    'path' => '/blog',
    'robots' => 'noindex, follow',
    'crumbs' => ['Blog' => '/blog'],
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
                <h1 class="breadcrumb-title"> Blog </h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active"> Blog </li>
                </ul>
            </div>
        </div>
        <!-- breadcrumb end -->

        <!-- blog-area -->
        <div class="blog-area py-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline">Our Blog</span>
                            <h2 class="site-title">News & <span> Blog</span></h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-item">
                            <div class="blog-item-img">
                                <img src="<?= $BASE ?>/assets/img/blog/01.jpg" alt="Group of travellers seated inside an aeroplane" width="600" height="400" loading="lazy" decoding="async">
                            </div>
                            <div class="blog-item-info">
                                <div class="blog-item-meta">
                                    <ul>
                                        <li><a href="<?= $BASE ?>/blog"><i class="far fa-user-circle"></i> By admin</a></li>
                                        <li><a href="<?= $BASE ?>/blog"><i class="far fa-calendar-alt"></i> March 12, 2024</a></li>
                                    </ul>
                                </div>
                                <h4 class="blog-title">
                                    <a href="<?= $BASE ?>/blog">There are many variates of passages alteration</a>
                                </h4>
                                <p>At vero eos et accusamus et iusto odio ducimus qui blanditiis deleniti atque </p>
                                <a class="theme-btn" href="<?= $BASE ?>/blog">Read More <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-item">
                            <div class="blog-item-img">
                                <img src="<?= $BASE ?>/assets/img/blog/02.jpg" alt="Blog article image" loading="lazy" decoding="async">
                            </div>
                            <div class="blog-item-info">
                                <div class="blog-item-meta">
                                    <ul>
                                        <li><a href="<?= $BASE ?>/blog"><i class="far fa-user-circle"></i> By admin </a></li>
                                        <li><a href="<?= $BASE ?>/blog"><i class="far fa-calendar-alt"></i> March 12, 2024</a></li>
                                    </ul>
                                </div>
                                <h4 class="blog-title">
                                    <a href="<?= $BASE ?>/blog">There are many variates of passages alteration</a>
                                </h4>
                                <p>At vero eos et accusamus et iusto odio ducimus qui blanditiis deleniti atque </p>
                                <a class="theme-btn" href="<?= $BASE ?>/blog">Read More <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-item">
                            <div class="blog-item-img">
                                <img src="<?= $BASE ?>/assets/img/blog/03.jpg" alt="Blog article image" loading="lazy" decoding="async">
                            </div>
                            <div class="blog-item-info">
                                <div class="blog-item-meta">
                                    <ul>
                                        <li><a href="<?= $BASE ?>/blog"><i class="far fa-user-circle"></i> By admin</a></li>
                                        <li><a href="<?= $BASE ?>/blog"><i class="far fa-calendar-alt"></i> March 12, 2024</a></li>
                                    </ul>
                                </div>
                                <h4 class="blog-title">
                                    <a href="<?= $BASE ?>/blog">There are many variates of passages alteration</a>
                                </h4>
                                <p>At vero eos et accusamus et iusto odio ducimus qui blanditiis deleniti atque </p>
                                <a class="theme-btn" href="<?= $BASE ?>/blog">Read More <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- blog-area end -->




    </main>

    <!-- Footer  Start -->

    <?php include("include/footer.php") ?>

    <!-- Footer  End -->

    <!-- Footer link  Start -->

    <?php include("include/footer-link.php") ?>

    <!-- Footer link End -->

</body>

</html>