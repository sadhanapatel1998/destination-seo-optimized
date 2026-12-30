<?php
$seo = [
    'title' => 'Migrate Visa Consultant | Destination VISA & Passport',
    'description' => 'Migrate visa consultation for people moving abroad for permanent or long-term residence: visa categories, documents and the application process.',
    'path' => '/migrate-visa',
    'crumbs' => ['Migrate Visa' => '/migrate-visa'],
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
                <h1 class="breadcrumb-title"> Migrate Visa </h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active"> Migrate Visa </li>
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
                                    <img src="<?= $BASE ?>/assets/img/service/serv-2.webp" alt="Migrate Visa consultation with visa experts" width="550" height="336" loading="lazy" decoding="async">
                                </div>
                                <div class="service-details">
                                    <h2 class="mb-20"> Migrate Visa </h2>
                                    <p class="mb-20">
                                        A Migrate Visa typically refers to the type of visa that allows individuals to move from one country to another for the purpose of establishing permanent or long-term residence. This kind of visa is different from a tourist or short-term visa, as it is focused on helping individuals settle in the destination country.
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
                                            <h3 class="mb-3"> There are various categories of migration visas, including but not limited to : </h3>
                                        </div>
                                        <ul class="service-single-list">
                                            <li><i class="far fa-check"></i> <strong> Skilled Migration Visa : </strong> Issued to individuals with specific skills or professions that are in demand in the destination country. Applicants usually have to meet certain requirements, such as having relevant work experience, qualifications, and passing language proficiency tests. </li>
                                            <li><i class="far fa-check"></i> <strong> Family Migration Visa : </strong> This type of visa is granted to individuals who wish to reunite with family members living in the destination country. It typically applies to spouses, children, parents, or other close relatives. </li>
                                            <li><i class="far fa-check"></i> <strong> Investor or Entrepreneur Visa : </strong> These visas are for individuals looking to invest or start a business in the destination country. They are often granted to individuals with significant financial resources or business expertise. </li>
                                            <li><i class="far fa-check"></i> <strong> Humanitarian or Refugee Visa : </strong> Issued to individuals who are fleeing from war, persecution, or other extreme conditions in their home country and are seeking protection in another country. </li>
                                            <li><i class="far fa-check"></i> <strong> Student Visa with Permanent Residency Path : </strong> Some countries offer student visas that can lead to permanent residency once the individual completes their education and finds work in the country.</li>
                                        </ul>
                                    </div>
                                    <div class="my-4">
                                        <div class="mb-3"></div>
                                        <p>
                                            Each country has its own rules, criteria, and application processes for migration visas. The process often involves submitting documentation such as proof of identity, work experience, qualifications, health checks, and sometimes a language test.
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