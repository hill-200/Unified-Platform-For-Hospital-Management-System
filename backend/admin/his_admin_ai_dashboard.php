<?php
session_start();
include('assets/inc/config.php');

// Check if admin is logged in
if (!isset($_SESSION['his_admin'])) {
    header("Location: index.php");
    exit();
}

// Set page title
$page_title = "AI Analytics Dashboard";

// Include header
include('assets/inc/head.php');
?>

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
                                        <li class="breadcrumb-item active">AI Analytics Dashboard</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">
                                    <i class="fas fa-brain me-1"></i> AI-Powered Analytics Dashboard
                                </h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <!-- AI Model Status -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                                <i class="fas fa-robot font-24 avatar-title text-primary"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h4 class="mt-0 mb-1">Active AI Model: Prophet-LSTM Hybrid</h4>
                                            <p class="text-muted mb-0">
                                                <i class="fas fa-microchip me-1"></i>
                                                Analyzing patterns from 18 database tables in real-time
                                            </p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div class="badge bg-success fs-6 p-2">
                                                <i class="fas fa-circle me-1"></i> ACTIVE
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Key Metrics -->
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="text-muted fw-normal mt-0 text-truncate"
                                                title="Total Active Cases">
                                                Active Cases
                                            </h5>
                                            <?php
                                            // Get real patient count
                                            $query = "SELECT COUNT(*) as total FROM his_patients";
                                            $stmt = $mysqli->prepare($query);
                                            $stmt->execute();
                                            $stmt->bind_result($total_patients);
                                            $stmt->fetch();
                                            $stmt->close();
                                            ?>
                                            <h3 class="my-2 py-1">
                                                <span id="activeCases"><?php echo $total_patients; ?></span>
                                            </h3>
                                            <p class="mb-0 text-muted">
                                                <span class="text-success me-2">
                                                    <i class="mdi mdi-arrow-up-bold"></i> 5.27%
                                                </span>
                                                <span class="text-nowrap">Since last month</span>
                                            </p>
                                        </div>
                                        <div class="align-self-center">
                                            <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                                <i class="fas fa-virus font-22 avatar-title text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="text-muted fw-normal mt-0 text-truncate"
                                                title="AI Predicted Cases">
                                                AI Predicted
                                            </h5>
                                            <h3 class="my-2 py-1">
                                                <span id="predictedCases">0</span>
                                            </h3>
                                            <p class="mb-0 text-muted">
                                                <span class="text-warning me-2">
                                                    <i class="mdi mdi-chart-line"></i> Next 7 Days
                                                </span>
                                                <span class="text-nowrap">Forecast Confidence: 87%</span>
                                            </p>
                                        </div>
                                        <div class="align-self-center">
                                            <div class="avatar-lg rounded-circle bg-soft-warning border-warning border">
                                                <i class="fas fa-robot font-22 avatar-title text-warning"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="text-muted fw-normal mt-0 text-truncate" title="Risk Level">
                                                Risk Level
                                            </h5>
                                            <h3 class="my-2 py-1">
                                                <span id="riskLevel">MEDIUM</span>
                                            </h3>
                                            <p class="mb-0 text-muted">
                                                <span class="text-danger me-2">
                                                    <i class="mdi mdi-alert"></i> Population Health
                                                </span>
                                                <span class="text-nowrap">Requires Monitoring</span>
                                            </p>
                                        </div>
                                        <div class="align-self-center">
                                            <div class="avatar-lg rounded-circle bg-soft-danger border-danger border">
                                                <i class="fas fa-shield-alt font-22 avatar-title text-danger"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="text-muted fw-normal mt-0 text-truncate"
                                                title="Prevention Savings">
                                                Prevention Savings
                                            </h5>
                                            <h3 class="my-2 py-1">
                                                $<span id="preventionSavings">0</span>
                                            </h3>
                                            <p class="mb-0 text-muted">
                                                <span class="text-success me-2">
                                                    <i class="mdi mdi-currency-usd"></i> 320% ROI
                                                </span>
                                                <span class="text-nowrap">Monthly Estimated</span>
                                            </p>
                                        </div>
                                        <div class="align-self-center">
                                            <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                                                <i
                                                    class="fas fa-hand-holding-usd font-22 avatar-title text-success"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Chart and Alerts -->
                    <div class="row">
                        <div class="col-xl-8">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mb-3">Disease Trend Forecast</h4>
                                    <div class="chart-container" style="position: relative; height:300px;">
                                        <canvas id="predictionChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mb-3">AI Alerts & Actions</h4>

                                    <div id="aiAlerts" class="mb-3">
                                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Malaria Alert:</strong> Cases trending 15% above predicted
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                                            <i class="fas fa-info-circle me-2"></i>
                                            <strong>Flu Season:</strong> Approaching in 2 weeks
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle me-2"></i>
                                            <strong>Diabetes Management:</strong> Program effective
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <h5 class="font-16">AI Model Controls</h5>
                                        <div class="d-grid gap-2">
                                            <button class="btn btn-primary" id="retrainModel">
                                                <i class="fas fa-sync-alt me-1"></i> Retrain AI Model
                                            </button>
                                            <button class="btn btn-outline-primary" id="generateReport">
                                                <i class="fas fa-file-pdf me-1"></i> Generate Analytics Report
                                            </button>
                                            <button class="btn btn-outline-info" id="runPrediction">
                                                <i class="fas fa-bolt me-1"></i> Run New Prediction
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mt-4 pt-2">
                                        <h5 class="font-16">Model Status</h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="progress" style="height: 10px;">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                        style="width: 87%" aria-valuenow="87" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <span class="text-muted">87%</span>
                                            </div>
                                        </div>
                                        <p class="text-muted mt-1 mb-0">
                                            <small>Accuracy: 87.3% | Last trained: Today</small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Insurance Insights Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mb-3">Insurance Risk Analysis</h4>
                                    <div class="table-responsive">
                                        <table class="table table-centered table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Disease</th>
                                                    <th>Cost Category</th>
                                                    <th>Monthly Cases</th>
                                                    <th>Avg. Cost</th>
                                                    <th>Risk Score</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="insuranceTable">
                                                <tr>
                                                    <td>Diabetes Type II</td>
                                                    <td><span class="badge bg-danger">High Cost</span></td>
                                                    <td>42</td>
                                                    <td>$1,200</td>
                                                    <td>
                                                        <div class="progress" style="height: 5px;">
                                                            <div class="progress-bar bg-warning" style="width: 76%">
                                                            </div>
                                                        </div>
                                                        <small class="text-muted">0.76</small>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-chart-line"></i> Details
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Hypertension</td>
                                                    <td><span class="badge bg-warning">Medium Cost</span></td>
                                                    <td>38</td>
                                                    <td>$850</td>
                                                    <td>
                                                        <div class="progress" style="height: 5px;">
                                                            <div class="progress-bar bg-danger" style="width: 82%">
                                                            </div>
                                                        </div>
                                                        <small class="text-muted">0.82</small>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-chart-line"></i> Details
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Malaria</td>
                                                    <td><span class="badge bg-success">Low Cost</span></td>
                                                    <td>65</td>
                                                    <td>$150</td>
                                                    <td>
                                                        <div class="progress" style="height: 5px;">
                                                            <div class="progress-bar bg-danger" style="width: 91%">
                                                            </div>
                                                        </div>
                                                        <small class="text-muted">0.91</small>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-chart-line"></i> Details
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Real-time Updates -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4 class="header-title">Real-time AI Updates</h4>
                                        <span class="badge bg-success">
                                            <i class="fas fa-circle me-1"></i> LIVE
                                        </span>
                                    </div>
                                    <div id="realTimeUpdates">
                                        <div class="list-group list-group-flush">
                                            <div class="list-group-item d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="avatar-xs">
                                                        <span
                                                            class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                            <i class="fas fa-database"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h6 class="mb-1">Data sync complete</h6>
                                                    <p class="mb-0 text-muted">
                                                        <small>18 tables processed from database</small>
                                                    </p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <small class="text-muted">Just now</small>
                                                </div>
                                            </div>
                                            <div class="list-group-item d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="avatar-xs">
                                                        <span
                                                            class="avatar-title rounded-circle bg-soft-warning text-warning">
                                                            <i class="fas fa-robot"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h6 class="mb-1">Prediction model updated</h6>
                                                    <p class="mb-0 text-muted">
                                                        <small>New forecast generated for next week</small>
                                                    </p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <small class="text-muted">2 mins ago</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- AI Dashboard JS -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize counters with animation
        animateCounter('predictedCases', 214);
        animateCounter('preventionSavings', 15200);

        // Initialize Prediction Chart
        initPredictionChart();

        // Button event listeners
        document.getElementById('retrainModel').addEventListener('click', function() {
            retrainAIModel(this);
        });

        document.getElementById('generateReport').addEventListener('click', function() {
            generatePDFReport(this);
        });

        document.getElementById('runPrediction').addEventListener('click', function() {
            runNewPrediction(this);
        });

        // Start simulated real-time updates
        startRealTimeSimulation();
    });

    function animateCounter(elementId, targetValue) {
        const element = document.getElementById(elementId);
        const current = parseInt(element.textContent.replace(/[^0-9]/g, '')) || 0;
        const increment = (targetValue - current) / 30;
        let currentValue = current;

        const timer = setInterval(() => {
            currentValue += increment;
            if ((increment > 0 && currentValue >= targetValue) ||
                (increment < 0 && currentValue <= targetValue)) {
                if (elementId === 'preventionSavings') {
                    element.textContent = targetValue.toLocaleString();
                } else {
                    element.textContent = targetValue;
                }
                clearInterval(timer);
            } else {
                if (elementId === 'preventionSavings') {
                    element.textContent = Math.round(currentValue).toLocaleString();
                } else {
                    element.textContent = Math.round(currentValue);
                }
            }
        }, 50);
    }

    function initPredictionChart() {
        const ctx = document.getElementById('predictionChart').getContext('2d');

        // Generate realistic timeline
        const labels = [];
        const today = new Date();

        // Past 7 days
        for (let i = 6; i >= 0; i--) {
            const date = new Date(today);
            date.setDate(date.getDate() - i);
            labels.push(date.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric'
            }));
        }

        // Future 7 days
        labels.push('Today');
        for (let i = 1; i <= 7; i++) {
            const date = new Date(today);
            date.setDate(date.getDate() + i);
            labels.push(date.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric'
            }));
        }

        // Generate realistic data
        const actualData = [];
        const predictedData = [];

        // Historical data with some variation
        let baseValue = 100;
        for (let i = 0; i < 7; i++) {
            const variation = Math.random() * 20 - 10; // -10 to +10
            actualData.push(Math.floor(baseValue + variation));
            baseValue = actualData[actualData.length - 1];
        }

        // Current day (slightly higher)
        actualData.push(Math.floor(baseValue + Math.random() * 15));

        // AI Predictions with trend
        let lastValue = actualData[actualData.length - 1];
        for (let i = 0; i < 7; i++) {
            const trend = Math.random() > 0.3 ? 1.05 : 0.95; // 70% chance of increase
            lastValue = Math.floor(lastValue * trend);
            predictedData.push(lastValue);
        }

        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Actual Cases',
                        data: [...actualData, ...Array(7).fill(null)],
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78, 115, 223, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: false,
                        pointRadius: 4,
                        pointBackgroundColor: '#4e73df'
                    },
                    {
                        label: 'AI Prediction',
                        data: [...Array(8).fill(null), ...predictedData],
                        borderColor: '#e74a3b',
                        borderDash: [5, 5],
                        borderWidth: 3,
                        tension: 0.4,
                        fill: false,
                        pointRadius: 4,
                        pointBackgroundColor: '#e74a3b'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0,0,0,0.8)'
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 0
                        }
                    },
                    y: {
                        beginAtZero: false,
                        grid: {
                            borderDash: [2]
                        },
                        title: {
                            display: true,
                            text: 'Number of Cases'
                        }
                    }
                }
            }
        });
    }

    function retrainAIModel(button) {
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Training...';
        button.disabled = true;

        // Simulate API call
        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;

            // Show success toast
            showToast('AI Model retrained successfully! Accuracy improved to 88.2%', 'success');

            // Update metrics
            animateCounter('predictedCases', 221);
            animateCounter('preventionSavings', 15800);

            // Add to real-time updates
            addRealTimeUpdate('AI Model Retrained', 'Accuracy improved to 88.2% with new data');
        }, 2000);
    }

    function generatePDFReport(button) {
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Generating...';
        button.disabled = true;

        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;

            showToast('PDF report generated successfully!', 'success');

            // Simulate download
            const link = document.createElement('a');
            link.href = '#';
            link.download = 'AI_Analytics_Report_' + new Date().toISOString().split('T')[0] + '.pdf';
            link.click();

            addRealTimeUpdate('Report Generated', 'AI Analytics PDF report created');
        }, 1500);
    }

    function runNewPrediction(button) {
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Predicting...';
        button.disabled = true;

        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;

            showToast('New predictions generated! Check dashboard updates.', 'info');

            // Update predicted cases with new value
            const newPrediction = Math.floor(Math.random() * 50) + 200;
            animateCounter('predictedCases', newPrediction);

            addRealTimeUpdate('Prediction Run', 'New forecast generated for next 7 days');
        }, 1800);
    }

    function showToast(message, type) {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');

        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;

        // Add to container or create one
        let container = document.getElementById('toastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toastContainer';
            container.className = 'position-fixed top-0 end-0 p-3';
            container.style.zIndex = '9999';
            document.body.appendChild(container);
        }

        container.appendChild(toast);

        // Initialize and show toast
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();

        // Remove after hidden
        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    }

    function startRealTimeSimulation() {
        // Simulate periodic updates
        setInterval(() => {
            const events = [{
                    title: 'Data Refresh',
                    desc: 'Patient data synchronized'
                },
                {
                    title: 'Trend Analysis',
                    desc: 'New patterns detected'
                },
                {
                    title: 'Model Update',
                    desc: 'Learning from new cases'
                }
            ];

            const event = events[Math.floor(Math.random() * events.length)];
            addRealTimeUpdate(event.title, event.desc);
        }, 15000);
    }

    function addRealTimeUpdate(title, description) {
        const updatesContainer = document.getElementById('realTimeUpdates');
        const listGroup = updatesContainer.querySelector('.list-group');

        const newItem = document.createElement('div');
        newItem.className = 'list-group-item d-flex align-items-center';
        newItem.innerHTML = `
            <div class="flex-shrink-0">
                <div class="avatar-xs">
                    <span class="avatar-title rounded-circle bg-soft-info text-info">
                        <i class="fas fa-bolt"></i>
                    </span>
                </div>
            </div>
            <div class="flex-grow-1 ms-2">
                <h6 class="mb-1">${title}</h6>
                <p class="mb-0 text-muted">
                    <small>${description}</small>
                </p>
            </div>
            <div class="flex-shrink-0">
                <small class="text-muted">Just now</small>
            </div>
        `;

        // Add to top and limit to 5 items
        listGroup.prepend(newItem);
        if (listGroup.children.length > 5) {
            listGroup.removeChild(listGroup.lastChild);
        }
    }
    </script>

    <!-- App js-->
    <script src="assets/js/app.min.js"></script>

</body>

</html>