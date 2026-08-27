
 
 <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php include 'navbar.php'; ?>
        <div class="container-fluid page-body-wrapper">
           
            <?php include 'sidebar.php'; ?>

 <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="card-title">Services</h2>
                                    <a type="button" class="btn btn-success m-1" href="add-services.php">Add Services</a>
                                    <!-- <p class="card-description">
                                        Add class <code>.table</code>
                                    </p> -->
                                    <div class="table-responsive pt-3">
                                        <table class="table table-striped project-orders-table">
                                            <thead>
                                                <tr>
                                                    <th class="ml-5">SI No</th>
                                                    
                                                    <th>Name</th>
                                                    <th>Picture</th>
                                                    <th>Caption</th>
                                                  
                                                    <th>Price</th>


                                                
                                                    
                                                    
                                                     
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                $stmt = $admin->ret("SELECT * FROM `services`");
                                                $count = $stmt->rowCount();
                                                if ($count > 0) {
                                                    while ($service = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                        ?>
                                                        <tr>
                                                       
                                                            <td>
                                                                <?php echo $i++; ?>
                                                            </td>
                                                            <td class="py-1">
                                                                <div class="d-flex align-items-center justify-content-between"
                                                                    style="gap:2%">

                                                                    <span>
                                                                        <?php echo $service['s_name']; ?>
                                                                    </span>
                                                                </div>
                                                            </td>
                                                            <td class="py-1">
                                                                <div class="d-flex align-items-center justify-content-between"
                                                                    style="gap:2%">
                                                                    <img src="./controller/<?php echo $service['s_pic']; ?>"
                                                                        alt=""
                                                                        style="width:150px;height:150px;" />

                                                                </div>
                                                            </td>
                                                            <td>
                                                                <textarea name="" id="" cols="30" rows="2" class="form-control"
                                                                    readonly><?php echo $service['s_caption']; ?></textarea>
                                                            </td>
                                                            <td class="py-1">
                                                                <div class="d-flex align-items-center justify-content-between"
                                                                    style="gap:2%">

                                                                    <span>
                                                                        <?php echo $service['s_price']; ?>
                                                                    </span>
                                                                </div>

                                                            </td>
                                                           
                                                          
                                                            
                                                           
                                                            <td>
                                                                <?php echo $service['s_status']; ?>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <a href="./edit-services.php?s_id=<?php echo $service['s_id']; ?>"
                                                                        class="btn btn-success btn-sm btn-icon-text mr-3">
                                                                        Edit
                                                                        <i class="typcn typcn-edit btn-icon-append"></i>
                                                                    </a>
                                                                    <a href="./controller/delete-service.php?s_id=<?php echo $service['s_id']; ?>"
                                                                    class="btn btn-danger btn-sm btn-icon-text">
                                                                    Delete
                                                                    <i
                                                                        class="typcn typcn-delete-outline btn-icon-append"></i>
                                                                </a>
                                                                    <!-- <a class="btn btn-danger btn-sm btn-icon-text">
                                                                    Delete
                                                                    <i
                                                                        class="typcn typcn-delete-outline btn-icon-append"></i>
                                                                </a> -->
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php }
                                                } else { ?>
                                                    <tr>
                                                        <td colspan="9" align="center">No Turfs found!</td>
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
                    </div>
                </div>
                <?php include 'footer.php'; ?>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <!-- partial -->
            </div>
            </body>
            </html>