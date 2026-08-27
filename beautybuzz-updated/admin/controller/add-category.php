<?php
include '../../config.php';
$admin = new Admin();
$aid = $_SESSION['a_id'];
if (isset($_POST['insert_category'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
    $picture = "uploads/". basename($_FILES['picture']["name"]);
    move_uploaded_file($_FILES['picture']['tmp_name'], $picture);
    $st = $admin->ret("SELECT * FROM `category` WHERE `ct_name`='$name'");
    $no = $st->rowCount();
    if ($no > 0) {
        echo "<script>alert('Category already exists!');window.location='../add-category.php'</script>";
    } else {
        $stmt = $admin->cud("INSERT INTO `category`( `ct_name`, `ct_caption`, `ct_pic`,`ct_status`, `ct_date`) VALUES
         ('$name','$caption','$picture','active',now())", "saved");
        echo "<script>alert('New Category inserted successfully');window.location='../view-category.php'</script>";
    }
}


if (isset($_POST['update_category'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
   
    $ctid = $_POST['ct_id'];
    $picture = "uploads/" . basename($_FILES['picture']["name"]);
    move_uploaded_file($_FILES['picture']['tmp_name'], $picture);

    if ($picture == "uploads/") {
        $st = $admin->cud("UPDATE `category` SET `ct_name`='$name',`ct_caption`='$caption',`ct_date`=now() WHERE `ct_id`='$ctid'", "saved");
        echo "<script>alert('Category information updated successfully');window.location='../view-category.php'</script>";
    } else {
        $st = $admin->cud("UPDATE `category` SET `ct_name`='$name',`ct_caption`='$caption',`ct_pic`='$picture',`ct_date`=now() WHERE `ct_id`='$ctid'", "saved");
        echo "<script>alert('Category information updated successfully');window.location='../view-category.php'</script>";
    }

}
?>