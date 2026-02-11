<?php
require_once '../config/config.php';

// Enforce Agent Role
require_login();
if (!is_agent()) {
    redirect('index.php');
}

$page_title = 'View Packages';

// Pagination & Filtering
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['q']) ? clean_input($_GET['q']) : '';

$where_sql = "1=1";
$params = [];

if ($search) {
    $where_sql .= " AND (title LIKE ? OR description LIKE ?)";
    $term = "%$search%";
    $params[] = $term;
    $params[] = $term;
}

$pagination = get_pagination('packages', $page, 10, $where_sql, $params);
$offset = $pagination['offset'];

$query = "
    SELECT p.*, c.name as category_name, d.name as destination_name 
    FROM packages p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN destinations d ON p.destination_id = d.id 
    WHERE $where_sql 
    ORDER BY p.created_at DESC 
    LIMIT $offset, 10
";

$packages = db_select($query, $params);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Packages - <?php echo SITE_NAME; ?></title>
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
            <li class="nav-item"><a href="inquiries.php" class="nav-link"><i class="fas fa-envelope-open me-2"></i> Inquiries</a></li>
            <li class="nav-item"><a href="packages.php" class="nav-link active"><i class="fas fa-box-open me-2"></i> Packages</a></li>
            <li class="nav-item"><a href="profile.php" class="nav-link"><i class="fas fa-user-circle me-2"></i> Profile</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Packages Directory</h2>
        
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <form class="row g-3" method="GET">
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="q" placeholder="Search Packages" value="<?php echo clean_output($search); ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Image</th>
                            <th>Package Name</th>
                            <th>Destination</th>
                            <th>Info</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($packages)): ?>
                            <tr><td colspan="7" class="text-center py-4">No packages found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($packages as $pkg): ?>
                            <tr>
                                <td width="80">
                                    <?php 
                                    $img_src = !empty($pkg['image']) ? get_image_url($pkg['image'], 'packages') : get_placeholder_image('packages');
                                    ?>
                                    <img src="<?php echo $img_src; ?>" alt="img" class="rounded" width="60" height="40" style="object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo clean_output($pkg['title']); ?></div>
                                    <small class="text-muted"><?php echo clean_output($pkg['category_name']); ?></small>
                                </td>
                                <td><?php echo clean_output($pkg['destination_name']); ?></td>
                                <td>
                                    <small class="d-block"><?php echo format_duration($pkg['duration_days'], $pkg['duration_nights']); ?></small>
                                </td>
                                <td>
                                    <?php if ($pkg['discount_price'] > 0): ?>
                                        <div class="text-decoration-line-through text-muted small"><?php echo format_price($pkg['price']); ?></div>
                                        <div class="fw-bold text-success"><?php echo format_price($pkg['discount_price']); ?></div>
                                    <?php else: ?>
                                        <div class="fw-bold"><?php echo format_price($pkg['price']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $pkg['status'] == 'published' ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($pkg['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="../package-details.php?slug=<?php echo $pkg['slug']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-external-link-alt"></i> View
                                    </a>
                                </td>
                            </tr>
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
                                <a class="page-link" href="?page=<?php echo $i; ?>&q=<?php echo $search; ?>"><?php echo $i; ?></a>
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
