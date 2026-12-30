    <!-- preloader -->
    <div class="preloader">
        <div class="loader">
            <div class="loader-box-1"></div>
            <div class="loader-box-2"></div>
        </div>
    </div>
    <!-- preloader end -->


    <!-- header area -->
    <header class="home-3 header">
        <!-- header top -->
        <div class="header-top">
            <div class="container">
                <div class="header-top-wrapper">
                    <div class="header-top-left">
                        <div class="header-top-contact">
                            <ul>
                               <li><a href="<?= $BASE ?>/contact-us"><i class="far fa-map-marker-alt"></i> Ganga Shopping Complex, Sector 29, Noida, Uttar Pradesh 201303</a></li>
                                <li><a href="tel:+919810679846"><i class="far fa-phone"></i>+91 9810679846</a></li>
                                <li><a href="mailto:destination0707@gmail.com"><i class="far fa-envelope"></i>destination0707@gmail.com</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="header-top-right">
                        <div class="header-top-social">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-navigation">
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="<?= $BASE ?>/">
                        <img src="<?= $BASE ?>/assets/img/logo/logo.png" alt="Destination VISA &amp; Passport logo" width="453" height="113">
                    </a>
                    <div class="mobile-menu-right">
                        <a href="<?= $BASE ?>/" class="mobile-search-btn search-box-outer"><i class="far fa-search"></i></a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"><i class="far fa-stream"></i></span>
                        </button>
                    </div>
                    <div class="collapse navbar-collapse" id="main_nav">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link active" href="<?= $BASE ?>/">Home</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link nav-study" href="<?= $BASE ?>/study-abroad">Study Abroad</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="<?= $BASE ?>/about-us">About us</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Visa &amp; Passport</a>
                                <ul class="dropdown-menu fade-up">
                                    <li><a class="dropdown-item" href="<?= $BASE ?>/student-visa">Student Visa</a></li>
                                    <li><a class="dropdown-item" href="<?= $BASE ?>/tourist-visa">Tourist Visa</a></li>
                                    <li><a class="dropdown-item" href="<?= $BASE ?>/business-visa">Business Visa</a></li>
                                    <li><a class="dropdown-item" href="<?= $BASE ?>/job-seeker-visa">Job Seeker Visa</a></li>
                                    <li><a class="dropdown-item" href="<?= $BASE ?>/migrate-visa">Migrate Visa</a></li>
                                    <li><a class="dropdown-item" href="<?= $BASE ?>/transit-visa">Transit Visa</a></li>
                                    <li><a class="dropdown-item" href="<?= $BASE ?>/passport">Passport</a></li>
                                </ul>
                            </li>
                            <!-- <li class="nav-item dropdown">
                                <a class="nav-link" href="<?= $BASE ?>/our-team">Our Team</a>
                            </li> -->
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="<?= $BASE ?>/gallery">Gallery</a>
                            </li>
                            <!--<li class="nav-item dropdown">-->
                            <!--    <a class="nav-link" href="<?= $BASE ?>/blog">Blog</a>-->
                            <!--</li>-->
                            <li class="nav-item"><a class="nav-link" href="<?= $BASE ?>/contact-us">Contact us</a></li>
                        </ul>
                        <div class="header-nav-right">
                            <div class="header-nav-search">
                                <a href="<?= $BASE ?>/contact-us" class="search-box-outer"><i class="far fa-search"></i></a>
                            </div>
                            <div class="header-btn">
                                <a href="<?= $BASE ?>/contact-us" class="theme-btn">GET QUOTE<i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <!-- header area end -->


    <!-- popup search -->
    <div class="search-popup">
        <button class="close-search"><span class="far fa-times"></span></button>
        <form action="#">
            <div class="form-group">
                <input type="search" name="search-field" placeholder="Search Here..." required="">
                <button type="submit"><i class="far fa-search"></i></button>
            </div>
        </form>
    </div>
    <!-- popup search end -->