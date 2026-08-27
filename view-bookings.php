<?php
include './config.php';
$admin = new Admin();

if (isset($_SESSION["c_id"])) {
    $cid = $_SESSION['c_id'];
    $st = $admin->ret("SELECT * FROM `customers` where `c_id` ='$cid'");
    $customer = $st->fetch(PDO::FETCH_ASSOC);
}else {
    echo "<script>window.location.href='./login.php';</script>";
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
                <h2 class="page-header__title">My Bookings</h2>
            </div><!-- /.container -->
        </section><!-- /.page-header -->

        <section class="service-details">
    <div class="container">
        <div class="row gutter-y-30">
            <div class="col-12">
                <table class="order-table" style="width: 100%;">
                    <thead >
                        <tr>
                            <th>Booked Date</th>
                            <th>Appointment Date</th>
                            <th>Timings</th>
                            <th>Status</th>
                            <th></th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
    <?php
    $grandtotal = 0;
    $total = 0;
    $num = 0;
    $st = $admin->ret("SELECT * FROM `appointment` 
        INNER JOIN `slot` ON slot.sl_id = appointment.sl_id 
        INNER JOIN `services` ON services.s_id = appointment.s_id
        WHERE `c_id`='$cid' ORDER BY `ap_id` DESC");
    $num = $st->rowCount();
    if ($num > 0) {
        while ($booking = $st->fetch(PDO::FETCH_ASSOC)) {
            $ap_id = $booking['ap_id'];
            $appointmentDateTime = strtotime($booking['ap_date'] . ' ' . $booking['sl_timings']);
            $currentDateTime = strtotime(date("Y-m-d H:i:s"));
            $disabled = $appointmentDateTime > $currentDateTime ? 'disabled' : '';
            
    ?>
   <tr>
    <td><p><?php echo $booking['booked_date']; ?></p></td>
    <td><p><?php echo $booking['ap_date']; ?></p></td>
    <td><p><?php echo $booking['sl_timings']; ?></p></td>
    <td><p class="status"><?php echo $booking['ap_status']; ?></p></td>
<td>
<?php
$ap_status = $booking['ap_status'];
$appointmentDate = strtotime($booking['ap_date']);
$today = strtotime(date("Y-m-d"));

if (
    ($ap_status == 'Placed' || $ap_status == 'Accepted') &&
    $appointmentDate >= $today
) {
?>
    <a href="./controller/cancel-booking.php?ap_id=<?php echo $ap_id; ?>"
       onclick="return confirm('Are you sure you want to cancel this order?')"
       class="btn btn-danger btn-sm">Cancel</a>
<?php
}
?>

</td>

    <td>
        <?php 
        if ($booking['ap_status'] != 'Rejected' && $appointmentDateTime <= $currentDateTime) { 
        ?>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#feedbackModal<?php echo $ap_id; ?>">Give Feedback</button>
        <?php 
        }  elseif ($booking['ap_status'] == 'Cancelled') {
            echo "<span class='text-muted'>Cancelled</span>";
        } else {
            echo "<span class='text-muted'>Unavailable</span>";
        }
        ?>
    </td>
    
</tr>

    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal<?php echo $ap_id; ?>" tabindex="-1" aria-labelledby="feedbackLabel<?php echo $ap_id; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <form action="./controller/feedback.php" method="POST">
                <input type="hidden" name="s_id" value="<?php echo $booking['s_id']; ?>">
                <input type="hidden" name="c_id" value="<?php echo $cid; ?>">
                <input type="hidden" name="ap_id" value="<?php echo $ap_id; ?>">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="feedbackLabel<?php echo $ap_id; ?>">Give Your Feedback</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label>Rating:</label>
                        <select name="rating" class="form-control" required>
                            <option value="">Select</option>
                            <?php for ($i = 1; $i <= 5; $i++) echo "<option value='$i'>$i Star</option>"; ?>
                        </select>
                        <br>
                        <label>Message:</label>
                        <textarea name="message" class="form-control" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="submit_feedback" class="btn btn-success">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php }
    } else { ?>
    <tr>
        <td colspan="5" class="text-center">No Bookings Found</td>
    </tr>
    <?php } ?>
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