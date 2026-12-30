<?php
$seo = [
    'title' => 'Transit Visa Assistance | Destination VISA & Passport',
    'description' => 'Transit visa guidance for travellers passing through a country on the way to their destination: key features and types of transit visas.',
    'path' => '/transit-visa',
    'crumbs' => ['Transit Visa' => '/transit-visa'],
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
                <h1 class="breadcrumb-title"> Transit Visa </h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active"> Transit Visa </li>
                </ul>
            </div>
        </div>
        <!-- breadcrumb end -->

        <!-- service-single-area -->
        <div class="service-single-area py-120">
            <div class="container">
                <div class="service-single-wrapper">
                    <div class="row">
                        <div class="col-xl-4 col-lg-4">
                            <div class="service-sidebar">
                                <div class="widget category">
                                    <h4 class="widget-title">Visa Category</h4>
                                    <div class="category-list">
                                        <a href="<?= $BASE ?>/business-visa"><i class="far fa-angle-double-right"></i>Business Visa</a>
                                        <a href="<?= $BASE ?>/student-visa"><i class="far fa-angle-double-right"></i>Student Visa</a>
                                        <a href="<?= $BASE ?>/job-seeker-visa"><i class="far fa-angle-double-right"></i>Job Seeker Visa</a>
                                        <a href="<?= $BASE ?>/tourist-visa"><i class="far fa-angle-double-right"></i>Tourist Visa</a>
                                        <a href="<?= $BASE ?>/transit-visa"><i class="far fa-angle-double-right"></i>Transit Visa</a>
                                        <a href="<?= $BASE ?>/migrate-visa"><i class="far fa-angle-double-right"></i>Migrate Visa</a>
                                    </div>
                                </div>
                                <div class="service-quote">
                                    <div class="quote-content">
                                        <h2 class="mb-10">
                                            Get Free Consultation
                                        </h2>
                                        <div class="quote-form">
                                            <form method="post" action="<?= $BASE ?>/assets/php/contact.php" id="quote-form" class="js-ajax-form">
                                                <div class="row">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="name" placeholder="Your Name" aria-label="Your Name" autocomplete="name" minlength="2" maxlength="100" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="email" class="form-control" name="email" placeholder="Your Email" aria-label="Your Email" autocomplete="email" maxlength="150" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <select class="form-select" name="visa" aria-label="Select Visa">
                                                            <option value="0">Select Visa</option>
                                                            <option value="1">Business Visa</option>
                                                            <option value="2">Student Visa</option>
                                                            <option value="3">Job Seeker Visa </option>
                                                            <option value="4">Tourist Visa</option>
                                                            <option value="5">Migrate Visa </option>
                                                            <option value="6">Transit Visa </option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <select class="form-select" name="country" aria-label="Select Country">
                                                            <option value="0">Select Country</option>
                                                            <option value="1">USA</option>
                                                            <option value="2">Canada</option>
                                                            <option value="3">United States</option>
                                                            <option value="4">United Kingdom</option>
                                                            <option value="5">Singapore </option>
                                                            <option value="6">Dubai </option>
                                                            <option value="7">Australia </option>
                                                            <option value="8">China </option>
                                                            <option value="9">SHENAGIN (All countries) </option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <textarea class="form-control" name="message" cols="30" rows="4" placeholder="Your Message" aria-label="Your Message" minlength="5" maxlength="3000" required></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true"><label for="website-q">Leave this field empty</label><input type="text" name="website" id="website-q" tabindex="-1" autocomplete="off"></div>
                                                        <button type="submit" class="theme-btn">Get Quote <i class="far fa-arrow-right"></i></button>
                                                    </div>
                                                    <div class="form-group"><div class="form-messege" role="status" aria-live="polite"></div></div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-8 col-lg-8">
                            <div class="service-details">
                                <div class="service-details-img mb-30">
                                    <img src="<?= $BASE ?>/assets/img/service/serv-4.webp" alt="Transit Visa guidance from visa consultants" width="550" height="336" loading="lazy" decoding="async">
                                </div>
                                <div class="service-details">
                                    <h2 class="mb-20">Transit Visa </h2>
                                    <p class="mb-20">
                                        A transit visa is a short-term visa granted to travelers who are passing through a country on their way to a final destination. This visa allows the traveler to stay in the transit country for a limited period, often ranging from a few hours to a few days, depending on the country’s regulations. Transit visas are typically required when the traveler needs to change planes or leave the airport to stay in the country for a short time.
                                    </p>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="service-single-item">
                                                <i class="flaticon-education"></i>
                                                <h6>Fill In The Required Form</h6>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="service-single-item">
                                                <i class="flaticon-education-1"></i>
                                                <h6>Submit Your Original Documents</h6>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="service-single-item">
                                                <i class="flaticon-technology"></i>
                                                <h6>Get The Visa Resource Material</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="my-4">
                                        <div class="mb-3">
                                            <h3 class="mb-3">Key Features of a Transit Visa:</h3>
                                        </div>
                                        <ul class="service-single-list">
                                            <li><i class="far fa-check"></i> <strong> Purpose : </strong> To allow travelers to pass through a country on their way to another destination. </li>
                                            <li><i class="far fa-check"></i> <strong> Duration : </strong> Usually granted for a brief period, typically between 24 to 72 hours. </li>
                                            <li><i class="far fa-check"></i> <strong> Eligibility : </strong> Required when the traveler has a layover in the country and does not plan to stay for an extended time. </li>
                                            <li><i class="far fa-check"></i> <strong> Application : </strong> Requires proof of onward travel (such as a valid flight ticket to the final destination) and sometimes a visa for the final destination if needed. </li>
                                            <li><i class="far fa-check"></i> <strong> Restrictions : </strong> Travelers may be prohibited from engaging in certain activities, like employment or long-term stays, during their time in the country. </li>
                                        </ul>
                                    </div>
                                    <div class="my-4">
                                        <div class="mb-3">
                                            <h3 class="mb-3"> Types of Transit Visas : </h3>
                                        </div>
                                        <ul class="service-single-list">
                                            <li><i class="far fa-check"></i> <strong> Airport Transit Visa : </strong> Allows travelers to stay in the international transit area of the airport without entering the country. </li>
                                            <li><i class="far fa-check"></i> <strong> Transit Visa (for brief stays) : </strong> Allows travelers to leave the airport and stay in the country for a short time before continuing to their destination. </li>
                                        </ul>
                                    </div>
                                    <div class="my-4">
                                        <div class="mb-3"></div>
                                        <p>
                                            Travelers should check with the embassy or consulate of the transit country to ensure they meet all requirements before traveling.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- service-single-area end -->




    </main>

    <!-- Footer  Start -->

    <?php include("include/footer.php") ?>

    <!-- Footer  End -->

    <!-- Footer link  Start -->

    <?php include("include/footer-link.php") ?>

    <!-- Footer link End -->

</body>

</html>