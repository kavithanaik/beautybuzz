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

    <div class="preloader">
        <div class="preloader__image" style="background-image: url(assets/images/loader.png);"></div>
    </div>
    <!-- /.preloader -->
    <div class="page-wrapper">
        <?php include 'navbar.php'; ?>    

        <section class="page-header">
            <div class="page-header__bg"></div>
            <div class="container">
                <img src="assets/images/shapes/page-header-s-1.png" alt="Services Grid" class="page-header__shape">
                <ul class="solox-breadcrumb list-unstyled">
                    <li><a href="index.html">Home</a></li>
                    <li><span>Services</span></li>
                </ul>
                <h2 class="page-header__title">Services</h2>
            </div>
        </section>

        <?php
        $stmt = $admin->ret("SELECT COUNT(*) AS service_count FROM services");
        $service = $stmt->fetch(PDO::FETCH_ASSOC);
        $serviceCount = $service['service_count'];
        ?>

        <section class="service-page">
            <div class="container">
                <div class="row gutter-y-30">
                    <p><span><?php echo $serviceCount; ?></span> services are listed</p>
                    <?php
                    $stmt = $admin->ret("SELECT * FROM `services`");
                    while ($service = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        if (!empty($service)) {
                    ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="service-card-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="000ms">
                                    <div class="service-card-two__image">
                                        <img src="./admin/controller/<?php echo $service['s_pic']; ?>" alt="" style="width: 100%; height: 200px; object-fit: cover;">
                                        <div class="service-card-two__icon">
                                            <i class="icon-herbal"></i>
                                        </div>
                                    </div>
                                    <div class="service-card-two__content">
                                        <h3 class="service-card-two__title"><?php echo $service['s_name']; ?></h3>
                                        <p class="service-card-two__text">₹<?php echo $service['s_price']; ?><span>/hr</span></p>
                                        <a href="./view-service.php?s_id=<?php echo $service['s_id']; ?>" class="service-card-two__link">
                                            Book now

                                            <i class="icon-right-arrow"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                    <?php }
                    } ?>
                </div>
            </div>
        </section>

        <!-- Add space between sections -->
        <div style="margin-top: 50px;"></div>

        <section class="cta-two" style="background-image: url(assets/images/shapes/cta-bg-1.jpg);">
            <div class="cta-two__shape"><img src="assets/images/shapes/cta-bg-1-shape.png" alt="solox" /></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="cta-two__content">
                            <h5 class="cta-two__sub-title">Book your services</h5>
                            <h3 class="cta-two__title">Need to get relax or want to recharge?</h3>
                            <a href="services.php" class="solox-btn"><span>Book Appointment</span></a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="cta-two__thumb">
                            <div class="cta-two__thumb__one wow fadeInUp" data-wow-delay="200ms">
                                <div class="cta-two__thumb__one__shape" style="background-image: url(assets/images/shapes/cta-shape-1.png);"></div>
                                <div class="cta-two__thumb__one__thumb">
                                    <img src="assets/images/resources/cta-2-1.jpg" alt="solox" />
                                </div>
                            </div>
                            <div class="cta-two__thumb__two wow fadeInUp" data-wow-delay="300ms">
                                <div class="cta-two__thumb__two__flower wow fadeInRight" data-wow-delay="400ms"><img src="assets/images/shapes/cta-flower.png" alt="solox" /></div>
                                <div class="cta-two__thumb__two__shape" style="background-image: url(assets/images/shapes/cta-shape-2.png);"></div>
                                <div class="cta-two__thumb__two__thumb">
                                    <img src="assets/images/resources/cta-2-2.jpg" alt="solox" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php include 'footer.php'; ?>    
    </div>
 
</script>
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
    <script src="assets/js/solox.js"></script>
</body>
</html>