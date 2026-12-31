<!-- Signup Modal -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold" id="signupModalLabel">Create Student Account</h5>
                    <p class="text-muted small mb-0">Shortlist PGs and schedule visits effortlessly</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <div id="signupAlert" class="alert d-none py-2 small" role="alert"></div>
                <form id="signupForm" novalidate>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="signupName">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="signupName" name="name" placeholder="e.g. Rohan Verma" required />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="signupEmail">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="signupEmail" name="email" placeholder="rohan@college.edu" required />
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" for="signupPhone">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-phone"></i></span>
                                <input type="tel" class="form-control" id="signupPhone" name="phone" placeholder="9876543210" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" for="signupGender">Gender</label>
                            <select class="form-select" id="signupGender" name="gender">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="signupCollege">College / University (Optional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-mortarboard"></i></span>
                            <input type="text" class="form-control" id="signupCollege" name="college_name" placeholder="e.g. Delhi University" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="signupPassword">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="signupPassword" name="password" minlength="6" placeholder="Minimum 6 characters" required />
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold" id="signupSubmitBtn">
                        <span class="btn-label">Create Account</span>
                        <span class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                    </button>
                </form>
            </div>
            <div class="modal-footer border-0 justify-content-center pt-0 pb-3">
                <span class="small text-muted">
                    Already registered?
                    <a href="#" class="fw-semibold text-decoration-none" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">Login here</a>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold" id="loginModalLabel">Welcome Back</h5>
                    <p class="text-muted small mb-0">Login to manage your shortlisted PG properties</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <div id="loginAlert" class="alert d-none py-2 small" role="alert"></div>
                <form id="loginForm" novalidate>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="loginEmail">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="loginEmail" name="email" placeholder="aarav@student.edu" required />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="loginPassword">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Enter your password" required />
                        </div>
                    </div>
                    <div class="bg-light rounded-3 p-2 px-3 mb-3 small d-flex align-items-center justify-content-between">
                        <span class="text-muted">Demo: <code>aarav@student.edu</code> / <code>Student@123</code></span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" id="fillDemoLoginBtn">Auto-fill</button>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold" id="loginSubmitBtn">
                        <span class="btn-label">Login</span>
                        <span class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                    </button>
                </form>
            </div>
            <div class="modal-footer border-0 justify-content-center pt-0 pb-3">
                <span class="small text-muted">
                    New to PG Life?
                    <a href="#" class="fw-semibold text-decoration-none" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#signupModal">Create account</a>
                </span>
            </div>
        </div>
    </div>
</div>
