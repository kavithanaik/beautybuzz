<?php
include '../config.php';
$admin = new Admin();
if (isset($_SESSION['a_id'])) {
  $aid = $_SESSION['a_id'];
  $adminprofile = $admin->ret("SELECT * FROM `admin` WHERE `a_id`='$aid'");
  $profile = $adminprofile->fetch(PDO::FETCH_ASSOC);
  }else {
  echo "
  <script>

  window.location.href='./login.php';
  </script>
  ";
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title> Beauty Buzz</title>
  <!-- base:css -->
  <link rel="stylesheet" href="vendors/typicons/typicons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="css/styles.css"> <!-- Linked New CSS -->
  <!-- endinject -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
</head>
<body>
  <!-- partial:partials/_navbar.html -->
  <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
          <a class="navbar-brand brand-logo" href="index.php" style="color:white">Beauty Buzz</a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <ul class="navbar-nav mr-lg-2">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="images/faces/face5.jpg" alt="profile"/>
              <span class="nav-profile-name">Admin</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
               <a href="./controller/logout.php" onclick="return confirm('Are you sure you want to logout?');" class="dropdown-item">
                        <i class="typcn typcn-eject text-primary"></i>
                        Logout
                    </a>
            </div>
          </li>
        </ul>
      </div>
    </nav>

  <br><br><br>

