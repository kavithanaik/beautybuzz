<?php
include './config.php';
$admin = new Admin();

if (isset($_SESSION["c_id"])) {
    $cid = $_SESSION['c_id'];
    $st = $admin->ret("SELECT * FROM `customers` where `c_id` ='$cid'");
    $customer = $st->fetch(PDO::FETCH_ASSOC);
} else {
    header("Location: ./index.php");
}

?>


<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from bracketweb.com/solox-html/service-d-aroma.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 25 Feb 2025 05:19:40 GMT -->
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
                <img src="assets/images/shapes/page-header-s-1.png" alt="Aroma therapy" class="page-header__shape">
                <ul class="solox-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                </ul><!-- /.thm-breadcrumb list-unstyled -->
                <h2 class="page-header__title">My Transactions</h2>
            </div><!-- /.container -->
        </section><!-- /.page-header -->

        <section class="service-details">
    <div class="container">
        <div class="row gutter-y-30">
            <div class="col-12">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Payment Mode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grandtotal = 0;
                        $total = 0;
                        $num = 0;
                        $st = $admin->ret("SELECT * FROM `payments` INNER JOIN `orders` on orders.o_id=payments.or_id inner join `products`
                         on products.p_id=orders.p_id where orders.c_id='$cid' GROUP BY payments.o_no order by payments.py_id desc ");
                        $num = $st->rowCount();
                        if ($num > 0) {
                            while ($payment = $st->fetch(PDO::FETCH_ASSOC)) {
                                $orkey = $payment['o_no'];
                                ?>
                                <tr>
                                    <td>
                                        <h5>
                                            <?php echo $payment['py_date']; ?>
                                        </h5>
                                    </td>
                                    <td>
                                        <?php
                                        $total = 0;
                                        $stmt = $admin->ret("SELECT * FROM `payments` inner join `orders` on orders.o_id=payments.or_id 
                                        inner join `products` on products.p_id=orders.p_id where orders.c_id='$cid' and payments.o_no='$orkey' ");
                                        while ($py = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            $total = $total + $py['total'];
                                        } ?>

                                        <span>
                                            ₹
                                            <?php echo $total ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php echo $payment['mode']; ?>
                                    </td>
                                    <td>
                                        <?php echo $payment['py_status']; ?>
                                    </td>
                                    
                                </tr>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="5" class="text-center">No Payments Found</td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<style>
    /* Table Styles */
    .order-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-size: 16px;
        text-align: left;
    }

    .order-table th,
    .order-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
    }

    .order-table th {
        background-color:rgb(172, 111, 46);
        font-weight: 600;
        color: #333;
    }

    .order-table tbody tr:hover {
        background-color: #f1f1f1;
    }

    .order-table tbody tr td {
        color: #555;
    }

    .order-table tbody tr td a {
        text-decoration: none;
    }

    .order-table tbody tr td a:hover {
        text-decoration: underline;
    }

    .primary-btn {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 4px;
        text-align: center;
    }

    .primary-btn:hover {
    }

    .text-center {
        text-align: center;
    }
</style>
        <?php include 'footer.php'; ?>    

    </div><!-- /.page-wrapper -->



    
    <!-- /.search-popup -->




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


<!-- Mirrored from bracketweb.com/solox-html/service-d-aroma.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 25 Feb 2025 05:19:41 GMT -->
</html>