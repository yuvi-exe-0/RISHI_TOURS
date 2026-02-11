<?php
require_once '../config/config.php';

// Enforce Admin Role
require_login();
if (!is_admin()) {
    redirect('index.php');
}

$page_title = 'Manage Users';
$user = get_current_user();
$action = isset($_GET['action']) ? clean_input($_GET['action']) : 'list';
$error = '';
$success = '';

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit_user'])) {
        // Create/Update User
        $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : null;
        $username = clean_input($_POST['username']);
        $email = clean_input($_POST['email']);
        $full_name = clean_input($_POST['full_name']);
        $phone = clean_input($_POST['phone']);
        $role = clean_input($_POST['role']);
        $password = clean_input($_POST['password']);
        
        $db = get_db_connection();
        
        if ($user_id) {
            // Update
            $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, role = ? WHERE id = ?";
            $params = [$full_name, $email, $phone, $role, $user_id];
            
            if ($password) {
                // If password provided, update it too
                $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, role = ?, password_hash = ? WHERE id = ?";
                $params = [$full_name, $email, $phone, $role, password_hash($password, PASSWORD_BCRYPT), $user_id];
            }
            
            $stmt = $db->prepare($sql);
            if ($stmt->execute($params)) {
                $success = "User updated successfully.";
                $action = 'list';
            } else {
                $error = "Failed to update user.";
            }
        } else {
            // Create
            if (username_exists($username) || email_exists($email)) {
                $error = "Username or Email already exists.";
            } else {
                if (register_user($username, $email, $password, $full_name, $phone, $role)) {
                    $success = "User created successfully.";
                    $action = 'list';
                } else {
                    $error = "Failed to create user.";
                }
            }
        }
    } elseif (isset($_POST['delete_user'])) {
        $delete_id = (int)$_POST['delete_id'];
        if ($delete_id != $user['id']) { // Prevent self-delete
             $db = get_db_connection();
             $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
             if ($stmt->execute([$delete_id])) {
                 $success = "User deleted successfully.";
             } else {
                 $error = "Failed to delete user.";
             }
        } else {
            $error = "You cannot delete yourself.";
        }
    }
}

// Fetch Users for List
$params = [];
$where_sql = "1=1";
if (isset($_GET['role']) && $_GET['role']) {
    $where_sql .= " AND role = ?";
    $params[] = $_GET['role'];
}

$users = db_select("SELECT * FROM users WHERE $where_sql ORDER BY created_at DESC", $params);

// Get User for Edit
$edit_user = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $edit_user = db_select_one("SELECT * FROM users WHERE id = ?", [(int)$_GET['id']]);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - <?php echo SITE_NAME; ?></title>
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
            <li class="nav-item"><a href="manage-vehicles.php" class="nav-link"><i class="fas fa-car me-2"></i> Vehicles</a></li>
            <li class="nav-item"><a href="manage-users.php" class="nav-link active"><i class="fas fa-users me-2"></i> Users</a></li>
            <li class="nav-item"><a href="reports.php" class="nav-link"><i class="fas fa-chart-line me-2"></i> Reports</a></li>
            <li class="nav-item"><a href="settings.php" class="nav-link"><i class="fas fa-cogs me-2"></i> Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">User Management</h2>
        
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
                    <h5 class="mb-0"><?php echo $action == 'edit' ? 'Edit User' : 'Add New User'; ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="submit_user" value="1">
                        <?php if ($edit_user): ?>
                            <input type="hidden" name="user_id" value="<?php echo $edit_user['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" value="<?php echo $edit_user ? clean_output($edit_user['username']) : ''; ?>" <?php echo $edit_user ? 'readonly' : 'required'; ?>>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="full_name" value="<?php echo $edit_user ? clean_output($edit_user['full_name']) : ''; ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?php echo $edit_user ? clean_output($edit_user['email']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone" value="<?php echo $edit_user ? clean_output($edit_user['phone']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select">
                                    <option value="customer" <?php echo ($edit_user && $edit_user['role'] == 'customer') ? 'selected' : ''; ?>>Customer</option>
                                    <option value="agent" <?php echo ($edit_user && $edit_user['role'] == 'agent') ? 'selected' : ''; ?>>Agent</option>
                                    <option value="admin" <?php echo ($edit_user && $edit_user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <?php echo $edit_user ? '(Leave blank to keep current)' : ''; ?></label>
                                <input type="password" class="form-control" name="password" <?php echo $edit_user ? '' : 'required'; ?>>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Save User</button>
                        <a href="manage-users.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
            
        <?php else: ?>
            <!-- List View -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">All Users</h5>
                    <div>
                         <a href="manage-users.php?action=add" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add User</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Role</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?php echo $u['id']; ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo clean_output($u['full_name']); ?></div>
                                    <div class="small text-muted">@<?php echo clean_output($u['username']); ?></div>
                                    <div class="small text-muted"><?php echo clean_output($u['email']); ?></div>
                                </td>
                                <td>
                                    <?php 
                                        $badge = match($u['role']) { 'admin' => 'danger', 'agent' => 'info', default => 'secondary' };
                                    ?>
                                    <span class="badge bg-<?php echo $badge; ?>"><?php echo ucfirst($u['role']); ?></span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                                <td>
                                    <a href="?action=edit&id=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                    <?php if ($u['id'] != $user['id']): ?>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $u['id']; ?>"><i class="fas fa-trash"></i></button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $u['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong><?php echo clean_output($u['username']); ?></strong>? This action cannot be undone.
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form method="POST">
                                                <input type="hidden" name="delete_user" value="1">
                                                <input type="hidden" name="delete_id" value="<?php echo $u['id']; ?>">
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
