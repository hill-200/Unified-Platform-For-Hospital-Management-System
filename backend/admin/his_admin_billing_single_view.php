<?php
  session_start();
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['ad_id'];
?>

<!DOCTYPE html>
<html lang="en">

<?php include('assets/inc/head.php');?>

<body>

    <!-- Begin page -->
    <div id="wrapper">

        <!-- Topbar Start -->
        <?php include("assets/inc/nav.php");?>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <?php include("assets/inc/sidebar.php");?>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <!--Get Details Of A Single User And Display Them Here-->
        <?php
                $pat_number=$_GET['pat_number'];
                $pat_id=$_GET['pat_id'];
                $billing_id = $_GET['id'];
                $ret = "SELECT 
                    b.*, 
                    p.pat_fname, 
                    p.pat_lname 
                FROM his_billings b 
                INNER JOIN his_patients p ON b.pat_id = p.pat_id 
                WHERE b.pat_id=? AND b.pat_number=? AND b.id=?";
                $stmt= $mysqli->prepare($ret) ;
                $stmt->bind_param('iss', $pat_id, $pat_number, $billing_id);
                $stmt->execute() ;//ok
                $res=$stmt->get_result();
                //$cnt=1;
                while($row=$res->fetch_object())
            {
                // Decode the JSON bill_items
                $bill_items = json_decode($row->bill_items, true);
                $first_item = $bill_items[0] ?? []; // Get first item from array
                $mysqlDateTime = $row->created_at;
            ?>
        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Billings</a></li>
                                        <li class="breadcrumb-item active">View Billings</li>
                                    </ol>
                                </div>
                                <h4 class="page-title"><?php echo $row->pat_fname;?> <?php echo $row->pat_lname;?>'s
                                    Billing</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-lg-4 col-xl-4">
                            <div class="card-box text-center">
                                <img src="assets/images/users/patient.png"
                                    class="rounded-circle avatar-lg img-thumbnail" alt="profile-image">


                                <div class="text-left mt-3">

                                    <p class="text-muted mb-2 font-13"><strong>Patient Number :</strong> <span
                                            class="ml-2"><?php echo $row->pat_number;?>
                                        </span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Bill Number :</strong><span
                                            class="ml-2"><?php echo $row->bill_number;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Payment Mode :</strong> <span
                                            class="ml-2"><?php echo $row->payment_mode;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Insurance Scheme :</strong> <span
                                            class="ml-2"><?php echo $row->insurance_scheme;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Insurance ID :</strong> <span
                                            class="ml-2"><?php echo $row->insurance_id;?> Years</span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Insurance Company :</strong> <span
                                            class="ml-2"><?php echo $row->insurance_company;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Status :</strong> <span
                                            class="ml-2"><?php echo $row->status;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Total Amount :</strong> <span
                                            class="ml-2"><?php echo $row->total_amount;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Amount Paid :</strong> <span
                                            class="ml-2"><?php echo $row->amount_paid;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Balance Due :</strong> <span
                                            class="ml-2"><?php echo $row->balance_due;?>
                                        </span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Process Stage :</strong> <span
                                            class="ml-2"><?php echo $row->process_stage;?></span></p>
                                    <?php if(!empty($first_item)): ?>
                                    <hr>
                                    <h5>Bill Item Details</h5>
                                    <p class="text-muted mb-2 font-13"><strong>Item Code :</strong> <span
                                            class="ml-2"><?php echo htmlspecialchars($first_item['item_code'] ?? 'N/A');?></span>
                                    </p>
                                    <p class="text-muted mb-2 font-13"><strong>Description :</strong> <span
                                            class="ml-2"><?php echo htmlspecialchars($first_item['description'] ?? 'N/A');?></span>
                                    </p>
                                    <p class="text-muted mb-2 font-13"><strong>Quantity :</strong> <span
                                            class="ml-2"><?php echo htmlspecialchars($first_item['quantity'] ?? 'N/A');?></span>
                                    </p>
                                    <p class="text-muted mb-2 font-13"><strong>Unit Price :</strong> <span
                                            class="ml-2">Ksh
                                            <?php echo number_format($first_item['unit_price'] ?? 0, 2);?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Total Price :</strong> <span
                                            class="ml-2">Ksh
                                            <?php echo number_format($first_item['total_price'] ?? 0, 2);?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Category :</strong> <span
                                            class="ml-2"><?php echo htmlspecialchars($first_item['category'] ?? 'N/A');?></span>
                                    </p>
                                    <p class="text-muted mb-2 font-13"><strong>Service Date :</strong> <span
                                            class="ml-2"><?php echo htmlspecialchars($first_item['service_date'] ?? 'N/A');?></span>
                                    </p>
                                    <?php endif; ?>

                                    <hr>
                                    <p class="text-muted mb-2 font-13"><strong>Date Recorded :</strong> <span
                                            class="ml-2"><?php echo date("d/m/Y - h:m", strtotime($mysqlDateTime));?></span>
                                    </p>
                                    <hr>




                                </div>

                            </div> <!-- end card-box -->

                        </div> <!-- end col-->

                        <?php }?>
                        <div class="col-lg-8 col-xl-8">
                            <div class="card-box">
                                <ul class="nav nav-pills navtab-bg nav-justified">
                                    <li class="nav-item">
                                        <a href="#aboutme" data-toggle="tab" aria-expanded="false"
                                            class="nav-link active">
                                            Prescription
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#timeline" data-toggle="tab" aria-expanded="true" class="nav-link ">
                                            Vitals
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#settings" data-toggle="tab" aria-expanded="false" class="nav-link">
                                            Lab Records
                                        </a>
                                    </li>
                                </ul>
                                <!--Medical History-->
                                <div class="tab-content">
                                    <div class="tab-pane show active" id="aboutme">
                                        <ul class="list-unstyled timeline-sm">
                                            <?php
                                                    $pres_pat_number =$_GET['pat_number'];
                                                    $ret="SELECT  * FROM his_prescriptions WHERE pres_pat_number ='$pres_pat_number'";
                                                    $stmt= $mysqli->prepare($ret) ;
                                                    // $stmt->bind_param('i',$pres_pat_number );
                                                    $stmt->execute() ;//ok
                                                    $res=$stmt->get_result();
                                                    //$cnt=1;
                                                    
                                                    while($row=$res->fetch_object())
                                                        {
                                                    $mysqlDateTime = $row->pres_date; //trim timestamp to date

                                                ?>
                                            <li class="timeline-sm-item">
                                                <span
                                                    class="timeline-sm-date"><?php echo date("Y-m-d", strtotime($mysqlDateTime));?></span>
                                                <h5 class="mt-0 mb-1"><?php echo $row->pres_pat_ailment;?></h5>
                                                <p class="text-muted mt-2">
                                                    <?php echo $row->pres_ins;?>
                                                </p>

                                            </li>
                                            <?php }?>
                                        </ul>

                                    </div> <!-- end tab-pane -->
                                    <!-- end Prescription section content -->

                                    <div class="tab-pane show " id="timeline">
                                        <div class="table-responsive">
                                            <table class="table table-borderless mb-0">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Body Temperature</th>
                                                        <th>Heart Rate/Pulse</th>
                                                        <th>Respiratory Rate</th>
                                                        <th>Blood Pressure</th>
                                                        <th>Date Recorded</th>
                                                    </tr>
                                                </thead>
                                                <?php
                                                        $vit_pat_number =$_GET['pat_number'];
                                                        $ret="SELECT  * FROM his_vitals WHERE vit_pat_number ='$vit_pat_number'";
                                                        $stmt= $mysqli->prepare($ret) ;
                                                        // $stmt->bind_param('i',$vit_pat_number );
                                                        $stmt->execute() ;//ok
                                                        $res=$stmt->get_result();
                                                        //$cnt=1;
                                                        
                                                        while($row=$res->fetch_object())
                                                            {
                                                        $mysqlDateTime = $row->vit_daterec; //trim timestamp to date

                                                    ?>
                                                <tbody>
                                                    <tr>
                                                        <td><?php echo $row->vit_bodytemp;?>°C</td>
                                                        <td><?php echo $row->vit_heartpulse;?>BPM</td>
                                                        <td><?php echo $row->vit_resprate;?>bpm</td>
                                                        <td><?php echo $row->vit_bloodpress;?>mmHg</td>
                                                        <td><?php echo date("Y-m-d", strtotime($mysqlDateTime));?></td>
                                                    </tr>
                                                </tbody>
                                                <?php }?>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- end vitals content-->

                                    <div class="tab-pane" id="settings">
                                        <ul class="list-unstyled timeline-sm">
                                            <?php
                                                    $lab_pat_number =$_GET['pat_number'];
                                                    $ret="SELECT  * FROM his_laboratory WHERE lab_pat_number  = '$lab_pat_number'";
                                                    $stmt= $mysqli->prepare($ret) ;
                                                    // $stmt->bind_param('i',$lab_pat_number);
                                                    $stmt->execute() ;//ok
                                                    $res=$stmt->get_result();
                                                    //$cnt=1;
                                                    
                                                    while($row=$res->fetch_object())
                                                        {
                                                    $mysqlDateTime = $row->lab_date_rec; //trim timestamp to date

                                                ?>
                                            <li class="timeline-sm-item">
                                                <span
                                                    class="timeline-sm-date"><?php echo date("Y-m-d", strtotime($mysqlDateTime));?></span>
                                                <h3 class="mt-0 mb-1"><?php echo $row->lab_pat_ailment;?></h3>
                                                <hr>
                                                <h5>
                                                    Laboratory Tests
                                                </h5>

                                                <p class="text-muted mt-2">
                                                    <?php echo $row->lab_pat_tests;?>
                                                </p>
                                                <hr>
                                                <h5>
                                                    Laboratory Results
                                                </h5>

                                                <p class="text-muted mt-2">
                                                    <?php echo $row->lab_pat_results;?>
                                                </p>
                                                <hr>

                                            </li>
                                            <?php }?>
                                        </ul>
                                    </div>
                                </div>
                                <!-- end lab records content-->

                            </div> <!-- end tab-content -->
                        </div> <!-- end card-box-->

                    </div> <!-- end col -->
                </div>
                <!-- end row-->

            </div> <!-- container -->

        </div> <!-- content -->

        <!-- Footer Start -->
        <?php include('assets/inc/footer.php');?>
        <!-- end Footer -->

    </div>


    <!-- ============================================================== -->
    <!-- End Page content -->
    <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->

    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>

    <!-- App js -->
    <script src="assets/js/app.min.js"></script>

</body>


</html>