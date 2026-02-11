<?php
require_once '../config/config.php';

// Enforce Admin Role
require_login();
if (!is_admin()) {
    redirect('index.php');
}

$page_title = 'Manage Packages';
$user = get_current_user();
$action = isset($_GET['action']) ? clean_input($_GET['action']) : 'list';
$error = '';
$success = '';

// Fetch Data for Dropdowns
$destinations = db_select("SELECT * FROM destinations ORDER BY name ASC");
$categories = db_select("SELECT * FROM categories ORDER BY name ASC");

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit_package'])) {
        $id = isset($_POST['pkg_id']) ? (int)$_POST['pkg_id'] : null;
        
        $data = [
            'category_id' => clean_input($_POST['category_id']),
            'destination_id' => clean_input($_POST['destination_id']),
            'title' => clean_input($_POST['title']),
            'slug' => slugify(clean_input($_POST['title'])), // Basic slug generation
            'description' => clean_input($_POST['description']),
            'duration_days' => (int)$_POST['duration_days'],
            'duration_nights' => (int)$_POST['duration_nights'],
            'price' => (float)$_POST['price'],
            'discount_price' => (float)$_POST['discount_price'],
            'inclusions' => clean_input($_POST['inclusions']),
            'exclusions' => clean_input($_POST['exclusions']),
            'terms_conditions' => clean_input($_POST['terms_conditions']),
            'status' => clean_input($_POST['status']),
            'created_by' => $user['id']
        ];
        
        // Handle Image Upload
        if (!empty($_FILES['image']['name'])) {
            $upload = upload_image($_FILES['image'], 'packages');
            if ($upload['success']) {
                $data['image'] = $upload['filename'];
            } else {
                $error = "Image upload failed: " . $upload['error'];
            }
        }
        
        if (!$error) {
            if ($id) {
                // Update
                $sql = "UPDATE packages SET category_id=:category_id, destination_id=:destination_id, title=:title, slug=:slug, description=:description, duration_days=:duration_days, duration_nights=:duration_nights, price=:price, discount_price=:discount_price, inclusions=:inclusions, exclusions=:exclusions, terms_conditions=:terms_conditions, status=:status WHERE id=:id";
                if (isset($data['image'])) {
                     $sql = "UPDATE packages SET category_id=:category_id, destination_id=:destination_id, title=:title, slug=:slug, description=:description, duration_days=:duration_days, duration_nights=:duration_nights, price=:price, discount_price=:discount_price, inclusions=:inclusions, exclusions=:exclusions, terms_conditions=:terms_conditions, status=:status, image=:image WHERE id=:id";
                } else {
                    unset($data['created_by']); // Don't update creator on edit
                }
                
                $data['id'] = $id;
                
                if (db_execute($sql, $data)) {
                    $success = "Package updated successfully.";
                    $action = 'list';
                } else {
                    $error = "Failed to update package.";
                }
            } else {
                // Create
                $sql = "INSERT INTO packages (category_id, destination_id, title, slug, description, duration_days, duration_nights, price, discount_price, inclusions, exclusions, terms_conditions, status, created_by, image) VALUES (:category_id, :destination_id, :title, :slug, :description, :duration_days, :duration_nights, :price, :discount_price, :inclusions, :exclusions, :terms_conditions, :status, :created_by, :image)";
                if (isset($data['image'])) {
                    // correct
                } else {
                     $sql = "INSERT INTO packages (category_id, destination_id, title, slug, description, duration_days, duration_nights, price, discount_price, inclusions, exclusions, terms_conditions, status, created_by) VALUES (:category_id, :destination_id, :title, :slug, :description, :duration_days, :duration_nights, :price, :discount_price, :inclusions, :exclusions, :terms_conditions, :status, :created_by)";
                }
                
                if (db_execute($sql, $data)) {
                    $success = "Package created successfully.";
                    $action = 'list';
                } else {
                    $error = "Failed to create package.";
                }
            }
        }
    } elseif (isset($_POST['delete_package'])) {
        $delete_id = (int)$_POST['delete_id'];
        if (db_execute("DELETE FROM packages WHERE id = ?", [$delete_id])) {
            $success = "Package deleted successfully.";
        } else {
            $error = "Failed to delete package.";
        }
    }
}

// Fetch Packages for List
$packages = db_select("SELECT p.*, c.name as cat_name, d.name as dest_name FROM packages p LEFT JOIN categories c ON p.category_id=c.id LEFT JOIN destinations d ON p.destination_id=d.id ORDER BY p.created_at DESC");

// Get Package for Edit
$edit_pkg = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $edit_pkg = db_select_one("SELECT * FROM packages WHERE id = ?", [(int)$_GET['id']]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Packages - <?php echo SITE_NAME; ?></title>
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
            <li class="nav-item"><a href="manage-bookings.php" class="nav-link"><i class="fas fa-calendar-check me-2"></i> Bookings</a></li>
            <li class="nav-item"><a href="manage-packages.php" class="nav-link active"><i class="fas fa-box-open me-2"></i> Packages</a></li>
            <li class="nav-item"><a href="manage-hotels.php" class="nav-link"><i class="fas fa-hotel me-2"></i> Hotels</a></li>
            <li class="nav-item"><a href="manage-vehicles.php" class="nav-link"><i class="fas fa-car me-2"></i> Vehicles</a></li>
            <li class="nav-item"><a href="manage-users.php" class="nav-link"><i class="fas fa-users me-2"></i> Users</a></li>
            <li class="nav-item"><a href="reports.php" class="nav-link"><i class="fas fa-chart-line me-2"></i> Reports</a></li>
            <li class="nav-item"><a href="settings.php" class="nav-link"><i class="fas fa-cogs me-2"></i> Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Package Management</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($action == 'add' || $action == 'edit'): ?>
            <!-- Add/Edit Form -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><?php echo $action == 'edit' ? 'Edit Package' : 'Add New Package'; ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="submit_package" value="1">
                        <?php if ($edit_pkg): ?>
                            <input type="hidden" name="pkg_id" value="<?php echo $edit_pkg['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Package Title</label>
                                <input type="text" class="form-control" name="title" value="<?php echo $edit_pkg ? clean_output($edit_pkg['title']) : ''; ?>" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_pkg && $edit_pkg['category_id'] == $cat['id']) ? 'selected' : ''; ?>><?php echo clean_output($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Destination</label>
                                <select name="destination_id" class="form-select">
                                    <option value="">Select Destination</option>
                                    <?php foreach ($destinations as $dest): ?>
                                        <option value="<?php echo $dest['id']; ?>" <?php echo ($edit_pkg && $edit_pkg['destination_id'] == $dest['id']) ? 'selected' : ''; ?>><?php echo clean_output($dest['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Duration (Days)</label>
                                <input type="number" class="form-control" name="duration_days" value="<?php echo $edit_pkg ? $edit_pkg['duration_days'] : ''; ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Duration (Nights)</label>
                                <input type="number" class="form-control" name="duration_nights" value="<?php echo $edit_pkg ? $edit_pkg['duration_nights'] : ''; ?>">
                            </div>
                             <div class="col-md-3 mb-3">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" class="form-control" name="price" step="0.01" value="<?php echo $edit_pkg ? $edit_pkg['price'] : ''; ?>" required>
                            </div>
                             <div class="col-md-3 mb-3">
                                <label class="form-label">Discount Price (₹)</label>
                                <input type="number" class="form-control" name="discount_price" step="0.01" value="<?php echo $edit_pkg ? $edit_pkg['discount_price'] : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?php echo $edit_pkg ? clean_output($edit_pkg['description']) : ''; ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Inclusions</label>
                                <textarea class="form-control" name="inclusions" rows="4"><?php echo $edit_pkg ? clean_output($edit_pkg['inclusions']) : ''; ?></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exclusions</label>
                                <textarea class="form-control" name="exclusions" rows="4"><?php echo $edit_pkg ? clean_output($edit_pkg['exclusions']) : ''; ?></textarea>
                            </div>
                        </div>
                        
                         <div class="mb-3">
                            <label class="form-label">Terms & Conditions</label>
                            <textarea class="form-control" name="terms_conditions" rows="3"><?php echo $edit_pkg ? clean_output($edit_pkg['terms_conditions']) : ''; ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image">
                                <?php if ($edit_pkg && $edit_pkg['image']): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo get_image_url($edit_pkg['image'], 'packages'); ?>" height="100">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="draft" <?php echo ($edit_pkg && $edit_pkg['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo ($edit_pkg && $edit_pkg['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                                    <option value="archived" <?php echo ($edit_pkg && $edit_pkg['status'] == 'archived') ? 'selected' : ''; ?>>Archived</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Save Package</button>
                        <a href="manage-packages.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
            
        <?php else: ?>
            <!-- List View -->
             <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">All Packages</h5>
                    <div>
                         <a href="manage-packages.php?action=add" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add Package</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Destination</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($packages as $pkg): ?>
                            <tr>
                                <td width="60">
                                    <?php $img = $pkg['image'] ? get_image_url($pkg['image'], 'packages') : get_placeholder_image('packages'); ?>
                                    <img src="<?php echo $img; ?>" width="40" height="40" class="rounded">
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo clean_output($pkg['title']); ?></div>
                                    <small class="text-muted"><?php echo clean_output($pkg['cat_name']); ?></small>
                                </td>
                                <td><?php echo clean_output($pkg['dest_name']); ?></td>
                                <td><?php echo format_price($pkg['price']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $pkg['status'] == 'published' ? 'success' : 'secondary'; ?>"><?php echo ucfirst($pkg['status']); ?></span>
                                </td>
                                <td>
                                    <a href="?action=edit&id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $pkg['id']; ?>"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            
                             <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $pkg['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Package</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong><?php echo clean_output($pkg['title']); ?></strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form method="POST">
                                                <input type="hidden" name="delete_package" value="1">
                                                <input type="hidden" name="delete_id" value="<?php echo $pkg['id']; ?>">
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
