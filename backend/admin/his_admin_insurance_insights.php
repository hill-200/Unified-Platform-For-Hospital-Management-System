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
                                        <li class="breadcrumb-item active">Insurance Insights</li>
                                    </ol>
                                </div>
                                <h4 class="page-title"><i class="fas fa-shield-alt me-1"></i> Insurance Risk Insights
                                </h4>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Cost Analysis by Disease</h5>
                                    <canvas id="costChart" height="250"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Savings Opportunities</h5>
                                    <div id="savingsList">
                                        <div class="alert alert-success">
                                            <h6>Malaria Prevention</h6>
                                            <p class="mb-1">Potential Savings: $15,000/month</p>
                                            <small class="text-muted">ROI: 450%</small>
                                        </div>
                                        <div class="alert alert-info">
                                            <h6>Diabetes Management</h6>
                                            <p class="mb-1">Potential Savings: $22,000/month</p>
                                            <small class="text-muted">ROI: 280%</small>
                                        </div>
                                        <div class="alert alert-warning">
                                            <h6>Hypertension Screening</h6>
                                            <p class="mb-1">Potential Savings: $18,000/month</p>
                                            <small class="text-muted">ROI: 320%</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Risk Pool Analysis</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Age Group</th>
                                                    <th>High Risk Diseases</th>
                                                    <th>Avg. Cost/Month</th>
                                                    <th>Prevention ROI</th>
                                                    <th>Recommendation</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>50-65</td>
                                                    <td>Hypertension, Diabetes</td>
                                                    <td>$2,400</td>
                                                    <td>320%</td>
                                                    <td>Regular screening program</td>
                                                </tr>
                                                <tr>
                                                    <td>30-45</td>
                                                    <td>Diabetes, Arthritis</td>
                                                    <td>$1,800</td>
                                                    <td>280%</td>
                                                    <td>Lifestyle counseling</td>
                                                </tr>
                                                <tr>
                                                    <td>0-10</td>
                                                    <td>Malaria, Pneumonia</td>
                                                    <td>$450</td>
                                                    <td>450%</td>
                                                    <td>Vaccination & prevention</td>
                                                </tr>
                                            </tbody>
                                        </table>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    new Chart(document.getElementById('costChart'), {
        type: 'doughnut',
        data: {
            labels: ['Diabetes', 'Hypertension', 'Malaria', 'Flu', 'Other'],
            datasets: [{
                data: [42, 38, 15, 22, 18],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b']
            }]
        }
    });
    </script>
</body>

</html>