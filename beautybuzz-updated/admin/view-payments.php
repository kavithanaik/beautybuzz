
    <div class="container-scroller">
        <?php include 'navbar.php'; ?>
        <div class="container-fluid page-body-wrapper">
            <?php include 'sidebar.php'; ?>
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Payments</h4>
                                    <div class="table-responsive pt-3">
                                        <table class="table table-striped project-orders-table">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Customer</th>
                                                    <th>Total</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                              
                                            <?php
                                                $stmt = $admin->ret("SELECT * FROM `payments` INNER JOIN `orders` ON orders.o_id=payments.or_id
                                                 INNER JOIN `customers` ON customers.c_id=orders.c_id  group by payments.o_no order by py_id desc");
                                                $count = $stmt->rowCount();
                                                if ($count > 0) {
                                                    while ($payment = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                        ?>
                                                          <tr>
                                                        
                                                        <td><?php echo $payment['o_date']; ?></td>
                                                        <td><?php echo $payment['c_name']; ?></td>
                                                        <td><?php echo $payment['total']; ?></td>
                                                        <td>
                                                            
                                                        
                                                        
                                                           
                                                        <?php echo $payment['py_status']; ?></td>                                                         </tr>
                                            <?php }
                                            } ?>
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

    <script src="vendors/js/vendor.bundle.base.js"></script>
    <script src="vendors/chart.js/Chart.min.js"></script>
    <script src="js/off-canvas.js"></script>
    <script src="js/hoverable-collapse.js"></script>
    <script src="js/template.js"></script>
    <script src="js/settings.js"></script>
    <script src="js/todolist.js"></script>
    <script src="js/dashboard.js"></script>
</body>

</html>

<!-- Second Payment Table -->
