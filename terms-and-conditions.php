<?php
$seo = [
    'title' => 'Terms and Conditions | Destination VISA & Passport',
    'description' => 'Terms and conditions for using the Destination VISA & Passport website and services.',
    'path' => '/terms-and-conditions',
    'robots' => 'noindex, follow',
    'crumbs' => ['Terms and Conditions' => '/terms-and-conditions'],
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
                <h1 class="breadcrumb-title"> Terms &amp; Conditions </h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active"> Terms &amp; Conditions </li>
                </ul>
            </div>
        </div>
        <!-- breadcrumb end -->

        <div class="py-120">
            <div class="container">
                <h2 class="mb-3" style="font-size:28px">Terms &amp; Conditions</h2>
                <p class="mb-3">By using this website you agree to the following terms.</p>
                <h3 class="mb-2 mt-4" style="font-size:22px">Information on this website</h3>
                <p class="mb-3">The information about passports and visas on this website is general guidance. Rules, fees and processing times are set by the authorities of each country and can change, so please confirm the latest requirements before you apply.</p>
                <h3 class="mb-2 mt-4" style="font-size:22px">Our services</h3>
                <p class="mb-3">We assist with applications, documentation and guidance. The final decision on any passport or visa rests with the issuing authority, and we cannot guarantee approval or a specific processing time.</p>
                <h3 class="mb-2 mt-4" style="font-size:22px">Your responsibilities</h3>
                <p class="mb-3">Please provide accurate and complete information and genuine documents. Incorrect or false information can lead to rejection of an application.</p>
                <h3 class="mb-2 mt-4" style="font-size:22px">Limitation of liability</h3>
                <p class="mb-3">To the extent permitted by law, we are not liable for losses that result from delays, rejections or changes in rules made by government authorities, or from the use of the information on this website.</p>
                <h3 class="mb-2 mt-4" style="font-size:22px">Contact</h3>
                <p>For any question about these terms, email <a href="mailto:destination0707@gmail.com">destination0707@gmail.com</a> or call <a href="tel:+919810679846">+91 9810679846</a>.</p>

            </div>
        </div>

    </main>

    <!-- Footer  Start -->

    <?php include("include/footer.php") ?>

    <!-- Footer  End -->

    <!-- Footer link  Start -->

    <?php include("include/footer-link.php") ?>

    <!-- Footer link End -->

</body>

</html>
