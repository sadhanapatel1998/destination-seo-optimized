<?php
$seo = [
    'title' => 'Contact Us | Destination VISA & Passport',
    'description' => 'Contact Destination VISA & Passport at Ganga Shopping Complex, Sector 29, Noida. Call +91 9810679846 or send an enquiry for passport and visa help.',
    'path' => '/contact-us',
    'crumbs' => ['Contact Us' => '/contact-us'],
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
                <h1 class="breadcrumb-title"> Contact us </h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active"> Contact us </li>
                </ul>
            </div>
        </div>
        <!-- breadcrumb end -->

        <!-- contact area -->
        <div class="contact-area py-120">
            <div class="container">
                <div class="contact-wrapper">
                    <div class="row">
                        <div class="col-md-7 align-self-center">
                            <div class="contact-form">
                                <div class="contact-form-header">
                                    <h2>Get In Touch</h2>
                                    <p> Passport & Visa Services: Hassle-Free Solutions for Applications, Renewals, and Travel Visas Worldwide. </p>
                                </div>
                                <form method="post" action="<?= $BASE ?>/assets/php/contact.php" id="contact-form" class="js-ajax-form">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="name" placeholder="Your Name" aria-label="Your Name" autocomplete="name" minlength="2" maxlength="100" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="email" class="form-control" name="email" placeholder="Your Email" aria-label="Your Email" autocomplete="email" maxlength="150" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="subject" placeholder="Your Subject" aria-label="Your Subject" minlength="2" maxlength="150" required>
                                    </div>
                                    <div class="form-group">
                                        <textarea name="message" cols="30" rows="5" class="form-control" placeholder="Write Your Message" aria-label="Your Message" minlength="5" maxlength="3000" required></textarea>
                                    </div>
                                    <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true"><label for="website-c">Leave this field empty</label><input type="text" name="website" id="website-c" tabindex="-1" autocomplete="off"></div>
                                    <button type="submit" class="theme-btn">Send
                                        Message <i class="far fa-paper-plane"></i></button>
                                    <div class="col-md-12 mt-3">
                                        <div class="form-messege text-success" role="status" aria-live="polite"></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="contact-content">
                                <div class="contact-info">
                                    <div class="contact-info-icon">
                                        <i class="fal fa-map-marker-alt"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h5>Office Address</h5>
                                        <p>Office No. 111, Block No. 4, First floor, Ganga Shopping Complex, Sector 29, Noida, Uttar Pradesh 201303</p>
                                    </div>
                                </div>
                                <div class="contact-info">
                                    <div class="contact-info-icon">
                                        <i class="fal fa-phone"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h5>Call Us</h5>
                                        <p><a href="tel:+919810679846">+91 9810679846</a> </p>
                                        <p><a href="tel:+919310679846">+91 9310679846 </a></p>
                                        <p><a href="tel:+911204254737">0120-4254737 </a></p>
                                    </div>
                                </div>
                                <div class="contact-info">
                                    <div class="contact-info-icon">
                                        <i class="fal fa-envelope"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h5>Email Us</h5>
                                        <p><a href="mailto:rajesh.baweja@rediffmail.com">rajesh.baweja@rediffmail.com</a></p>
                                        <p><a href="mailto:destination0707@gmail.com">destination0707@gmail.com</a></p>
                                    </div>
                                </div>
                                <div class="contact-info">
                                    <div class="contact-info-icon">
                                        <i class="fal fa-clock"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h5>Office Open</h5>
                                        <p>Mon - Sat (10.30 AM to 6.30 PM)</p>
                                        <p>Sunday closed (Available on Phone all 7 days)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end contact area -->

    </main>

    <!-- Footer  Start -->

    <?php include("include/footer.php") ?>

    <!-- Footer  End -->

    <!-- Footer link  Start -->

    <?php include("include/footer-link.php") ?>

    <!-- Footer link End -->

</body>

</html>