<?php
$seo = [
    'title' => 'Student Visa & Study Abroad Consultant | Destination VISA & Passport',
    'description' => 'Student visa guidance for studying abroad: types of student visas, eligibility criteria, duration and validity, with application support.',
    'path' => '/student-visa',
    'crumbs' => ['Student Visa' => '/student-visa'],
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
        <section class="lp-hero" style="background-image: url(<?= $BASE ?>/assets/img/service/student-visa.webp)">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-7">
                        <nav class="lp-breadcrumb" aria-label="Breadcrumb">
                            <a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a>
                            <span>/</span>
                            <span>Student Visa</span>
                        </nav>
                        <div class="lp-eyebrow">
                            <svg class="lp-svg-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M8 17h8"/></svg>
                            Student Visa Consultants in Noida
                        </div>
                        <h1>Hassle-Free <span>Student Visa</span> Filing &amp; Interview Prep</h1>
                        <p class="lp-hero-lead">
                            Accurate visa forms, financial document checks, biometrics booking, and mock embassy interviews—submitted on time.
                        </p>
                        <div class="lp-hero-pills">
                            <span><i class="fas fa-check-circle"></i> USA F-1, UK, Canada &amp; Australia</span>
                            <span><i class="fas fa-check-circle"></i> Financial &amp; Sponsor Audit</span>
                            <span><i class="fas fa-check-circle"></i> Mock Visa Interviews</span>
                        </div>
                        <div class="lp-hero-actions">
                            <a href="#consultation-form" class="theme-btn">Start Your Visa File <i class="far fa-arrow-right"></i></a>
                            <a href="tel:+919810679846" class="lp-btn-outline"><i class="far fa-phone"></i> +91 9810679846</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="lp-form-card" id="consultation-form">
                            <h2>Get Free Student Visa Assessment</h2>
                            <p class="lp-form-sub">Have an offer letter or planning to apply? Talk to our visa team today.</p>
                            <form method="post" action="<?= $BASE ?>/assets/php/contact.php" id="quote-form" class="js-ajax-form">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="name" placeholder="Your Full Name" aria-label="Your Name" autocomplete="name" minlength="2" maxlength="100" required>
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
                                            <option value="2" selected>Student Visa</option>
                                            <option value="1">Business Visa</option>
                                            <option value="3">Job Seeker Visa</option>
                                            <option value="4">Tourist Visa</option>
                                            <option value="5">Migrate Visa</option>
                                            <option value="6">Transit Visa</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <select class="form-select" name="country" aria-label="Select Country">
                                            <option value="0">Destination Country</option>
                                            <option value="3">United States (USA)</option>
                                            <option value="4">United Kingdom (UK)</option>
                                            <option value="2">Canada</option>
                                            <option value="7">Australia</option>
                                            <option value="5">Singapore</option>
                                            <option value="9">Schengen / Europe</option>
                                            <option value="6">Dubai / UAE</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" name="message" rows="3" placeholder="Share your university status, intake, or visa questions..." aria-label="Your Message" minlength="5" maxlength="3000" required></textarea>
                                </div>
                                <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                                    <label for="website-q">Leave this field empty</label>
                                    <input type="text" name="website" id="website-q" tabindex="-1" autocomplete="off">
                                </div>
                                <button type="submit" class="theme-btn">Get Free Visa Quote <i class="far fa-arrow-right"></i></button>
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
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/></svg>
                            </div>
                            <div>
                                <strong>Error-Free Forms</strong>
                                <span>DS-160, UKVI, IRCC &amp; ImmiAccount</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="lp-stat-box">
                            <div class="lp-stat-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            </div>
                            <div>
                                <strong>Financial Verification</strong>
                                <span>Funds, loans, GIC &amp; sponsor affidavits</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="lp-stat-box">
                            <div class="lp-stat-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            </div>
                            <div>
                                <strong>Interview Coaching</strong>
                                <span>Real embassy Q&amp;A practice</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="lp-stat-box">
                            <div class="lp-stat-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <strong>Timely Submission</strong>
                                <span>Aligned with your course intake</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Trust Strip End -->

        <!-- Types of Student Visas -->
        <section class="lp-section-alt">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Visa Categories</span>
                    <h2>Types of <span>Student Visas</span> We Handle</h2>
                    <p>Whether you are enrolling in a full-time university degree or a short-term academic course, we help you file the right visa category.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-card-img">
                                <img src="<?= $BASE ?>/assets/img/service/student-visa.webp" alt="Student preparing for a long-term degree visa" width="550" height="336" loading="lazy" decoding="async">
                            </div>
                            <div class="lp-card-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                            </div>
                            <h3>Long-Term Degree Student Visa</h3>
                            <p>Issued for full-time undergraduate, master's, diploma, or doctoral programs lasting more than 6 months at accredited universities.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> Valid for full course duration + buffer</li>
                                <li><i class="far fa-check"></i> Often includes part-time work rights</li>
                                <li><i class="far fa-check"></i> Pathway to post-study work permits</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-card-img">
                                <img src="<?= $BASE ?>/assets/img/service/visa-filling.png" alt="Consultants reviewing a short-term student visa application" width="550" height="336" loading="lazy" decoding="async">
                            </div>
                            <div class="lp-card-icon red">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            </div>
                            <h3>Short-Term Student Visa</h3>
                            <p>Designed for language courses, summer schools, exchange terms, or certificate programs lasting from a few weeks up to 6 months.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> Faster documentation &amp; processing</li>
                                <li><i class="far fa-check"></i> Ideal for pathway &amp; language programs</li>
                                <li><i class="far fa-check"></i> Clear return-intent documentation</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-card-img">
                                <img src="<?= $BASE ?>/assets/img/service/visa-1.png" alt="Visa team checking dependent and renewal documents" width="550" height="336" loading="lazy" decoding="async">
                            </div>
                            <div class="lp-card-icon">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <h3>Student Dependent &amp; Renewal</h3>
                            <p>Support for eligible spouse/dependent visas (where permitted by host country rules) as well as student visa extensions.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> Relationship &amp; financial proof review</li>
                                <li><i class="far fa-check"></i> Course extension &amp; visa renewal filing</li>
                                <li><i class="far fa-check"></i> Guidance on latest country rules</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Types of Student Visas End -->

        <!-- Country-Wise Student Visa Guide -->
        <section class="lp-section">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Country Requirements</span>
                    <h2>Student Visa <span>Highlights by Country</span></h2>
                    <p>Every destination has its own visa subclass, financial rules, and interview format. Here is what to expect:</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#fff"/><g fill="#b22234"><rect y="0" width="36" height="1.85"/><rect y="3.7" width="36" height="1.85"/><rect y="7.4" width="36" height="1.85"/><rect y="11.1" width="36" height="1.85"/><rect y="14.8" width="36" height="1.85"/><rect y="18.5" width="36" height="1.85"/><rect y="22.15" width="36" height="1.85"/></g><rect width="15" height="13" fill="#3c3b6e"/><g fill="#fff"><circle cx="3" cy="2.5" r=".7"/><circle cx="7.5" cy="2.5" r=".7"/><circle cx="12" cy="2.5" r=".7"/><circle cx="5.2" cy="5" r=".7"/><circle cx="9.8" cy="5" r=".7"/><circle cx="3" cy="7.5" r=".7"/><circle cx="7.5" cy="7.5" r=".7"/><circle cx="12" cy="7.5" r=".7"/><circle cx="5.2" cy="10" r=".7"/><circle cx="9.8" cy="10" r=".7"/></g></svg>
                                <span class="lp-dest-badge">Subclass: F-1 / J-1</span>
                            </div>
                            <h3>USA Student Visa</h3>
                            <p>Requires Form I-20 from a SEVP-approved school, SEVIS fee payment, DS-160 submission, and an in-person consular interview.</p>
                            <a href="#consultation-form" class="lp-card-cta">Check F-1 Eligibility <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#012169"/><path d="M0 0l36 24M36 0L0 24" stroke="#fff" stroke-width="4"/><path d="M0 0l36 24M36 0L0 24" stroke="#C8102E" stroke-width="2"/><path d="M18 0v24M0 12h36" stroke="#fff" stroke-width="6.5"/><path d="M18 0v24M0 12h36" stroke="#C8102E" stroke-width="3.8"/></svg>
                                <span class="lp-dest-badge">Student Route (Tier 4)</span>
                            </div>
                            <h3>UK Student Visa</h3>
                            <p>Requires a CAS number from a licensed sponsor, 28-day financial maintenance proof, TB test (if applicable), and IHS payment.</p>
                            <a href="#consultation-form" class="lp-card-cta">Check UKVI File <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#fff"/><rect width="9" height="24" fill="#d80621"/><rect x="27" width="9" height="24" fill="#d80621"/><path d="M18 5l1.3 3.3 3-.6-1.1 2.7 2.1 1.2-1.7 1.3.4 2.1-3-.5v3.5h-2v-3.5l-3 .5.4-2.1-1.7-1.3 2.1-1.2-1.1-2.7 3 .6z" fill="#d80621"/></svg>
                                <span class="lp-dest-badge">Study Permit</span>
                            </div>
                            <h3>Canada Student Visa</h3>
                            <p>Requires Letter of Acceptance (LOA), Provincial Attestation Letter (PAL) where applicable, GIC/financial proof, and biometrics.</p>
                            <a href="#consultation-form" class="lp-card-cta">Check Study Permit <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#00008B"/><path d="M0 0l18 12M18 0L0 12" stroke="#fff" stroke-width="2.2"/><path d="M0 0l18 12M18 0L0 12" stroke="#f00" stroke-width="1"/><path d="M9 0v12M0 6h18" stroke="#fff" stroke-width="3.6"/><path d="M9 0v12M0 6h18" stroke="#f00" stroke-width="2"/><g fill="#fff"><circle cx="9" cy="18" r="1.8"/><circle cx="27" cy="6" r="1.1"/><circle cx="24" cy="11" r="1"/><circle cx="30" cy="10" r="1"/><circle cx="27" cy="16" r="1.2"/><circle cx="30" cy="19" r=".8"/></g></svg>
                                <span class="lp-dest-badge">Subclass 500</span>
                            </div>
                            <h3>Australia Student Visa</h3>
                            <p>Requires Confirmation of Enrolment (CoE), Genuine Student (GS) statement responses, OSHC health cover, and financial proof.</p>
                            <a href="#consultation-form" class="lp-card-cta">Check Subclass 500 <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="12" fill="#EF3340"/><rect y="12" width="36" height="12" fill="#fff"/><circle cx="8.5" cy="6" r="3.8" fill="#fff"/><circle cx="10.2" cy="6" r="3.2" fill="#EF3340"/><g fill="#fff"><circle cx="11.5" cy="4.2" r=".7"/><circle cx="13.5" cy="5.5" r=".7"/><circle cx="12.8" cy="7.7" r=".7"/><circle cx="10.3" cy="7.7" r=".7"/><circle cx="9.6" cy="5.5" r=".7"/></g></svg>
                                <span class="lp-dest-badge">Student's Pass</span>
                            </div>
                            <h3>Singapore Student Visa</h3>
                            <p>Filed through ICA's SOLAR system once your institution issues an In-Principle Approval (IPA) registration acknowledgement.</p>
                            <a href="#consultation-form" class="lp-card-cta">Check STP Filing <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#003399"/><g fill="#FFCC00"><circle cx="18" cy="4.5" r=".85"/><circle cx="21.8" cy="5.5" r=".85"/><circle cx="24.5" cy="8.2" r=".85"/><circle cx="25.5" cy="12" r=".85"/><circle cx="24.5" cy="15.8" r=".85"/><circle cx="21.8" cy="18.5" r=".85"/><circle cx="18" cy="19.5" r=".85"/><circle cx="14.2" cy="18.5" r=".85"/><circle cx="11.5" cy="15.8" r=".85"/><circle cx="10.5" cy="12" r=".85"/><circle cx="11.5" cy="8.2" r=".85"/><circle cx="14.2" cy="5.5" r=".85"/></g></svg>
                                <span class="lp-dest-badge">National D Visa</span>
                            </div>
                            <h3>Europe &amp; New Zealand</h3>
                            <p>Country-specific long-stay study visas with blocked account / FTS requirements, medical insurance, and embassy appointments.</p>
                            <a href="#consultation-form" class="lp-card-cta">Enquire Now <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Country-Wise Student Visa Guide End -->

        <!-- 4-Step Student Visa Process -->
        <section class="lp-section-dark">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Step-by-Step Support</span>
                    <h2>Our 4-Step <span>Student Visa</span> Process</h2>
                    <p>We remove confusion and last-minute errors by managing your visa file systematically.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card">
                            <div class="lp-step-num">01</div>
                            <h3>Offer &amp; Eligibility Check</h3>
                            <p>We verify your university offer (I-20, CAS, LOA, or CoE), passport validity, and course dates.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card">
                            <div class="lp-step-num">02</div>
                            <h3>Document &amp; Fund Audit</h3>
                            <p>We review bank statements, loan sanction letters, ITRs, sponsor affidavits, and health insurance.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card">
                            <div class="lp-step-num">03</div>
                            <h3>Visa Filing &amp; Biometrics</h3>
                            <p>Accurate online visa form submission, fee payment guidance, and VFS / embassy slot booking.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="lp-card">
                            <div class="lp-step-num">04</div>
                            <h3>Mock Interview &amp; Approval</h3>
                            <p>One-on-one mock interviews to build confidence, followed by passport tracking until visa stamping.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- 4-Step Student Visa Process End -->

        <!-- Eligibility Criteria & Document Checklist -->
        <section class="lp-section">
            <div class="container">
                <div class="row align-items-stretch g-4 g-lg-5 mb-5">
                    <div class="col-lg-6">
                        <div class="lp-media-frame">
                            <img src="<?= $BASE ?>/assets/img/service/interview.webp" alt="Student preparing for embassy visa interview" width="550" height="336" loading="lazy" decoding="async">
                            <div class="lp-media-badge">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="#ec1a22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                <div>
                                    <strong>Mock Embassy Interviews</strong>
                                    <span>Confidence-building Q&amp;A sessions</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 lp-showcase-content">
                        <span class="lp-tag-pill">Interview &amp; File Accuracy</span>
                        <h2 class="mt-3 mb-3">Prepared for Every <span>Embassy Question</span></h2>
                        <p class="mb-4" style="color:#222;">
                            Visa officers look for clarity on your chosen course, university, financial backing, and post-study plans. Our mock interview sessions and sponsor document audits help you present a clean, confident case.
                        </p>
                        <ul class="lp-showcase-list">
                            <li><i class="far fa-check"></i> <div><strong>1-on-1 Mock Interviews:</strong> Real consular Q&amp;A practice for USA F-1 and credibility checks.</div></li>
                            <li><i class="far fa-check"></i> <div><strong>Financial &amp; Loan Audit:</strong> Bank statements, GIC, and sponsor affidavits verified line by line.</div></li>
                            <li><i class="far fa-check"></i> <div><strong>Gap &amp; Refusal Guidance:</strong> Clear documentation for study gaps or prior visa refusals.</div></li>
                        </ul>
                        <div class="lp-showcase-actions">
                            <a href="#consultation-form" class="theme-btn">Schedule a File Review <i class="far fa-arrow-right"></i></a>
                            <a href="tel:+919810679846" class="lp-call-link"><i class="far fa-phone"></i> +91 9810679846</a>
                        </div>
                    </div>
                </div>
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-6">
                        <div class="lp-checklist-box">
                            <h3>
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="#ec1a22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                                Eligibility Criteria
                            </h3>
                            <ul class="service-single-list">
                                <li><i class="far fa-check"></i> <strong>Admission Confirmation:</strong> Unconditional offer / I-20 / CAS / LOA / CoE from a recognized institution.</li>
                                <li><i class="far fa-check"></i> <strong>Financial Support:</strong> Sufficient liquid funds or approved education loan covering tuition and living costs.</li>
                                <li><i class="far fa-check"></i> <strong>Health Insurance:</strong> Valid student medical coverage (such as OSHC, UK IHS, or travel-medical policy).</li>
                                <li><i class="far fa-check"></i> <strong>Valid Passport:</strong> Passport valid for your entire study duration (or at least 6+ months beyond arrival).</li>
                                <li><i class="far fa-check"></i> <strong>Genuine Student Intent:</strong> Clear academic progression and ties to your home country.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="lp-checklist-box">
                            <h3>
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="#ec1a22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                                Duration, Validity &amp; Interview Prep
                            </h3>
                            <p class="mb-3">
                                The duration and validity of a student visa depend on your destination country and the length of your academic program (typically covering the course length plus 1 to 4 months after graduation).
                            </p>
                            <ul class="service-single-list">
                                <li><i class="far fa-check"></i> <strong>Mock Embassy Interviews:</strong> Practice answering questions on course choice, university, and funding.</li>
                                <li><i class="far fa-check"></i> <strong>Gap &amp; Refusal Review:</strong> If you have a study gap or prior refusal, we help address it clearly.</li>
                                <li><i class="far fa-check"></i> <strong>Complete Study Abroad Help:</strong> Still shortlisting universities? Visit our <a href="<?= $BASE ?>/study-abroad"><strong>Study Abroad</strong></a> page.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Eligibility Criteria & Document Checklist End -->

        <!-- Combined FAQ & CTA Section -->
        <section class="lp-section-alt">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Student Visa FAQs &amp; Support</span>
                    <h2>Frequently Asked <span>Questions &amp; Help</span></h2>
                    <p>Everything students and parents need to know about student visa timelines, finances, and interviews.</p>
                </div>
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-5">
                        <div class="lp-cta-card">
                            <div>
                                <div class="lp-eyebrow">
                                    <svg class="lp-svg-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M8 17h8"/></svg>
                                    Student Visa Desk
                                </div>
                                <h2>Need Help With Your <span>Student Visa</span> Application?</h2>
                                <p>Visit our Sector 29, Noida office or book a free consultation call for complete document checking, financial audit, and visa filing.</p>
                                <div class="lp-cta-meta">
                                    <div><i class="far fa-map-marker-alt"></i> <span>Office No. 111, Block 4, Ganga Shopping Complex, Sector 29, Noida</span></div>
                                    <div><i class="far fa-clock"></i> <span>Mon – Sat: 10:30 AM – 6:30 PM</span></div>
                                </div>
                            </div>
                            <div class="lp-cta-actions">
                                <a href="#consultation-form" class="theme-btn">Book Free Consultation <i class="far fa-arrow-right"></i></a>
                                <a href="tel:+919810679846" class="lp-btn-outline"><i class="far fa-phone"></i> Call Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="lp-faq-list">
                            <details class="lp-faq-item" open>
                                <summary>How early should I apply for my student visa?</summary>
                                <div class="lp-faq-body">
                                    Apply as soon as you receive your official university confirmation (I-20, CAS, LOA, or CoE) and your financial documents are ready—ideally 3 to 4 months before your course start date to allow time for biometrics and embassy processing.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>How much bank balance or education loan is required?</summary>
                                <div class="lp-faq-body">
                                    Most countries require proof of at least your first year's tuition fees plus one year of living expenses. Depending on the country, this can be shown via savings accounts, fixed deposits, GIC/blocked accounts, or an approved education loan.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>Is a visa interview mandatory for all countries?</summary>
                                <div class="lp-faq-body">
                                    Not always. The USA (F-1) almost always requires an in-person consular interview, while countries like the UK, Canada, and Australia rely primarily on your online application and biometrics—though credibility interviews may be requested. We prepare you for both.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>Can I work part-time on a student visa?</summary>
                                <div class="lp-faq-body">
                                    Yes, most major study destinations (USA, UK, Canada, Australia, New Zealand) allow international degree students to work part-time during academic terms (typically up to 20–24 hours per week, subject to current rules) and full-time during scheduled breaks.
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
