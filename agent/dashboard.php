<?php
require_once '../config/config.php';

// Enforce Agent Role
require_login();
if (!is_agent()) {
    set_flash_message("Access denied. Agent area only.", "error");
    redirect('index.php');
}

$page_title = 'Agent Dashboard';
$user = get_current_user();

// Fetch Stats
// Bookings count where status is pending
$pending_bookings = db_select_one("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")['count'];
// Confirmed bookings
$confirmed_bookings = db_select_one("SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed'")['count'];
// Inquiries (total)
$total_inquiries = db_select_one("SELECT COUNT(*) as count FROM inquiries")['count'];
// My Bookings (if agent linked to bookings, for now showing all pending as agents manage them?)
// Assuming agents manage all bookings/inquiries.

// Recent Bookings
$recent_bookings = db_select("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.8);
            padding: 1rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,.1);
        }
        .stat-card {
            border-radius: 10px;
            border: none;
            overflow: hidden;
        }
        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.3;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column flex-shrink-0 p-3" style="width: 280px;">
        <a href="" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-4 fw-bold">Rishi Agent</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="bookings.php" class="nav-link">
                    <i class="fas fa-calendar-check me-2"></i> Bookings
                </a>
            </li>
            <li class="nav-item">
                <a href="inquiries.php" class="nav-link">
                    <i class="fas fa-envelope-open me-2"></i> Inquiries
                </a>
            </li>
            <li class="nav-item">
                <a href="packages.php" class="nav-link">
                    <i class="fas fa-box-open me-2"></i> Packages
                </a>
            </li>
            <li class="nav-item">
                <a href="profile.php" class="nav-link">
                    <i class="fas fa-user-circle me-2"></i> Profile
                </a>
            </li>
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
                    Welcome back, <strong><?php echo clean_output($user['full_name']); ?></strong>!
                </span>
            </div>
        </nav>

        <div class="p-4">
            <!-- Stats Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card stat-card bg-primary text-white h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1">Pending Bookings</h6>
                                <h2 class="display-6 fw-bold mb-0"><?php echo $pending_bookings; ?></h2>
                            </div>
                            <div class="stat-icon"><i class="fas fa-clock"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card bg-success text-white h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1">Confirmed Bookings</h6>
                                <h2 class="display-6 fw-bold mb-0"><?php echo $confirmed_bookings; ?></h2>
                            </div>
                            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card bg-info text-white h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1">Total Inquiries</h6>
                                <h2 class="display-6 fw-bold mb-0"><?php echo $total_inquiries; ?></h2>
                            </div>
                            <div class="stat-icon"><i class="fas fa-comment-alt"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title fw-bold mb-0">Recent Booking Requests</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Ref ID</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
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
                                    <td><span class="fw-bold text-primary">#<?php echo $booking['booking_reference']; ?></span></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold"><?php echo clean_output($booking['customer_name']); ?></span>
                                            <small class="text-muted"><?php echo clean_output($booking['customer_phone']); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                            // Determine service name
                                            if ($booking['package_id']) {
                                                echo '<span class="badge bg-info text-dark">Package</span>';
                                            } else {
                                                echo '<span class="badge bg-secondary">Service</span>';
                                            }
                                        ?>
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
                                        <span class="badge bg-<?php echo $status_class; ?> text-uppercase"><?php echo $booking['status']; ?></span>
                                    </td>
                                    <td>
                                        <a href="bookings.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="bookings.php" class="text-decoration-none">View All Bookings <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
