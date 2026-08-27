<?php
include '../../config.php';
$admin = new Admin();
if (isset($_GET["c_id"])) {
    $id = $_GET["c_id"];
    $stmt = $admin->cud("UPDATE `customers` SET `c_status`='active' where `c_id`='$id'", "deleted");
    echo "<script>alert('customer status successfully');window.location='../view-customer.php'</script>";
}
?>