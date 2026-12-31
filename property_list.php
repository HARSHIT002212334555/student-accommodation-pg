<?php
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db_connection();
$cities = fetch_cities($pdo);

$initialFilters = [
    'city' => $_GET['city'] ?? '',
    'gender' => $_GET['gender'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
    'q' => $_GET['q'] ?? '',
    'sort' => $_GET['sort'] ?? 'rating_desc',
];

$initialProperties = fetch_properties($pdo, $initialFilters, current_user_id());

$pageTitle = !empty($initialFilters['city'])
    ? 'PGs in ' . $initialFilters['city'] . ' | PG Life'
    : 'Explore Student PGs | PG Life';

include __DIR__ . '/includes/header.php';
?>

<section class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1 small">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Explore PGs</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold mb-0">Find Your Ideal Student Accommodation</h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                    <i class="bi bi-filetype-jsx text-primary me-1"></i>
                    Powered by React 18 + AJAX
                </span>
            </div>
        </div>
    </div>
</section>

<section class="py-4 flex-grow-1">
    <div class="container">
        <!-- React Root Mount Point -->
        <div id="react-property-listing-root">
            <!-- Progressive SSR Fallback while React initializes -->
            <div class="text-center py-5 text-muted">
                <div class="spinner-border text-primary mb-2" role="status"></div>
                <p class="small mb-0">Loading interactive PG listings...</p>
            </div>
        </div>
    </div>
</section>

<script>
window.__PG_INITIAL_DATA__ = <?= json_encode([
    'cities' => $cities,
    'initialFilters' => $initialFilters,
    'initialProperties' => $initialProperties,
    'loggedIn' => is_logged_in(),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>

<?php
$extraScripts = '
<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="assets/js/react/PropertyListingApp.js"></script>
';
include __DIR__ . '/includes/footer.php';
?>
