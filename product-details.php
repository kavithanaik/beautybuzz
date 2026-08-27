<?php
include './config.php';
$admin = new Admin();

if (isset($_SESSION["c_id"])) {
    $cid = $_SESSION['c_id'];
    $st = $admin->ret("SELECT * FROM `customers` where `c_id` ='$cid'");
    $customer = $st->fetch(PDO::FETCH_ASSOC);
} 
$pid = $_GET['p_id'];
$st2 = $admin->ret("SELECT * FROM `products` INNER JOIN `category` ON category.ct_id = products.ct_id WHERE `p_id`='$pid'");
$products = $st2->fetch(PDO::FETCH_ASSOC);
$ctid = $products['ct_id'];
$pid = $products['p_id'];

?>


<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from bracketweb.com/solox-html/product-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 25 Feb 2025 05:19:44 GMT -->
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
            <!-- /.page-header__bg -->
            <div class="container">
                <img src="assets/images/shapes/page-header-s-1.png" alt="products details" class="page-header__shape">
                <ul class="solox-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span>products</span></li>
                </ul><!-- /.thm-breadcrumb list-unstyled -->
        <h2 class="page-header__title">     <?php echo $products['p_name']; ?>
                </h2>
            </div><!-- /.container -->
        </section><!-- /.page-header -->

        <section class="product-details">
            <div class="container">
                <!-- /.product-details -->
                <div class="row">
                    <div class="col-lg-6 col-xl-6 wow fadeInLeft" data-wow-delay="200ms">
                        <div class="product-details__img">
                            <img src="./admin/controller/<?php echo $products['p_pic']; ?>" alt="">
                            <div class="product-details__img-search">
                                <a class="img-popup" href="assets/images/products/product-d-1-1.jpg"><span class="icon-magnifying-glass"></span></a>
                            </div><!-- /.product-image -->
                        </div>
                    </div><!-- /.column -->
                    <div class="col-lg-6 col-xl-6 wow fadeInRight" data-wow-delay="300ms">
                        <div class="product-details__content">
                            <div class="product-details__top">
                                <h3 class="product-details__title">  <?php echo $products['p_name']; ?>
                                </h3><!-- /.product-title -->
                                <div class="product-details__price"> <?php echo $products['p_price']; ?>
                                </div><!-- /.product-price -->
                            </div>
                            
                            <div class="product-details__divider"></div><!-- /.divider -->
                            <div class="product-details__excerpt">
                                <p class="product-details__excerpt-text1">
                                <?php echo $products['p_caption']; ?>
                                </p>
                            </div><!-- /.excerp-text -->
                            <div class="product-details__quantity">
                                <h3 class="product-details__quantity-title">Quantity</h3>
                                <?php $products['p_qty'] > 0 ? print("<span style='color:green;font-weight:bolder'>In Stock</span>") : print("<span style='color:red;font-weight:bolder'>Out of Stock</span>"); ?>

                               
                            </div><!-- /.quantity -->
                            <div class="product-details__buttons">
                            <?php
                        if (isset($_SESSION["c_id"])) { ?>
                                <a href="./controller/cart.php?p_id=<?php echo $products['p_id']; ?>" class="solox-btn solox-btn--base"><span>Add to Cart</span></a>
                                <?php } else { ?>
                                    <a href="./login.php" class="solox-btn solox-btn--base">ADD
                                TO CARD</a>
                        <?php } ?>
                        <?php
                        if (isset($_SESSION["c_id"])) { ?>
                                
                        <a href="./controller/wishlist.php?p_id=<?php echo $products['p_id']; ?>" class="solox-btn solox-btn--black"><span>Add to wishlist</span></a>
                        <?php }else { ?>
                                    <a href="./login.php" class="solox-btn solox-btn--base">ADD
                                TO Wishlist</a>
                        <?php } ?>

                            </div><!-- /.qty-btn -->
                        </div>
                    </div>
                </div>
                <!-- /.product-details -->
                <!-- /.product-description -->
              
                <!-- /.product-description -->
                <!-- /.product-comment -->
                
                <!-- /.product-comment -->
                <!-- /.product-comment-form -->
               
                <!-- /.product-comment-form -->
            </div>
        </section>
        <!-- Products End -->

        <?php include 'footer.php'; ?>    


    </div><!-- /.page-wrapper -->



   

    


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


<!-- Mirrored from bracketweb.com/solox-html/product-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 25 Feb 2025 05:19:45 GMT -->
</html>