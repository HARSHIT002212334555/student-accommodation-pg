<?php
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db_connection();
$propertyId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($propertyId <= 0) {
    header('Location: property_list.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.*, COUNT(DISTINCT iu.user_id) AS interested_count
    FROM properties p
    LEFT JOIN interested_users iu ON iu.property_id = p.id
    WHERE p.id = ?
    GROUP BY p.id
");
$stmt->execute([$propertyId]);
$property = $stmt->fetch();

if (!$property) {
    http_response_code(404);
    $pageTitle = 'Property Not Found | PG Life';
    include __DIR__ . '/includes/header.php';
    echo '<div class="container py-5 text-center"><h2 class="fw-bold">Property Not Found</h2><p class="text-muted">The PG listing you are looking for does not exist.</p><a href="property_list.php" class="btn btn-primary rounded-pill px-4">Browse All PGs</a></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

// Fetch gallery images
$imgStmt = $pdo->prepare("SELECT image_path, caption FROM property_images WHERE property_id = ? ORDER BY id ASC");
$imgStmt->execute([$propertyId]);
$gallery = $imgStmt->fetchAll();
if (empty($gallery)) {
    $gallery = [['image_path' => $property['image'], 'caption' => $property['name']]];
}

// Fetch grouped amenities
$amStmt = $pdo->prepare("
    SELECT a.name, a.type, a.icon
    FROM property_amenities pa
    INNER JOIN amenities a ON a.id = pa.amenity_id
    WHERE pa.property_id = ?
    ORDER BY a.type ASC, a.id ASC
");
$amStmt->execute([$propertyId]);
$amenities = $amStmt->fetchAll();

$groupedAmenities = [];
foreach ($amenities as $am) {
    $groupedAmenities[$am['type']][] = $am;
}

// Check current user's shortlist state
$isInterested = false;
$userId = current_user_id();
if ($userId !== null) {
    $iuStmt = $pdo->prepare("SELECT 1 FROM interested_users WHERE user_id = ? AND property_id = ?");
    $iuStmt->execute([$userId, $propertyId]);
    $isInterested = (bool) $iuStmt->fetchColumn();
}

$pageTitle = $property['name'] . ' | PG Life';
include __DIR__ . '/includes/header.php';
?>

<section class="bg-white border-bottom py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="property_list.php?city=<?= urlencode($property['city']) ?>" class="text-decoration-none"><?= e($property['city']) ?> PGs</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($property['name']) ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-4 flex-grow-1">
    <div class="container">
        <div class="row g-4">
            <!-- Left Column: Gallery, Description, Amenities -->
            <div class="col-lg-8">
                <!-- Image Gallery -->
                <div class="bg-white p-3 rounded-4 border mb-4">
                    <div class="detail-gallery-main position-relative mb-3">
                        <img id="mainGalleryImage" src="<?= e($gallery[0]['image_path']) ?>" alt="<?= e($gallery[0]['caption'] ?? $property['name']) ?>" />
                        <span id="mainGalleryCaption" class="verified-pill" style="top: auto; bottom: 12px; left: 12px;">
                            <?= e($gallery[0]['caption'] ?? $property['name']) ?>
                        </span>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <?php foreach ($gallery as $idx => $img): ?>
                            <div
                                class="gallery-thumb <?= $idx === 0 ? 'active' : '' ?>"
                                data-src="<?= e($img['image_path']) ?>"
                                data-caption="<?= e($img['caption'] ?? $property['name']) ?>"
                            >
                                <img src="<?= e($img['image_path']) ?>" alt="<?= e($img['caption'] ?? '') ?>" />
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Property Overview & Description -->
                <div class="bg-white p-4 rounded-4 border mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge rounded-pill <?= gender_badge_class($property['gender']) ?>">
                                    <?= e(gender_label($property['gender'])) ?>
                                </span>
                                <?php if ($property['is_verified']): ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-patch-check-fill me-1"></i>Verified Property
                                    </span>
                                <?php endif; ?>
                            </div>
                            <h1 class="h3 fw-bold mb-1"><?= e($property['name']) ?></h1>
                            <p class="text-muted mb-0">
                                <i class="bi bi-geo-alt-fill text-primary me-1"></i>
                                <?= e($property['address']) ?>, <?= e($property['city']) ?>
                            </p>
                        </div>

                        <div class="text-md-end">
                            <span class="rating-pill fs-6 px-3 py-2">
                                <i class="bi bi-star-fill"></i>
                                <?= number_format((float) $property['rating'], 1) ?> / 5.0
                            </span>
                        </div>
                    </div>

                    <hr class="my-3" />

                    <h5 class="fw-bold mb-2">About This Property</h5>
                    <p class="text-secondary lh-lg mb-0"><?= e($property['description']) ?></p>
                </div>

                <!-- Amenities -->
                <div class="bg-white p-4 rounded-4 border mb-4">
                    <h5 class="fw-bold mb-3">Amenities Included</h5>
                    <?php foreach ($groupedAmenities as $category => $items): ?>
                        <div class="mb-4 last-mb-0">
                            <h6 class="text-uppercase text-muted small fw-bold mb-2"><?= e($category) ?></h6>
                            <div class="row g-2">
                                <?php foreach ($items as $am): ?>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="amenity-detail-card">
                                            <span class="amenity-detail-icon">
                                                <i class="bi <?= e($am['icon']) ?>"></i>
                                            </span>
                                            <span class="small fw-semibold"><?= e($am['name']) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Ratings Breakdown -->
                <div class="bg-white p-4 rounded-4 border">
                    <h5 class="fw-bold mb-3">Student Rating Breakdown</h5>
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4 text-center border-md-end">
                            <div class="display-4 fw-bold text-primary"><?= number_format((float) $property['rating'], 1) ?></div>
                            <div class="text-warning mb-1">
                                <?php
                                $fullStars = (int) floor((float) $property['rating']);
                                for ($i = 0; $i < 5; $i++) {
                                    echo $i < $fullStars
                                        ? '<i class="bi bi-star-fill me-1"></i>'
                                        : '<i class="bi bi-star me-1"></i>';
                                }
                                ?>
                            </div>
                            <div class="small text-muted">Overall Student Rating</div>
                        </div>
                        <div class="col-md-8">
                            <?php
                            $bars = [
                                ['label' => 'Cleanliness & Housekeeping', 'val' => (float) $property['rating_clean']],
                                ['label' => 'Food Quality & Hygiene', 'val' => (float) $property['rating_food']],
                                ['label' => 'Safety & Security', 'val' => (float) $property['rating_safety']],
                            ];
                            foreach ($bars as $bar):
                                $pct = min(100, ($bar['val'] / 5.0) * 100);
                            ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                                        <span><?= e($bar['label']) ?></span>
                                        <span><?= number_format($bar['val'], 1) ?> / 5</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary rounded-pill" style="width: <?= $pct ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Booking / Shortlist Card -->
            <div class="col-lg-4">
                <div class="bg-white p-4 rounded-4 border sticky-top" style="top: 86px;">
                    <div class="d-flex justify-content-between align-items-baseline mb-1">
                        <span class="fs-2 fw-bold text-primary"><?= format_inr((int) $property['price']) ?></span>
                        <span class="text-muted small">per month</span>
                    </div>
                    <p class="small text-muted mb-3">
                        <i class="bi bi-door-open me-1"></i>Room Options: <strong><?= e($property['sharing_types']) ?></strong>
                    </p>

                    <div class="d-grid gap-2 mb-3">
                        <button
                            type="button"
                            id="detailInterestBtn"
                            class="btn <?= $isInterested ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill py-2 fw-semibold"
                            data-property-id="<?= (int) $property['id'] ?>"
                        >
                            <i class="bi <?= $isInterested ? 'bi-heart-fill' : 'bi-heart' ?> me-2"></i>
                            <span id="detailInterestLabel">
                                <?= $isInterested ? 'Shortlisted (Interested)' : 'Mark as Interested' ?>
                            </span>
                            <span class="spinner-border spinner-border-sm ms-2 d-none" id="detailInterestSpinner"></span>
                        </button>

                        <button type="button" class="btn btn-primary rounded-pill py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#visitModal">
                            <i class="bi bi-calendar-check me-2"></i>Schedule a Visit
                        </button>
                    </div>

                    <div class="bg-light rounded-3 p-3 small">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted"><i class="bi bi-people-fill text-danger me-1"></i>Students Interested</span>
                            <strong id="detailInterestedCount"><?= (int) $property['interested_count'] ?></strong>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted"><i class="bi bi-cash-stack text-success me-1"></i>Brokerage Fee</span>
                            <strong class="text-success">₹0 (Zero)</strong>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-muted"><i class="bi bi-clock text-primary me-1"></i>Move-in</span>
                            <strong>Immediate</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Schedule Visit Modal -->
<div class="modal fade" id="visitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Schedule Visit — <?= e($property['name']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0">
                <form id="visitForm">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Preferred Visit Date</label>
                        <input type="date" class="form-control" required min="<?= date('Y-m-d') ?>" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sharing Preference</label>
                        <select class="form-select">
                            <option>Single Sharing</option>
                            <option selected>Twin Sharing</option>
                            <option>Triple Sharing</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Contact Number</label>
                        <input type="tel" class="form-control" placeholder="9876543210" required />
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        Confirm Visit Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Gallery Thumbnail Switcher
    const mainImg = document.getElementById('mainGalleryImage');
    const mainCaption = document.getElementById('mainGalleryCaption');
    document.querySelectorAll('.gallery-thumb').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            document.querySelectorAll('.gallery-thumb').forEach((t) => t.classList.remove('active'));
            thumb.classList.add('active');
            mainImg.src = thumb.dataset.src;
            mainCaption.textContent = thumb.dataset.caption;
        });
    });

    // AJAX Mark/Unmark Interest on Detail Page
    const interestBtn = document.getElementById('detailInterestBtn');
    if (interestBtn) {
        interestBtn.addEventListener('click', async () => {
            const propId = Number(interestBtn.dataset.propertyId);
            const spinner = document.getElementById('detailInterestSpinner');
            interestBtn.disabled = true;
            spinner.classList.remove('d-none');

            const res = await PGLife.toggleInterest(propId);
            interestBtn.disabled = false;
            spinner.classList.add('d-none');

            if (res) {
                const icon = interestBtn.querySelector('i');
                const label = document.getElementById('detailInterestLabel');
                const countEl = document.getElementById('detailInterestedCount');

                interestBtn.className = `btn ${res.is_interested ? 'btn-danger' : 'btn-outline-danger'} rounded-pill py-2 fw-semibold`;
                icon.className = `bi ${res.is_interested ? 'bi-heart-fill' : 'bi-heart'} me-2`;
                label.textContent = res.is_interested ? 'Shortlisted (Interested)' : 'Mark as Interested';
                countEl.textContent = res.interested_count;
            }
        });
    }

    // Visit Form Handler
    const visitForm = document.getElementById('visitForm');
    if (visitForm) {
        visitForm.addEventListener('submit', (e) => {
            e.preventDefault();
            bootstrap.Modal.getInstance(document.getElementById('visitModal')).hide();
            PGLife.showToast('Visit request sent! The PG manager will contact you shortly.', 'success');
            visitForm.reset();
        });
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
