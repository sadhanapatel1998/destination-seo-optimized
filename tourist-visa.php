<?php
$seo = [
    'title' => 'Tourist Visa Consultant | Destination VISA & Passport',
    'description' => 'Tourist visa help for leisure travel: single-entry and multiple-entry visas, documents required, interview and processing time.',
    'path' => '/tourist-visa',
    'crumbs' => ['Tourist Visa' => '/tourist-visa'],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("include/head-link.php") ?>
</head>

<body>

    <!-- Header Start -->
    <?php include("include/header.php") ?>
    <!-- Header End -->

    <main class="home-3 main lp-page">

        <!-- Hero Landing Section -->
        <section class="lp-hero" style="background-image: url(<?= $BASE ?>/assets/img/service/serv-3.webp)">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-7">
                        <nav class="lp-breadcrumb" aria-label="Breadcrumb">
                            <a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a>
                            <span>/</span>
                            <span>Tourist Visa</span>
                        </nav>
                        <div class="lp-eyebrow">
                            <svg class="lp-svg-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                            Tourist &amp; Visitor Visa Experts in Noida
                        </div>
                        <h1>Stress-Free <span>Tourist Visa</span> Filing for Holidays &amp; Family Visits</h1>
                        <p class="lp-hero-lead">
                            Complete tourist visa filing, cover letter, travel itinerary, and VFS/embassy appointments—done right the first time.
                        </p>
                        <div class="lp-hero-pills">
                            <span><i class="fas fa-check-circle"></i> Schengen, USA, UK, Canada &amp; Dubai</span>
                            <span><i class="fas fa-check-circle"></i> Single &amp; Multiple-Entry Visas</span>
                            <span><i class="fas fa-check-circle"></i> Complete Document Review</span>
                        </div>
                        <div class="lp-hero-actions">
                            <a href="#consultation-form" class="theme-btn">Apply for Tourist Visa <i class="far fa-arrow-right"></i></a>
                            <a href="tel:+919810679846" class="lp-btn-outline"><i class="far fa-phone"></i> +91 9810679846</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="lp-form-card" id="consultation-form">
                            <h2>Get Free Tourist Visa Quote</h2>
                            <p class="lp-form-sub">Tell us where and when you are travelling. We will share the exact checklist.</p>
                            <form method="post" action="<?= $BASE ?>/assets/php/contact.php" id="quote-form" class="js-ajax-form">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="name" placeholder="Traveller Name" aria-label="Your Name" autocomplete="name" minlength="2" maxlength="100" required>
                                </div>
                                <div class="row g-2">
                                    <div class="col-sm-6 form-group">
                                        <input type="tel" class="form-control" name="phone" placeholder="Phone Number" aria-label="Phone Number" autocomplete="tel" minlength="10" maxlength="20">
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <input type="email" class="form-control" name="email" placeholder="Email Address" aria-label="Your Email" autocomplete="email" maxlength="150" required>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col-sm-6 form-group">
                                        <select class="form-select" name="visa" aria-label="Select Visa">
                                            <option value="4" selected>Tourist Visa</option>
                                            <option value="1">Business Visa</option>
                                            <option value="2">Student Visa</option>
                                            <option value="3">Job Seeker Visa</option>
                                            <option value="5">Migrate Visa</option>
                                            <option value="6">Transit Visa</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <select class="form-select" name="country" aria-label="Select Country">
                                            <option value="0">Destination Country</option>
                                            <option value="9">Schengen (Europe)</option>
                                            <option value="1">USA</option>
                                            <option value="4">United Kingdom</option>
                                            <option value="2">Canada</option>
                                            <option value="6">Dubai / UAE</option>
                                            <option value="5">Singapore</option>
                                            <option value="7">Australia</option>
                                            <option value="8">China</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" name="message" rows="3" placeholder="Mention number of travellers, travel dates, or destination..." aria-label="Your Message" minlength="5" maxlength="3000" required></textarea>
                                </div>
                                <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                                    <label for="website-q">Leave this field empty</label>
                                    <input type="text" name="website" id="website-q" tabindex="-1" autocomplete="off">
                                </div>
                                <button type="submit" class="theme-btn">Get Free Checklist &amp; Quote <i class="far fa-arrow-right"></i></button>
                                <div class="form-group mb-0 mt-2">
                                    <div class="form-messege" role="status" aria-live="polite"></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Hero Landing Section End -->

        <!-- Trust Strip -->
        <section class="lp-stats-bar">
            <div class="container">
                <div class="row g-3">
                    <div class="col-sm-6 col-lg-3">
                        <div class="lp-stat-box">
                            <div class="lp-stat-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            </div>
                            <div>
                                <strong>Tailored Cover Letters</strong>
                                <span>Clear trip &amp; itinerary presentation</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="lp-stat-box">
                            <div class="lp-stat-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
                            </div>
                            <div>
                                <strong>VFS &amp; Embassy Slots</strong>
                                <span>Appointment &amp; biometrics booking</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="lp-stat-box">
                            <div class="lp-stat-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            </div>
                            <div>
                                <strong>Higher Approval Focus</strong>
                                <span>Thorough financial &amp; tie checks</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="lp-stat-box">
                            <div class="lp-stat-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div>
                                <strong>Solo &amp; Family Travel</strong>
                                <span>Individual, couple &amp; group files</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Trust Strip End -->

        <!-- Types of Tourist Visas -->
        <section class="lp-section-alt">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Visa Options</span>
                    <h2>Types of <span>Tourist &amp; Visit Visas</span></h2>
                    <p>We assist travellers with the exact visa type needed for leisure holidays, visiting relatives, or short stopovers.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-card-img">
                                <img src="<?= $BASE ?>/assets/img/service/serv-3.webp" alt="Travellers planning a single-entry international holiday" width="550" height="336" loading="lazy" decoding="async">
                            </div>
                            <div class="lp-card-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                            </div>
                            <h3>Single-Entry Tourist Visa</h3>
                            <p>Allows you to enter the destination country once within the visa validity window. Ideal for a planned one-time holiday.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> Best for fixed-date vacations</li>
                                <li><i class="far fa-check"></i> Valid for short leisure stays</li>
                                <li><i class="far fa-check"></i> Expires once you exit the country</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-card-img">
                                <img src="<?= $BASE ?>/assets/img/service/documentation.webp" alt="Passport and boarding passes ready for multiple-entry travel" width="900" height="600" loading="lazy" decoding="async">
                            </div>
                            <div class="lp-card-icon red">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            </div>
                            <h3>Multiple-Entry Tourist Visa</h3>
                            <p>Allows multiple entries and exits during the visa validity period—popular for the USA, UK, Canada, and frequent travellers.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> Convenient for repeat family visits</li>
                                <li><i class="far fa-check"></i> Long-term validity (6 months to 10 years)</li>
                                <li><i class="far fa-check"></i> Saves re-applying for every trip</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-card-img">
                                <img src="<?= $BASE ?>/assets/img/service/serv-4.webp" alt="Family visit and transit travel visa assistance" width="550" height="336" loading="lazy" decoding="async">
                            </div>
                            <div class="lp-card-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                            </div>
                            <h3>Family Visit &amp; Transit Visas</h3>
                            <p>Visiting children or relatives abroad, or passing through an international airport on a connecting flight? We handle both.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> Invitation &amp; sponsor letter formatting</li>
                                <li><i class="far fa-check"></i> Short-stay <a href="<?= $BASE ?>/transit-visa"><strong>Transit Visa</strong></a> filing</li>
                                <li><i class="far fa-check"></i> Complete layover &amp; return ticket checks</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Types of Tourist Visas End -->

        <!-- Popular Tourist Visa Destinations -->
        <section class="lp-section">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Where We Help</span>
                    <h2>Popular <span>Tourist Visa Destinations</span></h2>
                    <p>Whether it is an e-Visa or a full embassy sticker visa, we prepare your file according to each country's latest rules.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#003399"/><g fill="#FFCC00"><circle cx="18" cy="4.5" r=".85"/><circle cx="21.8" cy="5.5" r=".85"/><circle cx="24.5" cy="8.2" r=".85"/><circle cx="25.5" cy="12" r=".85"/><circle cx="24.5" cy="15.8" r=".85"/><circle cx="21.8" cy="18.5" r=".85"/><circle cx="18" cy="19.5" r=".85"/><circle cx="14.2" cy="18.5" r=".85"/><circle cx="11.5" cy="15.8" r=".85"/><circle cx="10.5" cy="12" r=".85"/><circle cx="11.5" cy="8.2" r=".85"/><circle cx="14.2" cy="5.5" r=".85"/></g></svg>
                                <span class="lp-dest-badge">29 Countries</span>
                            </div>
                            <h3>Schengen Visa</h3>
                            <p>Travel across France, Switzerland, Italy, Germany, Spain &amp; more with one short-stay Schengen visa.</p>
                            <a href="#consultation-form" class="lp-card-cta">Apply Schengen <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#fff"/><g fill="#b22234"><rect y="0" width="36" height="1.85"/><rect y="3.7" width="36" height="1.85"/><rect y="7.4" width="36" height="1.85"/><rect y="11.1" width="36" height="1.85"/><rect y="14.8" width="36" height="1.85"/><rect y="18.5" width="36" height="1.85"/><rect y="22.15" width="36" height="1.85"/></g><rect width="15" height="13" fill="#3c3b6e"/><g fill="#fff"><circle cx="3" cy="2.5" r=".7"/><circle cx="7.5" cy="2.5" r=".7"/><circle cx="12" cy="2.5" r=".7"/><circle cx="5.2" cy="5" r=".7"/><circle cx="9.8" cy="5" r=".7"/><circle cx="3" cy="7.5" r=".7"/><circle cx="7.5" cy="7.5" r=".7"/><circle cx="12" cy="7.5" r=".7"/><circle cx="5.2" cy="10" r=".7"/><circle cx="9.8" cy="10" r=".7"/></g></svg>
                                <span class="lp-dest-badge">B1 / B2 Visa</span>
                            </div>
                            <h3>USA Tourist Visa</h3>
                            <p>DS-160 filing, CGI scheduling, and interview preparation for 10-year multiple-entry US visitor visas.</p>
                            <a href="#consultation-form" class="lp-card-cta">Apply USA B1/B2 <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#012169"/><path d="M0 0l36 24M36 0L0 24" stroke="#fff" stroke-width="4"/><path d="M0 0l36 24M36 0L0 24" stroke="#C8102E" stroke-width="2"/><path d="M18 0v24M0 12h36" stroke="#fff" stroke-width="6.5"/><path d="M18 0v24M0 12h36" stroke="#C8102E" stroke-width="3.8"/></svg>
                                <span class="lp-dest-badge">Standard Visitor</span>
                            </div>
                            <h3>UK Visitor Visa</h3>
                            <p>6-month, 2-year, 5-year, or 10-year UK visitor visa applications with full financial &amp; employment checks.</p>
                            <a href="#consultation-form" class="lp-card-cta">Apply UK Visitor <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="9" height="24" fill="#EF3340"/><rect x="9" width="27" height="8" fill="#009739"/><rect x="9" y="8" width="27" height="8" fill="#fff"/><rect x="9" y="16" width="27" height="8" fill="#000"/></svg>
                                <span class="lp-dest-badge">TRV / e-Visa</span>
                            </div>
                            <h3>Canada, Dubai &amp; Asia</h3>
                            <p>Fast, reliable processing for Canada Visitor Visas, Dubai/UAE, Singapore, Australia, and China.</p>
                            <a href="#consultation-form" class="lp-card-cta">Get Checklist <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Popular Tourist Visa Destinations End -->

        <!-- 4-Step Tourist Visa Process -->
        <section class="lp-section-dark">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Simple Process</span>
                    <h2>How Our <span>Tourist Visa</span> Process Works</h2>
                    <p>Four clear steps from your first call to getting your passport back with your visa stamped.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card">
                            <div class="lp-step-num">01</div>
                            <h3>Destination Assessment</h3>
                            <p>We check your travel dates, passport validity, and travel history to recommend the best visa option.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card">
                            <div class="lp-step-num">02</div>
                            <h3>Checklist &amp; Cover Letter</h3>
                            <p>Receive a clear document list plus a professionally drafted cover letter and day-wise itinerary.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card">
                            <div class="lp-step-num">03</div>
                            <h3>Form Filing &amp; Biometrics</h3>
                            <p>We complete your embassy application forms accurately and book your VFS or consulate appointment.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card">
                            <div class="lp-step-num">04</div>
                            <h3>Interview &amp; Tracking</h3>
                            <p>Interview tips (where required, like USA) and live tracking until your passport is safely returned.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- 4-Step Tourist Visa Process End -->

        <!-- Document Checklist & Approval Tips -->
        <section class="lp-section">
            <div class="container">
                <div class="row align-items-stretch g-4 g-lg-5 mb-5">
                    <div class="col-lg-6">
                        <div class="lp-media-frame">
                            <img src="<?= $BASE ?>/assets/img/service/visa-1.png" alt="Visa consultants reviewing tourist visa documents with a client" width="550" height="336" loading="lazy" decoding="async">
                            <div class="lp-media-badge">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="#ec1a22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/></svg>
                                <div>
                                    <strong>First-Time-Right Filing</strong>
                                    <span>Complete itinerary, cover letter &amp; bank audit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 lp-showcase-content">
                        <span class="lp-tag-pill">Dedicated Visa Desk</span>
                        <h2 class="mt-3 mb-3">Every Document Checked <span>Before Submission</span></h2>
                        <p class="mb-4" style="color:#222;">
                            Small mistakes in bank statements, travel dates, or cover letters can delay or refuse a tourist visa. Our Noida visa desk verifies every page of your file before your VFS or embassy appointment.
                        </p>
                        <ul class="lp-showcase-list">
                            <li><i class="far fa-check"></i> <div><strong>Professionally Drafted Cover Letter:</strong> Clear trip purpose, itinerary, and return intent.</div></li>
                            <li><i class="far fa-check"></i> <div><strong>Complete Financial &amp; Tie Review:</strong> ITRs, bank statements, NOC, and business proofs checked.</div></li>
                            <li><i class="far fa-check"></i> <div><strong>VFS &amp; Embassy Appointment Help:</strong> Timely slot booking for solo, couple, and family trips.</div></li>
                        </ul>
                        <div class="lp-showcase-actions">
                            <a href="#consultation-form" class="theme-btn">Get Your Custom Checklist <i class="far fa-arrow-right"></i></a>
                            <a href="tel:+919810679846" class="lp-call-link"><i class="far fa-phone"></i> +91 9810679846</a>
                        </div>
                    </div>
                </div>
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-6">
                        <div class="lp-checklist-box">
                            <h3>
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="#ec1a22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
                                Standard Document Checklist
                            </h3>
                            <ul class="service-single-list">
                                <li><i class="far fa-check"></i> <strong>Valid Passport:</strong> Minimum 6 months validity from your return date with at least 2 blank pages.</li>
                                <li><i class="far fa-check"></i> <strong>Photographs:</strong> Recent passport-sized photos matching the destination country's exact specs.</li>
                                <li><i class="far fa-check"></i> <strong>Financial Proof:</strong> Last 3–6 months bank statements, ITRs (last 2–3 years), and savings/FDs.</li>
                                <li><i class="far fa-check"></i> <strong>Employment / Business Proof:</strong> Leave approval (NOC) &amp; salary slips, or business registration &amp; GST/ITR.</li>
                                <li><i class="far fa-check"></i> <strong>Travel Itinerary &amp; Insurance:</strong> Flight reservations, hotel bookings, and overseas travel medical insurance.</li>
                                <li><i class="far fa-check"></i> <strong>Invitation Letter (if visiting family):</strong> Host's passport/visa copy, address proof, and invitation letter.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="lp-checklist-box">
                            <h3>
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="#ec1a22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"/></svg>
                                Tips for Smooth Visa Approval
                            </h3>
                            <p class="mb-3">
                                Each embassy evaluates your ability to fund the trip and your intention to return home after your holiday. We help present your profile clearly.
                            </p>
                            <ul class="service-single-list">
                                <li><i class="far fa-check"></i> <strong>Consistent Financial Trail:</strong> Avoid sudden unexplained large deposits right before applying.</li>
                                <li><i class="far fa-check"></i> <strong>Strong Home Ties:</strong> Show clear employment, business, property, or family ties in India.</li>
                                <li><i class="far fa-check"></i> <strong>Apply Early:</strong> Tourist visas can take from a few days (e-Visas) to several weeks during peak travel seasons.</li>
                                <li><i class="far fa-check"></i> <strong>Passport Renewal Needed?</strong> If your passport is expiring soon, check our <a href="<?= $BASE ?>/passport"><strong>Passport Services</strong></a> first.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Document Checklist & Approval Tips End -->

        <!-- Combined FAQ & CTA Section -->
        <section class="lp-section-alt">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Tourist Visa FAQs &amp; Support</span>
                    <h2>Frequently Asked <span>Questions &amp; Help</span></h2>
                    <p>Common questions from travellers planning holidays or family visits abroad—with direct consultant support.</p>
                </div>
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-5">
                        <div class="lp-cta-card">
                            <div>
                                <div class="lp-eyebrow">
                                    <svg class="lp-svg-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                                    Tourist Visa Desk
                                </div>
                                <h2>Planning Your Next <span>International Trip?</span></h2>
                                <p>Get a customized tourist visa checklist, cover letter, and end-to-end filing support from our Sector 29, Noida office.</p>
                                <div class="lp-cta-meta">
                                    <div><i class="far fa-map-marker-alt"></i> <span>Office No. 111, Block 4, Ganga Shopping Complex, Sector 29, Noida</span></div>
                                    <div><i class="far fa-clock"></i> <span>Mon – Sat: 10:30 AM – 6:30 PM</span></div>
                                </div>
                            </div>
                            <div class="lp-cta-actions">
                                <a href="#consultation-form" class="theme-btn">Get Free Quote <i class="far fa-arrow-right"></i></a>
                                <a href="tel:+919810679846" class="lp-btn-outline"><i class="far fa-phone"></i> Call Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="lp-faq-list">
                            <details class="lp-faq-item" open>
                                <summary>How far in advance should I apply for a tourist visa?</summary>
                                <div class="lp-faq-body">
                                    For Schengen, UK, Canada, and Australia, apply 4 to 8 weeks before your travel date (especially in summer and holiday seasons). For USA B1/B2 interviews, check appointment wait times early. E-visas like Dubai or Singapore usually take 3 to 7 working days.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>Do I need to buy confirmed non-refundable flight tickets before visa approval?</summary>
                                <div class="lp-faq-body">
                                    Most embassies advise against buying non-refundable tickets before your visa is approved. We guide you on proper flight and hotel itinerary documentation required for your specific embassy.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>Can you help if my tourist visa was previously refused?</summary>
                                <div class="lp-faq-body">
                                    Yes. We review your refusal letter, identify gaps in financial proof, cover letter, or home-country ties, and prepare a stronger, well-documented re-application.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>Do you handle family or group tourist visa applications together?</summary>
                                <div class="lp-faq-body">
                                    Yes, we coordinate individual, couple, and full family tourist visa files together so appointments, itineraries, and sponsorship documents align cleanly.
                                </div>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Combined FAQ & CTA Section End -->

    </main>

    <!-- Footer Start -->
    <?php include("include/footer.php") ?>
    <!-- Footer End -->

    <!-- Footer link Start -->
    <?php include("include/footer-link.php") ?>
    <!-- Footer link End -->

</body>

</html>
