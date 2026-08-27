<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION["a_id"])) {
    header("Location: ./index.php");
}
$aid = $_SESSION['a_id'];
$st = $admin->ret("SELECT * FROM `admin` where `a_id` ='$aid'");
$row = $st->fetch(PDO::FETCH_ASSOC);
$ctid = $_GET['ct_id'];
$st2 = $admin->ret("SELECT * FROM `category` where `ct_id` ='$ctid'");
$category = $st2->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Beauty Buzz</title>
    <!-- base:css -->
    <link rel="stylesheet" href="vendors/typicons/typicons.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="css/vertical-layout-light/style.css">
    <!-- endinject -->
    <link rel="shortcut icon" href="images/favicon.png" />
</head>

<body>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php include 'navbar.php'; ?>
        <div class="container-fluid page-body-wrapper">
           
            <?php include 'sidebar.php'; ?>

            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="col-lg-4 grid-margin grid-margin-lg-0 stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Category image</h4>
                                        <img style="width:100%;height:80%;object-fit:cover"
                                            src="./controller/<?php echo $category['ct_pic']; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 grid-margin grid-margin-lg-0 stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <form method="POST" action="./controller/add-category.php"
                                            enctype="multipart/form-data" class="forms-sample">
                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="form-group w-100">
                                                    <label for="exampleInputUsername1">Title</label>
                                                    <input value="<?php echo $category['ct_name']; ?>" name="name"
                                                        type="text" class="form-control" id="exampleInputTitle1"
                                                        placeholder="enter title here" />
                                                    <input value="<?php echo $category['ct_id']; ?>" name="ct_id"
                                                        type="hidden" class="form-control" id="exampleInputTitle1"
                                                        placeholder="enter title here" />
                                                </div>
                                                <div class="form-group w-100">
                                                    <label for="exampleInputPassword">Picture</label>
                                                    <input value="<?php echo $category['ct_pic']; ?>" name="picture"
                                                        type="file" class="form-control" id="exampleInputPassword" />
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="form-group w-100">
                                                    <label for="exampleInputEmail1">Caption</label>
                                                    <textarea name="caption" class="form-control" id="exampleTextarea1"
                                                        rows="4"
                                                        placeholder="enter the caption here"><?php echo $category['ct_caption']; ?></textarea>
                                                </div>
                                                
                                            </div>

                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="w-100">
                                                    <button type="reset" class="btn w-100 btn-light">Cancel</button>
                                                </div>
                                                <div class="w-100"><button name="update_category" type="submit"
                                                        class="btn w-100 btn-primary mr-2">
                                                        Submit
                                                    </button></div>
                                            </div>


                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <?php include 'footer.php'; ?>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->

    <!-- base:js -->
    <script src="vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page-->
    <script src="vendors/chart.js/Chart.min.js"></script>
    <!-- End plugin js for this page-->
    <!-- inject:js -->
    <script src="js/off-canvas.js"></script>
    <script src="js/hoverable-collapse.js"></script>
    <script src="js/template.js"></script>
    <script src="js/settings.js"></script>
    <script src="js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="js/dashboard.js"></script>
    <!-- End custom js for this page-->
</body>

</html>