<!--Server side code to handle  Patient Registration-->
<?php
	session_start();
	include('assets/inc/config.php');
		if(isset($_POST['add_patient_lab_result']))
		{
			$lab_pat_name = $_POST['lab_pat_name'];
			$lab_pat_ailment = $_POST['lab_pat_ailment'];
            $lab_pat_number  = $_POST['lab_pat_number'];
            $lab_pat_tests = $_POST['lab_pat_tests'];
            $lab_number  = $_GET['lab_number'];
            $lab_pat_results = $_POST['lab_pat_results'];
            //$pres_ins = $_POST['pres_ins'];
            //$pres_pat_ailment = $_POST['pres_pat_ailment'];
            //sql to insert captured values
			$query="UPDATE   his_laboratory  SET lab_pat_name=?, lab_pat_ailment=?, lab_pat_number=?, lab_pat_tests=?, lab_pat_results=? WHERE  lab_number = ? ";
			$stmt = $mysqli->prepare($query);
			$rc=$stmt->bind_param('ssssss', $lab_pat_name, $lab_pat_ailment, $lab_pat_number, $lab_pat_tests, $lab_pat_results, $lab_number);
			$stmt->execute();
			/*
			*Use Sweet Alerts Instead Of This Fucked Up Javascript Alerts
			*echo"<script>alert('Successfully Created Account Proceed To Log In ');</script>";
			*/ 
			//declare a varible which will be passed to alert function
			if($stmt)
			{
				$success = "Patient Laboratory Results Addded";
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
        <?php
                $lab_number = $_GET['lab_number'];
                $ret="SELECT  * FROM his_laboratory WHERE lab_number=?";
                $stmt= $mysqli->prepare($ret) ;
                $stmt->bind_param('s',$lab_number);
                $stmt->execute() ;//ok
                $res=$stmt->get_result();
                //$cnt=1;
                while($row=$res->fetch_object())
                {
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
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Laboratory</a></li>
                                        <li class="breadcrumb-item active">Submit Lab Result</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Submit Lab Result</h4>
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

                                            <div class="form-group col-md-6">
                                                <label for="inputEmail4" class="col-form-label">Patient Name</label>
                                                <input type="text" required="required" readonly name="lab_pat_name"
                                                    value="<?php echo $row->lab_pat_name;?>" class="form-control"
                                                    id="inputEmail4" placeholder="Patient's First Name">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="inputPassword4" class="col-form-label">Patient
                                                    Ailment</label>
                                                <input required="required" type="text" readonly name="lab_pat_ailment"
                                                    value="<?php echo $row->lab_pat_ailment;?>" class="form-control"
                                                    id="inputPassword4" placeholder="Patient`s Last Name">
                                            </div>

                                        </div>

                                        <div class="form-row">

                                            <div class="form-group col-md-12">
                                                <label for="inputEmail4" class="col-form-label">Patient Number</label>
                                                <input type="text" required="required" readonly name="lab_pat_number"
                                                    value="<?php echo $row->lab_pat_number;?>" class="form-control"
                                                    id="inputEmail4" placeholder="DD/MM/YYYY">
                                            </div>


                                        </div>


                                        <hr>


                                        <div class="form-group">
                                            <label for="inputAddress" class="col-form-label">Laboratory Tests</label>
                                            <textarea required="required" type="text" class="form-control"
                                                name="lab_pat_tests"
                                                id="editor"><?php echo strip_tags($row->lab_pat_tests);?></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress" class="col-form-label">Laboratory Result</label>
                                            <textarea required="required" type="text" class="form-control"
                                                name="lab_pat_results" id="editor1"></textarea>
                                        </div>

                                        <button type="submit" name="add_patient_lab_result"
                                            class="ladda-button btn btn-success" data-style="expand-right">Submit
                                            Laboratory Result</button>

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
        <?php }?>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->


    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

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
            autoParagraph: false,
            enterMode: CKEDITOR.ENTER_BR, // Pressing Enter creates <br> instead of <p>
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
        CKEDITOR.replace('editor', secureConfig);
        CKEDITOR.replace('editor1', secureConfig);
    }
    </script>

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