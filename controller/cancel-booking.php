<?php
include '../config.php';
$admin = new Admin();

if (isset($_SESSION["c_id"])) {
    if (isset($_GET["ap_id"])) {
        $ap_id = $_GET['ap_id'];

        // 1. Update appointment status to Cancelled
        $cancelBooking = $admin->cud("UPDATE `appointment` SET `ap_status`='Cancelled' WHERE `ap_id`='$ap_id'", "Booking Cancelled");

        // 2. Redirect back to the bookings page
        echo "<script>window.location='../view-bookings.php';</script>";
    }
}
?>
