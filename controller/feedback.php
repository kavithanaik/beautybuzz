<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['submit_feedback'])) {
    $s_id = $_POST['s_id'];
    $c_id = $_POST['c_id'];
    $ap_id = $_POST['ap_id'];
    $rating = $_POST['rating'];
    $message = $_POST['message'];
    $date = date("Y-m-d");

    $admin->cud("INSERT INTO `feedback` (`c_id`, `s_id`, `ap_id`, `ratings`, `message`, `f_date`) 
        VALUES ('$c_id', '$s_id', '$ap_id', '$rating', '$message', '$date')", "insert");

    echo "<script>alert('Feedback submitted successfully!'); window.location.href='../view-feedback.php';</script>";
}


if (isset($_POST['contact'])) {
    $name = $_POST['name'];

    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $message = $_POST['message'];
   
    
    $stmt = $admin->cud("INSERT INTO `contact`( `c_name`,`c_email`,`c_phone`,  `message`, `co_date`) VALUES 
    ('$name','$email','$phone', '$message', now())", "saved");
    
    echo "<script>alert('Thank you Contacting Us');window.location='../index.php'</script>";
} 


?>