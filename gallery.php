<?php
$seo = [
    'title' => 'Gallery | Destination VISA & Passport',
    'description' => 'Photo gallery of Destination VISA & Passport: our visa consulting work and happy clients from Noida.',
    'path' => '/gallery',
    'crumbs' => ['Gallery' => '/gallery'],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("include/head-link.php") ?>

    <style>
        .lightboxpreview {
            transition: all .3s linear;
            padding-top: 60%;
            cursor: pointer;
            background-size: cover;
        }

        .lightbox-content {
            max-height: 75vh;
            height: 75vh;
            width: 100%;
            max-width: 1000px;
        }

        .lightbox-close {
            cursor: pointer;
            margin-left: auto;
            position: absolute;
            right: -30px;
            top: -30px;
            color: white;
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .modal_inner_image {
            min-height: 400px;
            z-index: 1000;
        }

        .modal-content {
            width: 100%;
        }


        .modalscale {
            transform: scale(0);
            opacity: 0;
        }



        .lightbox-container,
        .lightbox-btn,
        .lightbox-image-wrapper,
        .lightbox-enabled {
            transition: all .4s ease-in-out;
        }

        .lightbox_img_wrap {
            padding-top: 65%;
            position: relative;
            overflow: hidden;
        }

        .lightbox-enabled:hover {
            transform: scale(1.1)
        }

        .lightbox-enabled {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            object-fit: cover;
            cursor: pointer;
        }

        .lightbox-container {
            width: 100vw;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 0, 0, .6);
            z-index: 9999;
            opacity: 0;
            pointer-events: none;
        }

        .lightbox-container.active {
            opacity: 1;
            pointer-events: all;
        }

        .lightbox-image-wrapper {
            display: flex;
            transform: scale(0);
            align-items: center;
            justify-content: center;
            max-width: 90vw;
            max-height: 90vh;
            position: relative;
        }

        .lightbox-container.active .lightbox-image-wrapper {
            transform: scale(1);
        }

        .lightbox-btn,
        #close {
            color: white;
            z-index: 9999999;
            cursor: pointer;
            position: absolute;

            font-size: 50px;
        }

        .lightbox-btn:focus {
            outline: none;
        }

        .left {
            left: 50px;
        }

        .right {
            right: 50px;
        }

        #close {
            top: 50px;
            right: 50px;
        }

        .lightbox-image {
            width: 100%;
            -webkit-box-shadow: 5px 5px 20px 2px rgba(0, 0, 0, 0.19);
            box-shadow: 5px 5px 20px 2px rgba(0, 0, 0, 0.19);
            max-height: 95vh;
            object-fit: cover;
        }

        @keyframes slideleft {
            33% {
                transform: translateX(-300px);
                opacity: 0;
            }

            66% {
                transform: translateX(300px);
                opacity: 0;
            }
        }


        .slideleft {
            animation-name: slideleft;
            animation-duration: .5s;
            animation-timing-function: ease;
        }

        @keyframes slideright {
            33% {
                transform: translateX(300px);
                opacity: 0;
            }

            66% {
                transform: translateX(-300px);
                opacity: 0;
            }
        }


        .slideright {
            animation-name: slideright;
            animation-duration: .5s;
            animation-timing-function: ease;
        }
    </style>
</head>

<body>

    <!-- Header  Start -->

    <?php include("include/header.php") ?>

    <!-- Header  End -->

    <main class="home-3 main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb" style="background: url(<?= $BASE ?>/assets/img/breadcrumb/breadcrumb.jpg)">
            <div class="container">
                <h1 class="breadcrumb-title"> Gallery </h1>
                <ul class="breadcrumb-menu">
                    <li><a href="<?= $BASE ?>/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active"> Gallery </li>
                </ul>
            </div>
        </div>
        <!-- breadcrumb end -->

        <!--Content Section Start-->
        <section class="gallery my-3">
            <section class="p-0 container">
                <div class="row d-flex">
                    <div class=" col-12 col-md-4 p-3">
                        <div class="lightbox_img_wrap">
                            <img class="lightbox-enabled" src="<?= $BASE ?>/assets/img/blog/blog-3.webp"
                                data-imgsrc="<?= $BASE ?>/assets/img/blog/blog-3.webp" alt="Happy client celebrating a successful visa application" width="600" height="400" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class=" col-12 col-md-4 p-3">
                        <div class="lightbox_img_wrap">
                            <img class="lightbox-enabled" src="<?= $BASE ?>/assets/img/blog/blog-2.webp"
                                data-imgsrc="<?= $BASE ?>/assets/img/blog/blog-3.webp" alt="Visa clients celebrating with a USA flag at Destination VISA &amp; Passport" width="600" height="400" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class=" col-12 col-md-4 p-3">
                        <div class="lightbox_img_wrap">
                            <img class="lightbox-enabled" src="<?= $BASE ?>/assets/img/service/business-visa-details.webp"
                                data-imgsrc="<?= $BASE ?>/assets/img/service/serv-1.webp" alt="Business traveller walking through an airport terminal with luggage" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class=" col-12 col-md-4 p-3">
                        <div class="lightbox_img_wrap">
                            <img class="lightbox-enabled" src="<?= $BASE ?>/assets/img/service/serv-2.webp"
                                data-imgsrc="<?= $BASE ?>/assets/img/service/serv-2.webp" alt="Visa consultants reviewing a migration application with a client" width="550" height="336" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class=" col-12 col-md-4 p-3">
                        <div class="lightbox_img_wrap">
                            <img class="lightbox-enabled" src="<?= $BASE ?>/assets/img/service/migrate-visa2.webp"
                                data-imgsrc="<?= $BASE ?>/assets/img/service/migrate-visa2.webp" alt="Woman holding a passport and boarding pass beside a suitcase" width="900" height="600" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class=" col-12 col-md-4 p-3">
                        <div class="lightbox_img_wrap">
                            <img class="lightbox-enabled" src="<?= $BASE ?>/assets/img/service/serv-3.webp"
                                data-imgsrc="<?= $BASE ?>/assets/img/service/serv-3.webp" alt="Couple planning an overseas trip on a tablet" width="550" height="336" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
            </section>
        </section>
        <section class="lightbox-container">

            <span class="material-symbols-outlined material-icons lightbox-btn left" id="left">
                <i class="far fa-arrow-left"></i>
            </span>
            <span class="material-symbols-outlined material-icons lightbox-btn right" id="right">
                <i class="far fa-arrow-right"></i>
            </span>
            <span id="close" class="close material-icons material-symbols-outlined">
                x
            </span>
            <div class="lightbox-image-wrapper">
                <img alt="Enlarged gallery image" class="lightbox-image">
            </div>
        </section>
        <!--Content Section End-->
    </main>

    <!-- Footer  Start -->

    <?php include("include/footer.php") ?>

    <!-- Footer  End -->

    <!-- Footer link  Start -->

    <?php include("include/footer-link.php") ?>

    <!-- Footer link End -->

    <script>
        const lightboxEnabled = document.querySelectorAll('.lightbox-enabled');
        const lightboxArray = Array.from(lightboxEnabled);
        const lastImage = lightboxArray.length - 1;
        const lightboxContainer = document.querySelector('.lightbox-container');
        const lightboxImage = document.querySelector('.lightbox-image');
        const lightboxBtns = document.querySelectorAll('.lightbox-btn');
        const lightboxBtnRight = document.querySelector('#right');
        const lightboxBtnLeft = document.querySelector('#left');
        const close = document.querySelector('#close');
        let activeImage;
        // Functions
        const showLightBox = () => {
            lightboxContainer.classList.add('active')
        }

        const hideLightBox = () => {
            lightboxContainer.classList.remove('active')
        }

        const setActiveImage = (image) => {
            lightboxImage.src = image.dataset.imgsrc;
            activeImage = lightboxArray.indexOf(image);
        }

        const transitionSlidesLeft = () => {
            lightboxBtnLeft.focus();
            $('.lightbox-image').addClass('slideright');
            setTimeout(function() {
                activeImage === 0 ? setActiveImage(lightboxArray[lastImage]) : setActiveImage(lightboxArray[activeImage - 1]);
            }, 250);


            setTimeout(function() {
                $('.lightbox-image').removeClass('slideright');
            }, 500);
        }

        const transitionSlidesRight = () => {
            lightboxBtnRight.focus();
            $('.lightbox-image').addClass('slideleft');
            setTimeout(function() {
                activeImage === lastImage ? setActiveImage(lightboxArray[0]) : setActiveImage(lightboxArray[activeImage + 1]);
            }, 250);
            setTimeout(function() {
                $('.lightbox-image').removeClass('slideleft');
            }, 500);
        }

        const transitionSlideHandler = (moveItem) => {
            moveItem.includes('left') ? transitionSlidesLeft() : transitionSlidesRight();
        }

        // Event Listeners
        lightboxEnabled.forEach(image => {
            image.addEventListener('click', (e) => {
                showLightBox();
                setActiveImage(image);
            })
        })
        lightboxContainer.addEventListener('click', () => {
            hideLightBox()
        })
        close.addEventListener('click', () => {
            hideLightBox()
        })
        lightboxBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                transitionSlideHandler(e.currentTarget.id);
            })
        })

        lightboxImage.addEventListener('click', (e) => {
            e.stopPropagation();

        })
    </script>

</body>

</html>