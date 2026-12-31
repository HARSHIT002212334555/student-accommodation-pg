<?php
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db_connection();
$pageTitle = 'PG Life | Find Verified Student Accommodation & PGs';
$cities = fetch_cities($pdo);
$featured = array_slice(fetch_properties($pdo, ['sort' => 'rating_desc'], current_user_id()), 0, 3);

$cityMeta = [
    'Delhi' => ['icon' => 'bi-mortarboard', 'subtitle' => 'North & South Campus'],
    'Mumbai' => ['icon' => 'bi-water', 'subtitle' => 'Vile Parle & Powai'],
    'Bengaluru' => ['icon' => 'bi-cpu', 'subtitle' => 'Koramangala & BTM'],
    'Pune' => ['icon' => 'bi-book-half', 'subtitle' => 'Viman Nagar & FC Road'],
    'Hyderabad' => ['icon' => 'bi-building-check', 'subtitle' => 'Madhapur & Gachibowli'],
];

include __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-9">
                <span class="hero-badge mb-3">
                    <i class="bi bi-patch-check-fill text-info"></i>
                    100% Verified Student PGs &bull; Zero Brokerage
                </span>
                <h1 class="display-4 fw-bold mb-3">Happiness per Square Foot for Students</h1>
                <p class="lead text-white-50 mb-4 mx-auto" style="max-width: 650px;">
                    Explore safe, furnished, and budget-friendly Paying Guest (PG) accommodations near India's top universities and internship hubs.
                </p>

                <div class="hero-search-card text-start">
                    <form action="property_list.php" method="GET" class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-geo-alt-fill"></i></span>
                                <select name="city" class="form-select border-0 shadow-none fw-medium" aria-label="Select City">
                                    <option value="">All Cities</option>
                                    <?php foreach ($cities as $c): ?>
                                        <option value="<?= e($c) ?>"><?= e($c) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 border-md-start">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-people-fill"></i></span>
                                <select name="gender" class="form-select border-0 shadow-none fw-medium" aria-label="Select Gender">
                                    <option value="">Any Gender</option>
                                    <option value="male">Boys PG</option>
                                    <option value="female">Girls PG</option>
                                    <option value="unisex">Co-Living</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 border-md-start">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-currency-rupee"></i></span>
                                <select name="max_price" class="form-select border-0 shadow-none fw-medium" aria-label="Max Budget">
                                    <option value="">Any Budget</option>
                                    <option value="8000">Up to ₹8,000/mo</option>
                                    <option value="10000">Up to ₹10,000/mo</option>
                                    <option value="13000">Up to ₹13,000/mo</option>
                                    <option value="16000">Up to ₹16,000/mo</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary rounded-3 py-2 fw-semibold">
                                <i class="bi bi-search me-1"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Student Cities -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-uppercase text-primary fw-bold small">Browse by City</span>
                <h2 class="fw-bold mb-0">Major Student Hubs</h2>
            </div>
            <a href="property_list.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                View All PGs <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-5">
            <?php foreach ($cities as $c):
                $meta = $cityMeta[$c] ?? ['icon' => 'bi-geo-alt', 'subtitle' => 'Verified PGs'];
            ?>
                <div class="col">
                    <a href="property_list.php?city=<?= urlencode($c) ?>" class="city-card">
                        <div class="city-icon-wrap">
                            <i class="bi <?= e($meta['icon']) ?>"></i>
                        </div>
                        <h6 class="fw-bold mb-1"><?= e($c) ?></h6>
                        <p class="text-muted small mb-0"><?= e($meta['subtitle']) ?></p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Top-Rated PGs -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-uppercase text-primary fw-bold small">Student Favorites</span>
                <h2 class="fw-bold mb-0">Top-Rated PG Properties</h2>
            </div>
            <a href="property_list.php" class="text-decoration-none fw-semibold">
                Explore All <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($featured as $prop): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="property-card">
                        <div class="property-img-wrap">
                            <img src="<?= e($prop['image']) ?>" alt="<?= e($prop['name']) ?>" />
                            <?php if ($prop['is_verified']): ?>
                                <span class="verified-pill"><i class="bi bi-patch-check-fill text-info me-1"></i>Verified</span>
                            <?php endif; ?>
                            <button
                                type="button"
                                class="interest-btn js-interest-btn <?= $prop['is_interested'] ? 'active' : '' ?>"
                                data-property-id="<?= $prop['id'] ?>"
                                title="Mark as Interested"
                            >
                                <i class="bi <?= $prop['is_interested'] ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                                <span class="js-interest-count"><?= $prop['interested_count'] ?></span>
                            </button>
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill <?= gender_badge_class($prop['gender']) ?>">
                                    <?= e(gender_label($prop['gender'])) ?>
                                </span>
                                <span class="rating-pill">
                                    <i class="bi bi-star-fill"></i> <?= number_format($prop['rating'], 1) ?>
                                </span>
                            </div>

                            <h5 class="fw-bold mb-1">
                                <a href="property_detail.php?id=<?= $prop['id'] ?>" class="text-decoration-none text-dark stretched-link-title">
                                    <?= e($prop['name']) ?>
                                </a>
                            </h5>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-geo-alt me-1 text-primary"></i><?= e($prop['city']) ?> &bull; <?= e($prop['address']) ?>
                            </p>

                            <div class="d-flex flex-wrap gap-1 mb-3">
                                <?php foreach ($prop['amenities'] as $am): ?>
                                    <span class="amenity-chip">
                                        <i class="bi <?= e($am['icon']) ?>"></i><?= e($am['name']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fs-5 fw-bold text-primary"><?= format_inr($prop['price']) ?></span>
                                    <span class="text-muted small">/ month</span>
                                </div>
                                <a href="property_detail.php?id=<?= $prop['id'] ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Value Highlights -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 border h-100">
                    <div class="city-icon-wrap mb-3"><i class="bi bi-shield-lock"></i></div>
                    <h5 class="fw-bold">Safety &amp; Verification</h5>
                    <p class="text-muted small mb-0">Every listing is verified for CCTV security, warden availability, and transparent house rules.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 border h-100">
                    <div class="city-icon-wrap mb-3"><i class="bi bi-lightning-charge"></i></div>
                    <h5 class="fw-bold">Instant AJAX Shortlisting</h5>
                    <p class="text-muted small mb-0">Filter by city, budget, or gender and shortlist favorite properties in real time without page reloads.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 border h-100">
                    <div class="city-icon-wrap mb-3"><i class="bi bi-wallet2"></i></div>
                    <h5 class="fw-bold">Student-Friendly Pricing</h5>
                    <p class="text-muted small mb-0">Clear monthly rent breakdown with WiFi, meals, and housekeeping options suited for college budgets.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-interest-btn').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const propId = Number(btn.dataset.propertyId);
            btn.disabled = true;
            const res = await PGLife.toggleInterest(propId);
            btn.disabled = false;
            if (res) {
                btn.classList.toggle('active', res.is_interested);
                const icon = btn.querySelector('i');
                icon.className = 'bi ' + (res.is_interested ? 'bi-heart-fill' : 'bi-heart');
                btn.querySelector('.js-interest-count').textContent = res.interested_count;
            }
        });
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
