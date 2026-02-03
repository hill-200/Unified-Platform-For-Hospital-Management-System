<?php
session_start();
include('assets/inc/config.php');
include('assets/inc/checklogin.php');
check_login();
$aid=$_SESSION['doc_id'];
?>
<!DOCTYPE html>
<html lang="en">

<?php include ('assets/inc/head.php');?>

<body>

    <!-- Begin page -->
    <div id="wrapper">

        <!-- Topbar Start -->
        <?php include('assets/inc/nav.php');?>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <?php include("assets/inc/sidebar.php");?>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->
        <?php
            $mdr_number=$_GET['mdr_number'];
            $mdr_id=$_GET['mdr_id'];
            $ret="SELECT * FROM his_medical_records WHERE mdr_id = ?";
            $stmt= $mysqli->prepare($ret) ;
            $stmt->bind_param('i',$mdr_id);
            $stmt->execute();
            $res=$stmt->get_result();
            
            while($row=$res->fetch_object())
            {
                $mysqlDateTime = $row->mdr_date_rec;
                
                // Decode JSON tests prescribed
                $tests_prescribed = [];
                if (!empty($row->mdr_tests_prescribed)) {
                    $tests_prescribed = json_decode($row->mdr_tests_prescribed, true);
                }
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
                                        <li class="breadcrumb-item"><a href="his_admin_dashboard.php">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Medical Records</a>
                                        </li>
                                        <li class="breadcrumb-item active">View Medical Records</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Medical Record #<?php echo $row->mdr_number;?></h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-12">
                            <div class="card-box">
                                <div class="row">
                                    <div class="col-xl-4">
                                        <div class="tab-content pt-0">
                                            <div class="tab-pane active show" id="product-1-item">
                                                <img src="assets/images/medical_record.png" alt=""
                                                    class="img-fluid mx-auto d-block rounded">
                                            </div>
                                        </div>
                                    </div> <!-- end col -->

                                    <div class="col-xl-8">
                                        <div class="pl-xl-3 mt-3 mt-xl-0">
                                            <!-- Patient Basic Information -->
                                            <div class="mb-4">
                                                <h2 class="mb-3 text-primary"><?php echo $row->mdr_pat_name;?></h2>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p class="mb-2"><strong>Patient Number:</strong>
                                                            <?php echo $row->mdr_pat_number;?></p>
                                                        <p class="mb-2"><strong>Age:</strong>
                                                            <?php echo $row->mdr_pat_age;?> Years</p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-2"><strong>Record Date:</strong>
                                                            <?php echo date("d/m/Y - h:i A", strtotime($mysqlDateTime));?>
                                                        </p>
                                                        <p class="mb-2"><strong>Record ID:</strong>
                                                            #<?php echo $row->mdr_number;?></p>
                                                    </div>
                                                </div>
                                                <p class="mb-2"><strong>Address:</strong>
                                                    <?php echo $row->mdr_pat_adr;?></p>
                                                <p class="mb-0"><strong>Presenting Ailment:</strong>
                                                    <?php echo $row->mdr_pat_ailment;?></p>
                                            </div>
                                            <hr>

                                            <!-- Doctor's Notes -->
                                            <?php if (!empty($row->mdr_doctor_notes)): ?>
                                            <div class="mb-4">
                                                <h4 class="text-info">Doctor's Examination Notes</h4>
                                                <div class="border rounded p-3 bg-light">
                                                    <?php echo htmlspecialchars_decode($row->mdr_doctor_notes); ?>
                                                </div>
                                            </div>
                                            <hr>
                                            <?php endif; ?>

                                            <!-- Diagnosis -->
                                            <?php if (!empty($row->mdr_diagnosis)): ?>
                                            <div class="mb-4">
                                                <h4 class="text-success">Diagnosis</h4>
                                                <div class="border rounded p-3 bg-light">
                                                    <?php echo htmlspecialchars_decode($row->mdr_diagnosis); ?>
                                                </div>
                                            </div>
                                            <hr>
                                            <?php endif; ?>

                                            <!-- Tests Prescribed -->
                                            <?php if (!empty($tests_prescribed)): ?>
                                            <div class="mb-4">
                                                <h4 class="text-warning">Tests Prescribed</h4>
                                                <div class="border rounded p-3 bg-light">
                                                    <div class="row">
                                                        <?php 
                                                        $test_names = [
                                                            'blood_test' => 'Blood Test',
                                                            'urine_test' => 'Urine Test',
                                                            'x_ray' => 'X-Ray',
                                                            'ultrasound' => 'Ultrasound',
                                                            'ct_scan' => 'CT Scan',
                                                            'mri' => 'MRI',
                                                            'ecg' => 'ECG',
                                                            'endoscopy' => 'Endoscopy',
                                                            'biopsy' => 'Biopsy',
                                                            'blood_pressure' => 'Blood Pressure',
                                                            'sugar_test' => 'Sugar Test',
                                                            'other' => 'Other Tests'
                                                        ];
                                                        
                                                        foreach ($tests_prescribed as $test): 
                                                            $test_name = $test_names[$test] ?? ucfirst(str_replace('_', ' ', $test));
                                                        ?>
                                                        <div class="col-md-6 mb-1">
                                                            <i
                                                                class="fas fa-vial mr-2 text-primary"></i><?php echo $test_name; ?>
                                                        </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                            <?php endif; ?>

                                            <!-- Prescriptions -->
                                            <div class="mb-4">
                                                <h4 class="text-danger">Prescriptions</h4>
                                                <div class="border rounded p-3 bg-light">
                                                    <?php 
                                                    $has_prescriptions = false;
                                                    for ($i = 1; $i <= 7; $i++): 
                                                        $prescription_field = "mdr_prescription_$i";
                                                        if (!empty($row->$prescription_field)):
                                                            $has_prescriptions = true;
                                                    ?>
                                                    <div class="prescription-item mb-3 pb-3 border-bottom">
                                                        <h6 class="text-primary">Prescription <?php echo $i; ?></h6>
                                                        <div class="pl-3">
                                                            <?php echo htmlspecialchars_decode($row->$prescription_field); ?>
                                                        </div>
                                                    </div>
                                                    <?php 
                                                        endif;
                                                    endfor; 
                                                    
                                                    if (!$has_prescriptions && !empty($row->mdr_pat_prescr)):
                                                    ?>
                                                    <!-- Fallback to old prescription field -->
                                                    <div class="prescription-item">
                                                        <h6 class="text-primary">Prescription</h6>
                                                        <div class="pl-3">
                                                            <?php echo htmlspecialchars_decode($row->mdr_pat_prescr); ?>
                                                        </div>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <!-- Doctor Information -->
                                            <?php if (!empty($row->mdr_doctor_id)): ?>
                                            <div class="mb-4">
                                                <h4 class="text-info">Attending Medical Professional</h4>
                                                <div class="border rounded p-3 bg-light">
                                                    <?php
                                                    if (!empty($row->mdr_doctor_type)) {
                                                        // Use the stored doctor type
                                                        if ($row->mdr_doctor_type == 'doctor') {
                                                            $query = "SELECT doc_fname, doc_lname FROM his_docs WHERE doc_id = ?";
                                                            $table = "his_docs";
                                                            $type = "Medical Doctor";
                                                        } else {
                                                            $query = "SELECT ad_fname, ad_lname FROM his_admin WHERE ad_id = ?";
                                                            $table = "his_admin";
                                                            $type = "Administrator";
                                                        }
                                                        
                                                        $stmt = $mysqli->prepare($query);
                                                        $stmt->bind_param('i', $row->mdr_doctor_id);
                                                        $stmt->execute();
                                                        $result = $stmt->get_result();
                                                        
                                                        if ($doc_row = $result->fetch_object()) {
                                                            $fname_field = ($row->mdr_doctor_type == 'doctor') ? 'doc_fname' : 'ad_fname';
                                                            $lname_field = ($row->mdr_doctor_type == 'doctor') ? 'doc_lname' : 'ad_lname';
                                                            echo "Dr. " . $doc_row->$fname_field . " " . $doc_row->$lname_field;
                                                            echo " <small class='text-muted'>(" . $type . ")</small>";
                                                        } else {
                                                            echo "Medical Professional ID: " . $row->mdr_doctor_id . " <small class='text-muted'>(" . $type . " - Not Found)</small>";
                                                        }
                                                    } else {
                                                        // Fallback to searching both tables
                                                        $doctor_query = "SELECT doc_fname, doc_lname, 'doctor' as type FROM his_docs WHERE doc_id = ? 
                                                                        UNION 
                                                                        SELECT ad_fname, ad_lname, 'admin' as type FROM his_admin WHERE ad_id = ?";
                                                        $doctor_stmt = $mysqli->prepare($doctor_query);
                                                        $doctor_stmt->bind_param('ii', $row->mdr_doctor_id, $row->mdr_doctor_id);
                                                        $doctor_stmt->execute();
                                                        $doctor_result = $doctor_stmt->get_result();
                                                        
                                                        if ($doctor_row = $doctor_result->fetch_object()) {
                                                            $fname = ($doctor_row->type == 'doctor') ? $doctor_row->doc_fname : $doctor_row->ad_fname;
                                                            $lname = ($doctor_row->type == 'doctor') ? $doctor_row->doc_lname : $doctor_row->ad_lname;
                                                            $type = ($doctor_row->type == 'doctor') ? 'Medical Doctor' : 'Administrator';
                                                            
                                                            echo "Dr. " . $fname . " " . $lname;
                                                            echo " <small class='text-muted'>(" . $type . ")</small>";
                                                        } else {
                                                            echo "Medical Professional ID: " . $row->mdr_doctor_id;
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                        </div>
                                    </div> <!-- end col -->
                                </div>
                                <!-- end row -->

                            </div> <!-- end card-->
                        </div> <!-- end col-->
                    </div>
                    <!-- end row-->

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer Start -->
            <?php include('assets/inc/footer.php');?>
            <!-- end Footer -->

        </div>
        <?php }?>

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