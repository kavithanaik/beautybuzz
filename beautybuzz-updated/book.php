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

$slid = $_GET['sl_id'];
$st2 = $admin->ret("SELECT * FROM `services` INNER JOIN `slot` ON slot.s_id = services.s_id WHERE slot.sl_id='$slid'");
$service = $st2->fetch(PDO::FETCH_ASSOC);

if (isset($_GET['booked_date'])) {
    $_SESSION['bookingDate'] = $_GET['booked_date']; // Store selected date
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Beauty Buzz</title>
    <link rel="stylesheet" href="assets/vendors/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/solox.css" />
    <style>
        .booking-confirmation {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .booking-info {
            list-style: none;
            padding: 0;
        }
        .booking-info li {
            background: #ffffff;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .booking-info h6 {
            margin: 0;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #ff4081;
            border-color: #ff4081;
        }
        .btn-primary:hover {
            background-color: #e91e63;
            border-color: #e91e63;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h2>Booking Confirmation</h2>
        </div>
        <div class="booking-confirmation">
            <h5 class="mb-3">Your Booking Details</h5>
            <ul class="booking-info">
                <li>
                    <h6>Name:</h6>
                    <p><?php echo $customer['c_name']; ?></p>
                </li>
                <li>
                    <h6>Phone No:</h6>
                    <p><?php echo $customer['c_phone']; ?></p>
                </li>
                <li>
                    <h6>Service:</h6>
                    <p><?php echo $service['s_name']; ?></p>
                </li>
                <li>
                    <h6>Appointment Date:</h6>
                    <p><?php echo $_SESSION['bookingDate']; ?></p>
                </li>
                <li>
                    <h6>Slot Timings:</h6>
                    <p><?php echo $service['sl_timings']; ?></p>
                </li>
            </ul>
            <div class="text-center">
                <a class="btn btn-primary" href="./controller/place-booking.php?sl_id=<?php echo $service['sl_id']; ?>">
                    Confirm Booking
                </a>
            </div>
        </div>
    </div>
</body>
</html>


        <?php include 'footer.php'; ?>    

    </div><!-- /.page-wrapper -->



    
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


<!-- Mirrored from bracketweb.com/solox-html/service-d-aroma.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 25 Feb 2025 05:19:41 GMT -->
</html>