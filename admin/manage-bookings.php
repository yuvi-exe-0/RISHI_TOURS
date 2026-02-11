<?php
require_once '../config/config.php';

// Enforce Admin Role
require_login();
if (!is_admin()) {
    redirect('index.php');
}

$page_title = 'Manage All Bookings';
$user = get_current_user();

// Handle Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
        $id = (int)$_POST['booking_id'];
        $status = clean_input($_POST['status']);
        $payment_status = clean_input($_POST['payment_status']);
        
        $sql = "UPDATE bookings SET status = ?, payment_status = ? WHERE id = ?";
        if (db_execute($sql, [$status, $payment_status, $id])) {
            set_flash_message("Booking updated successfully.", "success");
        } else {
            set_flash_message("Failed to update booking.", "error");
        }
        redirect('admin/manage-bookings.php');
    }
}

// Pagination & Filtering
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$status_filter = isset($_GET['status']) ? clean_input($_GET['status']) : '';
$search = isset($_GET['q']) ? clean_input($_GET['q']) : '';

$where_sql = "1=1";
$params = [];

if ($status_filter) {
    $where_sql .= " AND status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $where_sql .= " AND (booking_reference LIKE ? OR customer_name LIKE ? OR customer_email LIKE ?)";
    $term = "%$search%";
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

$pagination = get_pagination('bookings', $page, 10, $where_sql, $params);
$offset = $pagination['offset'];

$query = "SELECT * FROM bookings WHERE $where_sql ORDER BY created_at DESC LIMIT $offset, 10";
$bookings = db_select($query, $params);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <li class="nav-item"><a href="manage-bookings.php" class="nav-link active"><i class="fas fa-calendar-check me-2"></i> Bookings</a></li>
            <li class="nav-item"><a href="manage-packages.php" class="nav-link"><i class="fas fa-box-open me-2"></i> Packages</a></li>
            <li class="nav-item"><a href="manage-hotels.php" class="nav-link"><i class="fas fa-hotel me-2"></i> Hotels</a></li>
            <li class="nav-item"><a href="manage-vehicles.php" class="nav-link"><i class="fas fa-car me-2"></i> Vehicles</a></li>
            <li class="nav-item"><a href="manage-users.php" class="nav-link"><i class="fas fa-users me-2"></i> Users</a></li>
            <li class="nav-item"><a href="reports.php" class="nav-link"><i class="fas fa-chart-line me-2"></i> Reports</a></li>
            <li class="nav-item"><a href="settings.php" class="nav-link"><i class="fas fa-cogs me-2"></i> Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Bookings Management</h2>
        
        <?php 
        $flash = get_flash_message();
        if ($flash): 
            $alert_type = ($flash['type'] == 'error') ? 'danger' : 'success';
        ?>
            <div class="alert alert-<?php echo $alert_type; ?>"><?php echo $flash['message']; ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <form class="row g-3" method="GET">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="q" placeholder="Search Reference, Name, Email" value="<?php echo clean_output($search); ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $status_filter == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                     <div class="col-md-2">
                        <a href="manage-bookings.php" class="btn btn-outline-secondary w-100">Reset</a>
                    </div>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Ref #</th>
                            <th>Customer</th>
                            <th>Travel Date</th>
                            <th>Pax</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookings)): ?>
                            <tr><td colspan="8" class="text-center py-4">No bookings found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo clean_output($booking['booking_reference']); ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo clean_output($booking['customer_name']); ?></div>
                                    <small class="text-muted"><?php echo clean_output($booking['customer_phone']); ?></small>
                                </td>
                                <td><?php echo date('d M Y', strtotime($booking['travel_date'])); ?></td>
                                <td><?php echo $booking['adults'] + $booking['children']; ?></td>
                                <td><?php echo $booking['total_price'] > 0 ? format_price($booking['total_price']) : 'TBD'; ?></td>
                                <td>
                                    <?php 
                                        $status_class = match($booking['status']) {
                                            'confirmed' => 'success',
                                            'cancelled' => 'danger',
                                            'pending' => 'warning',
                                            'completed' => 'primary',
                                            default => 'secondary'
                                        };
                                    ?>
                                    <span class="badge bg-<?php echo $status_class; ?>"><?php echo ucfirst($booking['status']); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $booking['payment_status'] == 'paid' ? 'success' : 'warning'; ?> text-dark">
                                        <?php echo ucfirst($booking['payment_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $booking['id']; ?>">
                                        <i class="fas fa-edit"></i> Manage
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $booking['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Manage Booking #<?php echo clean_output($booking['booking_reference']); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <div class="col-6"><small class="text-muted">Item ID:</small><br><strong><?php echo $booking['package_id'] ?? 'N/A'; ?></strong></div>
                                                <div class="col-6"><small class="text-muted">Pax:</small><br><strong><?php echo $booking['adults']; ?> Ad, <?php echo $booking['children']; ?> Ch</strong></div>
                                            </div>
                                            <div class="mb-3">
                                                <small class="text-muted">Special Requests:</small>
                                                <p class="mb-0 bg-light p-2 rounded small"><?php echo nl2br(clean_output($booking['special_requests'])); ?></p>
                                            </div>
                                            
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Booking Status</label>
                                                        <select name="status" class="form-select">
                                                            <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                            <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                            <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                            <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Payment Status</label>
                                                        <select name="payment_status" class="form-select">
                                                            <option value="unpaid" <?php echo $booking['payment_status'] == 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                                                            <option value="partial" <?php echo $booking['payment_status'] == 'partial' ? 'selected' : ''; ?>>Partial</option>
                                                            <option value="paid" <?php echo $booking['payment_status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                                            <option value="refunded" <?php echo $booking['payment_status'] == 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-primary">Update Booking</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
             <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
            <div class="card-footer bg-white">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0">
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&q=<?php echo $search; ?>&status=<?php echo $status_filter; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
