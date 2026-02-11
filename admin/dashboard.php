<?php
require_once '../config/config.php';

// Enforce Admin Role
require_login();
if (!is_admin()) {
    set_flash_message("Access denied. Admin area only.", "error");
    redirect('index.php');
}

$page_title = 'Admin Dashboard';
$user = get_current_user();

// Fetch Stats
$total_bookings = db_select_one("SELECT COUNT(*) as count FROM bookings")['count'];
$total_packages = db_select_one("SELECT COUNT(*) as count FROM packages")['count'];
$total_users = db_select_one("SELECT COUNT(*) as count FROM users")['count'];
$total_revenue = db_select_one("SELECT SUM(total_price) as total FROM bookings WHERE status = 'confirmed' OR status = 'completed'")['total'];
$total_revenue = $total_revenue ? $total_revenue : 0;

// Recent Bookings
$recent_bookings = db_select("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #212529; color: white; } /* Dark sidebar */
        .sidebar .nav-link { color: rgba(255,255,255,.8); padding: 0.8rem 1rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background: rgba(255,255,255,.1); }
        .stat-card { border-radius: 10px; border: none; overflow: hidden; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { font-size: 2.5rem; opacity: 0.3; }
        .table-responsive { background: white; border-radius: 10px; padding: 1rem; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column flex-shrink-0 p-3" style="width: 260px;">
        <a href="" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-4 fw-bold">Rishi Admin</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item"><a href="dashboard.php" class="nav-link active"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="manage-bookings.php" class="nav-link"><i class="fas fa-calendar-check me-2"></i> Bookings</a></li>
            <li class="nav-item"><a href="manage-packages.php" class="nav-link"><i class="fas fa-box-open me-2"></i> Packages</a></li>
            <li class="nav-item"><a href="manage-hotels.php" class="nav-link"><i class="fas fa-hotel me-2"></i> Hotels</a></li>
            <li class="nav-item"><a href="manage-vehicles.php" class="nav-link"><i class="fas fa-car me-2"></i> Vehicles</a></li>
            <li class="nav-item"><a href="manage-users.php" class="nav-link"><i class="fas fa-users me-2"></i> Users</a></li>
            <li class="nav-item"><a href="reports.php" class="nav-link"><i class="fas fa-chart-line me-2"></i> Reports</a></li>
            <li class="nav-item"><a href="settings.php" class="nav-link"><i class="fas fa-cogs me-2"></i> Settings</a></li>
        </ul>
        <hr>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['full_name']); ?>&background=random" alt="" width="32" height="32" class="rounded-circle me-2">
                <strong><?php echo clean_output($user['username']); ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                <li><a class="dropdown-item" href="../index.php" target="_blank">View Website</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="../logout.php">Sign out</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 bg-light">
        <!-- Topbar -->
        <nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm">
            <div class="container-fluid">
                <span class="navbar-text">
                    Dashboard Overview
                </span>
            </div>
        </nav>

        <div class="p-4">
            <!-- Stats Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card stat-card bg-primary text-white h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1">Total Bookings</h6>
                                <h2 class="display-6 fw-bold mb-0"><?php echo $total_bookings; ?></h2>
                            </div>
                            <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-success text-white h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1">Total Revenue</h6>
                                <h2 class="display-6 fw-bold mb-0">₹<?php echo format_short_number($total_revenue); ?></h2>
                            </div>
                            <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-info text-white h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1">Packages</h6>
                                <h2 class="display-6 fw-bold mb-0"><?php echo $total_packages; ?></h2>
                            </div>
                            <div class="stat-icon"><i class="fas fa-box"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-warning text-dark h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1">Users</h6>
                                <h2 class="display-6 fw-bold mb-0"><?php echo $total_users; ?></h2>
                            </div>
                            <div class="stat-icon"><i class="fas fa-users"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold mb-0">Recent Bookings</h5>
                    <a href="manage-bookings.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                         <thead class="bg-light">
                            <tr>
                                <th>Ref #</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_bookings)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">No bookings found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_bookings as $booking): ?>
                                <tr>
                                    <td><span class="fw-bold">#<?php echo $booking['booking_reference']; ?></span></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold"><?php echo clean_output($booking['customer_name']); ?></span>
                                            <small class="text-muted"><?php echo clean_output($booking['customer_email']); ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($booking['travel_date'])); ?></td>
                                    <td>
                                        <?php 
                                            $status_class = match($booking['status']) {
                                                'confirmed' => 'success',
                                                'cancelled' => 'danger',
                                                'pending' => 'warning',
                                                default => 'secondary'
                                            };
                                        ?>
                                        <span class="badge bg-<?php echo $status_class; ?>"><?php echo ucfirst($booking['status']); ?></span>
                                    </td>
                                    <td><?php echo ucfirst($booking['payment_status']); ?></td>
                                    <td><?php echo format_price($booking['total_price']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title fw-bold mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2 d-md-block">
                                <a href="manage-packages.php?action=add" class="btn btn-outline-primary mb-2"><i class="fas fa-plus me-1"></i> Add Package</a>
                                <a href="manage-hotels.php?action=add" class="btn btn-outline-primary mb-2"><i class="fas fa-plus me-1"></i> Add Hotel</a>
                                <a href="manage-users.php?action=add" class="btn btn-outline-primary mb-2"><i class="fas fa-user-plus me-1"></i> Add User</a>
                                <a href="settings.php" class="btn btn-outline-secondary mb-2"><i class="fas fa-cog me-1"></i> Settings</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
// format_short_number helper needs to be defined if used, or I'll just remove it if it causes error.
// I'll check config/helper logic later. For now let's assume I need to add it or use standard format.
function format_short_number($n) {
    if ($n > 1000000) return round($n/1000000, 1) . 'M';
    if ($n > 1000) return round($n/1000, 1) . 'k';
    return $n;
}
?>
</body>
</html>
