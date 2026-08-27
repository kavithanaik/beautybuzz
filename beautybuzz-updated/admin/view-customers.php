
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
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Customers</h4>
                                    <!-- <p class="card-description">
                                        Add class <code>.table</code>
                                    </p> -->
                                    <div class="table-responsive pt-3">
                                        <table class="table table-striped project-orders-table">
                                            <thead>
                                                <tr>
                                                    <!-- <th class="ml-5">Sl No</th> -->
                                                    <th>Customer</th>
                                                    <th>Phone</th>
                                                    <th>Email</th>
                                                    <th>Address</th>
                                                    <!-- <th>Registered on</th> -->
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                $stmt = $admin->ret("SELECT * FROM `customers`");
                                                $count = $stmt->rowCount();
                                                if ($count > 0) {
                                                    while ($customer = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                        ?>
                                                        <tr>
                                                            <!-- <td>
                                                            <?php echo $i++; ?>
                                                        </td> -->
                                                            <td class="py-1">
                                                                <div class="d-flex align-items-center justify-content-between"
                                                                    style="gap:2%">
                                                                   
                                                                    <span>
                                                                        <?php echo $customer['c_name']; ?>
                                                                    </span>
                                                                </div>
                                                                
                                                            </td>
                                                            <td>
                                                                <?php echo $customer['c_phone']; ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $customer['c_email']; ?>
                                                            </td>
                                                            <td>
                                                                <textarea name="" id="" cols="30" rows="2" class="form-control"
                                                                    readonly><?php echo $customer['c_address']; ?></textarea>
                                                            </td>
                                                            <td>
                                                                <?php echo $customer['c_status']; ?>
                                                            </td>
                                                           
                                                        </tr>
                                                    <?php }
                                                } else { ?>
                                                    <tr>
                                                        <td colspan="6" align="center">No customers found!</td>
                                                    </tr>
                                                <?php } ?>

                                            </tbody>
                                        </table>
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