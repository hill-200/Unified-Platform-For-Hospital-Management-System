<!--Server side code to handle  Patient Registration-->
<?php
	session_start();
	include('assets/inc/config.php');
	if(isset($_POST['update_billing']))
{
    $pat_id = $_POST['pat_id'];			
    $pat_number = $_POST['pat_number'];
    $bill_number = $_POST['bill_number'];
    $payment_mode = $_POST['payment_mode'];
    $insurance_scheme = $_POST['insurance_scheme'];
    $insurance_id = $_POST['insurance_id'];
    $insurance_company = $_POST['insurance_company'];
    $status = $_POST['status'];
    $total_amount = floatval($_POST['total_amount']);
    $amount_paid = floatval($_POST['amount_paid']);
    
    // FIXED: Proper null coalescing with type casting
    $totalAmount = floatval($_POST['total_amount']) ?? 0;
    $amountPaid = floatval($_POST['amount_paid']) ?? 0;
    
    // Validate amount paid is not greater than total amount
    if($amountPaid > $totalAmount){
        $err = "Amount paid cannot be greater than total amount. Please check the amounts.";
    } else {
        $balance_due = $totalAmount - $amountPaid;            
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
        
        // FIXED: SQL query - removed billing_number if it doesn't exist, added id
        $query = "UPDATE his_billings SET payment_mode=?, insurance_scheme=?, insurance_id=?, insurance_company=?, status=?, total_amount=?, amount_paid=?, balance_due=?, bill_items=?, process_stage=? WHERE pat_id=? AND pat_number=? AND id=?";
        $stmt = $mysqli->prepare($query);
        
        // FIXED: Correct parameter order and data types
        // Assuming you have $id from GET/POST for the billing record ID
        $id = $_POST['id'] ?? $_GET['id'] ?? null;
        
        if(!$id) {
            $err = "Billing record ID is required for update.";
        } else {
            // FIXED: Correct bind_param types and order
            // 'ssssssddssiis' - matches the SET and WHERE clauses
            $rc = $stmt->bind_param('sssssdddssisi', 
                // SET clause parameters (10)
                $payment_mode,           // s
                $insurance_scheme,       // s  
                $insurance_id,           // s
                $insurance_company,      // s
                $status,                 // s
                $total_amount,           // d (decimal)
                $amount_paid,            // d (decimal)
                $balance_due,            // d (decimal)
                $bill_items,             // s (JSON string)
                $process_stage,          // s
                // WHERE clause parameters (3)
                $pat_id,                 // i (integer)
                $pat_number,             // s (string)
                $id                      // i (integer)
            );
            if($stmt->execute()) {
                $success = "Billing Details Updated Successfully";
                // Optionally redirect
                // header("Location: his_admin_view_billings.php");
                // exit();
            } else {
                $err = "Please Try Again Or Try Later.";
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
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Billings</a></li>
                                        <li class="breadcrumb-item active">Manage Billings</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Update Billing Details</h4>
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
                                    <!--Add Patient Form-->
                                    <?php
                                    $id = $_GET['id'];
                                    $ret = "SELECT * FROM his_billings WHERE id=?";
                                    $stmt = $mysqli->prepare($ret);
                                    $stmt->bind_param('i', $id);
                                    $stmt->execute();
                                    $res = $stmt->get_result();

                                    if($row = $res->fetch_object()) {
                                        // Decode the JSON bill_items
                                        $bill_items = json_decode($row->bill_items, true);
                                        $first_item = $bill_items[0] ?? [];
                                    ?>
                                    <form method="post">
                                        <!-- Hidden fields for identification -->
                                        <input type="hidden" name="id" value="<?php echo $row->id; ?>">
                                        <input type="hidden" name="pat_id" value="<?php echo $row->pat_id; ?>">
                                        <input type="hidden" name="pat_number" value="<?php echo $row->pat_number; ?>">
                                        <input type="hidden" name="bill_number"
                                            value="<?php echo $row->bill_number; ?>">

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="payment_mode" class="col-form-label">Payment Mode</label>
                                                <select id="payment_mode" required="required" name="payment_mode"
                                                    class="form-control">
                                                    <option value="">Choose</option>
                                                    <option value="Insurance"
                                                        <?php echo ($row->payment_mode == 'Insurance') ? 'selected' : ''; ?>>
                                                        Insurance</option>
                                                    <option value="Cash"
                                                        <?php echo ($row->payment_mode == 'Cash') ? 'selected' : ''; ?>>
                                                        Cash</option>
                                                    <option value="Mobile Money"
                                                        <?php echo ($row->payment_mode == 'Mobile Money') ? 'selected' : ''; ?>>
                                                        Mobile Money</option>
                                                    <option value="Bank"
                                                        <?php echo ($row->payment_mode == 'Bank') ? 'selected' : ''; ?>>
                                                        Bank</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="insurance_scheme" class="col-form-label">Insurance
                                                    Scheme</label>
                                                <input required="required" type="text" name="insurance_scheme"
                                                    class="form-control"
                                                    value="<?php echo htmlspecialchars($row->insurance_scheme); ?>"
                                                    id="insurance_scheme" placeholder="">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="insurance_id" class="col-form-label">Insurance ID</label>
                                                <input type="text" required="required" name="insurance_id"
                                                    class="form-control"
                                                    value="<?php echo htmlspecialchars($row->insurance_id); ?>"
                                                    id="insurance_id" placeholder="">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="insurance_company" class="col-form-label">Insurance
                                                    Company</label>
                                                <input required="required" type="text" name="insurance_company"
                                                    class="form-control"
                                                    value="<?php echo htmlspecialchars($row->insurance_company); ?>"
                                                    id="insurance_company" placeholder="">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="select" class="col-form-label">Status</label>
                                                <select id="select" required="required" name="status"
                                                    class="form-control">
                                                    <option value="">Choose</option>
                                                    <option value="Draft"
                                                        <?php echo ($row->status == 'Draft') ? 'selected' : ''; ?>>Draft
                                                    </option>
                                                    <option value="Pending"
                                                        <?php echo ($row->status == 'Pending') ? 'selected' : ''; ?>>
                                                        Pending</option>
                                                    <option value="Partially Paid"
                                                        <?php echo ($row->status == 'Partially Paid') ? 'selected' : ''; ?>>
                                                        Partially Paid</option>
                                                    <option value="Completed"
                                                        <?php echo ($row->status == 'Completed') ? 'selected' : ''; ?>>
                                                        Completed</option>
                                                    <option value="Cancelled"
                                                        <?php echo ($row->status == 'Cancelled') ? 'selected' : ''; ?>>
                                                        Cancelled</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="total_amount" class="col-form-label">Total Amount</label>
                                                <input required="required" value="<?php echo $row->total_amount; ?>"
                                                    type="number" step="0.01" min="0" class="form-control"
                                                    name="total_amount" id="total_amount" placeholder="0.00">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="amount_paid" class="col-form-label">Amount Paid</label>
                                                <input required="required" value="<?php echo $row->amount_paid; ?>"
                                                    type="number" step="0.01" min="0" name="amount_paid"
                                                    class="form-control" id="amount_paid" placeholder="0.00">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="process_stage" class="col-form-label">Process Stage</label>
                                                <select id="process_stage" required="required" name="process_stage"
                                                    class="form-control">
                                                    <option value="">Choose</option>
                                                    <option value="Registration"
                                                        <?php echo ($row->process_stage == 'Registration') ? 'selected' : ''; ?>>
                                                        Registration</option>
                                                    <option value="Triage"
                                                        <?php echo ($row->process_stage == 'Triage') ? 'selected' : ''; ?>>
                                                        Triage</option>
                                                    <option value="Consultation"
                                                        <?php echo ($row->process_stage == 'Consultation') ? 'selected' : ''; ?>>
                                                        Consultation</option>
                                                    <option value="Lab"
                                                        <?php echo ($row->process_stage == 'Lab') ? 'selected' : ''; ?>>
                                                        Lab</option>
                                                    <option value="Billed"
                                                        <?php echo ($row->process_stage == 'Billed') ? 'selected' : ''; ?>>
                                                        Billed</option>
                                                </select>
                                            </div>
                                        </div>

                                        <label for="" class="col-form-label">Bill Items</label>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="item_code" class="col-form-label">Item Code</label>
                                                <input type="text"
                                                    value="<?php echo htmlspecialchars($first_item['item_code'] ?? ''); ?>"
                                                    required="required" name="item_code" class="form-control"
                                                    id="item_code"
                                                    placeholder="LAB-078, MED-045, PROC-156, ER-001, WARD-101">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="description" class="col-form-label">Description</label>
                                                <input required="required"
                                                    value="<?php echo htmlspecialchars($first_item['description'] ?? ''); ?>"
                                                    type="text" name="description" class="form-control" id="description"
                                                    placeholder="">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="quantity" class="col-form-label">Quantity</label>
                                                <input type="number"
                                                    value="<?php echo $first_item['quantity'] ?? ''; ?>"
                                                    required="required" name="quantity" class="form-control"
                                                    id="quantity" placeholder="" min="1">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="unit_price" class="col-form-label">Unit Price</label>
                                                <input required="required"
                                                    value="<?php echo $first_item['unit_price'] ?? ''; ?>" type="number"
                                                    step="0.01" min="0" name="unit_price" class="form-control"
                                                    id="unit_price" placeholder="0.00">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label for="total_price" class="col-form-label">Total Price</label>
                                                <input type="number" step="0.01" required="required"
                                                    value="<?php echo $first_item['total_price'] ?? ''; ?>"
                                                    name="total_price" class="form-control" id="total_price"
                                                    placeholder="0.00" readonly>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="category" class="col-form-label">Category</label>
                                                <select id="category" required="required" name="category"
                                                    class="form-control">
                                                    <option value="">Choose</option>
                                                    <option value="Consultation"
                                                        <?php echo (($first_item['category'] ?? '') == 'Consultation') ? 'selected' : ''; ?>>
                                                        Consultation</option>
                                                    <option value="Pharmacy"
                                                        <?php echo (($first_item['category'] ?? '') == 'Pharmacy') ? 'selected' : ''; ?>>
                                                        Pharmacy</option>
                                                    <option value="Accomodation"
                                                        <?php echo (($first_item['category'] ?? '') == 'Accomodation') ? 'selected' : ''; ?>>
                                                        Accomodation</option>
                                                    <option value="Laboratory"
                                                        <?php echo (($first_item['category'] ?? '') == 'Laboratory') ? 'selected' : ''; ?>>
                                                        Laboratory</option>
                                                    <option value="Surgery"
                                                        <?php echo (($first_item['category'] ?? '') == 'Surgery') ? 'selected' : ''; ?>>
                                                        Surgery</option>
                                                    <option value="Maternity Package"
                                                        <?php echo (($first_item['category'] ?? '') == 'Maternity Package') ? 'selected' : ''; ?>>
                                                        Maternity Package</option>
                                                    <option value="Radiology"
                                                        <?php echo (($first_item['category'] ?? '') == 'Radiology') ? 'selected' : ''; ?>>
                                                        Radiology</option>
                                                    <option value="Procedure"
                                                        <?php echo (($first_item['category'] ?? '') == 'Procedure') ? 'selected' : ''; ?>>
                                                        Procedure</option>
                                                    <option value="Emergency"
                                                        <?php echo (($first_item['category'] ?? '') == 'Emergency') ? 'selected' : ''; ?>>
                                                        Emergency</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="service_date" class="col-form-label">Service Date</label>
                                                <input required="required" type="date" name="service_date"
                                                    class="form-control" id="service_date"
                                                    value="<?php echo $first_item['service_date'] ?? ''; ?>">
                                            </div>
                                        </div>

                                        <button type="submit" name="update_billing" class="ladda-button btn btn-primary"
                                            data-style="expand-right">
                                            Update Billing
                                        </button>
                                    </form>

                                    <?php } else { ?>
                                    <?php $err = "Billing record not found."?>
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