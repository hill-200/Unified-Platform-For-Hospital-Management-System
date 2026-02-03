<!--Server side code to handle  Patient Registration-->
<?php
	session_start();
	include('assets/inc/config.php');

        // Get patient details from URL or session
        $pat_id = $_GET['pat_id'] ?? $_SESSION['doc_billing_patient_id'] ?? null;
        $pat_number = $_GET['pat_number'] ?? $_SESSION['doc_billing_patient_number'] ?? null;

        // Fetch patient details
        $patient = null;
        if ($pat_id) {
            $query = "SELECT * FROM his_patients WHERE pat_id = ?";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param('i', $pat_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $patient = $result->fetch_assoc();
            
            // Store in session for future use
            $_SESSION['doc_billing_patient_id'] = $pat_id;
            $_SESSION['doc_billing_patient_number'] = $patient['pat_number'];
        }		
if(isset($_POST['submit_billing']))
{
    // Use patient from session to prevent errors
    $pat_id = $_SESSION['doc_billing_patient_id'] ?? null;
    $pat_number = $_SESSION['doc_billing_patient_number'] ?? null;
    
    if(!$pat_id) {
        $err = "Patient not selected. Please select a patient first.";
    } else {
        $bill_number = $_POST['bill_number'];
        $payment_mode = $_POST['payment_mode'];
        $insurance_scheme = $_POST['insurance_scheme'];
        $insurance_id = $_POST['insurance_id'];
        $insurance_company = $_POST['insurance_company'];
        $status = $_POST['status'];
        $total_amount = floatval($_POST['total_amount']);
        $amount_paid = floatval($_POST['amount_paid']);
        
        // Validate amount paid is not greater than total amount
        if($amount_paid > $total_amount){
            $err = "Amount paid cannot be greater than total amount. Please check the amounts.";
        } else {            
            $balance_due = $total_amount - $amount_paid;            
            $process_stage = $_POST['process_stage'];
            $item_code = $_POST['item_code'];
            $description = $_POST['description'];
            $quantity = intval($_POST['quantity']);
            $unit_price = floatval($_POST['unit_price']);
            $total_price = floatval($_POST['total_price']);
            $category = $_POST['category'];
            $service_date = $_POST['service_date'];
            
            // Convert to JSON
            $bill_item = [
                'item_code' => $item_code,
                'description' => $description,
                'quantity' => $quantity,
                'unit_price' => $unit_price,
                'total_price' => $total_price,
                'category' => $category,
                'service_date' => $service_date,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $bill_items = json_encode([$bill_item]);
            
            //sql to insert captured values
            $query = "INSERT INTO his_billings (pat_id, pat_number, bill_number, payment_mode, insurance_scheme, insurance_id, insurance_company, status, total_amount, amount_paid, balance_due, bill_items, process_stage) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = $mysqli->prepare($query);
            
            // Use correct data types in bind_param            
            $rc = $stmt->bind_param('isssssssdddsd', 
                $pat_id, $pat_number, $bill_number, $payment_mode, $insurance_scheme, 
                $insurance_id, $insurance_company, $status, $total_amount, $amount_paid, 
                $balance_due, $bill_items, $process_stage
            );
            
            if($stmt->execute()) {
                $success = "Billing Details Submitted Successfully";
                // Clear session after successful submission
                unset($_SESSION['billing_patient_id']);
                unset($_SESSION['billing_patient_number']);
                // Redirect to billing page
                header("Location: his_doc_billing_view.php");
                exit();
            } else {
                $err = "Please Try Again Or Try Later";
            }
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
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Billing</a></li>
                                        <li class="breadcrumb-item active">Add Billing</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Submit Billing Details</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    <!-- Form row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Fill all fields</h4>
                                    <!--Add Patient Form-->
                                    <form method="post">
                                        <div class="form-row">
                                            <!-- Hidden patient fields -->
                                            <!--<input type="hidden" name="pat_id"
                                                value="<?php //echo htmlspecialchars($pat_id); ?>">
                                            <input type="hidden" name="pat_number"
                                                value="<?php //echo htmlspecialchars($pat_number); ?>">-->
                                            <div class="form-group col-md-6">
                                                <label for="pat_number" class="col-form-label">Patient
                                                    Number</label>
                                                <input required="required" type="text" class="form-control"
                                                    value="<?php echo htmlspecialchars($pat_number); ?>" id="pat_number"
                                                    placeholder="">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="payment_mode" class="col-form-label">Payment Mode</label>
                                                <select id="payment_mode" required="required" name="payment_mode"
                                                    class="form-control">
                                                    <option>Choose</option>
                                                    <option value="Insurance">Insurance</option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="Mobile Money">Mobile Money</option>
                                                    <option value="Bank">Bank</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="insurance_id" class="col-form-label">Insurance ID</label>
                                                <input type="text" required="required" name="insurance_id"
                                                    class="form-control" id="insurance_id" placeholder="">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="insurance_company" class="col-form-label">Insurance
                                                    Company</label>
                                                <input required="required" type="text" name="insurance_company"
                                                    class="form-control" id="insurance_company" placeholder="">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="insurance_scheme" class="col-form-label">Insurance
                                                    Scheme</label>
                                                <input required="required" type="text" name="insurance_scheme"
                                                    class="form-control" id="insurance_scheme"
                                                    placeholder="eg. Jubilee Insurance, Britam Insurance">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="select" class="col-form-label">Status</label>
                                                <select id="select" name="status" class="form-control">
                                                    <option>Choose Status</option>
                                                    <option value="Draft">Draft</option>
                                                    <option value="Pending">Pending</option>
                                                    <option value="Partially Paid">Partially Paid</option>
                                                    <option value="Completed">Completed</option>
                                                    <option value="Cancelled">Cancelled</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="total_amount" class="col-form-label">Total Amount</label>
                                            <input required="required" type="number" step="0.01" min="0"
                                                class="form-control" name="total_amount" id="total_amount"
                                                placeholder="0.00">
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="amount_paid" class="col-form-label">Amount Paid</label>
                                                <input required="required" type="number" step="0.01" min="0"
                                                    name="amount_paid" class="form-control" id="amount_paid"
                                                    placeholder="0.00">
                                            </div>
                                            <!--<div class="form-group col-md-4">
                                                <label for="balance_due" class="col-form-label">Balance Due</label>
                                                <input required="required" type="number" step="0.01"
                                                    class="form-control" name="balance_due" id="balance_due"
                                                    placeholder="0.00" readonly>
                                            </div>-->
                                            <div class="form-group col-md-6">
                                                <label for="process_stage" class="col-form-label">Process Stage</label>
                                                <select id="process_stage" required="required" name="process_stage"
                                                    class="form-control">
                                                    <option>Choose</option>
                                                    <option value="Registration">Registration</option>
                                                    <option value="Triage">Triage</option>
                                                    <option value="Consultation">Consultation</option>
                                                    <option value="Lab">Lab</option>
                                                    <option value="Billed">Billed</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2" style="display:none">
                                                <?php 
                                                        $length = 5;    
                                                        $bill_number =  substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);
                                                    ?>
                                                <label for="bill_number" class="col-form-label">Bill Number</label>
                                                <input type="text" name="bill_number" value="<?php echo $bill_number;?>"
                                                    class="form-control" id="bill_number">
                                            </div>
                                        </div>

                                        <label for="" class="col-form-label"><strong>Bill Items</strong></label>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="item_code" class="col-form-label">Item Code</label>
                                                <input type="text" required="required" name="item_code"
                                                    class="form-control" id="item_code"
                                                    placeholder="eg. LAB-078, MED-045, PROC-156, ER-001, WARD-101">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="description" class="col-form-label">Description</label>
                                                <input required="required" type="text" name="description"
                                                    class="form-control" id="description"
                                                    placeholder="eg. Doctor Consultation Fee">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="quantity" class="col-form-label">Quantity</label>
                                                <input type="text" required="required" name="quantity"
                                                    class="form-control" id="quantity" placeholder="">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="unit_price" class="col-form-label">Unit Price</label>
                                                <input required="required" type="text" name="unit_price"
                                                    class="form-control" id="unit_price" placeholder="">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label for="total_price" class="col-form-label">Total Price</label>
                                                <input type="text" required="required" name="total_price"
                                                    class="form-control" id="total_price" placeholder="">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="category" class="col-form-label">Category</label>
                                                <select id="category" required="required" name="category"
                                                    class="form-control">
                                                    <option>Choose</option>
                                                    <option value="Consultation">Consultation</option>
                                                    <option value="Pharmacy">Pharmacy</option>
                                                    <option value="Accomodation">Accomodation</option>
                                                    <option value="Laboratory">Laboratory</option>
                                                    <option value="Surgery">Surgery</option>
                                                    <option value="Maternity Package">Maternity Package</option>
                                                    <option value="Radiology">Radiology</option>
                                                    <option value="Procedure">Procedure</option>
                                                    <option value="Emergency">Emergency</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="service_date" class="col-form-label">Service Date</label>
                                                <input required="required" type="date" name="service_date"
                                                    class="form-control" id="service_date"
                                                    value="<?php echo date('Y-m-d'); ?>">
                                            </div>
                                        </div>

                                        <button type="submit" name="submit_billing" class="ladda-button btn btn-primary"
                                            data-style="expand-right">Submit Billing</button>

                                    </form>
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