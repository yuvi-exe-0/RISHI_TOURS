<?php
require_once '../config/config.php';

// Enforce Admin Role
require_login();
if (!is_admin()) {
    redirect('index.php');
}

$page_title = 'Manage Vehicles';
$user = get_current_user();
$action = isset($_GET['action']) ? clean_input($_GET['action']) : 'list';
$error = '';
$success = '';

// Handle Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit_vehicle'])) {
        $id = isset($_POST['vehicle_id']) ? (int)$_POST['vehicle_id'] : null;
        
        $data = [
            'name' => clean_input($_POST['name']),
            'type' => clean_input($_POST['type']),
            'capacity' => (int)$_POST['capacity'],
            'luggage_capacity' => (int)$_POST['luggage_capacity'],
            'price_per_km' => (float)$_POST['price_per_km'],
            'price_per_day' => (float)$_POST['price_per_day'],
            'status' => clean_input($_POST['status'])
        ];
        
        // Image
        if (!empty($_FILES['image']['name'])) {
            $upload = upload_image($_FILES['image'], 'transport');
            if ($upload['success']) {
                $data['image'] = $upload['filename'];
            } else {
                $error = "Image upload failed: " . $upload['error'];
            }
        }
        
        if (!$error) {
            if ($id) {
                // Update
                $sql_fields = "name=:name, type=:type, capacity=:capacity, luggage_capacity=:luggage_capacity, price_per_km=:price_per_km, price_per_day=:price_per_day, status=:status";
                if (isset($data['image'])) $sql_fields .= ", image=:image";
                
                $sql = "UPDATE transport SET $sql_fields WHERE id=:id";
                $data['id'] = $id;
                
                if (db_execute($sql, $data)) {
                    $success = "Vehicle updated successfully.";
                    $action = 'list';
                } else {
                    $error = "Failed to update vehicle.";
                }
            } else {
                // Create
                $sql = "INSERT INTO transport (name, type, capacity, luggage_capacity, price_per_km, price_per_day, status, image) VALUES (:name, :type, :capacity, :luggage_capacity, :price_per_km, :price_per_day, :status, :image)";
                if (!isset($data['image'])) {
                     $sql = "INSERT INTO transport (name, type, capacity, luggage_capacity, price_per_km, price_per_day, status) VALUES (:name, :type, :capacity, :luggage_capacity, :price_per_km, :price_per_day, :status)";
                }
                
                if (db_execute($sql, $data)) {
                     $success = "Vehicle created successfully.";
                     $action = 'list';
                } else {
                    $error = "Failed to create vehicle.";
                }
            }
        }
    } elseif (isset($_POST['delete_vehicle'])) {
        $delete_id = (int)$_POST['delete_id'];
        if (db_execute("DELETE FROM transport WHERE id = ?", [$delete_id])) {
            $success = "Vehicle deleted successfully.";
        } else {
             $error = "Failed to delete vehicle.";
        }
    }
}

// Fetch Vehicles
$vehicles = db_select("SELECT * FROM transport ORDER BY name ASC");

// Edit Vehicle
$edit_vehicle = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $edit_vehicle = db_select_one("SELECT * FROM transport WHERE id = ?", [(int)$_GET['id']]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vehicles - <?php echo SITE_NAME; ?></title>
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
            <li class="nav-item"><a href="manage-hotels.php" class="nav-link"><i class="fas fa-hotel me-2"></i> Hotels</a></li>
            <li class="nav-item"><a href="manage-vehicles.php" class="nav-link active"><i class="fas fa-car me-2"></i> Vehicles</a></li>
            <li class="nav-item"><a href="manage-users.php" class="nav-link"><i class="fas fa-users me-2"></i> Users</a></li>
            <li class="nav-item"><a href="reports.php" class="nav-link"><i class="fas fa-chart-line me-2"></i> Reports</a></li>
            <li class="nav-item"><a href="settings.php" class="nav-link"><i class="fas fa-cogs me-2"></i> Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Vehicle Management</h2>
        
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
                    <h5 class="mb-0"><?php echo $action == 'edit' ? 'Edit Vehicle' : 'Add New Vehicle'; ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="submit_vehicle" value="1">
                        <?php if ($edit_vehicle): ?>
                            <input type="hidden" name="vehicle_id" value="<?php echo $edit_vehicle['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle Name</label>
                                <input type="text" class="form-control" name="name" value="<?php echo $edit_vehicle ? clean_output($edit_vehicle['name']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select">
                                    <option value="Sedan" <?php echo ($edit_vehicle && $edit_vehicle['type'] == 'Sedan') ? 'selected' : ''; ?>>Sedan</option>
                                    <option value="SUV" <?php echo ($edit_vehicle && $edit_vehicle['type'] == 'SUV') ? 'selected' : ''; ?>>SUV</option>
                                    <option value="Tempo Traveller" <?php echo ($edit_vehicle && $edit_vehicle['type'] == 'Tempo Traveller') ? 'selected' : ''; ?>>Tempo Traveller</option>
                                    <option value="Bus" <?php echo ($edit_vehicle && $edit_vehicle['type'] == 'Bus') ? 'selected' : ''; ?>>Bus</option>
                                    <option value="Luxury" <?php echo ($edit_vehicle && $edit_vehicle['type'] == 'Luxury') ? 'selected' : ''; ?>>Luxury</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Passenger Capacity</label>
                                <input type="number" class="form-control" name="capacity" value="<?php echo $edit_vehicle ? $edit_vehicle['capacity'] : ''; ?>" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Luggage Capacity</label>
                                <input type="number" class="form-control" name="luggage_capacity" value="<?php echo $edit_vehicle ? $edit_vehicle['luggage_capacity'] : ''; ?>" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Price Per KM (₹)</label>
                                <input type="number" class="form-control" name="price_per_km" step="0.01" value="<?php echo $edit_vehicle ? $edit_vehicle['price_per_km'] : '0'; ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Price Per Day (₹)</label>
                                <input type="number" class="form-control" name="price_per_day" step="0.01" value="<?php echo $edit_vehicle ? $edit_vehicle['price_per_day'] : '0'; ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image">
                                <?php if ($edit_vehicle && $edit_vehicle['image']): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo get_image_url($edit_vehicle['image'], 'transport'); ?>" height="100">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="available" <?php echo ($edit_vehicle && $edit_vehicle['status'] == 'available') ? 'selected' : ''; ?>>Available</option>
                                    <option value="maintenance" <?php echo ($edit_vehicle && $edit_vehicle['status'] == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Save Vehicle</button>
                        <a href="manage-vehicles.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
             </div>
        <?php else: ?>
             <!-- List View -->
             <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">All Vehicles</h5>
                    <div>
                         <a href="manage-vehicles.php?action=add" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add Vehicle</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Capacity</th>
                                <th>Rate (Day/KM)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vehicles as $v): ?>
                            <tr>
                                <td width="60">
                                    <?php $img = $v['image'] ? get_image_url($v['image'], 'transport') : get_placeholder_image('transport'); ?>
                                    <img src="<?php echo $img; ?>" width="40" height="40" class="rounded">
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo clean_output($v['name']); ?></div>
                                </td>
                                <td><?php echo clean_output($v['type']); ?></td>
                                <td><?php echo $v['capacity']; ?> Pax / <?php echo $v['luggage_capacity']; ?> Bags</td>
                                <td><?php echo format_price($v['price_per_day']); ?> / <?php echo format_price($v['price_per_km']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $v['status'] == 'available' ? 'success' : 'warning'; ?>"><?php echo ucfirst($v['status']); ?></span>
                                </td>
                                <td>
                                    <a href="?action=edit&id=<?php echo $v['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $v['id']; ?>"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            
                               <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $v['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Vehicle</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong><?php echo clean_output($v['name']); ?></strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form method="POST">
                                                <input type="hidden" name="delete_vehicle" value="1">
                                                <input type="hidden" name="delete_id" value="<?php echo $v['id']; ?>">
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
