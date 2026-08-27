<?php
include './config.php';
$admin = new Admin();

if (isset($_SESSION["c_id"])) {
    $cid = $_SESSION['c_id'];
    $st = $admin->ret("SELECT * FROM `customers` where `c_id` ='$cid'");
    $customer = $st->fetch(PDO::FETCH_ASSOC);
} else {
    echo "<script>window.location.href='./login.php';</script>";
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
                <img src="assets/images/shapes/page-header-s-1.png" alt="Checkout" class="page-header__shape">
                <ul class="solox-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span>Checkout</span></li>
                </ul>
                <h2 class="page-header__title">Checkout</h2>
            </div>
        </section>

        <!-- Checkout Start -->
        <section class="checkout-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="checkout-page__billing-address">
                    <h2 class="checkout-page__billing-address__title">Billing details</h2>
                    <form class="checkout-page__form" action="./controller/place-order.php" method="post">
                        <div class="col-xl-6">
                            <div class="checkout-page__input-box">
                                <input type="text" name="name" value="<?php echo $customer['c_name']; ?>" placeholder="" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="checkout-page__input-box">
                                    <input type="email" name="email" value="<?php echo $customer['c_email']; ?>" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="checkout-page__input-box">
                                    <input type="tel" name="phone" value="<?php echo $customer['c_phone']; ?>" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="checkout-page__input-box">
                                    <input type="text" name="address" value="<?php echo $customer['c_address']; ?>" placeholder="" required>
                                </div>
                            </div>
                        </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-6">
            <div class="checkout-page__your-order">
                <h2 class="checkout-page__your-order__title">Your order</h2>
                <div class="col-xl-6 col-lg-6">
                    <table class="checkout-page__order-table">
                        <thead class="order_table_head">
                            <tr>
                                <th>Product</th>
                                <th class="right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $grandtotal = 0;
                            $total = 0;
                            $num = 0;
                            $stmt = $admin->ret("SELECT * FROM `cart` INNER JOIN `products` ON products.p_id=cart.p_id WHERE `c_id`='$cid'");
                            while ($cart = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $num = $stmt->rowCount();
                                $qty = $cart['cr_qty'];
                                $price = $cart['p_price'];
                                $total = $qty * $price;
                                $grandtotal = $grandtotal + $total;
                            ?>
                                <tr>
                                    <td class="pro__title"><?php echo $cart['p_name']; ?></td>
                                    <td class="pro__price"><?php echo $cart['p_price']; ?></td>
                                </tr>
                                <tr>
                                    <td class="pro__title">Quantity</td>
                                    <td class="pro__price"><?php echo $cart['cr_qty']; ?></td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td class="pro__title">Total</td>
                                <td class="pro__price">₹<?php echo $grandtotal; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="checkout-page__payment">
                    <div class="checkout-page__payment__item checkout-page__payment__item--active">
                        <h3 class="checkout">Payment</h3><br>
                        <div class="form">
                            <div class="custom-control custom-radio">
                                <input id="credit" name="paymentMethod" type="radio" class="form-check-input" value="upi" id="upi" onclick="cardform(this.value)" required>
                                <label class="custom-control-label" for="credit">UPI/Netbanking</label>
                                <div id="upi_div" style="display: none; margin-top: 10px;">
                <div style="display: flex; justify-content: center;">
                    <img src="https://th.bing.com/th/id/OIP.-I8JMVhpM31DO8sqEGpocgHaHa?w=187&h=187&c=7&r=0&o=5&dpr=1.3&pid=1.7" class="mb-3" alt="UPI QR">
                </div>
                <div class="billing-address-form">
                    <div class="col-12">
                        <div class="card border-0 mb-3">
                            <input class="checkout__input--field border-radius-5" name="trans_id" type="text" placeholder="Enter Transaction ID" >
                        </div>
                    </div>
                </div>
            </div>
                            </div>
                            <div class="custom-control custom-radio">
                                <input id="debit" name="paymentMethod" type="radio" class="form-check-input" value="cash" id="cash" onclick="cardform(this.value)" required>
                                <label class="custom-control-label" for="debit">Cash on Delivery</label>
                                <div style="display: none;" id="cash_div">
                                    <b>pay when your receive item</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-right d-flex justify-content-end">
                    <button name="place" type="submit" class="solox-btn solox-btn--base">
                        <span>Place your Order</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    </form> <!-- Form tag closed here -->
</section>
<!-- Checkout End -->
<?php include 'footer.php'; ?>    
</div>
<script>
  function cardform(myvalue) {
    let upiDiv = document.getElementById('upi_div');
    let cashDiv = document.getElementById('cash_div');
    let transId = document.querySelector('input[name="trans_id"]'); // Use querySelector to ensure selection

    if (myvalue === 'upi') {
        upiDiv.style.display = 'block';
        cashDiv.style.display = 'none';
        transId.setAttribute('required', 'true');
    } else {
        upiDiv.style.display = 'none';
        cashDiv.style.display = 'block';
        transId.removeAttribute('required'); // Remove required for Cash on Delivery
    }
}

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