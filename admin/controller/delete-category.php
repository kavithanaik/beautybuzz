<?php
include '../../config.php';
$admin=new Admin();

if(isset($_GET['ct_id'])){
    $id=$_GET['ct_id'];

    $stmt=$admin->cud("DELETE FROM `category` WHERE `ct_id`='$id'","saved");


    echo "
    <script>
    alert('Deleted Success');
    window.location.href='../view-category.php';
    </script>
    
    ";
}
?>