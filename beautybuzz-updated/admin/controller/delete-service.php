<?php
include '../../config.php';
$admin=new Admin();

if(isset($_GET['s_id'])){
    $id=$_GET['s_id'];

    $stmt=$admin->cud("DELETE FROM `services` WHERE `s_id`='$id'","saved");


    echo "
    <script>
    alert('Deleted Succerss');
    window.location.href='../view-services.php';
    </script>
    
    ";
}
?>