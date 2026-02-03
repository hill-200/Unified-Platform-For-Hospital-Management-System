<?php
session_start();
include('assets/inc/config.php');

if(isset($_POST['update_patient_mdr']))
{
    $mdr_number = $_POST['mdr_number'];
    
    // Basic patient info
    $mdr_pat_adr = $_POST['mdr_pat_adr'];
    $mdr_pat_age = $_POST['mdr_pat_age'];
    $mdr_pat_ailment = $_POST['mdr_pat_ailment'];
    
    // New fields for examination and diagnosis
    $mdr_doctor_notes = $_POST['mdr_doctor_notes'];
    $mdr_diagnosis = $_POST['mdr_diagnosis'];
    
    // Get tests to be conducted (checkboxes)
    $tests_prescribed = [];
    if(isset($_POST['tests'])) {
        $tests_prescribed = $_POST['tests'];
    }
    $mdr_tests_prescribed = json_encode($tests_prescribed);
    
    // Get prescriptions (7 textboxes)
    $prescriptions = [];
    for($i = 1; $i <= 7; $i++) {
        $prescriptions["prescription_$i"] = $_POST["mdr_pat_prescr_$i"] ?? '';
    }

    // Update query with all new fields
    $query = "UPDATE his_medical_records SET 
                mdr_pat_adr = ?, 
                mdr_pat_age = ?, 
                mdr_pat_ailment = ?,
                mdr_doctor_notes = ?,
                mdr_diagnosis = ?,
                mdr_tests_prescribed = ?,
                mdr_prescription_1 = ?,
                mdr_prescription_2 = ?,
                mdr_prescription_3 = ?,
                mdr_prescription_4 = ?,
                mdr_prescription_5 = ?,
                mdr_prescription_6 = ?,
                mdr_prescription_7 = ?,
                mdr_doctor_id = ?,
                mdr_doctor_type = 'doctor'
              WHERE mdr_number = ?";
    
    $stmt = $mysqli->prepare($query);
    $rc = $stmt->bind_param('sssssssssssssis', 
        $mdr_pat_adr, 
        $mdr_pat_age, 
        $mdr_pat_ailment,
        $mdr_doctor_notes,
        $mdr_diagnosis,
        $mdr_tests_prescribed,
        $prescriptions['prescription_1'],
        $prescriptions['prescription_2'],
        $prescriptions['prescription_3'],
        $prescriptions['prescription_4'],
        $prescriptions['prescription_5'],
        $prescriptions['prescription_6'],
        $prescriptions['prescription_7'],
        $_SESSION['doc_id'],
        $mdr_number
    );
    $stmt->execute();
    
    if($stmt)
    {
        $success = "Patient Medical Record Updated Successfully";
    }
    else {
        $err = "Please Try Again Or Try Later. Error: " . $stmt->error;
    }
}
?>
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
        <?php
        $mdr_number = $_GET['mdr_number'];
        $ret = "SELECT * FROM his_medical_records WHERE mdr_number = ?";
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('s', $mdr_number);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if($row = $res->fetch_object()) {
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
                                        <li class="breadcrumb-item active">Update Examination & Diagnosis</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Update Patient Examination & Diagnosis</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <!-- Patient Information -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Patient Information</h4>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>Name:</strong> <?php echo $row->mdr_pat_name; ?>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Age:</strong> <?php echo $row->mdr_pat_age; ?>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Patient Number:</strong> <?php echo $row->mdr_pat_number; ?>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Record Number:</strong> <?php echo $row->mdr_number; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Examination Form -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Update Examination & Diagnosis</h4>
                                    <form method="post">
                                        <!-- Hidden field for record number -->
                                        <input type="hidden" name="mdr_number" value="<?php echo $row->mdr_number; ?>">

                                        <!-- Basic Patient Info -->
                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label for="mdr_pat_adr" class="col-form-label">Patient Address</label>
                                                <input required type="text" name="mdr_pat_adr" class="form-control"
                                                    value="<?php echo htmlspecialchars($row->mdr_pat_adr); ?>"
                                                    id="mdr_pat_adr">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="mdr_pat_age" class="col-form-label">Patient Age</label>
                                                <input required type="text" name="mdr_pat_age" class="form-control"
                                                    value="<?php echo htmlspecialchars($row->mdr_pat_age); ?>"
                                                    id="mdr_pat_age">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="mdr_pat_ailment" class="col-form-label">Patient
                                                    Ailment</label>
                                                <input required type="text" name="mdr_pat_ailment" class="form-control"
                                                    value="<?php echo htmlspecialchars($row->mdr_pat_ailment); ?>"
                                                    id="mdr_pat_ailment">
                                            </div>
                                        </div>
                                        <hr>

                                        <!-- Doctor's Notes -->
                                        <div class="form-group">
                                            <label for="mdr_doctor_notes" class="col-form-label">Doctor's Notes &
                                                Examination Findings</label>
                                            <textarea class="form-control" name="mdr_doctor_notes" id="doctor_notes"
                                                rows="4"
                                                placeholder="Enter examination findings, observations, and notes..."><?php echo htmlspecialchars($row->mdr_doctor_notes ?? ''); ?></textarea>
                                        </div>

                                        <!-- Diagnosis -->
                                        <div class="form-group">
                                            <label for="mdr_diagnosis" class="col-form-label">Diagnosis</label>
                                            <textarea class="form-control" name="mdr_diagnosis" id="diagnosis" rows="3"
                                                placeholder="Enter diagnosis..."><?php echo htmlspecialchars($row->mdr_diagnosis ?? ''); ?></textarea>
                                        </div>

                                        <!-- Tests to be Conducted -->
                                        <div class="form-group">
                                            <label class="col-form-label">Tests to be Conducted</label>
                                            <div class="row">
                                                <?php
                                                $test_options = [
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
                                                    'other' => 'Other'
                                                ];
                                                
                                                $chunk_size = ceil(count($test_options) / 4);
                                                $test_chunks = array_chunk($test_options, $chunk_size, true);
                                                
                                                foreach ($test_chunks as $chunk): ?>
                                                <div class="col-md-3">
                                                    <?php foreach ($chunk as $value => $label): ?>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="<?php echo $value; ?>"
                                                            id="<?php echo $value; ?>"
                                                            <?php echo in_array($value, $tests_prescribed) ? 'checked' : ''; ?>>
                                                        <label class="custom-control-label" for="<?php echo $value; ?>">
                                                            <?php echo $label; ?>
                                                        </label>
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <!-- Prescriptions (7 textboxes with CKEditor) -->
                                        <div class="form-group">
                                            <label class="col-form-label">Prescriptions</label>

                                            <?php for($i = 1; $i <= 7; $i++): 
                                                $prescription_field = "mdr_prescription_$i";
                                                $prescription_value = !empty($row->$prescription_field) ? $row->$prescription_field : '';
                                            ?>
                                            <!-- Prescription <?php echo $i; ?> -->
                                            <div class="form-row mb-3">
                                                <div class="col-md-12">
                                                    <label for="prescription_<?php echo $i; ?>"
                                                        class="col-form-label">Prescription <?php echo $i; ?></label>
                                                    <textarea class="form-control"
                                                        name="mdr_pat_prescr_<?php echo $i; ?>"
                                                        placeholder="Medication, dosage, frequency, instructions..."
                                                        id="prescription_<?php echo $i; ?>"
                                                        rows="3"><?php echo htmlspecialchars($prescription_value); ?></textarea>
                                                </div>
                                            </div>
                                            <?php endfor; ?>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="form-group">
                                            <button type="submit" name="update_patient_mdr"
                                                class="ladda-button btn btn-warning" data-style="expand-right">
                                                Update Examination & Diagnosis
                                            </button>

                                            <!-- Navigation Buttons -->
                                            <div class="btn-group ml-2">
                                                <a href="his_admin_patient_lab_test.php" class="btn btn-success">Send to
                                                    Lab</a>
                                                <a href="his_admin_billing_register.php?pat_number=<?php echo $row->mdr_pat_number; ?>"
                                                    class="btn btn-danger">Send to Billing</a>
                                                <a href="his_admin_manage_medical_record.php"
                                                    class="btn btn-secondary">Back to Records</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- container -->
            </div> <!-- content -->

            <!-- Footer Start -->
            <?php include('assets/inc/footer.php');?>
            <!-- end Footer -->
        </div>
        <?php } ?>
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

    <!-- Use the latest LTS version from CDN -->
    <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
    <script type="text/javascript">
    if (typeof CKEDITOR !== 'undefined') {
        var secureConfig = {
            // Security-focused configuration
            allowedContent: {
                $1: {
                    // Only allow safe elements for medical content
                    elements: 'p,br,strong,em,u,ol,ul,li',
                    attributes: [],
                    styles: [],
                    classes: []
                }
            },
            // Remove dangerous plugins
            removePlugins: 'exportpdf,iframe,forms,flash,scayt,contextmenu,wsc,elementspath,resize',
            // Basic medical formatting toolbar
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline']
                },
                {
                    name: 'lists',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'tools',
                    items: ['RemoveFormat']
                }
            ],
            // Remove unnecessary buttons
            removeButtons: 'Strike,Subscript,Superscript,Anchor,Font,FontSize,Styles,Link,Unlink',
            // Force secure paste handling
            forcePasteAsPlainText: true,
            pasteFilter: 'plain-text',
            // Disable file upload/browser
            filebrowserUploadUrl: null,
            filebrowserBrowseUrl: null,
            // Auto-format paragraphs
            autoParagraph: true,
            // Remove extra formatting
            removeFormatAttributes: true,
            // Height for prescription fields
            height: 100,
            // Extra security
            basicEntities: true,
            entities: false,
            // Disable auto-embedding of media
            embed_provider: ''
        };

        // Apply to all editors
        CKEDITOR.replace('doctor_notes', secureConfig);
        CKEDITOR.replace('diagnosis', secureConfig);
        <?php for($i = 1; $i <= 7; $i++): ?>
        CKEDITOR.replace('prescription_<?php echo $i; ?>', secureConfig);
        <?php endfor; ?>
    }
    </script>
</body>

</html>