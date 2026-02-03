<?php
session_start();
include('assets/inc/config.php');

if(isset($_POST['add_patient_mdr']))
{
    $mdr_pat_name = $_POST['mdr_pat_name'];
    $mdr_pat_number = $_POST['mdr_pat_number'];
    $mdr_pat_adr = $_POST['mdr_pat_adr'];
    $mdr_pat_age = $_POST['mdr_pat_age'];
    $mdr_number = $_POST['mdr_number'];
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
    $mdr_pat_prescr = json_encode($prescriptions);

    $mdr_doctor_type = "doctor";
    
    //sql to insert captured values
    $query="INSERT INTO his_medical_records 
            (mdr_pat_name, mdr_pat_number, mdr_pat_adr, mdr_pat_age, mdr_number, 
             mdr_pat_ailment, mdr_doctor_notes, mdr_diagnosis, mdr_tests_prescribed, 
             mdr_prescription_1, mdr_prescription_2, mdr_prescription_3, 
             mdr_prescription_4, mdr_prescription_5, mdr_prescription_6, 
             mdr_prescription_7, mdr_doctor_id, mdr_doctor_type) 
            VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    
    $stmt = $mysqli->prepare($query);
    $rc=$stmt->bind_param('ssssssssssssssssis', 
        $mdr_pat_name, $mdr_pat_number, $mdr_pat_adr, $mdr_pat_age, $mdr_number,
        $mdr_pat_ailment, $mdr_doctor_notes, $mdr_diagnosis, $mdr_tests_prescribed,
        $prescriptions['prescription_1'], $prescriptions['prescription_2'], 
        $prescriptions['prescription_3'], $prescriptions['prescription_4'],
        $prescriptions['prescription_5'], $prescriptions['prescription_6'],
        $prescriptions['prescription_7'], $_SESSION['doc_id'], $mdr_doctor_type
    );
    $stmt->execute();
    
    if($stmt)
    {
        $success = "Patient Medical Record Submitted Successfully";
    }
    else {
        $err = "Please Try Again Or Try Later";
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
        $pat_number = $_GET['pat_number'];
        $ret="SELECT * FROM his_patients WHERE pat_number=?";
        $stmt= $mysqli->prepare($ret);
        $stmt->bind_param('s',$pat_number);
        $stmt->execute();
        $res=$stmt->get_result();
        while($row=$res->fetch_object()) {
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
                                        <li class="breadcrumb-item active">Examination & Diagnosis</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Patient Examination & Diagnosis</h4>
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
                                            <strong>Name:</strong>
                                            <?php echo $row->pat_fname . ' ' . $row->pat_lname; ?>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Age:</strong> <?php echo $row->pat_age; ?>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Patient Number:</strong> <?php echo $row->pat_number; ?>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Ailment:</strong> <?php echo $row->pat_ailment; ?>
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
                                    <h4 class="header-title">Examination & Diagnosis</h4>
                                    <form method="post">
                                        <!-- Hidden fields -->
                                        <input type="hidden" name="mdr_pat_name"
                                            value="<?php echo $row->pat_fname . ' ' . $row->pat_lname; ?>">
                                        <input type="hidden" name="mdr_pat_number"
                                            value="<?php echo $row->pat_number; ?>">
                                        <input type="hidden" name="mdr_pat_adr" value="<?php echo $row->pat_addr; ?>">
                                        <input type="hidden" name="mdr_pat_age" value="<?php echo $row->pat_age; ?>">
                                        <input type="hidden" name="mdr_pat_ailment"
                                            value="<?php echo $row->pat_ailment; ?>">

                                        <div class="form-row" style="display:none">
                                            <div class="form-group col-md-2">
                                                <?php 
                                                $length = 5;    
                                                $pres_no = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);
                                                ?>
                                                <label for="inputZip" class="col-form-label">Medical Record
                                                    Number</label>
                                                <input type="text" name="mdr_number" value="<?php echo $pres_no; ?>"
                                                    class="form-control" id="inputZip">
                                            </div>
                                        </div>

                                        <!-- Doctor's Notes -->
                                        <div class="form-group">
                                            <label for="mdr_doctor_notes" class="col-form-label">Doctor's Notes &
                                                Examination Findings</label>
                                            <textarea required="required" class="form-control" name="mdr_doctor_notes"
                                                id="doctor_notes" rows="4"
                                                placeholder="Enter examination findings, observations, and notes..."></textarea>
                                        </div>

                                        <!-- Diagnosis -->
                                        <div class="form-group">
                                            <label for="mdr_diagnosis" class="col-form-label">Diagnosis</label>
                                            <textarea required="required" class="form-control" name="mdr_diagnosis"
                                                id="diagnosis" rows="3" placeholder="Enter diagnosis..."></textarea>
                                        </div>

                                        <!-- Tests to be Conducted -->
                                        <div class="form-group">
                                            <label class="col-form-label">Tests to be Conducted</label>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="blood_test" id="blood_test">
                                                        <label class="custom-control-label" for="blood_test">Blood
                                                            Test</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="urine_test" id="urine_test">
                                                        <label class="custom-control-label" for="urine_test">Urine
                                                            Test</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="x_ray" id="x_ray">
                                                        <label class="custom-control-label" for="x_ray">X-Ray</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="ultrasound" id="ultrasound">
                                                        <label class="custom-control-label"
                                                            for="ultrasound">Ultrasound</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="ct_scan" id="ct_scan">
                                                        <label class="custom-control-label" for="ct_scan">CT
                                                            Scan</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="mri" id="mri">
                                                        <label class="custom-control-label" for="mri">MRI</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="ecg" id="ecg">
                                                        <label class="custom-control-label" for="ecg">ECG</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="endoscopy" id="endoscopy">
                                                        <label class="custom-control-label"
                                                            for="endoscopy">Endoscopy</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="biopsy" id="biopsy">
                                                        <label class="custom-control-label" for="biopsy">Biopsy</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="blood_pressure" id="blood_pressure">
                                                        <label class="custom-control-label" for="blood_pressure">Blood
                                                            Pressure</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="sugar_test" id="sugar_test">
                                                        <label class="custom-control-label" for="sugar_test">Sugar
                                                            Test</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="tests[]" value="other" id="other_test">
                                                        <label class="custom-control-label"
                                                            for="other_test">Other</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Prescriptions (7 textboxes with CKEditor) -->
                                        <div class="form-group">
                                            <label class="col-form-label">Prescriptions</label>

                                            <!-- Prescription 1 -->
                                            <div class="form-row mb-3">
                                                <div class="col-md-12">
                                                    <label for="prescription_1" class="col-form-label">Prescription
                                                        1</label>
                                                    <textarea class="form-control" name="mdr_pat_prescr_1"
                                                        placeholder="Medication, dosage, frequency, instructions..."
                                                        id="prescription_1" rows="3"></textarea>
                                                </div>
                                            </div>

                                            <!-- Prescription 2 -->
                                            <div class="form-row mb-3">
                                                <div class="col-md-12">
                                                    <label for="prescription_2" class="col-form-label">Prescription
                                                        2</label>
                                                    <textarea class="form-control" name="mdr_pat_prescr_2"
                                                        placeholder="Medication, dosage, frequency, instructions..."
                                                        id="prescription_2" rows="3"></textarea>
                                                </div>
                                            </div>

                                            <!-- Prescription 3 -->
                                            <div class="form-row mb-3">
                                                <div class="col-md-12">
                                                    <label for="prescription_3" class="col-form-label">Prescription
                                                        3</label>
                                                    <textarea class="form-control" name="mdr_pat_prescr_3"
                                                        placeholder="Medication, dosage, frequency, instructions..."
                                                        id="prescription_3" rows="3"></textarea>
                                                </div>
                                            </div>

                                            <!-- Prescription 4 -->
                                            <div class="form-row mb-3">
                                                <div class="col-md-12">
                                                    <label for="prescription_4" class="col-form-label">Prescription
                                                        4</label>
                                                    <textarea class="form-control" name="mdr_pat_prescr_4"
                                                        placeholder="Medication, dosage, frequency, instructions..."
                                                        id="prescription_4" rows="3"></textarea>
                                                </div>
                                            </div>

                                            <!-- Prescription 5 -->
                                            <div class="form-row mb-3">
                                                <div class="col-md-12">
                                                    <label for="prescription_5" class="col-form-label">Prescription
                                                        5</label>
                                                    <textarea class="form-control" name="mdr_pat_prescr_5"
                                                        placeholder="Medication, dosage, frequency, instructions..."
                                                        id="prescription_5" rows="3"></textarea>
                                                </div>
                                            </div>

                                            <!-- Prescription 6 -->
                                            <div class="form-row mb-3">
                                                <div class="col-md-12">
                                                    <label for="prescription_6" class="col-form-label">Prescription
                                                        6</label>
                                                    <textarea class="form-control" name="mdr_pat_prescr_6"
                                                        placeholder="Medication, dosage, frequency, instructions..."
                                                        id="prescription_6" rows="3"></textarea>
                                                </div>
                                            </div>

                                            <!-- Prescription 7 -->
                                            <div class="form-row mb-3">
                                                <div class="col-md-12">
                                                    <label for="prescription_7" class="col-form-label">Prescription
                                                        7</label>
                                                    <textarea class="form-control" name="mdr_pat_prescr_7"
                                                        placeholder="Medication, dosage, frequency, instructions..."
                                                        id="prescription_7" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="form-group">
                                            <button type="submit" name="add_patient_mdr"
                                                class="ladda-button btn btn-primary" data-style="expand-right">
                                                Save Examination & Diagnosis
                                            </button>

                                            <!-- Navigation Buttons -->
                                            <div class="btn-group ml-2">
                                                <a href="his_admin_patient_lab_test.php" class="btn btn-success">Send to
                                                    Lab</a>
                                                <!--<a href="his_admin_imaging.php?pat_number=<?php //echo $row->pat_number; ?>"
                                                    class="btn btn-info">Send to Imaging</a>
                                                <a href="his_admin_pharmacy.php?pat_number=<?php //echo $row->pat_number; ?>"
                                                    class="btn btn-warning">Send to Pharmacy</a>-->
                                                <a href="his_admin_billing_register.php?pat_number=<?php echo $row->pat_number; ?>"
                                                    class="btn btn-danger">Send to Billing</a>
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
        CKEDITOR.replace('prescription_1', secureConfig);
        CKEDITOR.replace('prescription_2', secureConfig);
        CKEDITOR.replace('prescription_3', secureConfig);
        CKEDITOR.replace('prescription_4', secureConfig);
        CKEDITOR.replace('prescription_5', secureConfig);
        CKEDITOR.replace('prescription_6', secureConfig);
        CKEDITOR.replace('prescription_7', secureConfig);
    }
    </script>
</body>

</html>