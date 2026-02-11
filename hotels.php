<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Page specific setup
$page_title = 'Hotels';
$meta_description = 'Book the best hotels at affordable rates. Luxury, deluxe, and budget hotels in top destinations.';

// 3. Handle Filters
$where_clauses = ["h.status = 'active'"];
$params = [];

// Destination Filter
if (!empty($_GET['destination'])) {
    $slug = $_GET['destination'];
    $dest = db_select_one("SELECT id FROM destinations WHERE slug = ?", [$slug]);
    if ($dest) {
        $where_clauses[] = "h.destination_id = ?";
        $params[] = $dest['id'];
    }
}

// Category Filter
if (!empty($_GET['category'])) {
    $category = $_GET['category'];
    $where_clauses[] = "h.category = ?";
    $params[] = $category;
}

$where_sql = implode(' AND ', $where_clauses);

// 4. Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$pagination = get_pagination('hotels h', $page, ITEMS_PER_PAGE, $where_sql, $params);

// 5. Fetch Hotels
$offset = $pagination['offset'];
$limit = ITEMS_PER_PAGE;

$query = "
    SELECT h.*, d.name as destination_name 
    FROM hotels h 
    LEFT JOIN destinations d ON h.destination_id = d.id 
    WHERE $where_sql 
    ORDER BY d.name ASC, h.name ASC 
    LIMIT $offset, $limit
";

$hotels = db_select($query, $params);

// Fetch destinations for filter
$destinations = db_select("SELECT * FROM destinations ORDER BY name ASC");

// 6. Include header
include 'templates/header.php';
?>

<!-- Header Banner -->
<div class="bg-primary py-5 text-white mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Hotels & Stays</h1>
        <p class="lead">Comfortable stays at the best prices</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0 sticky-top" style="top: 100px; z-index: 100;">
                <div class="card-header bg-white border-bottom-0 pt-3">
                    <h5 class="card-title fw-bold mb-0"><i class="fas fa-filter me-2 text-primary"></i> Filter Hotels</h5>
                </div>
                <div class="card-body">
                    <form action="hotels.php" method="GET">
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
                            <label for="category" class="form-label fw-bold small text-uppercase">Category</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Any Category</option>
                                <option value="luxury" <?php echo (isset($_GET['category']) && $_GET['category'] == 'luxury') ? 'selected' : ''; ?>>Luxury</option>
                                <option value="deluxe" <?php echo (isset($_GET['category']) && $_GET['category'] == 'deluxe') ? 'selected' : ''; ?>>Deluxe</option>
                                <option value="standard" <?php echo (isset($_GET['category']) && $_GET['category'] == 'standard') ? 'selected' : ''; ?>>Standard</option>
                                <option value="budget" <?php echo (isset($_GET['category']) && $_GET['category'] == 'budget') ? 'selected' : ''; ?>>Budget</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Apply Filters</button>
                            <a href="hotels.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Hotel List -->
        <div class="col-lg-9">
            <?php if (empty($hotels)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-hotel fa-3x mb-3 text-muted"></i>
                    <h4>No Hotels Found</h4>
                    <p class="mb-0">Try changing your search filters.</p>
                </div>
            <?php else: ?>
                <?php foreach ($hotels as $hotel): ?>
                <?php 
                    $hotel_img = !empty($hotel['image']) ? get_image_url($hotel['image'], 'hotels') : get_placeholder_image('hotels');
                ?>
                <div class="card shadow-sm border-0 mb-4 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="<?php echo $hotel_img; ?>" class="img-fluid h-100 object-fit-cover" alt="<?php echo clean_output($hotel['name']); ?>" style="min-height: 200px;">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body h-100 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h4 class="card-title fw-bold mb-1"><?php echo clean_output($hotel['name']); ?></h4>
                                        <p class="text-muted small mb-0"><i class="fas fa-map-marker-alt text-primary me-1"></i> <?php echo clean_output($hotel['address']); ?></p>
                                    </div>
                                    <span class="badge bg-secondary text-uppercase"><?php echo $hotel['category']; ?></span>
                                </div>
                                
                                <p class="card-text mb-3 text-muted">
                                    <?php echo truncate_text($hotel['description'], 150); ?>
                                </p>
                                
                                <div class="mb-3">
                                    <?php 
                                    if (!empty($hotel['amenities'])) {
                                        $amenities = explode(',', $hotel['amenities']);
                                        foreach ($amenities as $amenity) {
                                            echo '<span class="badge bg-light text-dark border me-1 mb-1"><i class="fas fa-check text-success me-1"></i> ' . clean_output(trim($amenity)) . '</span>';
                                        }
                                    }
                                    ?>
                                </div>
                                
                                <div class="mt-auto d-flex justify-content-between align-items-end">
                                    <div>
                                        <small class="text-muted d-block">Price Range</small>
                                        <span class="fw-bold text-primary fs-5">₹<?php echo clean_output($hotel['price_range'] ?? 'On Request'); ?></span>
                                    </div>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookingModal<?php echo $hotel['id']; ?>">Book Now</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Booking Modal -->
                <div class="modal fade" id="bookingModal<?php echo $hotel['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Book <?php echo clean_output($hotel['name']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php $item_context = ['hotel' => $hotel]; ?>
                                <?php include 'templates/booking-form.php'; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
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
// 6. Include footer
include 'templates/footer.php';
?>
