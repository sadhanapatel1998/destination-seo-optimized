<?php
$seo = [
    'title' => 'Study Abroad Consultants in Noida | Destination VISA & Passport',
    'description' => 'Study abroad guidance in Noida: university selection, SOP and documents, student visa filing and interview preparation by professional consultants.',
    'path' => '/study-abroad',
    'crumbs' => ['Study Abroad' => '/study-abroad'],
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

    <main class="home-3 main lp-page sa-page">

        <!-- Hero Section -->
        <section class="sa-hero">
            <div class="container">
                <div class="sa-hero-grid">
                    <div class="sa-hero-content">
                        <nav class="sa-breadcrumb" aria-label="Breadcrumb">
                            <a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a>
                            <span>/</span>
                            <span>Study Abroad</span>
                        </nav>
                        <div class="sa-eyebrow">
                            <svg class="lp-svg-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                            Study Abroad Counselling in Noida
                        </div>
                        <h1>Find the Right Course and University Abroad</h1>
                        <p class="sa-hero-desc">
                            Get help choosing a study destination, shortlisting universities, and preparing your application and student visa documents.
                        </p>
                        <div class="sa-hero-actions">
                            <button type="button" class="theme-btn" data-bs-toggle="modal" data-bs-target="#counsellingModal">
                                Book Free Counselling <i class="far fa-arrow-right"></i>
                            </button>
                            <a href="#countries" class="sa-explore-link sa-scroll-link">
                                Explore Destinations <i class="far fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="sa-hero-media">
                        <div class="sa-hero-photo">
                            <img src="<?= $BASE ?>/assets/img/service/student-visa.webp" alt="Indian students carrying books on a university campus" width="550" height="336" decoding="async">
                        </div>
                        <div class="sa-hero-caption">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <span>In-person counselling in Sector 29, Noida.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Hero Section End -->

        <!-- Destination Flag Links Strip -->
        <section class="sa-dest-strip" aria-label="Study destination quick links">
            <div class="container">
                <div class="sa-dest-strip-inner">
                    <span class="sa-dest-strip-label">Destinations:</span>
                    <div class="sa-flag-links">
                        <a href="#dest-usa" class="sa-flag-link sa-scroll-link">
                            <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#fff"/><g fill="#b22234"><rect y="0" width="36" height="1.85"/><rect y="3.7" width="36" height="1.85"/><rect y="7.4" width="36" height="1.85"/><rect y="11.1" width="36" height="1.85"/><rect y="14.8" width="36" height="1.85"/><rect y="18.5" width="36" height="1.85"/><rect y="22.15" width="36" height="1.85"/></g><rect width="15" height="13" fill="#3c3b6e"/><g fill="#fff"><circle cx="3" cy="2.5" r=".7"/><circle cx="7.5" cy="2.5" r=".7"/><circle cx="12" cy="2.5" r=".7"/><circle cx="5.2" cy="5" r=".7"/><circle cx="9.8" cy="5" r=".7"/><circle cx="3" cy="7.5" r=".7"/><circle cx="7.5" cy="7.5" r=".7"/><circle cx="12" cy="7.5" r=".7"/><circle cx="5.2" cy="10" r=".7"/><circle cx="9.8" cy="10" r=".7"/></g></svg>
                            <span>USA</span>
                        </a>
                        <a href="#dest-uk" class="sa-flag-link sa-scroll-link">
                            <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#012169"/><path d="M0 0l36 24M36 0L0 24" stroke="#fff" stroke-width="4"/><path d="M0 0l36 24M36 0L0 24" stroke="#C8102E" stroke-width="2"/><path d="M18 0v24M0 12h36" stroke="#fff" stroke-width="6.5"/><path d="M18 0v24M0 12h36" stroke="#C8102E" stroke-width="3.8"/></svg>
                            <span>UK</span>
                        </a>
                        <a href="#dest-canada" class="sa-flag-link sa-scroll-link">
                            <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#fff"/><rect width="9" height="24" fill="#d80621"/><rect x="27" width="9" height="24" fill="#d80621"/><path d="M18 5l1.3 3.3 3-.6-1.1 2.7 2.1 1.2-1.7 1.3.4 2.1-3-.5v3.5h-2v-3.5l-3 .5.4-2.1-1.7-1.3 2.1-1.2-1.1-2.7 3 .6z" fill="#d80621"/></svg>
                            <span>Canada</span>
                        </a>
                        <a href="#dest-australia" class="sa-flag-link sa-scroll-link">
                            <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#00008B"/><path d="M0 0l18 12M18 0L0 12" stroke="#fff" stroke-width="2.2"/><path d="M0 0l18 12M18 0L0 12" stroke="#f00" stroke-width="1"/><path d="M9 0v12M0 6h18" stroke="#fff" stroke-width="3.6"/><path d="M9 0v12M0 6h18" stroke="#f00" stroke-width="2"/><g fill="#fff"><circle cx="9" cy="18" r="1.8"/><circle cx="27" cy="6" r="1.1"/><circle cx="24" cy="11" r="1"/><circle cx="30" cy="10" r="1"/><circle cx="27" cy="16" r="1.2"/><circle cx="30" cy="19" r=".8"/></g></svg>
                            <span>Australia</span>
                        </a>
                        <a href="#dest-singapore" class="sa-flag-link sa-scroll-link">
                            <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="12" fill="#EF3340"/><rect y="12" width="36" height="12" fill="#fff"/><circle cx="8.5" cy="6" r="3.8" fill="#fff"/><circle cx="10.2" cy="6" r="3.2" fill="#EF3340"/><g fill="#fff"><circle cx="11.5" cy="4.2" r=".7"/><circle cx="13.5" cy="5.5" r=".7"/><circle cx="12.8" cy="7.7" r=".7"/><circle cx="10.3" cy="7.7" r=".7"/><circle cx="9.6" cy="5.5" r=".7"/></g></svg>
                            <span>Singapore</span>
                        </a>
                        <a href="#dest-nz" class="sa-flag-link sa-scroll-link">
                            <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#00247D"/><path d="M0 0l18 12M18 0L0 12" stroke="#fff" stroke-width="2.2"/><path d="M0 0l18 12M18 0L0 12" stroke="#CC142B" stroke-width="1"/><path d="M9 0v12M0 6h18" stroke="#fff" stroke-width="3.6"/><path d="M9 0v12M0 6h18" stroke="#CC142B" stroke-width="2"/><g fill="#CC142B" stroke="#fff" stroke-width=".6"><circle cx="27" cy="5.5" r="1.2"/><circle cx="23.5" cy="10.5" r="1.1"/><circle cx="30.5" cy="9.5" r="1.1"/><circle cx="27" cy="17.5" r="1.3"/></g></svg>
                            <span>New Zealand</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Destination Flag Links Strip End -->

        <!-- Visual Counselling Showcase -->
        <section class="lp-section">
            <div class="container">
                <div class="row align-items-stretch g-4 g-lg-5">
                    <div class="col-lg-6">
                        <div class="lp-media-frame">
                            <img src="assets/img/about/study-abroad.jpg" alt="Study abroad consultant guiding students on global university admissions" width="600" height="600" loading="lazy" decoding="async">
                            <div class="lp-media-badge">
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="#ec1a22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                <div>
                                    <strong>Guided by Senior Consultants</strong>
                                    <span>Admissions, SOPs &amp; Student Visa under one roof</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 lp-showcase-content">
                        <span class="lp-tag-pill">Personalized Guidance</span>
                        <h2 class="mt-3 mb-3">Expert Support for <span>Students &amp; Parents</span></h2>
                        <p class="mb-4" style="color:#222;">
                            Choosing an overseas university is a major academic and financial decision. Our Noida-based study abroad counsellors sit down with both students and parents to shortlist accredited universities, plan budgets, and prepare rock-solid visa files.
                        </p>
                        <ul class="lp-showcase-list">
                            <li><i class="far fa-check"></i> <div><strong>Profile-Matched Shortlisting:</strong> Courses aligned with your grades and career path.</div></li>
                            <li><i class="far fa-check"></i> <div><strong>SOP &amp; LOR Assistance:</strong> Clear, compelling applications without last-minute rush.</div></li>
                            <li><i class="far fa-check"></i> <div><strong>Dedicated Visa Desk:</strong> Seamless transition from offer letter to <a href="<?= $BASE ?>/student-visa"><strong>Student Visa</strong></a> approval.</div></li>
                        </ul>
                        <div class="lp-showcase-actions">
                            <button type="button" class="theme-btn" data-bs-toggle="modal" data-bs-target="#counsellingModal">Book In-Person or Phone Session <i class="far fa-arrow-right"></i></button>
                            <a href="tel:+919810679846" class="lp-call-link"><i class="far fa-phone"></i> +91 9810679846</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Visual Counselling Showcase End -->

        <!-- Top Study Destinations -->
        <section class="lp-section-alt" id="countries">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Global Education</span>
                    <h2>Top <span>Study Destinations</span> We Cover</h2>
                    <p>We help students match their academic profile, budget, and career goals with leading universities across the world.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4" id="dest-usa">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#fff"/><g fill="#b22234"><rect y="0" width="36" height="1.85"/><rect y="3.7" width="36" height="1.85"/><rect y="7.4" width="36" height="1.85"/><rect y="11.1" width="36" height="1.85"/><rect y="14.8" width="36" height="1.85"/><rect y="18.5" width="36" height="1.85"/><rect y="22.15" width="36" height="1.85"/></g><rect width="15" height="13" fill="#3c3b6e"/><g fill="#fff"><circle cx="3" cy="2.5" r=".7"/><circle cx="7.5" cy="2.5" r=".7"/><circle cx="12" cy="2.5" r=".7"/><circle cx="5.2" cy="5" r=".7"/><circle cx="9.8" cy="5" r=".7"/><circle cx="3" cy="7.5" r=".7"/><circle cx="7.5" cy="7.5" r=".7"/><circle cx="12" cy="7.5" r=".7"/><circle cx="5.2" cy="10" r=".7"/><circle cx="9.8" cy="10" r=".7"/></g></svg>
                                <span class="lp-dest-badge">Fall / Spring Intakes</span>
                            </div>
                            <h3>United States (USA)</h3>
                            <p>Home to globally ranked STEM, business, and research universities with flexible curriculum choices.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> F-1 Visa &amp; I-20 documentation guidance</li>
                                <li><i class="far fa-check"></i> OPT &amp; STEM OPT career pathways</li>
                                <li><i class="far fa-check"></i> Mock embassy visa interview prep</li>
                            </ul>
                            <a href="#counsellingModal" class="lp-card-cta" data-bs-toggle="modal" data-bs-target="#counsellingModal" data-country="3">Enquire for USA <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" id="dest-uk">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#012169"/><path d="M0 0l36 24M36 0L0 24" stroke="#fff" stroke-width="4"/><path d="M0 0l36 24M36 0L0 24" stroke="#C8102E" stroke-width="2"/><path d="M18 0v24M0 12h36" stroke="#fff" stroke-width="6.5"/><path d="M18 0v24M0 12h36" stroke="#C8102E" stroke-width="3.8"/></svg>
                                <span class="lp-dest-badge">Sep / Jan Intakes</span>
                            </div>
                            <h3>United Kingdom (UK)</h3>
                            <p>Fast-track 3-year bachelor's and 1-year master's degrees from prestigious UK institutions.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> CAS verification &amp; UKVI Student Route</li>
                                <li><i class="far fa-check"></i> Graduate Route post-study work option</li>
                                <li><i class="far fa-check"></i> IHS &amp; financial maintenance checks</li>
                            </ul>
                            <a href="#counsellingModal" class="lp-card-cta" data-bs-toggle="modal" data-bs-target="#counsellingModal" data-country="4">Enquire for UK <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" id="dest-canada">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#fff"/><rect width="9" height="24" fill="#d80621"/><rect x="27" width="9" height="24" fill="#d80621"/><path d="M18 5l1.3 3.3 3-.6-1.1 2.7 2.1 1.2-1.7 1.3.4 2.1-3-.5v3.5h-2v-3.5l-3 .5.4-2.1-1.7-1.3 2.1-1.2-1.1-2.7 3 .6z" fill="#d80621"/></svg>
                                <span class="lp-dest-badge">Sep / Jan / May Intakes</span>
                            </div>
                            <h3>Canada</h3>
                            <p>Affordable tuition, co-op work terms, and welcoming immigration pathways for international graduates.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> LOA, PAL &amp; GIC documentation support</li>
                                <li><i class="far fa-check"></i> Study Permit &amp; biometrics scheduling</li>
                                <li><i class="far fa-check"></i> PGWP-eligible program selection</li>
                            </ul>
                            <a href="#counsellingModal" class="lp-card-cta" data-bs-toggle="modal" data-bs-target="#counsellingModal" data-country="2">Enquire for Canada <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" id="dest-australia">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#00008B"/><path d="M0 0l18 12M18 0L0 12" stroke="#fff" stroke-width="2.2"/><path d="M0 0l18 12M18 0L0 12" stroke="#f00" stroke-width="1"/><path d="M9 0v12M0 6h18" stroke="#fff" stroke-width="3.6"/><path d="M9 0v12M0 6h18" stroke="#f00" stroke-width="2"/><g fill="#fff"><circle cx="9" cy="18" r="1.8"/><circle cx="27" cy="6" r="1.1"/><circle cx="24" cy="11" r="1"/><circle cx="30" cy="10" r="1"/><circle cx="27" cy="16" r="1.2"/><circle cx="30" cy="19" r=".8"/></g></svg>
                                <span class="lp-dest-badge">Feb / Jul Intakes</span>
                            </div>
                            <h3>Australia</h3>
                            <p>High-quality universities, vibrant student cities, and strong post-study work rights for graduates.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> CoE, Genuine Student (GS) &amp; OSHC help</li>
                                <li><i class="far fa-check"></i> Subclass 500 visa filing assistance</li>
                                <li><i class="far fa-check"></i> Financial &amp; sponsor affidavit review</li>
                            </ul>
                            <a href="#counsellingModal" class="lp-card-cta" data-bs-toggle="modal" data-bs-target="#counsellingModal" data-country="7">Enquire for Australia <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" id="dest-singapore">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="12" fill="#EF3340"/><rect y="12" width="36" height="12" fill="#fff"/><circle cx="8.5" cy="6" r="3.8" fill="#fff"/><circle cx="10.2" cy="6" r="3.2" fill="#EF3340"/><g fill="#fff"><circle cx="11.5" cy="4.2" r=".7"/><circle cx="13.5" cy="5.5" r=".7"/><circle cx="12.8" cy="7.7" r=".7"/><circle cx="10.3" cy="7.7" r=".7"/><circle cx="9.6" cy="5.5" r=".7"/></g></svg>
                                <span class="lp-dest-badge">Rolling / Major Intakes</span>
                            </div>
                            <h3>Singapore</h3>
                            <p>Asia's leading education and business hub, close to home with globally recognized degrees.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> Public &amp; private institute applications</li>
                                <li><i class="far fa-check"></i> Student's Pass (STP) SOLAR filing</li>
                                <li><i class="far fa-check"></i> Fast turnaround &amp; clear documentation</li>
                            </ul>
                            <a href="#counsellingModal" class="lp-card-cta" data-bs-toggle="modal" data-bs-target="#counsellingModal" data-country="5">Enquire for Singapore <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" id="dest-nz">
                        <div class="lp-card lp-dest-card">
                            <div class="lp-card-top">
                                <svg class="lp-flag" viewBox="0 0 36 24" aria-hidden="true"><rect width="36" height="24" fill="#00247D"/><path d="M0 0l18 12M18 0L0 12" stroke="#fff" stroke-width="2.2"/><path d="M0 0l18 12M18 0L0 12" stroke="#CC142B" stroke-width="1"/><path d="M9 0v12M0 6h18" stroke="#fff" stroke-width="3.6"/><path d="M9 0v12M0 6h18" stroke="#CC142B" stroke-width="2"/><g fill="#CC142B" stroke="#fff" stroke-width=".6"><circle cx="27" cy="5.5" r="1.2"/><circle cx="23.5" cy="10.5" r="1.1"/><circle cx="30.5" cy="9.5" r="1.1"/><circle cx="27" cy="17.5" r="1.3"/></g></svg>
                                <span class="lp-dest-badge">Feb / Jul Intakes</span>
                            </div>
                            <h3>New Zealand</h3>
                            <p>Safe, student-friendly environment with practical, industry-aligned degree and diploma programs.</p>
                            <ul class="lp-card-list">
                                <li><i class="far fa-check"></i> Offer of Place &amp; FTS guidance</li>
                                <li><i class="far fa-check"></i> Fee Paying Student Visa support</li>
                                <li><i class="far fa-check"></i> Post-study work visa eligibility advice</li>
                            </ul>
                            <a href="#counsellingModal" class="lp-card-cta" data-bs-toggle="modal" data-bs-target="#counsellingModal" data-country="0">Enquire for New Zealand <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Top Study Destinations End -->

        <!-- 6-Step Study Abroad Roadmap -->
        <section class="lp-section-dark">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">How It Works</span>
                    <h2>Your 6-Step <span>Study Abroad</span> Roadmap</h2>
                    <p>A structured, stress-free process designed so students and parents never miss a deadline or document.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-step-num">01</div>
                            <h3>Profile &amp; Career Assessment</h3>
                            <p>We evaluate your academic scores, English test readiness, budget, and long-term career goals to map the best options.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-step-num">02</div>
                            <h3>Country &amp; University Shortlist</h3>
                            <p>Receive a curated shortlist of recognized universities and courses that fit your eligibility and post-study plans.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-step-num">03</div>
                            <h3>SOP, LOR &amp; Applications</h3>
                            <p>We help structure your Statement of Purpose, Letters of Recommendation, and academic CV before submitting applications.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-step-num">04</div>
                            <h3>Offer Letter &amp; Fee Planning</h3>
                            <p>Once your conditional or unconditional offer arrives, we guide you through acceptance, deposits, and scholarship options.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-step-num">05</div>
                            <h3>Financial &amp; Visa Documentation</h3>
                            <p>Complete verification of bank statements, education loan sanctions, GIC/blocked accounts, health insurance, and affidavits.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-card">
                            <div class="lp-step-num">06</div>
                            <h3>Visa Filing &amp; Interview Prep</h3>
                            <p>Accurate online visa filing, biometrics booking, mock visa interviews, and pre-departure briefing before you fly.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- 6-Step Study Abroad Roadmap End -->


        <!-- Documents & Why Choose Us -->
        <section class="lp-section">
            <div class="container">
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-6">
                        <div class="lp-checklist-box">
                            <h3>
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="#ec1a22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
                                Key Documents Needed
                            </h3>
                            <p class="mb-3" style="color:#222;">Keep these core documents ready—our team will provide a country-specific checklist tailored to your university.</p>
                            <ul class="service-single-list">
                                <li><i class="far fa-check"></i> <strong>Valid Passport:</strong> Minimum 6–12 months validity beyond your intended stay.</li>
                                <li><i class="far fa-check"></i> <strong>Academic Transcripts:</strong> 10th, 12th, bachelor's mark sheets, and degree certificates.</li>
                                <li><i class="far fa-check"></i> <strong>English Proficiency:</strong> IELTS, PTE, TOEFL, or Duolingo scorecard as required.</li>
                                <li><i class="far fa-check"></i> <strong>SOP &amp; LORs:</strong> Statement of Purpose, CV/Resume, and 2–3 Recommendation Letters.</li>
                                <li><i class="far fa-check"></i> <strong>Offer Letter:</strong> University acceptance (I-20 / CAS / LOA / CoE).</li>
                                <li><i class="far fa-check"></i> <strong>Financial Proof:</strong> Tuition &amp; living funds via bank balance, FD, or education loan.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="lp-checklist-box">
                            <h3>
                                <svg class="lp-svg" viewBox="0 0 24 24" fill="none" stroke="#ec1a22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                Why Parents &amp; Students Trust Us
                            </h3>
                            <p class="mb-3 text-muted">Based in Sector 29, Noida, Destination VISA &amp; Passport works closely with families for transparent, reliable outcomes.</p>
                            <ul class="service-single-list">
                                <li><i class="far fa-check"></i> <strong>Honest Counselling:</strong> Practical advice based on your real profile and budget.</li>
                                <li><i class="far fa-check"></i> <strong>Zero Guesswork Filing:</strong> Every form and financial paper is double-checked before submission.</li>
                                <li><i class="far fa-check"></i> <strong>Passport Support Under One Roof:</strong> Need a fresh passport or renewal? <a href="<?= $BASE ?>/passport"><strong>We handle that too</strong></a>.</li>
                                <li><i class="far fa-check"></i> <strong>Dedicated Interview Prep:</strong> Practice real embassy questions with confidence.</li>
                                <li><i class="far fa-check"></i> <strong>Direct Local Access:</strong> Visit our Noida office or connect with our senior consultants anytime.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Documents & Why Choose Us End -->

        <!-- Combined FAQ & CTA Section -->
        <section class="lp-section-alt">
            <div class="container">
                <div class="lp-heading">
                    <span class="lp-tag">Common Questions &amp; Support</span>
                    <h2>Study Abroad <span>FAQs &amp; Counselling</span></h2>
                    <p>Quick answers to common questions—plus direct access to our Sector 29, Noida study abroad team.</p>
                </div>
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-5">
                        <div class="lp-cta-card">
                            <div>
                                <div class="lp-eyebrow">
                                    <svg class="lp-svg-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                    Free Profile Evaluation
                                </div>
                                <h2>Ready to Plan Your <span>Study Abroad</span> Journey?</h2>
                                <p>Speak with our Noida study abroad consultants for a personalized country-wise roadmap, SOP guidance, and student visa filing.</p>
                                <div class="lp-cta-meta">
                                    <div><i class="far fa-map-marker-alt"></i> <span>Office No. 111, Block 4, Ganga Shopping Complex, Sector 29, Noida</span></div>
                                    <div><i class="far fa-clock"></i> <span>Mon – Sat: 10:30 AM – 6:30 PM</span></div>
                                </div>
                            </div>
                            <div class="lp-cta-actions">
                                <button type="button" class="theme-btn" data-bs-toggle="modal" data-bs-target="#counsellingModal">Get Free Counselling <i class="far fa-arrow-right"></i></button>
                                <a href="tel:+919810679846" class="lp-btn-outline"><i class="far fa-phone"></i> Call Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="lp-faq-list">
                            <details class="lp-faq-item" open>
                                <summary>When should I start my study abroad application?</summary>
                                <div class="lp-faq-body">
                                    Ideally, start 8 to 12 months before your target intake (e.g., September/Fall or January/Spring). Starting early gives you enough time for English tests, university shortlisting, scholarship deadlines, education loans, and student visa processing.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>Do you help with both university admissions and student visa filing?</summary>
                                <div class="lp-faq-body">
                                    Yes. We guide you end-to-end—from country and course selection, SOP/LOR review, and admission applications through to financial documentation, <a href="<?= $BASE ?>/student-visa"><strong>student visa filing</strong></a>, biometrics, and mock visa interviews.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>Which countries can I apply to through Destination VISA &amp; Passport?</summary>
                                <div class="lp-faq-body">
                                    We assist students applying to the United States, United Kingdom, Canada, Australia, Singapore, New Zealand, and major European/Schengen study destinations.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>What if I have an education gap or need help explaining my finances?</summary>
                                <div class="lp-faq-body">
                                    Education gaps and financial sponsorship structures are common concerns. Our consultants review your work/study history and sponsor documents to ensure everything is clearly documented and explained in your SOP and visa file.
                                </div>
                            </details>
                            <details class="lp-faq-item">
                                <summary>Can parents join the counselling session at your Noida office?</summary>
                                <div class="lp-faq-body">
                                    Of course! We encourage parents to join our in-person consultations at Office No. 111, Block No. 4, First Floor, Ganga Shopping Complex, Sector 29, Noida, so all academic, financial, and safety questions are answered clearly.
                                </div>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Combined FAQ & CTA Section End -->

        <!-- Counselling Modal -->
        <div class="modal fade sa-modal" id="counsellingModal" tabindex="-1" aria-labelledby="counsellingModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title" id="counsellingModalLabel">Book Free Study Abroad Counselling</h2>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3" style="color:#222;font-size:14.5px;">Share your details and preferred destination. Our Noida counsellor will call you back.</p>
                        <form method="post" action="<?= $BASE ?>/assets/php/contact.php" id="quote-form" class="js-ajax-form">
                            <input type="hidden" name="visa" value="2">
                            <div class="mb-3">
                                <label for="sa-name" class="form-label">Student / Parent Name</label>
                                <input type="text" class="form-control" id="sa-name" name="name" placeholder="Enter your full name" autocomplete="name" minlength="2" maxlength="100" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label for="sa-phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="sa-phone" name="phone" placeholder="10-digit mobile number" autocomplete="tel" minlength="10" maxlength="20">
                                </div>
                                <div class="col-sm-6">
                                    <label for="sa-email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="sa-email" name="email" placeholder="you@example.com" autocomplete="email" maxlength="150" required>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label for="sa-help" class="form-label">What do you need help with?</label>
                                    <select class="form-select" id="sa-help" name="subject" required>
                                        <option value="Course &amp; University Selection" selected>Course &amp; University Selection</option>
                                        <option value="Application Guidance">Application Guidance</option>
                                        <option value="Student Visa Guidance">Student Visa Guidance</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="sa-country" class="form-label">Preferred Country</label>
                                    <select class="form-select" id="sa-country" name="country">
                                        <option value="0">Select Country</option>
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
                            <div class="mb-3">
                                <label for="sa-message" class="form-label">Message</label>
                                <textarea class="form-control" id="sa-message" name="message" rows="3" placeholder="Tell us your target course, intake, or questions..." minlength="5" maxlength="3000" required></textarea>
                            </div>
                            <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                                <label for="website-q">Leave this field empty</label>
                                <input type="text" name="website" id="website-q" tabindex="-1" autocomplete="off">
                            </div>
                            <button type="submit" class="theme-btn">Request Free Callback <i class="far fa-arrow-right"></i></button>
                            <div class="mt-2">
                                <div class="form-messege" role="status" aria-live="polite"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Counselling Modal End -->

    </main>

    <!-- Footer Start -->
    <?php include("include/footer.php") ?>
    <!-- Footer End -->

    <!-- Footer link Start -->
    <?php include("include/footer-link.php") ?>
    <!-- Footer link End -->

    <script>
        (function () {
            document.querySelectorAll('.sa-scroll-link').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    var targetId = this.getAttribute('href');
                    if (!targetId || targetId.charAt(0) !== '#') return;
                    var targetEl = document.querySelector(targetId);
                    if (!targetEl) return;
                    e.preventDefault();
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            var modalEl = document.getElementById('counsellingModal');
            if (modalEl) {
                modalEl.addEventListener('show.bs.modal', function (event) {
                    var trigger = event.relatedTarget;
                    var countryVal = trigger && trigger.getAttribute('data-country');
                    var countrySelect = document.getElementById('sa-country');
                    if (countrySelect && countryVal !== null) {
                        countrySelect.value = countryVal;
                    }
                });
                modalEl.addEventListener('shown.bs.modal', function () {
                    var nameInput = document.getElementById('sa-name');
                    if (nameInput) nameInput.focus();
                });
            }
        })();
    </script>

</body>

</html>
