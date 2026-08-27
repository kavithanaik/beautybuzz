<?php
include '../config.php';
$admin = new Admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['c_id'])) {
        $cid = $_SESSION['c_id'];
        $slotId = $_POST['slot']; 
        $bookingDate = $_POST['date'];
        $sid = $_POST['s_id'];


        // Generate a unique appointment number
        $ap_no = mt_rand(1000, 9999) . uniqid();

        

        // Check if the `sl_id` column exists in the database
        $checkColumns = $admin->ret("SHOW COLUMNS FROM `appointment` LIKE 'sl_id'");
        if ($checkColumns->rowCount() > 0) {
            // Column exists, include it in the query
            $insertAppointment = $admin->cud("INSERT INTO `appointment`(`ap_no`, `c_id`, `s_id`, `sl_id`, `ap_status`, `ap_date`, `booked_date`) 
                                            VALUES ('$ap_no','$cid','$sid','$slotId','Placed','$bookingDate',NOW())", "saved");
        } else {
            // Column does not exist, insert without `sl_id`
            $insertAppointment = $admin->cud("INSERT INTO `appointment`(`ap_no`, `c_id`, `s_id`, `ap_status`, `ap_date`, `booked_date`) 
                                            VALUES ('$ap_no','$cid','$sid','Placed','$bookingDate',NOW())", "saved");
        }

        if ($insertAppointment) {
            echo "<script>alert('Thank you for booking!'); window.location.href='../services.php';</script>";
        } else {
            echo "<script>alert('Booking failed. Please try again.'); window.location.href='../services.php';</script>";
        }
    } 
}
?>
