<?php
include './config.php';
$admin = new Admin();

if (isset($_SESSION["c_id"])) {
    $cid = $_SESSION['c_id'];
    $st = $admin->ret("SELECT * FROM `customers` where `c_id` ='$cid'");
    $customer = $st->fetch(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from bracketweb.com/solox-html/index-3.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 25 Feb 2025 05:18:33 GMT -->
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Beauty Buzz</title>
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicons/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicons/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicons/favicon-16x16.png" />
    <link rel="manifest" href="assets/images/favicons/site.webmanifest" />
    <meta name="description" content="Sollox is a modern HTML Template for Beauty, Spa Centers, Hair, Nail, Spa Salons & Cosmetic shops. The template perfectly fits Beauty Spa, Salon, and Wellness Treatments websites and businesses." />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&amp;family=Cormorant:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&amp;family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&amp;display=swap" rel="stylesheet">


    <link rel="stylesheet" href="assets/vendors/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/vendors/bootstrap-select/bootstrap-select.min.css" />
    <link rel="stylesheet" href="assets/vendors/animate/animate.min.css" />
    <link rel="stylesheet" href="assets/vendors/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="assets/vendors/jquery-ui/jquery-ui.css" />
    <link rel="stylesheet" href="assets/vendors/jarallax/jarallax.css" />
    <link rel="stylesheet" href="assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="assets/vendors/nouislider/nouislider.min.css" />
    <link rel="stylesheet" href="assets/vendors/nouislider/nouislider.pips.css" />
    <link rel="stylesheet" href="assets/vendors/tiny-slider/tiny-slider.css" />
    <link rel="stylesheet" href="assets/vendors/solox-icons/style.css" />
    <link rel="stylesheet" href="assets/vendors/owl-carousel/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/vendors/owl-carousel/css/owl.theme.default.min.css" />

    <!-- template styles -->
    <link rel="stylesheet" href="assets/css/solox.css" />
</head>

<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>
<!-- 
    <div class="preloader">
        <div class="preloader__image" style="background-image: url(assets/images/loader.png);"></div>
    </div> -->
    <!-- /.preloader -->
    <div class="page-wrapper">
        <?php include 'header.php'; ?>
       <!-- /.main-header -->
        <!-- main-slider-start -->
        <section class="main-slider-three">
            <div class="main-slider-three__carousel solox-owl__carousel owl-carousel" data-owl-options='{
		"loop": true,
		"animateOut": "fadeOut",
		"animateIn": "fadeIn",
		"items": 1,
		"autoplay": false,
		"autoplayTimeout": 7000,
		"smartSpeed": 1000,
		"nav": false,
        "navText": ["<span class=\"icon-left-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"],
		"dots": true,
		"margin": 0
	    }'>
                <div class="item">
                    <div class="main-slider-three__item">
                        <div class="main-slider-three__bg" style="background-image: url(assets/images/shapes/slider-3-bg-1.png);"></div><!-- slider-bg -->
                        <div class="main-slider-three__shape-left" style="background-image: url(assets/images/shapes/slider-3-shape-2.png);"></div><!-- slider-shape -->
                        <div class="main-slider-three__shape-right" style="background-image: url(assets/images/shapes/slider-3-shape-1.png);"></div><!-- slider-shape -->
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6 d-flex align-items-center">
                                    <div class="main-slider-three__content">
                                        <h5 class="main-slider-three__sub-title">Natural approach to better health</h5><!-- slider-sub-title -->
                                        <h2 class="main-slider-three__title">Discover place where you feel magical</h2><!-- slider-title -->
                                        <div class="main-slider-three__btn">
                                            <a href="services.php" class="solox-btn solox-btn--base"><span>Discover more</span></a><!-- slider-btn -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 text-end">
                                    <div class="main-slider-three__thumb">
                                        <div class="main-slider-three__thumb-one">
                                            <img src="assets/images/resources/slider-3-1.jpg" alt="solox" />
                                        </div>
                                        <div class="main-slider-three__thumb-border">
                                            <img src="assets/images/shapes/slider-3-shape-3.png" alt="solox" />
                                        </div>
                                        <div class="main-slider-three__thumb-leaf-one">
                                            <img src="assets/images/shapes/slider-3-shape-4.png" alt="solox" />
                                        </div>
                                        <div class="main-slider-three__thumb-leaf-two">
                                            <img src="assets/images/shapes/slider-3-shape-5.png" alt="solox" />
                                        </div>
                                        <div class="main-slider-three__thumb-flower">
                                            <img src="assets/images/shapes/slider-3-shape-6.png" alt="solox" />
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
               
                
            </div>
        </section>
        <!-- main-slider-end -->
       
        <section class="about-three">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 wow fadeInLeft" data-wow-delay="300ms">
                        <div class="about-three__thumb">
                            <img src="assets/images/resources/about-3-1.jpg" alt="solox">
                            <div class="about-three__thumb__flower"><img src="assets/images/shapes/about-3-flower.png" alt="solox" /></div>
                            <div class="about-three__thumb__border"><img src="assets/images/shapes/about-3-border.png" alt="solox" /></div>
                            <div class="about-three__thumb__round"></div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                        <div class="about-three__con-middle">
                            <h4 class="about-three__con-middle__title">Essential balance wellness</h4>
                            <p class="about-three__con-middle__text-one">We’re providing the best quality & natural spa and beauty services.</p>
                            <p class="about-three__con-middle__text-two">
                                There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.
                            </p>
                            <a href="about.php" class="solox-btn solox-btn--base"><span>Discover more</span></a>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 wow fadeInRight" data-wow-delay="300ms">
                        <div class="about-three__con-right">
                            <h4 class="about-three__con-right__title">Our Benefits</h4>
                            <ul class="about-three__list">
                                <li><span class="fa fa-check-circle"></span>Quality Services</li>
                                <li><span class="fa fa-check-circle"></span>100% Satisfaction Guarantee</li>
                                <li><span class="fa fa-check-circle"></span>Highly Professional Members</li>
                                <li><span class="fa fa-check-circle"></span>Give Always Best</li>
                                <li><span class="fa fa-check-circle"></span>Best Value Solutions</li>
                                <li><span class="fa fa-check-circle"></span>Professional and Qualified</li>
                            </ul>
                            <div class="about-three__author">
                                <div class="about-three__author__thumb">
                                    <img src="assets/images/resources/about-author-2.png" alt="solox">
                                </div>
                                <div class="about-three__author__meta">
                                    <img src="assets/images/resources/about-sign-2.png" alt="solox">
                                    Christine - Co Founder
                                </div>
                            </div>
                        </div>
                    </div><!-- /.col-lg-4 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.about-three -->
       
        <section class="service-page service-page--home" style="background-image: url(assets/images/shapes/service-bg-3.jpg);">
            <div class="container">
                <div class="sec-title">

                    <img src="assets/images/shapes/sec-title-s-1.png" alt="Spa services" class="sec-title__img">


                    <h6 class="sec-title__tagline">Spa services</h6><!-- /.sec-title__tagline -->

                </div><!-- /.sec-title -->
                <div class="service-card-two__carousel solox-owl__carousel solox-owl__carousel--with-shadow solox-owl__carousel--basic-nav owl-carousel" data-owl-options='{
			"items": 1,
			"margin": 0,
			"loop": false,
			"smartSpeed": 700,
			"nav": true,
			"navText": ["<span class=\"fa fa-angle-left\"></span>","<span class=\"fa fa-angle-right\"></span>"],
			"dots": false,
			"autoplay": false,
			"responsive": {
				"0": {
					"items": 1
				},
				"768": {
					"items": 2,
					"margin": 30
				},
				"992": {
					"items": 3,
					"margin": 30
				}
			}
		}'>
                   
                    
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.service-page -->
       
      
        
        <div class="client-carousel ">
            <div class="container">
                <div class="client-carousel__one solox-owl__carousel owl-theme owl-carousel" data-owl-options='{
            "items": 5,
            "margin": 65,
            "smartSpeed": 700,
            "loop":true,
            "autoplay": 6000,
            "nav":false,
            "dots":false,
            "navText": ["<span class=\"fa fa-angle-left\"></span>","<span class=\"fa fa-angle-right\"></span>"],
            "responsive":{
                "0":{
                    "items":1,
                    "margin": 0
                },
                "360":{
                    "items":2,
                    "margin": 30
                },
                "575":{
                    "items":3,
                    "margin": 30
                },
                "768":{
                    "items":3,
                    "margin": 40
                },
                "992":{
                    "items": 4,
                    "margin": 40
                },
                "1200":{
                    "items": 5,
                    "margin": 140
                }
            }
            }'>
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__one__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="solox">
                    </div><!-- /.owl-slide-item-->
                </div><!-- /.thm-owl__slider -->
            </div><!-- /.container -->
        </div><!-- /.client-carousel -->
        <section class="why-choose-three">
            <div class="why-choose-three__bg jarallax" data-jarallax data-speed="0.3" data-imgPosition="50% -100%" style="background-image: url(assets/images/backgrounds/testimonial-bg-1.jpg);"></div>
            <!-- /.why-choose__bg -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 wow fadeInUp" data-wow-delay="200ms">
                        <div class="why-choose-three__content">
                            <div class="sec-title">
                                <img src="assets/images/shapes/why-choose-2-s-2.png" alt="solox" class="sec-title__img">
                                <h6 class="sec-title__tagline">Get to know us</h6><!-- /.sec-title__tagline -->
                                <h3 class="sec-title__title">Why you should choose us</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <p class="why-choose-three__content__text">
                                Aliquam viverra arcu. Donec aliquet blandit enim. Suspendisse id quam sed eros tincidunt luctus sit amet
                                eu nibh egestas tempus turpis, sit amet mattis magna varius non.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-7 wow fadeInUp" data-wow-delay="300ms">
                        <ul class="list-unstyled why-choose-three__list">
                            <li class="why-choose-three__item">
                                <div class="why-choose-three__item__top">
                                    <div class="why-choose-three__item__icon"><span class="icon-tick"></span></div>
                                    <h3 class="why-choose-three__item__title">Expert staff</h3>
                                </div>
                                <!-- /.why-choose-three__title -->
                                <p class="why-choose-three__item__text">In ree hour when our power choice is and when nothing prevents.</p><!-- /.why-choose-three__text -->
                            </li><!-- /.why-choose-three__item -->
                            <li class="why-choose-three__item">
                                <div class="why-choose-three__item__top">
                                    <div class="why-choose-three__item__icon"><span class="icon-tick"></span></div>
                                    <h3 class="why-choose-three__item__title">Gift Package</h3>
                                </div>
                                <!-- /.why-choose-three__title -->
                                <p class="why-choose-three__item__text">In ree hour when our power choice is and when nothing prevents.</p><!-- /.why-choose-three__text -->
                            </li><!-- /.why-choose-three__item -->
                            <li class="why-choose-three__item">
                                <div class="why-choose-three__item__top">
                                    <div class="why-choose-three__item__icon"><span class="icon-tick"></span></div>
                                    <h3 class="why-choose-three__item__title">Best Services</h3>
                                </div>
                                <!-- /.why-choose-three__title -->
                                <p class="why-choose-three__item__text">In ree hour when our power choice is and when nothing prevents.</p><!-- /.why-choose-three__text -->
                            </li><!-- /.why-choose-three__item -->
                            <li class="why-choose-three__item">
                                <div class="why-choose-three__item__top">
                                    <div class="why-choose-three__item__icon"><span class="icon-tick"></span></div>
                                    <h3 class="why-choose-three__item__title">Book Online</h3>
                                </div>
                                <!-- /.why-choose-three__title -->
                                <p class="why-choose-three__item__text">In ree hour when our power choice is and when nothing prevents.</p><!-- /.why-choose-three__text -->
                            </li><!-- /.why-choose-three__item -->
                        </ul><!-- /.list-unstyled why-choose-three__list -->
                    </div>
                </div>
            </div><!-- /.container -->
        </section><!-- /.why-choose-three -->
        
       

      <?php include 'footer.php'; ?>

    </div><!-- /.page-wrapper -->



   
    <!-- /.mobile-nav__wrapper -->
    
    <!-- /.search-popup -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__text">back top</span>
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
    </a>


    <script src="assets/vendors/jquery/jquery-3.7.0.min.js"></script>
    <script src="assets/vendors/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendors/bootstrap-select/bootstrap-select.min.js"></script>
    <script src="assets/vendors/jarallax/jarallax.min.js"></script>
    <script src="assets/vendors/jquery-ui/jquery-ui.js"></script>
    <script src="assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js"></script>
    <script src="assets/vendors/jquery-appear/jquery.appear.min.js"></script>
    <script src="assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js"></script>
    <script src="assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js"></script>
    <script src="assets/vendors/jquery-validate/jquery.validate.min.js"></script>
    <script src="assets/vendors/nouislider/nouislider.min.js"></script>
    <script src="assets/vendors/tiny-slider/tiny-slider.js"></script>
    <script src="assets/vendors/wnumb/wNumb.min.js"></script>
    <script src="assets/vendors/owl-carousel/js/owl.carousel.min.js"></script>
    <script src="assets/vendors/wow/wow.js"></script>
    <script src="assets/vendors/imagesloaded/imagesloaded.min.js"></script>
    <script src="assets/vendors/isotope/isotope.js"></script>
    <script src="assets/vendors/countdown/countdown.min.js"></script>
    <script src="assets/vendors/jquery-circleType/jquery.circleType.js"></script>
    <script src="assets/vendors/jquery-lettering/jquery.lettering.min.js"></script>
    <!-- template js -->
    <script src="assets/js/solox.js"></script>
</body>


<!-- Mirrored from bracketweb.com/solox-html/index-3.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 25 Feb 2025 05:19:01 GMT -->
</html>