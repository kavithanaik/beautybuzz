






    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php include 'navbar.php'; 
        



$sid = $_GET['s_id'];
$st2 = $admin->ret("SELECT * FROM `services`  WHERE `s_id` ='$sid'");
$service = $st2->fetch(PDO::FETCH_ASSOC);
?>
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
                                        <h4 class="card-title">Image</h4>
                                        <img style="width:100%;height:80%;object-fit:cover"
                                            src="./controller/<?php echo $service['s_pic']; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 grid-margin grid-margin-lg-0 stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <form method="POST" action="./controller/add-service.php"
                                            enctype="multipart/form-data" class="forms-sample">
                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="form-group w-100">
                                                    <label for="exampleInputUsername1">Title</label>
                                                    <input value="<?php echo $service['s_name']; ?>" name="name"
                                                        type="text" class="form-control" id="exampleInputTitle1"
                                                        placeholder="enter title here" />
                                                    <input value="<?php echo $service['s_id']; ?>" name="sid"
                                                        type="hidden" class="form-control" id="exampleInputTitle1"
                                                        placeholder="enter title here" />
                                                </div>
                                                <div class="form-group w-100">
                                                    <label for="exampleInputPassword">Picture</label>
                                                    <input value="<?php echo $service['s_pic']; ?>" name="picture"
                                                        type="file" class="form-control" id="exampleInputPassword" />
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="form-group w-100">
                                                    <label for="exampleInputEmail1">Caption</label>
                                                    <textarea name="caption" class="form-control" id="exampleTextarea1"
                                                        rows="4"
                                                        placeholder="enter the caption here"><?php echo $service['s_caption']; ?></textarea>
                                                </div>

                                               
                                             

                                                  
                                                
                                                <div class="form-group w-100">
                                                    <label for="exampleInputPassword">Price</label>
                                                    <input value="<?php echo $service['s_price']; ?>" name="price"
                                                        type="text" class="form-control" id="exampleInputPassword" />
                                                </div>
                                                
                                            </div>

                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="w-100">
                                                    <button type="reset" class="btn w-100 btn-light">Cancel</button>
                                                </div>
                                                <div class="w-100"><button name="edit" type="submit"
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