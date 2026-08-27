<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Beauty Buzz</title>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Base CSS -->
    <link rel="stylesheet" href="vendors/typicons/typicons.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="css/vertical-layout-light/style.css">

    <!-- Favicon -->
    <link rel="shortcut icon" href="images/favicon.png" />
</head>

<body>

<header class="main-header main-header--three sticky-header sticky-header--normal">
    <div class="container">
        <div class="main-header--three__inner-top">
            <div class="main-header__logo">
            <a href="index.php">
                    <h1    style="color:rgb(130, 113, 21);">Beauty Buzz</h1>
                </a>
            </div><!-- /.main-header__logo -->
            <div class="main-header__right">
                <div class="mobile-nav__btn mobile-nav__toggler">
                    <span></span>
                    <span></span>
                    <span></span>
                </div><!-- /.mobile-nav__toggler -->

              
                <?php if (isset($_SESSION["c_id"])) { ?>
                    <a onclick="return confirm('Are you sure you want to logout?')" 
                       href="./controller/logout.php" 
                       class="solox-btn main-header__btn btn-danger text-black">
                        <span>Logout</span>
                    </a>
                <?php } else { ?>
                    <a href="./login.php" class="solox-btn main-header__btn btn-primary">
                        <span>Login</span>
                    </a>
                <?php } ?>
            </div><!-- /.main-header__right -->
        </div>
        <div class="main-header--three__inner-bottom">
            <nav class="main-header__nav main-menu">
                <ul class="main-menu__list">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="services.php">Services</a></li>

                    <?php if (isset($_SESSION["c_id"])) { ?>
                        <li class="dropdown">
                            <a href="#">My Activities</a>
                            <ul class="sub-menu">
                                <li><a href="view-bookings.php">My Bookings</a></li>
                                <li><a href="view-payments.php">My Feedbacks</a></li>

                            </ul>
                        </li>
                    <?php } ?>

                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav><!-- /.main-header__nav -->
        </div><!-- /.main-header__inner -->
    </div><!-- /.container-fluid -->
</header>

</body>

</html>

