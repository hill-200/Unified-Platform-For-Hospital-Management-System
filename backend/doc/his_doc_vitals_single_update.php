<!--Server side code to handle  Patient Registration-->
<?php
session_start();
include('assets/inc/config.php');

if(isset($_POST['update_vitals']))
{
    $vital_id = $_POST['vit_id']; // Get the vital record ID
    $vit_number = $_POST['vit_number'];
    $vit_pat_number = $_POST['vit_pat_number'];
    $vit_body_temp = $_POST['vit_body_temp'];
    $vit_heartpulse = $_POST['vit_heartpulse'];
    $vit_resprate = $_POST['vit_resprate'];
    $vit_bloodpress = $_POST['vit_bloodpress'];
    
    // Validate that we have a vital ID
    if(empty($vital_id)) {
        $err = "Vital record ID is required for update.";
    } else {
        // Check if patient exists and get pat_id
        $ret = "SELECT pat_id FROM his_patients WHERE pat_number = ?"; 
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('s', $vit_pat_number);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if($res->num_rows > 0) {
            $patient = $res->fetch_assoc();
            $vit_pat_id = $patient['pat_id'];
            
            // UPDATE query instead of INSERT
            $query = "UPDATE his_vitals SET                    
                                                 
                        vit_bodytemp = ?, 
                        vit_heartpulse = ?, 
                        vit_resprate = ?, 
                        vit_bloodpress = ?                        
                      WHERE vit_id = ? AND vit_pat_id =? AND vit_number=?";
            
            $stmt = $mysqli->prepare($query);
            
            if($stmt) {
                // FIXED: Added vital_id as the last parameter
                    $rc = $stmt->bind_param('ssssiis',                    
                                         
                    $vit_body_temp, 
                    $vit_heartpulse, 
                    $vit_resprate, 
                    $vit_bloodpress,
                    $vital_id,
                    $vit_pat_id,   
                    $vit_number// WHERE condition
                );
                
                if($stmt->execute()) {
                    $success = "Patient Vitals Updated Successfully";                
                } else {
                    $err = "Please Try Again Or Try Later";
                }
            } else {
                $err = "Please Try Again Or Try Later";
            }
        } else {
            $err = "Patient Number Does Not Exist.";
        }
    }
}
?>
<!--End Server Side-->
<!--End Patient Registration-->
<!DOCTYPE html>
<html lang="en">

<!--Head-->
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
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Vitals</a></li>
                                        <li class="breadcrumb-item active">Manage Vitals</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Update Vital Details</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    <!-- Form row -->
                    <!--LETS GET DETAILS OF SINGLE PATIENT GIVEN THEIR ID-->

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Fill all fields</h4>
                                    <!--Update Vitals Form-->
                                    <?php
                                    $id = $_GET['id'];
                                    $ret = "SELECT * FROM his_vitals WHERE vit_id=?"; // FIXED: Changed 'id' to 'vit_id'
                                    $stmt = $mysqli->prepare($ret);
                                    $stmt->bind_param('i', $id);
                                    $stmt->execute();
                                    $res = $stmt->get_result();

                                    if($row = $res->fetch_object()) {
                                    ?>
                                    <form method="post">
                                        <!-- Hidden field for vital record ID -->
                                        <input type="hidden" name="vit_id" value="<?php echo $row->vit_id; ?>">

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="vit_pat_number" class="col-form-label">Patient
                                                    Number</label>
                                                <input required type="text" name="vit_pat_number" class="form-control"
                                                    id="vit_pat_number"
                                                    value="<?php echo htmlspecialchars($row->vit_pat_number); ?>"
                                                    placeholder="Enter patient number">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="vit_body_temp" class="col-form-label">Body Temperature
                                                    (°C)</label>
                                                <input required type="number" step="0.1" name="vit_body_temp"
                                                    class="form-control" id="vit_body_temp"
                                                    value="<?php echo htmlspecialchars($row->vit_bodytemp); ?>"
                                                    placeholder="e.g., 36.5">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="vit_heartpulse" class="col-form-label">Heart Pulse
                                                    (BPM)</label>
                                                <input required type="number" name="vit_heartpulse" class="form-control"
                                                    id="vit_heartpulse"
                                                    value="<?php echo htmlspecialchars($row->vit_heartpulse); ?>"
                                                    placeholder="e.g., 72">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="vit_resprate" class="col-form-label">Respiratory Rate
                                                    (bpm)</label>
                                                <input required type="number" name="vit_resprate" class="form-control"
                                                    id="vit_resprate"
                                                    value="<?php echo htmlspecialchars($row->vit_resprate); ?>"
                                                    placeholder="e.g., 16">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="vit_bloodpress" class="col-form-label">Blood Pressure
                                                    (mmHg)</label>
                                                <input required type="text" name="vit_bloodpress" class="form-control"
                                                    id="vit_bloodpress"
                                                    value="<?php echo htmlspecialchars($row->vit_bloodpress); ?>"
                                                    placeholder="e.g., 120/80">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-2" style="display:none">
                                                <label for="vit_number" class="col-form-label">Vital Number</label>
                                                <input type="text" name="vit_number"
                                                    value="<?php echo htmlspecialchars($row->vit_number); ?>"
                                                    class="form-control" id="vit_number">
                                            </div>
                                        </div>

                                        <button type="submit" name="update_vitals" class="ladda-button btn btn-primary"
                                            data-style="expand-right">
                                            Update Vitals
                                        </button>
                                    </form>

                                    <?php } else { ?>
                                    <?php $err= "Vital record not found." ?>
                                    <?php } ?>
                                    <!--End Patient Form-->
                                </div> <!-- end card-body -->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>
                    <!-- end row -->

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

    <!-- App js-->
    <script src="assets/js/app.min.js"></script>

    <!-- Loading buttons js -->
    <script src="assets/libs/ladda/spin.js"></script>
    <script src="assets/libs/ladda/ladda.js"></script>

    <!-- Buttons init js-->
    <script src="assets/js/pages/loading-btn.init.js"></script>

</body>

</html>