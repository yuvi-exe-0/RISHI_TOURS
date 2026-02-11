<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Page specific setup
$page_title = 'Gallery';
$meta_description = 'Photos of beautiful destinations, hotels, and tours by Rishi Tours & Travels.';

// 3. Fetch Images (combining from different sources for demo)
// In a real app, might have a dedicated gallery table or fetch from existing relations
$images = [];

// Get some destination images
$dest_images = db_select("SELECT name, image FROM destinations WHERE image IS NOT NULL LIMIT 4");
foreach ($dest_images as $img) {
    if ($img['image']) {
        $images[] = [
            'src' => get_image_url($img['image'], 'packages'),
            'caption' => $img['name'] . ' (Destination)',
            'category' => 'Destinations'
        ];
    }
}

// Get some package images
$pkg_images = db_select("SELECT title, image FROM packages WHERE image IS NOT NULL AND status='published' LIMIT 4");
foreach ($pkg_images as $img) {
    if ($img['image']) {
        $images[] = [
            'src' => get_image_url($img['image'], 'packages'),
            'caption' => $img['title'] . ' (Package)',
            'category' => 'Packages'
        ];
    }
}

// Get some hotel images
$hotel_images = db_select("SELECT name, image FROM hotels WHERE image IS NOT NULL LIMIT 4");
foreach ($hotel_images as $img) {
    if ($img['image']) {
        $images[] = [
            'src' => get_image_url($img['image'], 'hotels'),
            'caption' => $img['name'] . ' (Hotel)',
            'category' => 'Hotels'
        ];
    }
}

// Shuffle for variety
shuffle($images);

// 4. Include header
include 'templates/header.php';
?>

<!-- Header Banner -->
<div class="bg-primary py-5 text-white mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Photo Gallery</h1>
        <p class="lead">Glimpses of the memories we help create</p>
    </div>
</div>

<div class="container mb-5">
    <!-- Filter Buttons (Visual only for now, can add JS filter later) -->
    <div class="text-center mb-4">
        <button class="btn btn-outline-primary active me-2" data-filter="all">All</button>
        <button class="btn btn-outline-primary me-2" data-filter="Destinations">Destinations</button>
        <button class="btn btn-outline-primary me-2" data-filter="Packages">Packages</button>
        <button class="btn btn-outline-primary" data-filter="Hotels">Hotels</button>
    </div>

    <?php if (empty($images)): ?>
        <div class="alert alert-info text-center">No images available in gallery yet.</div>
    <?php else: ?>
        <div class="row g-4" id="gallery-grid">
            <?php foreach ($images as $index => $image): ?>
                <div class="col-md-6 col-lg-4 gallery-item" data-category="<?php echo $image['category']; ?>">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" data-bs-src="<?php echo $image['src']; ?>" data-bs-caption="<?php echo clean_output($image['caption']); ?>">
                        <div class="position-relative overflow-hidden rounded shadow-sm">
                            <img src="<?php echo $image['src']; ?>" class="w-100 object-fit-cover" style="height: 250px;" alt="<?php echo clean_output($image['caption']); ?>">
                            <div class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-50 text-white p-2 text-center opacity-0 hover-opacity-100 transition-opacity">
                                <?php echo clean_output($image['caption']); ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-index-10" data-bs-dismiss="modal" aria-label="Close"></button>
                <img src="" class="d-block w-100 rounded" id="modalImage" alt="">
                <div class="bg-dark text-white p-2 text-center mt-2 rounded" id="modalCaption"></div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-opacity-100:hover {
    opacity: 1 !important;
}
.transition-opacity {
    transition: opacity 0.3s ease;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var imageModal = document.getElementById('imageModal');
    imageModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var src = button.getAttribute('data-bs-src');
        var caption = button.getAttribute('data-bs-caption');
        
        var modalImage = imageModal.querySelector('#modalImage');
        var modalCaption = imageModal.querySelector('#modalCaption');
        
        modalImage.src = src;
        modalCaption.textContent = caption;
    });

    // Simple Filter Logic
    const buttons = document.querySelectorAll('[data-filter]');
    const items = document.querySelectorAll('.gallery-item');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class
            buttons.forEach(b => b.classList.remove('active', 'btn-primary'));
            buttons.forEach(b => b.classList.add('btn-outline-primary'));
            
            // Add active class
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('active', 'btn-primary');
            
            const filter = btn.getAttribute('data-filter');
            
            items.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php
// 4. Include footer
include 'templates/footer.php';
?>
