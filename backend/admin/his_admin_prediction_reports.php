<?php
session_start();
include('assets/inc/config.php');
if (!isset($_SESSION['his_admin'])) {
    header("Location: index.php");
    exit();
}
include('assets/inc/head.php');
?>

<body>
    <div id="wrapper">
        <?php include("assets/inc/nav.php");?>
        <?php include("assets/inc/sidebar.php");?>

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="his_admin_dashboard.php">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="his_admin_ai_dashboard.php">AI
                                                Analytics</a></li>
                                        <li class="breadcrumb-item active">Prediction Reports</li>
                                    </ol>
                                </div>
                                <h4 class="page-title"><i class="fas fa-file-alt me-1"></i> AI Prediction Reports</h4>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Generate New Report</h5>
                                    <form id="reportForm">
                                        <div class="mb-3">
                                            <label class="form-label">Report Type</label>
                                            <select class="form-select" id="reportType">
                                                <option value="weekly">Weekly Forecast</option>
                                                <option value="monthly">Monthly Analysis</option>
                                                <option value="insurance">Insurance Insights</option>
                                                <option value="trends">Disease Trends</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Time Period</label>
                                            <input type="text" class="form-control" value="Next 30 Days" readonly>
                                        </div>
                                        <button type="button" class="btn btn-primary" onclick="generateReport()">
                                            <i class="fas fa-cogs me-1"></i> Generate Report
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Recent Reports</h5>
                                    <div class="list-group">
                                        <a href="#" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">Weekly Forecast Report</h6>
                                                <small>Today</small>
                                            </div>
                                            <p class="mb-1">Malaria cases predicted to increase by 15%</p>
                                            <small>PDF | 2.4 MB</small>
                                        </a>
                                        <a href="#" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">Monthly Analysis</h6>
                                                <small>2 days ago</small>
                                            </div>
                                            <p class="mb-1">Diabetes management program effectiveness</p>
                                            <small>PDF | 3.1 MB</small>
                                        </a>
                                        <a href="#" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">Insurance Risk Report</h6>
                                                <small>1 week ago</small>
                                            </div>
                                            <p class="mb-1">High-cost disease analysis for insurers</p>
                                            <small>PDF | 4.2 MB</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Export Options</h5>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <button class="btn btn-outline-primary w-100 mb-2">
                                                <i class="fas fa-file-pdf me-1"></i> Export as PDF
                                            </button>
                                        </div>
                                        <div class="col-md-3">
                                            <button class="btn btn-outline-success w-100 mb-2">
                                                <i class="fas fa-file-excel me-1"></i> Export as Excel
                                            </button>
                                        </div>
                                        <div class="col-md-3">
                                            <button class="btn btn-outline-info w-100 mb-2">
                                                <i class="fas fa-chart-bar me-1"></i> Export Charts
                                            </button>
                                        </div>
                                        <div class="col-md-3">
                                            <button class="btn btn-outline-secondary w-100 mb-2">
                                                <i class="fas fa-print me-1"></i> Print Report
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('assets/inc/footer.php');?>
        </div>
    </div>

    <script>
    function generateReport() {
        const reportType = document.getElementById('reportType').value;
        const button = event.target;
        const originalText = button.innerHTML;

        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Generating...';
        button.disabled = true;

        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;

            alert('Report generated successfully! The ' + reportType +
            ' report is now available for download.');

            // Add to recent reports
            const reportsList = document.querySelector('.list-group');
            const newReport = document.createElement('a');
            newReport.className = 'list-group-item list-group-item-action';
            newReport.href = '#';
            newReport.innerHTML = `
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1">${reportType.charAt(0).toUpperCase() + reportType.slice(1)} Report</h6>
                    <small>Just now</small>
                </div>
                <p class="mb-1">Generated by AI analytics engine</p>
                <small>PDF | ${Math.floor(Math.random() * 2 + 2)}.${Math.floor(Math.random() * 9)} MB</small>
            `;
            reportsList.prepend(newReport);
        }, 2000);
    }
    </script>
</body>

</html>