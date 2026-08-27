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
if (isset($_GET['s_id'])) {
    $sid = $_GET['s_id'];
    $st2 = $admin->ret("SELECT * FROM `services` WHERE `s_id`='$sid'");
    $service = $st2->fetch(PDO::FETCH_ASSOC);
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
        <img src="assets/images/shapes/page-header-s-1.png" alt="Aroma therapy" class="page-header__shape">
        <ul class="solox-breadcrumb list-unstyled">
            <li><a href="index.php">Home</a></li>
            <li><a href="services.php">Services</a></li>
            <li><span>Services details</span></li>
        </ul>
        <h2 class="page-header__title"><?php echo $service['s_name']; ?> </h2>
    </div>
</section>

<section class="service-details">
    <div class="container">
        <div class="row gutter-y-30">
            <div class="col-md-6">
                <div class="service-details__thumbnail">
                    <img src="./admin/controller/<?php echo $service['s_pic']; ?>" alt="Aroma therapy" style="height: 700px; width: 700px;">
                </div>
            </div>

            <div class="col-md-6">
                <div class="service-details__content">
                    <h3 class="service-details__title"><?php echo $service['s_name']; ?> </h3>
                    <p class="service-details__text">₹<?php echo $service['s_price']; ?> per hour </p>
                    <p class="service-details__text"><?php echo $service['s_caption']; ?> </p>

                    <div class="service-details__info">
                        <h4 class="service-details__info__title">Available Appointments</h4>
                        <ul class="list-unstyled service-details__info__list">
                          <input type="date" id="bookingDate" name="bookingDate" required class="slot-box text-decoration-none m-2" 
    style="display: inline-block; padding: 10px 20px; border: 1px solid rgb(221, 180, 33);
    border-radius: 5px; background-color: rgb(249, 249, 249); color: rgb(221, 180, 33); margin: 5px;"
    min="<?php echo date('Y-m-d'); ?>">

                            <li>
                                <div class="service-details__info__list__date" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                    <?php 
                                    $st = $admin->ret("SELECT * FROM `slot` WHERE `s_id`='$sid'");
                                    while ($slot = $st->fetch(PDO::FETCH_ASSOC)) { 
                                    ?>
                                        <a href="javascript:void(0);" onclick="redirectToBooking('<?php echo $slot['sl_id']; ?>')" class="slot-box text-decoration-none" 
                                            style="padding: 10px 20px; border: 1px solid rgb(221, 180, 33);
                                            border-radius: 5px; background-color: rgb(249, 249, 249); 
                                            color: rgb(221, 180, 33); width: 45%; text-align: center;">
                                            <?php echo $slot['sl_timings']; ?>
                                        </a>
                                    <?php } ?>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
// Fetch all booked slots for this service
$bookedSlots = [];
$bookings = $admin->ret("SELECT * FROM `appointment` WHERE `s_id`='$sid' AND `ap_status`='Accepted'");
while ($row = $bookings->fetch(PDO::FETCH_ASSOC)) {
    $bookedSlots[] = ["date" => $row['ap_date'], "slot" => $row['sl_id']];
}
?>

<script>
    // Store booked slots in JavaScript array
    var bookedSlots = <?php echo json_encode(value: $bookedSlots); ?>;

    function redirectToBooking(slotId) {
        var selectedDate = document.getElementById("bookingDate").value;
        if (selectedDate === "") {
            alert("Please select a date before choosing a slot.");
            return;
        }

        // Check if the selected date and slot are already booked
        var isBooked = bookedSlots.some(function(booking) {
            return booking.date === selectedDate && booking.slot == slotId;
        });

        if (isBooked) {
            alert("Not Available! This time slot is already booked.");
            return;
        }

        // Proceed with booking
        document.getElementById("selectedDate").value = selectedDate;
        document.getElementById("selectedSlot").value = slotId;
        document.getElementById("bookingForm").submit();
    }
</script>

<form id="bookingForm" action="./controller/place-booking.php" method="POST" style="display: none;">
    <input type="hidden" name="s_id" value="<?php echo $sid; ?>">
    <input type="hidden" name="c_id" value="<?php echo $cid; ?>">
    <input type="hidden" name="date" id="selectedDate">
    <input type="hidden" name="slot" id="selectedSlot">
</form>

   

 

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
</html>