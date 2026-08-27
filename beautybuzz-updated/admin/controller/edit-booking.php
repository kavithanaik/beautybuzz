<?php
include '../../config.php';
$admin = new Admin();

 

if (isset($_GET['accept'])) {
    $ap_id = $_GET['accept'];
    $admin->cud("UPDATE appointment SET ap_status = 'Accepted' WHERE ap_id = '$ap_id'", "updated");
    header("Location: ../view-booking.php"); // redirect back to bookings page
    exit();
}

if (isset($_GET['reject'])) {
    $ap_id = $_GET['reject'];
    $admin->cud("UPDATE appointment SET ap_status = 'Rejected' WHERE ap_id = '$ap_id'", "updated");
    header("Location: ../view-booking.php"); // redirect back to bookings page
    exit();
}
?>
