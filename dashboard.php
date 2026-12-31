<?php
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db_connection();
$userId = current_user_id();
$user = null;

if ($userId !== null) {
    $stmt = $pdo->prepare("SELECT id, name, email, phone, college_name, gender, created_at FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
}

$pageTitle = 'My Shortlist & Profile | PG Life';
include __DIR__ . '/includes/header.php';
?>

<section class="bg-white border-bottom py-4">
    <div class="container">
        <h1 class="h3 fw-bold mb-1">Student Dashboard &amp; Shortlist</h1>
        <p class="text-muted small mb-0">Manage your saved PG properties and account profile</p>
    </div>
</section>

<section class="py-4 flex-grow-1">
    <div class="container">
        <?php if ($user === null): ?>
            <div class="bg-white border rounded-4 p-5 text-center mx-auto" style="max-width: 540px;">
                <div class="city-icon-wrap mb-3"><i class="bi bi-person-lock"></i></div>
                <h4 class="fw-bold mb-2">Login to View Your Shortlist</h4>
                <p class="text-muted small mb-4">
                    Sign in to access your saved PG accommodations across cities and compare monthly rent &amp; ratings.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#loginModal">
                        Login Now
                    </button>
                    <button type="button" class="btn btn-outline-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#signupModal">
                        Create Account
                    </button>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <!-- Student Profile Card -->
                <div class="col-lg-4">
                    <div class="bg-white border rounded-4 p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="city-icon-wrap m-0"><i class="bi bi-person-check-fill"></i></div>
                            <div>
                                <h5 class="fw-bold mb-0"><?= e($user['name']) ?></h5>
                                <span class="text-muted small">Verified Student Account</span>
                            </div>
                        </div>
                        <hr />
                        <ul class="list-unstyled small mb-0 d-grid gap-2">
                            <li><i class="bi bi-envelope text-primary me-2"></i><?= e($user['email']) ?></li>
                            <li><i class="bi bi-phone text-primary me-2"></i><?= e($user['phone']) ?></li>
                            <?php if (!empty($user['college_name'])): ?>
                                <li><i class="bi bi-mortarboard text-primary me-2"></i><?= e($user['college_name']) ?></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <!-- React Shortlist Manager -->
                <div class="col-lg-8">
                    <div id="react-shortlist-root">
                        <div class="text-center py-5 text-muted">
                            <div class="spinner-border text-primary mb-2" role="status"></div>
                            <p class="small mb-0">Loading your shortlisted properties...</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
if ($user !== null) {
    $extraScripts = '
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="assets/js/react/ShortlistManager.js"></script>
    ';
}
include __DIR__ . '/includes/footer.php';
?>
