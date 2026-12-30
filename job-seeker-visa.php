<?php
$seo = [
    'title' => 'Job Seeker Visa Consultant | Destination VISA & Passport',
    'description' => 'Job seeker visa support for skilled professionals who want to search for work abroad. Know the eligibility and the countries offering this visa.',
    'path' => '/job-seeker-visa',
    'crumbs' => ['Job Seeker Visa' => '/job-seeker-visa'],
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
                <h1 class="breadcrumb-title"> Job Seeker Visa </h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active"> Job Seeker Visa </li>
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
                                    <img src="<?= $BASE ?>/assets/img/blog/blog-3.webp" alt="Job Seeker Visa success, a happy applicant celebrating" width="600" height="400" loading="lazy" decoding="async">
                                </div>
                                <div class="service-details">
                                    <h2 class="mb-20">Job Seeker Visa </h2>
                                    <p class="mb-20">
                                        A Job Seeker Visa is a type of visa that allows individuals to travel to a country with the intent of searching for employment. This visa is typically granted for a specific period and does not require the applicant to have a job offer before applying. The primary goal is to provide an opportunity for skilled professionals to find employment while staying in the country legally.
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
                                            <h3 class="mb-3">Eligibility </h3>
                                        </div>
                                        <ul class="service-single-list">
                                            <li><i class="far fa-check"></i> <strong> Education : </strong> Applicants must generally hold a higher education degree or equivalent qualifications relevant to the job market in the destination country.</li>
                                            <li><i class="far fa-check"></i> <strong> Skills : </strong> For full-time degree programs like undergraduate, master’s, or doctoral studies. </li>
                                            <li><i class="far fa-check"></i> <strong> Financial Requirements : </strong> Applicants may need to show proof of sufficient funds to support themselves during the job-seeking period. </li>
                                        </ul>
                                    </div>
                                    <div class="my-4">
                                        <div class="mb-3">
                                            <h3 class="mb-3">Countries Offering Job Seeker Visas : </h3>
                                        </div>
                                        <ul class="service-single-list">
                                            <li><i class="far fa-check"></i> <strong> Germany : </strong> The German Job Seeker Visa allows individuals to stay for up to 6 months while searching for a job in Germany. Applicants must have a degree and sufficient funds. </li>
                                            <li><i class="far fa-check"></i> <strong> Canada : </strong> While Canada does not have a specific Job Seeker Visa, applicants can use a visitor visa to enter the country while seeking employment. </li>
                                            <li><i class="far fa-check"></i> <strong> Sweden : </strong> Sweden offers a Job Seeker Visa that allows skilled workers to stay for up to 6 months to find a job. </li>
                                            <li><i class="far fa-check"></i> <strong> Austria : </strong> Austria offers a Job Seeker Visa that allows qualified professionals to find employment within the country. </li>
                                        </ul>
                                    </div>
                                    <div class="my-4">
                                        <div class="mb-3"></div>
                                        <p>
                                            A Job Seeker Visa can be an excellent opportunity for skilled professionals looking to expand their career opportunities in foreign markets. However, applicants should thoroughly research the requirements and processes of the specific country they are interested in.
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