<?php
require_once '../config/config.php';

// Enforce Agent Role
require_login();
if (!is_agent()) {
    redirect('index.php');
}

$page_title = 'Manage Inquiries';
$user = get_current_user();

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id = (int)$_POST['inquiry_id'];
    $status = clean_input($_POST['status']);
    
    if (db_execute("UPDATE inquiries SET status = ? WHERE id = ?", [$status, $id])) {
        set_flash_message("Inquiry status updated successfully.", "success");
    } else {
        set_flash_message("Failed to update status.", "error");
    }
    redirect('agent/inquiries.php');
}

// Pagination & Filtering
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$status_filter = isset($_GET['status']) ? clean_input($_GET['status']) : '';

$where_sql = "1=1";
$params = [];

if ($status_filter) {
    $where_sql .= " AND status = ?";
    $params[] = $status_filter;
}

$pagination = get_pagination('inquiries', $page, 10, $where_sql, $params);
$offset = $pagination['offset'];

$inquiries = db_select("SELECT * FROM inquiries WHERE $where_sql ORDER BY created_at DESC LIMIT $offset, 10", $params);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #343a40; color: white; }
        .sidebar .nav-link { color: rgba(255,255,255,.8); padding: 1rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background: rgba(255,255,255,.1); }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column flex-shrink-0 p-3" style="width: 280px;">
        <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-4 fw-bold">Rishi Agent</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item"><a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="bookings.php" class="nav-link"><i class="fas fa-calendar-check me-2"></i> Bookings</a></li>
            <li class="nav-item"><a href="inquiries.php" class="nav-link active"><i class="fas fa-envelope-open me-2"></i> Inquiries</a></li>
            <li class="nav-item"><a href="packages.php" class="nav-link"><i class="fas fa-box-open me-2"></i> Packages</a></li>
            <li class="nav-item"><a href="profile.php" class="nav-link"><i class="fas fa-user-circle me-2"></i> Profile</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Inquiries Management</h2>
        
        <?php 
        $flash = get_flash_message();
        if ($flash): 
            $alert_type = ($flash['type'] == 'error') ? 'danger' : 'success';
        ?>
            <div class="alert alert-<?php echo $alert_type; ?>"><?php echo $flash['message']; ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Inquiries</h5>
                <form class="d-flex" method="GET">
                    <select name="status" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="new" <?php echo $status_filter == 'new' ? 'selected' : ''; ?>>New</option>
                        <option value="read" <?php echo $status_filter == 'read' ? 'selected' : ''; ?>>Read</option>
                        <option value="replied" <?php echo $status_filter == 'replied' ? 'selected' : ''; ?>>Replied</option>
                    </select>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($inquiries)): ?>
                            <tr><td colspan="6" class="text-center py-4">No inquiries found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($inquiries as $inquiry): ?>
                            <tr>
                                <td>#<?php echo $inquiry['id']; ?></td>
                                <td><?php echo date('d M Y', strtotime($inquiry['created_at'])); ?></td>
                                <td>
                                    <div><?php echo clean_output($inquiry['name']); ?></div>
                                    <small class="text-muted"><?php echo clean_output($inquiry['email']); ?></small>
                                </td>
                                <td><?php echo clean_output($inquiry['subject']); ?></td>
                                <td>
                                    <?php 
                                        $status_badges = [
                                            'new' => 'primary',
                                            'read' => 'info',
                                            'replied' => 'success'
                                        ];
                                        $badge = $status_badges[$inquiry['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $badge; ?>"><?php echo ucfirst($inquiry['status']); ?></span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $inquiry['id']; ?>">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $inquiry['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Inquiry Details #<?php echo $inquiry['id']; ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>From:</strong> <?php echo clean_output($inquiry['name']); ?> (<?php echo clean_output($inquiry['phone']); ?>)</p>
                                            <p><strong>Email:</strong> <a href="mailto:<?php echo clean_output($inquiry['email']); ?>"><?php echo clean_output($inquiry['email']); ?></a></p>
                                            <p><strong>Subject:</strong> <?php echo clean_output($inquiry['subject']); ?></p>
                                            <hr>
                                            <h6>Message:</h6>
                                            <p class="bg-light p-3 rounded"><?php echo nl2br(clean_output($inquiry['message'])); ?></p>
                                            
                                            <form method="POST" class="mt-4">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Update Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="new" <?php echo $inquiry['status'] == 'new' ? 'selected' : ''; ?>>New</option>
                                                        <option value="read" <?php echo $inquiry['status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                                                        <option value="replied" <?php echo $inquiry['status'] == 'replied' ? 'selected' : ''; ?>>Replied</option>
                                                    </select>
                                                </div>
                                                <button type="submit" class="btn btn-primary btn-sm">Update Status</button>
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
                                <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>"><?php echo $i; ?></a>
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
