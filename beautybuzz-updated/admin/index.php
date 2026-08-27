
<?php include 'navbar.php'; ?>
  <div class="container-scroller">  
    <!-- partial:partials/_navbar.html -->
   
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
      
      
      <!-- partial -->
      <?php include 'sidebar.php';?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">

          <div class="row">
            <!-- <div class="col-xl-6 grid-margin stretch-card flex-column">
                <h5 class="mb-2 text-titlecase mb-4">Status statistics</h5>
              <div class="row">
               
            </div> -->
          </div>

        

          <div class="row">
            <div class="col-md-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <p class="mb-2 text-md-center text-lg-left">Total Bookings</p>
                      <?php
                      $bookings = $admin->ret("SELECT * FROM `appointment` WHERE `ap_status`!='Cancelled' group by ap_id");
                      $numberOfbookings = $bookings->rowCount();
                      ?>
                      <h1 class="mb-0"> <?php echo $numberOfbookings; ?></h1>
                    </div>
                    <img src="images/booking-online.png"  alt="" style="height:50px;">        
                  </div>
                  <canvas id="expense-chart" height="60"></canvas>
                </div>
              </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <p class="mb-2 text-md-center text-lg-left">Total Order</p>
                      <?php
                      $order = $admin->ret("SELECT * FROM `services`");
                      $numberOforder = $order->rowCount();
                      ?>
                      <h1 class="mb-0"><?php echo $numberOforder; ?></h1>
                    </div>
                    <img src="images/booking-online.png"  alt="" style="height:50px;">        
                  </div>
                  <canvas id="budget-chart" height="60"></canvas>
                </div>
              </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <p class="mb-2 text-md-center text-lg-left">Total Transaction</p>
                      <?php
                      $payments = $admin->ret("SELECT * FROM `payments` WHERE `py_status`='Paid' group by py_id");
                      $payment = $payments->rowCount();
                      ?>
                      <h1 class="mb-0"> <?php echo $payment; ?></h1>
                    </div>
                    <i class="typcn typcn-clipboard icon-xl text-secondary"></i>
                  </div>
                  <canvas id="balance-chart" height="60"></canvas>
                </div>
              </div>
            </div>
          </div>

          <!-- <div class="row">
            <div class="col-md-12">
            <p class="mb-2 text-md-center text-lg-left">Latest Orders</p>
              <div class="card">
              

                <div class="table-responsive pt-3">
     
                  <table class="table table-striped project-orders-table">
                    <thead>
                      <tr>
                     
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Address	</th>
                        <th>Total	</th>
                        <th>Status	</th>


                      </tr>
                    </thead>
                    <tbody>
                    <?php
                      $getOrders = $admin->ret("SELECT * FROM `appointment` inner join `customers` on customers.c_id=appointment.s_id 
                DESC LIMIT 5");
                      $count = $getOrders->rowCount();
                      if ($count > 0) {
                        while ($order = $getOrders->fetch(PDO::FETCH_ASSOC)) {
                          $orno = $order['o_no'];
                          ?>
                          <tr>
                           
                            <td>
                              <?php echo $order['c_name']; ?>
                            </td>
                            <td>
                              <?php echo $order['c_email']; ?>
                            </td>
                            <td>
                              <?php echo $order['o_date']; ?>
                            </td>
                          
                            <td>
                              <?php echo $order['c_address']; ?>
                            </td>
                           
                            
                            <td>
                              <?php
                              $total = 0;
                              $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.p_id=orders.p_id INNER JOIN 
                              `customers` ON customers.c_id=orders.c_id where `o_no`='$orno'");
                              while ($or = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $total = $total + $or['total'];
                              }
                              ?>
                              <span>₹
                                <?php echo $total ?>
                              </span>
                            </td>
                            
                            <td>
                              <?php echo $order['o_status']; ?>
                            </td>
                          </tr>
                        <?php }
                      } else { ?>
                        <tr>
                          <td colspan="6" align="center">No orders found!</td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div> -->

        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
       <?php include 'footer.php';?>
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

