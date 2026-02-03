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
                                        <li class="breadcrumb-item active">Disease Trends</li>
                                    </ol>
                                </div>
                                <h4 class="page-title"><i class="fas fa-chart-line me-1"></i> Disease Trends Analysis
                                </h4>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Top Diseases This Month</h5>
                                    <canvas id="trendChart" height="250"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Seasonal Patterns</h5>
                                    <div id="seasonalData">
                                        <!-- Will be filled by JS -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Weekly Comparison</h5>
                                    <canvas id="weeklyChart" height="200"></canvas>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Disease Trends Chart
        new Chart(document.getElementById('trendChart'), {
            type: 'bar',
            data: {
                labels: ['Malaria', 'Flu', 'Diabetes', 'Hypertension', 'Pneumonia'],
                datasets: [{
                    label: 'Cases This Month',
                    data: [65, 42, 38, 45, 28],
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b']
                }]
            }
        });

        // Weekly Comparison Chart
        new Chart(document.getElementById('weeklyChart'), {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Current Month',
                    data: [45, 52, 48, 55],
                    borderColor: '#4e73df'
                }, {
                    label: 'Previous Month',
                    data: [38, 45, 40, 42],
                    borderColor: '#e74a3b'
                }]
            }
        });

        // Load seasonal data
        const seasonalData = [{
                disease: 'Malaria',
                season: 'Rainy',
                risk: 'High',
                cases: 65
            },
            {
                disease: 'Flu',
                season: 'Winter',
                risk: 'Medium',
                cases: 42
            },
            {
                disease: 'Diabetes',
                season: 'Year-round',
                risk: 'High',
                cases: 38
            }
        ];

        const container = document.getElementById('seasonalData');
        seasonalData.forEach(item => {
            const div = document.createElement('div');
            div.className = 'mb-3';
            div.innerHTML = `
                <h6>${item.disease}</h6>
                <div class="d-flex justify-content-between">
                    <span>Season: ${item.season}</span>
                    <span class="badge bg-${item.risk === 'High' ? 'danger' : 'warning'}">${item.risk} Risk</span>
                </div>
                <div class="progress mt-1" style="height: 5px;">
                    <div class="progress-bar" style="width: ${item.cases}%"></div>
                </div>
                <small class="text-muted">${item.cases} cases this month</small>
            `;
            container.appendChild(div);
        });
    });
    </script>
</body>

</html>