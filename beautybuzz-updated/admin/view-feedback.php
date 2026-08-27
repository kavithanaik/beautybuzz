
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
                                    <h4 class="card-title">Feedbacks</h4>
                                    <div class="table-responsive pt-3">
                                        <table class="table table-striped project-orders-table">
                                            <thead>
                                                <tr>
                                                    <th>SI.NO</th>
                                                    <th>Email</th>
                                                    <th>Product</th>

                                                    <th>Feedback</th>
                                                    <th>Ratings</th>

                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                $getMessages = $admin->ret("SELECT * FROM `feedback` inner join `customers` on customers.c_id=feedback.c_id");
                                $count = $getMessages->rowCount();
                                if ($count > 0) {
                                    while ($message = $getMessages->fetch(PDO::FETCH_ASSOC)) { ?>
                                                        <tr>
                                                        <td>
                            <?php echo $message['c_id']; ?>
                            </td>
                          
                            <td><?php echo $message['c_email']; ?></td>

                         
                            <td><?php echo $message['c_name']; ?></td>

                            <td>
                                                                <textarea style="color: black;" name="message" cols="30" rows="2" readonly
                                                                    class="form-control"><?php echo $message['message']; ?></textarea>
                                                            </td>
                                                            <td><?php echo $message['ratings']; ?></td>

<td><?php echo $message['f_date']; ?></td>
</tr>
                     <?php }
                                }else { ?>
                                    <tr>
                                        <td colspan="6" align="center">No Feedback found!</td>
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
            </div>
        </div>
    </div>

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
