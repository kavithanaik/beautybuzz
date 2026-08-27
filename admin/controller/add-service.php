<?php
include "../../config.php";
$admin=new Admin();


if(isset($_POST['add'])){
    $name=$_POST['name'];
    
    

    
    $path="uploads/".basename($_FILES['picture']['name']);
    echo $path;

    move_uploaded_file($_FILES['picture']['tmp_name'],$path);
    $price=$_POST['price'];
    $caption=$_POST['caption'];
       

    $stmt = $admin->Rcud("INSERT INTO `services` (`s_name`, `s_pic`,`s_price`,  `s_caption`, `s_status`) 
VALUES ('$name',  '$path','$price','$caption',  'active')");

    
    
$timings=array('10:00AM','11:00AM','12:00PM','01:00PM','02:00PM','03:00PM','04:00PM',
'05:00PM','06:00PM','07:00PM');
for ($i=0; $i < count($timings) ; $i++) { 
    $insert=$admin->cud("INSERT INTO `slot`(`s_id`, `sl_timings`, `sl_status`) VALUES ('$stmt','$timings[$i]','Available')",'');
}




    echo "
    // <script>
    alert('Inserted Success');
    window.location.href='../view-services.php';
    </script>
    ";
}
// if (isset($_POST['edit'])) {
//     $name = $_POST['t_name'];
//     $caption = $_POST['t_caption'];
//     $status = $_POST['t_status'];
//     $tid = $_POST['t_id'];
//     $category = $_POST['category'];
//     $price = $_POST['price'];
    
//     $picture = "uploads/" . basename($_FILES['picture']["name"]);
//     move_uploaded_file($_FILES['picture']['tmp_name'], $picture);

//     if ($picture == "uploads/") {
//         $st = $admin->cud("UPDATE `turfs` SET `ct_id`='$category', `t_name`='$name',`t_caption`='$caption',`price`='$price',`date`=CURDATE(),`timing`=now(),`t_status`='$status' WHERE `t_id`='$tid'", "saved");
//         echo "<script>alert('turf information updated successfully');window.location='../view-turf.php'</script>";
//     } else {
//         $st = $admin->cud("UPDATE `turfs` SET `ct_id`='$category', `t_name`='$name',`t_caption`='$caption',`t_pic`='$picture',`price`='$price',`date`=CURDATE(),`timing`=now(),`t_status`='$status' WHERE `t_id`='$tid'", "saved");
//         echo "<script>alert('turf information updated successfully');window.location='../view-turf.php'</script>";
//     }

// }


if (isset($_POST['edit'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
    $price = $_POST['price'];

   

    $sid = $_POST['sid'];

    if (isset($_FILES['picture']) && !empty($_FILES['picture']['name'])) {
        $picture = "uploads/" . basename($_FILES['picture']["name"]);
        move_uploaded_file($_FILES['picture']['tmp_name'], $picture);

        $st = $admin->cud("UPDATE `services` SET `s_name`='$name',`s_caption`='$caption', `s_pic`='$picture', `s_price`='$price', `s_status`='active'
          WHERE `s_id`='$sid'", "saved");
    } else {
        $st = $admin->cud("UPDATE `services` SET `s_name`='$name',`s_caption`='$caption', `s_price`='$price', `s_status`='active'
          WHERE `s_id`='$sid'", "saved");
    }

    echo "<script>alert('Service information updated successfully');window.location='../view-services.php'</script>";
}







    

   