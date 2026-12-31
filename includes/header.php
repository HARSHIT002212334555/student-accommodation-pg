<?php
if (!isset($pageTitle)) {
    $pageTitle = 'PG Life | Student Accommodation & PG Finder';
}
$currentUser = current_user_id();
$shortlistBadge = 0;
if ($currentUser !== null && isset($pdo)) {
    $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM interested_users WHERE user_id = ?");
    $cntStmt->execute([$currentUser]);
    $shortlistBadge = (int) $cntStmt->fetchColumn();
}
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
</head>
<body data-logged-in="<?= $currentUser !== null ? '1' : '0' ?>">

<nav class="navbar navbar-expand-lg sticky-top pg-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <span class="brand-logo"><i class="bi bi-buildings-fill"></i></span>
            <span class="brand-text">PG<span>Life</span></span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'property_list.php' ? 'active' : '' ?>" href="property_list.php">Explore PGs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                        Shortlist
                        <span id="navShortlistBadge" class="badge rounded-pill bg-teal ms-1 <?= $shortlistBadge > 0 ? '' : 'd-none' ?>"><?= $shortlistBadge ?></span>
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2" id="navAuthArea">
                <?php if ($currentUser !== null): ?>
                    <a href="dashboard.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-person-circle me-1"></i><?= e(current_user_name()) ?>
                    </a>
                    <a href="logout.php" class="btn btn-light btn-sm rounded-pill px-3 text-danger border">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </a>
                <?php else: ?>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#signupModal">
                        <i class="bi bi-person-plus me-1"></i>Signup
                    </button>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Global Toast Container for Instant AJAX Feedback -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="pgToastContainer" style="z-index: 1090;"></div>
