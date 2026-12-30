<?php
$seo = [
    'title' => 'About Us | Destination VISA & Passport',
    'description' => 'Destination VISA & Passport helps with new passports, renewals and document checks, with expert visa guidance for a fast, simple process in Noida.',
    'path' => '/about-us',
    'crumbs' => ['About Us' => '/about-us'],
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
                <h1 class="breadcrumb-title">About Us</h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active">About Us</li>
                </ul>
            </div>
        </div>
        <!-- breadcrumb end -->

        <!-- feature area -->
        <div class="feature-area py-120">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-item active">
                            <div class="feature-icon">
                                <i class="flaticon-education-1"></i>
                            </div>
                            <div class="feature-content">
                                <h4><a href="javascript:void(0)">Passport Consultant</a></h4>
                                <p>Destination Visa and Passport makes getting your passport easy. Our experts assist with new passports, renewals, and document checks for a fast, simple process.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="flaticon-technology"></i>
                            </div>
                            <div class="feature-content">
                                <h4><a href="javascript:void(0)">Online Visa Application</a></h4>
                                <p>An online visa application is a process that allows individuals to apply for a visa electronically through a government website or an authorized online portal.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-item active">
                            <div class="feature-icon">
                                <i class="flaticon-education"></i>
                            </div>
                            <div class="feature-content">
                                <h4><a href="javascript:void(0)">Visa Information</a></h4>
                                <p>Visa information refers to the guidelines and requirements set by a country for foreign nationals who wish to enter, stay, or work within its borders.</p>
                            </div>
                        </div>
                    </div>
                    <!--<div class="col-md-6 col-lg-4">-->
                    <!--    <div class="feature-item">-->
                    <!--        <div class="feature-icon">-->
                    <!--            <i class="flaticon-education-3"></i>-->
                    <!--        </div>-->
                    <!--        <div class="feature-content">-->
                    <!--            <h4><a href="javascript:void(0)">Immigration Resources</a></h4>-->
                    <!--            <p>Immigration resources provide valuable information and support for individuals looking to move to a new country, whether for work, study, family reunification.</p>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                </div>
            </div>
        </div>
        <!-- feature area -->

        <!-- about area -->
        <div class="about-area pb-120">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-left">
                            <div class="about-img">
                                <img src="<?= $BASE ?>/assets/img/about/about.webp" alt="Smiling visa consultant with a globe, illustrating passport and visa consultancy" width="600" height="600" loading="lazy" decoding="async">
                            </div>
                            <div class="about-shape">
                                <img src="<?= $BASE ?>/assets/img/about/shape.svg" alt="" loading="lazy" decoding="async">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-right">
                            <div class="site-heading mb-3">
                                <span class="site-title-tagline">Welcome to M/S Destination </span>
                                <h2 class="site-title">Your Trusted <span>Passport And </span> Visa Consultant</h2>
                            </div>
                            <p class="about-text">
                                At M/S Destination, we specialize in comprehensive passport and visa consultancy services, ensuring a smooth and hassle-free experience for all your travel documentation needs.
                            </p>
                            <div class="about-list-wrapper">
                                <ul class="about-list list-unstyled">
                                    <li>
                                        <div class="icon"><span class="fas fa-check-circle"></span></div>
                                        <div class="text">
                                            <p><strong>Fresh Passport Application/Renewal</strong></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon"><span class="fas fa-check-circle"></span></div>
                                        <div class="text">
                                            <p><strong>Business Visa/Student Visa/Job Seeker Visa </strong></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon"><span class="fas fa-check-circle"></span></div>
                                        <div class="text">
                                            <p><strong>Tourist Visa/Migrate Visa  </strong></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon"><span class="fas fa-check-circle"></span></div>
                                        <div class="text">
                                            <p><strong>Normal/Tatkal Services </strong></p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <a href="<?= $BASE ?>/contact-us" class="theme-btn">Contact us  <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- about area end -->

        <!-- counter area -->
        <div class="counter-area pb-120">
            <div class="container">
                <div class="counter-wrapper">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="counter-box">
                                <div class="icon"><i class="flaticon-people-2"></i></div>
                                <span class="counter" data-count="+" data-to="500" data-speed="3000">500</span>
                                <h6 class="title">+ Happy Clients</h6>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="counter-box">
                                <div class="icon"><i class="flaticon-worldwide"></i></div>
                                <span class="counter" data-count="+" data-to="190" data-speed="3000">190</span>
                                <h6 class="title">+ Countries</h6>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="counter-box">
                                <div class="icon"><i class="flaticon-technology"></i></div>
                                <span class="counter" data-count="+" data-to="620" data-speed="3000">620</span>
                                <h6 class="title">+ Immigrations</h6>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="counter-box">
                                <div class="icon"><i class="flaticon-interface"></i></div>
                                <span class="counter" data-count="+" data-to="50" data-speed="3000">50</span>
                                <h6 class="title">+ Win Awards</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- counter area end -->



    </main>

    <!-- Footer  Start -->

    <?php include("include/footer.php") ?>

    <!-- Footer  End -->

    <!-- Footer link  Start -->

    <?php include("include/footer-link.php") ?>

    <!-- Footer link End -->

</body>

</html>