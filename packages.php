<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Page specific setup
$page_title = 'Tour Packages';
$meta_description = 'Browse our wide range of tour packages for India. Cultural tours, wildlife safaris, hill stations, and more.';

// 3. Handle Filters
$where_clauses = ["p.status = 'published'"];
$params = [];

// Search Query
if (!empty($_GET['q'])) {
    $where_clauses[] = "(p.title LIKE ? OR p.description LIKE ? OR d.name LIKE ?)";
    $term = '%' . $_GET['q'] . '%';
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

// Destination Filter
if (!empty($_GET['destination'])) {
    $slug = $_GET['destination'];
    // Get destination ID from slug
    $dest = db_select_one("SELECT id FROM destinations WHERE slug = ?", [$slug]);
    if ($dest) {
        $where_clauses[] = "p.destination_id = ?";
        $params[] = $dest['id'];
    }
}

// Duration Filter
if (!empty($_GET['duration'])) {
    $duration = $_GET['duration'];
    if ($duration === '1-3') {
        $where_clauses[] = "p.duration_days BETWEEN 1 AND 3";
    } elseif ($duration === '4-7') {
        $where_clauses[] = "p.duration_days BETWEEN 4 AND 7";
    } elseif ($duration === '8+') {
        $where_clauses[] = "p.duration_days >= 8";
    }
}

// Budget Filter (Approximation based on price)
if (!empty($_GET['budget'])) {
    $budget = $_GET['budget'];
    if ($budget === 'low') {
        $where_clauses[] = "p.price < 15000";
    } elseif ($budget === 'mid') {
        $where_clauses[] = "p.price BETWEEN 15000 AND 50000";
    } elseif ($budget === 'high') {
        $where_clauses[] = "p.price > 50000";
    }
}

$where_sql = implode(' AND ', $where_clauses);

// 4. Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$pagination = get_pagination('packages p LEFT JOIN destinations d ON p.destination_id = d.id', $page, ITEMS_PER_PAGE, $where_sql, $params);

// 5. Fetch Packages
$offset = $pagination['offset'];
$limit = ITEMS_PER_PAGE;

$query = "
    SELECT p.*, c.name as category_name, d.name as destination_name 
    FROM packages p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN destinations d ON p.destination_id = d.id 
    WHERE $where_sql 
    ORDER BY p.is_featured DESC, p.created_at DESC 
    LIMIT $offset, $limit
";

$packages = db_select($query, $params);

// Fetch destinations for filter dropdown
$destinations = db_select("SELECT * FROM destinations ORDER BY name ASC");

// 6. Include header
include 'templates/header.php';
?>

<!-- Header Banner -->
<div class="bg-primary py-5 text-white mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Our Tour Packages</h1>
        <p class="lead">Handpicked itineraries for an unforgettable journey</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0 sticky-top" style="top: 100px; z-index: 100;">
                <div class="card-header bg-white border-bottom-0 pt-3">
                    <h5 class="card-title fw-bold mb-0"><i class="fas fa-filter me-2 text-primary"></i> Filter Packages</h5>
                </div>
                <div class="card-body">
                    <form action="packages.php" method="GET">
                        <div class="mb-3">
                            <label for="q" class="form-label fw-bold small text-uppercase">Search</label>
                            <input type="text" class="form-control" id="q" name="q" placeholder="Keywords..." value="<?php echo clean_output($_GET['q'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="destination" class="form-label fw-bold small text-uppercase">Destination</label>
                            <select class="form-select" id="destination" name="destination">
                                <option value="">All Destinations</option>
                                <?php foreach ($destinations as $dest): ?>
                                    <option value="<?php echo $dest['slug']; ?>" <?php echo (isset($_GET['destination']) && $_GET['destination'] == $dest['slug']) ? 'selected' : ''; ?>>
                                        <?php echo clean_output($dest['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="duration" class="form-label fw-bold small text-uppercase">Duration</label>
                            <select class="form-select" id="duration" name="duration">
                                <option value="">Any Duration</option>
                                <option value="1-3" <?php echo (isset($_GET['duration']) && $_GET['duration'] == '1-3') ? 'selected' : ''; ?>>1-3 Days</option>
                                <option value="4-7" <?php echo (isset($_GET['duration']) && $_GET['duration'] == '4-7') ? 'selected' : ''; ?>>4-7 Days</option>
                                <option value="8+" <?php echo (isset($_GET['duration']) && $_GET['duration'] == '8+') ? 'selected' : ''; ?>>8+ Days</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="budget" class="form-label fw-bold small text-uppercase">Budget Range</label>
                            <select class="form-select" id="budget" name="budget">
                                <option value="">Any Budget</option>
                                <option value="low" <?php echo (isset($_GET['budget']) && $_GET['budget'] == 'low') ? 'selected' : ''; ?>>Budget (Below ₹15k)</option>
                                <option value="mid" <?php echo (isset($_GET['budget']) && $_GET['budget'] == 'mid') ? 'selected' : ''; ?>>Standard (₹15k - ₹50k)</option>
                                <option value="high" <?php echo (isset($_GET['budget']) && $_GET['budget'] == 'high') ? 'selected' : ''; ?>>Luxury (Above ₹50k)</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Apply Filters</button>
                            <a href="packages.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Package List -->
        <div class="col-lg-9">
            <?php if (empty($packages)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-search fa-3x mb-3 text-muted"></i>
                    <h4>No Packages Found</h4>
                    <p class="mb-0">Try adjusting your filters or search criteria.</p>
                </div>
            <?php else: ?>
                <p class="text-muted mb-4">Showing <?php echo count($packages); ?> of <?php echo $pagination['total_items']; ?> packages</p>
                <div class="row">
                    <?php foreach ($packages as $package): ?>
                        <?php include 'templates/package-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($pagination['has_prev']): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => ''])); ?>">Previous</a>
                            </li>
                        <?php else: ?>
                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => ''])); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($pagination['has_next']): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => ''])); ?>">Next</a>
                            </li>
                        <?php else: ?>
                            <li class="page-item disabled"><span class="page-link">Next</span></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// 7. Include footer
include 'templates/footer.php';
?>
