<footer class="pg-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4 col-md-6">
                <a class="d-inline-flex align-items-center gap-2 text-decoration-none mb-3" href="index.php">
                    <span class="brand-logo"><i class="bi bi-buildings-fill"></i></span>
                    <span class="brand-text text-white">PG<span>Life</span></span>
                </a>
                <p class="text-white-50 small mb-3">
                    Verified, student-friendly Paying Guest (PG) accommodations across India's top university and tech hubs. Zero brokerage, transparent pricing.
                </p>
                <div class="d-flex gap-2">
                    <span class="badge bg-white bg-opacity-10 text-white fw-normal">PHP 8 + MySQL</span>
                    <span class="badge bg-white bg-opacity-10 text-white fw-normal">AJAX + React 18</span>
                    <span class="badge bg-white bg-opacity-10 text-white fw-normal">Bootstrap 5</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-semibold mb-3">Popular Cities</h6>
                <ul class="list-unstyled footer-links small">
                    <li><a href="property_list.php?city=Delhi">PG in Delhi</a></li>
                    <li><a href="property_list.php?city=Mumbai">PG in Mumbai</a></li>
                    <li><a href="property_list.php?city=Bengaluru">PG in Bengaluru</a></li>
                    <li><a href="property_list.php?city=Pune">PG in Pune</a></li>
                    <li><a href="property_list.php?city=Hyderabad">PG in Hyderabad</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="text-white fw-semibold mb-3">Quick Links</h6>
                <ul class="list-unstyled footer-links small">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="property_list.php">All Properties</a></li>
                    <li><a href="dashboard.php">My Shortlist</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-semibold mb-3">Student Support</h6>
                <p class="text-white-50 small mb-1"><i class="bi bi-envelope me-2"></i>support@pglife.edu</p>
                <p class="text-white-50 small mb-2"><i class="bi bi-telephone me-2"></i>+91 98765 43210</p>
                <p class="text-white-50 small mb-0">Mon - Sat, 9:00 AM - 8:00 PM IST</p>
            </div>
        </div>

        <hr class="border-secondary border-opacity-25 my-4" />
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-white-50">
            <span>&copy; <?= date('Y') ?> PG Life — Student Accommodation Platform.</span>
            <span>Built for Internshala Web Development Training Project</span>
        </div>
    </div>
</footer>

<?php include __DIR__ . '/auth_modals.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/common.js"></script>
<?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
