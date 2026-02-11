<?php
require_once '../config/config.php';

// Enforce Admin Role
require_login();
if (!is_admin()) {
    redirect('index.php');
}

$page_title = 'Manage Hotels';
$user = get_current_user();
$action = isset($_GET['action']) ? clean_input($_GET['action']) : 'list';
$error = '';
$success = '';

// Fetch Destinations
$destinations = db_select("SELECT * FROM destinations ORDER BY name ASC");

// Handle Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit_hotel'])) {
        $id = isset($_POST['hotel_id']) ? (int)$_POST['hotel_id'] : null;
        
        $data = [
            'destination_id' => clean_input($_POST['destination_id']),
            'name' => clean_input($_POST['name']),
            'description' => clean_input($_POST['description']),
            'address' => clean_input($_POST['address']),
            'amenities' => clean_input($_POST['amenities']),
            'rating' => (float)$_POST['rating'],
            'price_per_night' => (float)$_POST['price_per_night'],
            'status' => clean_input($_POST['status'])
        ];
        
        // Image
        if (!empty($_FILES['image']['name'])) {
            $upload = upload_image($_FILES['image'], 'hotels');
            if ($upload['success']) {
                $data['image'] = $upload['filename'];
            } else {
                $error = "Image upload failed: " . $upload['error'];
            }
        }
        
        if (!$error) {
            if ($id) {
                // Update
                $sql_fields = "destination_id=:destination_id, name=:name, description=:description, address=:address, amenities=:amenities, rating=:rating, price_per_night=:price_per_night, status=:status";
                if (isset($data['image'])) $sql_fields .= ", image=:image";
                
                $sql = "UPDATE hotels SET $sql_fields WHERE id=:id";
                $data['id'] = $id;
                
                if (db_execute($sql, $data)) {
                    $success = "Hotel updated successfully.";
                    $action = 'list';
                } else {
                    $error = "Failed to update hotel.";
                }
            } else {
                // Create
                $sql = "INSERT INTO hotels (destination_id, name, description, address, amenities, rating, price_per_night, status, image) VALUES (:destination_id, :name, :description, :address, :amenities, :rating, :price_per_night, :status, :image)";
                if (!isset($data['image'])) {
                     $sql = "INSERT INTO hotels (destination_id, name, description, address, amenities, rating, price_per_night, status) VALUES (:destination_id, :name, :description, :address, :amenities, :rating, :price_per_night, :status)";
                }
                
                if (db_execute($sql, $data)) {
                     $success = "Hotel created successfully.";
                     $action = 'list';
                } else {
                    $error = "Failed to create hotel.";
                }
            }
        }
    } elseif (isset($_POST['delete_hotel'])) {
        $delete_id = (int)$_POST['delete_id'];
        if (db_execute("DELETE FROM hotels WHERE id = ?", [$delete_id])) {
            $success = "Hotel deleted successfully.";
        } else {
             $error = "Failed to delete hotel.";
        }
    }
}

// Fetch Hotels
$hotels = db_select("SELECT h.*, d.name as dest_name FROM hotels h LEFT JOIN destinations d ON h.destination_id=d.id ORDER BY h.name ASC");

// Edit Hotel
$edit_hotel = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $edit_hotel = db_select_one("SELECT * FROM hotels WHERE id = ?", [(int)$_GET['id']]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hotels - <?php echo SITE_NAME; ?></title>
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
            <li class="nav-item"><a href="manage-packages.php" class="nav-link"><i class="fas fa-box-open me-2"></i> Packages</a></li>
            <li class="nav-item"><a href="manage-hotels.php" class="nav-link active"><i class="fas fa-hotel me-2"></i> Hotels</a></li>
            <li class="nav-item"><a href="manage-vehicles.php" class="nav-link"><i class="fas fa-car me-2"></i> Vehicles</a></li>
            <li class="nav-item"><a href="manage-users.php" class="nav-link"><i class="fas fa-users me-2"></i> Users</a></li>
            <li class="nav-item"><a href="reports.php" class="nav-link"><i class="fas fa-chart-line me-2"></i> Reports</a></li>
            <li class="nav-item"><a href="settings.php" class="nav-link"><i class="fas fa-cogs me-2"></i> Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Hotel Management</h2>
        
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
                    <h5 class="mb-0"><?php echo $action == 'edit' ? 'Edit Hotel' : 'Add New Hotel'; ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="submit_hotel" value="1">
                        <?php if ($edit_hotel): ?>
                            <input type="hidden" name="hotel_id" value="<?php echo $edit_hotel['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Hotel Name</label>
                                <input type="text" class="form-control" name="name" value="<?php echo $edit_hotel ? clean_output($edit_hotel['name']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Destination</label>
                                <select name="destination_id" class="form-select">
                                    <option value="">Select Destination</option>
                                    <?php foreach ($destinations as $dest): ?>
                                        <option value="<?php echo $dest['id']; ?>" <?php echo ($edit_hotel && $edit_hotel['destination_id'] == $dest['id']) ? 'selected' : ''; ?>><?php echo clean_output($dest['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price Per Night (₹)</label>
                                <input type="number" class="form-control" name="price_per_night" step="0.01" value="<?php echo $edit_hotel ? $edit_hotel['price_per_night'] : '0'; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" class="form-select">
                                    <?php for ($i=1; $i<=5; $i+=0.5): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($edit_hotel && $edit_hotel['rating'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?> Stars</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" name="address" value="<?php echo $edit_hotel ? clean_output($edit_hotel['address']) : ''; ?>">
                            </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?php echo $edit_hotel ? clean_output($edit_hotel['description']) : ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Amenities</label>
                            <textarea class="form-control" name="amenities" rows="2" placeholder="WiFi, Pool, AC, etc."><?php echo $edit_hotel ? clean_output($edit_hotel['amenities']) : ''; ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image">
                                <?php if ($edit_hotel && $edit_hotel['image']): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo get_image_url($edit_hotel['image'], 'hotels'); ?>" height="100">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" <?php echo ($edit_hotel && $edit_hotel['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo ($edit_hotel && $edit_hotel['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Save Hotel</button>
                        <a href="manage-hotels.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
             </div>
        <?php else: ?>
             <!-- List View -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">All Hotels</h5>
                    <div>
                         <a href="manage-hotels.php?action=add" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add Hotel</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Destination</th>
                                <th>Rating</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hotels as $h): ?>
                            <tr>
                                <td width="60">
                                    <?php $img = $h['image'] ? get_image_url($h['image'], 'hotels') : get_placeholder_image('hotels'); ?>
                                    <img src="<?php echo $img; ?>" width="40" height="40" class="rounded">
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo clean_output($h['name']); ?></div>
                                </td>
                                <td><?php echo clean_output($h['dest_name']); ?></td>
                                <td><i class="fas fa-star text-warning small"></i> <?php echo $h['rating']; ?></td>
                                <td><?php echo format_price($h['price_per_night']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $h['status'] == 'active' ? 'success' : 'secondary'; ?>"><?php echo ucfirst($h['status']); ?></span>
                                </td>
                                <td>
                                    <a href="?action=edit&id=<?php echo $h['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $h['id']; ?>"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            
                              <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $h['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Hotel</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong><?php echo clean_output($h['name']); ?></strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form method="POST">
                                                <input type="hidden" name="delete_hotel" value="1">
                                                <input type="hidden" name="delete_id" value="<?php echo $h['id']; ?>">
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
