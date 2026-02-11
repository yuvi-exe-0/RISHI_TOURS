<?php
require_once '../config/config.php';

// Enforce Admin Role
require_login();
if (!is_admin()) {
    redirect('index.php');
}

$page_title = 'Reports & Analytics';
$user = get_current_user();

// Fetch Data for Reports

// 1. Bookings by Month (Last 6 months)
$months = [];
$booking_counts = [];
$revenue_data = [];

for ($i = 5; $i >= 0; $i--) {
    $date = date('Y-m', strtotime("-$i months"));
    $month_name = date('M Y', strtotime("-$i months"));
    
    // Count bookings
    $count = db_select_one("SELECT COUNT(*) as count FROM bookings WHERE DATE_FORMAT(created_at, '%Y-%m') = ?", [$date])['count'];
    
    // Sum revenue (confirmed only)
    $revenue = db_select_one("SELECT SUM(total_price) as total FROM bookings WHERE DATE_FORMAT(created_at, '%Y-%m') = ? AND status='confirmed'", [$date])['total'];
    
    $months[] = $month_name;
    $booking_counts[] = $count;
    $revenue_data[] = $revenue ? $revenue : 0;
}

// 2. Bookings by Type (Package vs Custom/Others could be inferred but we don't store distinct type column easily, checking package_id)
$pkg_bookings = db_select_one("SELECT COUNT(*) as count FROM bookings WHERE package_id IS NOT NULL")['count'];
$custom_bookings = db_select_one("SELECT COUNT(*) as count FROM bookings WHERE package_id IS NULL")['count'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #212529; color: white; }
        .sidebar .nav-link { color: rgba(255,255,255,.8); padding: 0.8rem 1rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background: rgba(255,255,255,.1); }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column flex-shrink-0 p-3" style="width: 260px;">
        <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-4 fw-bold">Rishi Admin</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item"><a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="manage-bookings.php" class="nav-link"><i class="fas fa-calendar-check me-2"></i> Bookings</a></li>
            <li class="nav-item"><a href="manage-packages.php" class="nav-link"><i class="fas fa-box-open me-2"></i> Packages</a></li>
            <li class="nav-item"><a href="manage-hotels.php" class="nav-link"><i class="fas fa-hotel me-2"></i> Hotels</a></li>
            <li class="nav-item"><a href="manage-vehicles.php" class="nav-link"><i class="fas fa-car me-2"></i> Vehicles</a></li>
            <li class="nav-item"><a href="manage-users.php" class="nav-link"><i class="fas fa-users me-2"></i> Users</a></li>
            <li class="nav-item"><a href="reports.php" class="nav-link active"><i class="fas fa-chart-line me-2"></i> Reports</a></li>
            <li class="nav-item"><a href="settings.php" class="nav-link"><i class="fas fa-cogs me-2"></i> Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Reports & Analytics</h2>
        
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Booking Trends (Last 6 Months)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="bookingsChart"></canvas>
                    </div>
                </div>
            </div>
             <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Booking Distribution</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="distributionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Revenue Overview</h5>
            </div>
             <div class="card-body">
                <canvas id="revenueChart" height="80"></canvas>
            </div>
        </div>

    </div>
</div>

<script>
    // Bookings Chart
    const ctxBookings = document.getElementById('bookingsChart').getContext('2d');
    new Chart(ctxBookings, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Number of Bookings',
                data: <?php echo json_encode($booking_counts); ?>,
                borderColor: '#0d6efd',
                tension: 0.1,
                fill: true,
                backgroundColor: 'rgba(13, 110, 253, 0.1)'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // Distribution Chart
    const ctxDist = document.getElementById('distributionChart').getContext('2d');
    new Chart(ctxDist, {
        type: 'doughnut',
        data: {
            labels: ['Packages', 'Custom/Other'],
            datasets: [{
                data: [<?php echo $pkg_bookings; ?>, <?php echo $custom_bookings; ?>],
                backgroundColor: ['#198754', '#ffc107'],
            }]
        },
        options: {
            responsive: true
        }
    });
    
    // Revenue Chart
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Revenue (₹)',
                data: <?php echo json_encode($revenue_data); ?>,
                backgroundColor: '#dc3545',
            }]
        },
        options: {
            responsive: true,
             scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
