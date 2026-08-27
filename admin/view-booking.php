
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
                                    <h4 class="card-title">Bookings</h4>

                                    <div class="table-responsive pt-3">
                                        <table class="table table-striped project-orders-table">
                                            <thead>
                                                <tr>
                                                    <th class="ml-5">Date</th>
                                                    <th >Customer</th>
                                                    <th>Email</th>

                                                    <th>Timings</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $stmt = $admin->ret("SELECT * FROM `appointment` inner join `slot`  ON slot.sl_id=appointment.sl_id INNER JOIN `customers` ON customers.c_id=appointment.c_id ORDER BY ap_id DESC");
                                                $count = $stmt->rowCount();
                                                if ($count > 0) {
                                                    while ($bookings = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                        $slot_id = $bookings['sl_id'];
                                                        $checkSlot = $admin->ret("SELECT * FROM `appointment` WHERE sl_id = '$slot_id' AND ap_status = 'Booked'");
                                                        $isBooked = $checkSlot->rowCount() > 0;
                                                ?>
                                                        <tr>
                                                            <td><span><?php echo $bookings['ap_date']; ?></span></td>
                                                            <td class="py-1">
                                                                <div class="d-flex align-items-center justify-content-between" style="gap:2%">
                                                                    <span><?php echo $bookings['c_name']; ?></span>
                                                                </div>
                                                            </td>
                                                            <td><span><?php echo $bookings['c_email']; ?></span></td>

                                                            
                                                            <td><span><?php echo $bookings['sl_timings'];
                                                             
                                                            ?></span></td>
                                                            <td>
    <div class="d-flex align-items-center justify-content-between" style="gap: 5px;">
        <?php if ($bookings['ap_status'] == 'Placed') { ?>
            <a type="button" class="btn btn-success btn-sm btn-rounded"
               href="controller/edit-booking.php?accept=<?php echo $bookings['ap_id']; ?>">Accept</a>

            <a type="button" class="btn btn-danger btn-sm btn-rounded"
               href="./controller/edit-booking.php?reject=<?php echo $bookings['ap_id']; ?>">Reject</a>
        <?php } elseif ($bookings['ap_status'] == 'Accepted') { ?>
            <span class="badge bg-success">Accepted</span>
        <?php } elseif ($bookings['ap_status'] == 'Rejected') { ?>
            <span class="badge bg-danger">Rejected</span>
        <?php } elseif ($bookings['ap_status'] == 'Cancelled') { ?>
            <span class="badge bg-danger">Cancelled</span>
        <?php } ?>        
    </div>
</td>

                                                        </tr>
                                                <?php }
                                                } else { ?>
                                                    <tr>
                                                        <td colspan="9" align="center">No Bookings found!</td>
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

    <script src="vendors/js/vendor.bundle.base.js"></script>
    <script src="js/off-canvas.js"></script>
    <script src="js/template.js"></script>
</body>

</html>
