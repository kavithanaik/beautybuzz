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
    <div class="topbar-one">
        <div class="container-fluid">
            <div class="topbar-one__inner">
                <ul class="list-unstyled topbar-one__info">
                    <li class="topbar-one__info__item">
                        <i class="fas fa-envelope topbar-one__info__icon"></i>
                        <a href="mailto:needhelp@company.com">needhelp@company.com</a>
                    </li>
                    <li class="topbar-one__info__item">
                        <i class="fas fa-phone topbar-one__info__icon"></i>
                        <a href="tel:+92(8800)-6930">+ 92 ( 8800 ) - 6930</a>
                    </li>
                </ul>
                <div class="topbar-one__right">
                    <p class="topbar-one__text">Mon to Sat: 9:00am – 6:00pm Sun: Closed</p>
                    <div class="topbar-one__social">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header class="main-header sticky-header sticky-header--normal">
        <div class="container-fluid">
            <div class="main-header__inner">
                <div class="main-header__logo">
                    <a href="index.php">
                        <h1 style="color:rgb(130, 113, 21);">Beauty Buzz</h1>
                    </a>
                </div>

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
                                    <li><a href="view-feedback.php">My Feedbacks</a></li>

                                </ul>
                            </li>
                        <?php } ?>

                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </nav>

                <div class="main-header__right">
                    <div class="mobile-nav__btn mobile-nav__toggler">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                   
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
                </div>
            </div>
        </div>
    </header>
</body>

</html>
