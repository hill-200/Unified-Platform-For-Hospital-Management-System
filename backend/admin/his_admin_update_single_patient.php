<!--Server side code to handle  Patient Registration-->
<?php
	session_start();
	include('assets/inc/config.php');
		if(isset($_POST['update_patient']))
		{
            $pat_id = $_GET['pat_id'];
			$pat_fname=$_POST['pat_fname'];
			$pat_lname=$_POST['pat_lname'];
			//$pat_number=$_POST['pat_number'];
            $pat_phone=$_POST['pat_phone'];
            $pat_type=$_POST['pat_type'];
            $pat_addr=$_POST['pat_addr'];
            $pat_age = $_POST['pat_age'];
            $pat_dob = $_POST['pat_dob'];
            $pat_ailment = $_POST['pat_ailment'];
            $pat_occupation = $_POST['pat_occupation'];
            $pat_gender = $_POST['pat_gedner'];
            $pat_IDCard = $_POST['pat_IDCard'];
            $guard_fname = $_POST['guard_fname'];
            $guard_lname = $_POST['guard_lname'];
            $guard_id = $_POST['guard_id'];
            $guard_phone = $_POST['guard_phone'];
            $kin_fname = $_POST['kin_fname'];
            $kin_lname = $_POST['kin_lname'];
            $kin_id = $_POST['kin_id'];
            $kin_phone = $_POST['kin_phone'];
            //sql to insert captured values
			$query="UPDATE  his_patients  SET pat_fname=?, pat_lname=?, pat_age=?, pat_dob=?, pat_phone=?, pat_type=?, pat_addr=?, pat_ailment=?, pat_occupation=?, pat_gender=?, pat_IDCard=?, guard_fname=?, guard_lname=?, guard_id=?, guard_phone=?, kin_fname=?, kin_lname=?, kin_id=?, kin_phone=? WHERE pat_id = ?";
			$stmt = $mysqli->prepare($query);
			$rc=$stmt->bind_param('ssssssssssssssssssssi', $pat_fname, $pat_lname, $pat_age, $pat_dob, $pat_phone, $pat_type, $pat_addr, $pat_ailment, $pat_id, $pat_occupation, $pat_gender, $pat_IDCard, $guard_fname, $guard_lname, $guard_id, $guard_phone, $kin_fname, $kin_lname, $kin_id, $kin_phone);
			$stmt->execute();
			/*
			*Use Sweet Alerts Instead Of This Fucked Up Javascript Alerts
			*echo"<script>alert('Successfully Created Account Proceed To Log In ');</script>";
			*/ 
			//declare a varible which will be passed to alert function
			if($stmt)
			{
				$success = "Patient Details Updated";
			}
			else {
				$err = "Please Try Again Or Try Later";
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
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Patients</a></li>
                                        <li class="breadcrumb-item active">Manage Patients</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Update Patient Details</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    <!-- Form row -->
                    <!--LETS GET DETAILS OF SINGLE PATIENT GIVEN THEIR ID-->
                    <?php
                            $pat_number=$_GET['pat_number'];
                            $ret="SELECT  * FROM his_patients WHERE pat_number=?";
                            $stmt= $mysqli->prepare($ret) ;
                            $stmt->bind_param('i',$pat_number);
                            $stmt->execute() ;//ok
                            $res=$stmt->get_result();
                            //$cnt=1;
                            while($row=$res->fetch_object())
                            {
                        ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Fill all fields</h4>
                                    <!--Add Patient Form-->
                                    <form method="post">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="inputEmail4" class="col-form-label">First Name</label>
                                                <input type="text" required="required"
                                                    value="<?php echo $row->pat_fname;?>" name="pat_fname"
                                                    class="form-control" id="inputEmail4"
                                                    placeholder="Patient's First Name">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="inputPassword4" class="col-form-label">Last Name</label>
                                                <input required="required" type="text"
                                                    value="<?php echo $row->pat_lname;?>" name="pat_lname"
                                                    class="form-control" id="inputPassword4"
                                                    placeholder="Patient`s Last Name">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="inputEmail4" class="col-form-label">Date Of Birth</label>
                                                <input type="text" required="required"
                                                    value="<?php echo $row->pat_dob;?>" name="pat_dob"
                                                    class="form-control" id="inputEmail4" placeholder="DD/MM/YYYY">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="inputPassword4" class="col-form-label">Age</label>
                                                <input required="required" type="text"
                                                    value="<?php echo $row->pat_age;?>" name="pat_age"
                                                    class="form-control" id="inputPassword4"
                                                    placeholder="Patient`s Age">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress" class="col-form-label">Address</label>
                                            <input required="required" type="text" value="<?php echo $row->pat_addr;?>"
                                                class="form-control" name="pat_addr" id="inputAddress"
                                                placeholder="Patient's Addresss">
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label for="inputCity" class="col-form-label">Mobile Number</label>
                                                <input required="required" type="text"
                                                    value="<?php echo $row->pat_phone;?>" name="pat_phone"
                                                    class="form-control" id="inputCity">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="inputCity" class="col-form-label">Ailment</label>
                                                <input required="required" type="text"
                                                    value="<?php echo $row->pat_ailment;?>" name="pat_ailment"
                                                    class="form-control" id="inputCity">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="inputState" class="col-form-label">Patient's Type</label>
                                                <select id="inputState" value="<?php echo $row->pat_type;?>"
                                                    required="required" name="pat_type" class="form-control">
                                                    <option>Choose</option>
                                                    <option value="InPatient">InPatient</option>
                                                    <option value="OutPatient">OutPatient</option>
                                                </select>
                                            </div>
                                            <!--<div class="form-group col-md-2" style="display:none">
                                                <?php 
                                                        /*$length = 5;    
                                                        $patient_number =  substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);
                                                    */
                                                        ?>
                                                <label for="inputZip" class="col-form-label">Patient Number</label>
                                                <input type="text" name="pat_number"
                                                    value="<?php //echo $patient_number;?>" class="form-control"
                                                    id="inputZip">
                                            </div>-->
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="pat_gender" class="col-form-label">Gender</label>
                                                <div class="mt-2">
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="male" name="pat_gender" value="Male"
                                                            class="custom-control-input"
                                                            <?php echo (isset($row->pat_gender) && $row->pat_gender == 'Male') ? 'checked' : ''; ?>
                                                            required>
                                                        <label class="custom-control-label" for="male">Male</label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="female" name="pat_gender" value="Female"
                                                            class="custom-control-input"
                                                            <?php echo (isset($row->pat_gender) && $row->pat_gender == 'Female') ? 'checked' : ''; ?>
                                                            required>
                                                        <label class="custom-control-label" for="female">Female</label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="other" name="pat_gender" value="Other"
                                                            class="custom-control-input"
                                                            <?php echo (isset($row->pat_gender) && $row->pat_gender == 'Other') ? 'checked' : ''; ?>
                                                            required>
                                                        <label class="custom-control-label" for="other">Other</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="pat_IDCard" class="col-form-label">ID</label>
                                                <input required="required" type="text"
                                                    value="<?php echo $row->pat_IDCard;?>" name="pat_IDCard"
                                                    class="form-control" id="pat_IDCard" placeholder="">
                                            </div>
                                        </div>
                                        <label for="" class="col-form-label">Guardian Details</label>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="guardFname" class="col-form-label">First Name</label>
                                                <input type="text" required="required" name="guard_fname"
                                                    class="form-control" value="<?php echo $row->guard_fname;?>"
                                                    id="guardFname" placeholder="">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="guardSname" class="col-form-label">Last Name</label>
                                                <input required="required" type="text" name="guard_lname"
                                                    class="form-control" id="guardSname"
                                                    value="<?php echo $row->guard_lname;?>" placeholder="">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="guardID" class="col-form-label">ID</label>
                                                <input type="text" required="required" name="guard_id"
                                                    class="form-control" id="guardID"
                                                    value="<?php echo $row->guard_id;?>" placeholder="">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="guardPhone" class="col-form-label">Phone Number</label>
                                                <input required="required" type="text" name="guard_phone"
                                                    class="form-control" id="guardPhone"
                                                    value="<?php echo $row->guard_phone;?>" placeholder="">
                                            </div>
                                        </div>

                                        <label for="" class="col-form-label">Next Of Kin Details</label>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="kinFname" class="col-form-label">First Name</label>
                                                <input type="text" required="required" name="kin_fname"
                                                    class="form-control" id="kinFname"
                                                    value="<?php echo $row->kin_fname;?>" placeholder="">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="kinSname" class="col-form-label">Last Name</label>
                                                <input required="required" type="text" name="kin_lname"
                                                    class="form-control" id="kinSname"
                                                    value="<?php echo $row->kin_lname;?>" placeholder="">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="kinID" class="col-form-label">ID</label>
                                                <input type="text" required="required" name="kin_id"
                                                    class="form-control" id="kinID" value="<?php echo $row->kin_id;?>"
                                                    placeholder="">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="kinPhone" class="col-form-label">Phone Number</label>
                                                <input required="required" type="text" name="kin_phone"
                                                    class="form-control" id="kinPhone"
                                                    value="<?php echo $row->kin_phone;?>" placeholder="">
                                            </div>
                                        </div>

                                        <button type="submit" name="update_patient" class="ladda-button btn btn-success"
                                            data-style="expand-right">Update Patient</button>

                                    </form>
                                    <!--End Patient Form-->
                                </div> <!-- end card-body -->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>
                    <?php  }?>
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