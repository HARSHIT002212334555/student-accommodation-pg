/**
 * Shared Client Utilities, AJAX Auth & Toast Notifications
 */

window.PGLife = (function () {
    function showToast(message, type = 'success') {
        const container = document.getElementById('pgToastContainer');
        if (!container) return;

        const bgClass =
            type === 'error'
                ? 'text-bg-danger'
                : type === 'warning'
                ? 'text-bg-warning'
                : 'text-bg-dark';

        const icon =
            type === 'error'
                ? 'bi-exclamation-circle-fill text-white'
                : type === 'warning'
                ? 'bi-info-circle-fill'
                : 'bi-check-circle-fill text-success';

        const toastEl = document.createElement('div');
        toastEl.className = `toast align-items-center ${bgClass} border-0 rounded-3 shadow`;
        toastEl.setAttribute('role', 'alert');
        toastEl.innerHTML = `
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2 small fw-medium">
                    <i class="bi ${icon}"></i>
                    <span>${escapeHtml(message)}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        container.appendChild(toastEl);
        const toast = new bootstrap.Toast(toastEl, { delay: 3200 });
        toast.show();
        toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatPrice(price) {
        return '₹' + Number(price || 0).toLocaleString('en-IN');
    }

    function genderLabel(gender) {
        switch ((gender || '').toLowerCase()) {
            case 'male':
                return 'Boys PG';
            case 'female':
                return 'Girls PG';
            default:
                return 'Co-Living';
        }
    }

    function genderBadgeClass(gender) {
        switch ((gender || '').toLowerCase()) {
            case 'male':
                return 'badge-boys';
            case 'female':
                return 'badge-girls';
            default:
                return 'badge-unisex';
        }
    }

    function updateNavbarAuth(user) {
        document.body.dataset.loggedIn = '1';
        const navAuthArea = document.getElementById('navAuthArea');
        if (navAuthArea && user) {
            navAuthArea.innerHTML = `
                <a href="dashboard.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-person-circle me-1"></i>${escapeHtml(user.name)}
                </a>
                <a href="logout.php" class="btn btn-light btn-sm rounded-pill px-3 text-danger border">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            `;
        }
        window.dispatchEvent(new CustomEvent('pglife:auth-changed', { detail: { loggedIn: true, user } }));
    }

    function updateShortlistBadge(count) {
        const badge = document.getElementById('navShortlistBadge');
        if (!badge) return;
        badge.textContent = count;
        if (Number(count) > 0) {
            badge.classList.remove('d-none');
        } else {
            badge.classList.add('d-none');
        }
    }

    async function toggleInterest(propertyId) {
        const res = await fetch('api/toggle_interest.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ property_id: propertyId }),
        });
        const data = await res.json();

        if (res.status === 401 || data.requires_auth) {
            showToast('Please login to shortlist PG properties.', 'warning');
            const loginModalEl = document.getElementById('loginModal');
            if (loginModalEl) {
                bootstrap.Modal.getOrCreateInstance(loginModalEl).show();
            }
            return null;
        }

        if (!data.success) {
            showToast(data.message || 'Could not update shortlist.', 'error');
            return null;
        }

        updateShortlistBadge(data.user_shortlist_count);
        showToast(data.message, 'success');
        window.dispatchEvent(new CustomEvent('pglife:shortlist-changed', { detail: data }));
        return data;
    }

    function setFormLoading(btn, isLoading) {
        if (!btn) return;
        const spinner = btn.querySelector('.spinner-border');
        btn.disabled = isLoading;
        if (spinner) {
            spinner.classList.toggle('d-none', !isLoading);
        }
    }

    function showFormAlert(el, message, isError = true) {
        if (!el) return;
        el.textContent = message;
        el.className = `alert py-2 small ${isError ? 'alert-danger' : 'alert-success'}`;
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Demo login autofill button
        const demoBtn = document.getElementById('fillDemoLoginBtn');
        if (demoBtn) {
            demoBtn.addEventListener('click', () => {
                const emailInput = document.getElementById('loginEmail');
                const passInput = document.getElementById('loginPassword');
                if (emailInput) emailInput.value = 'aarav@student.edu';
                if (passInput) passInput.value = 'Student@123';
            });
        }

        // AJAX Login
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = document.getElementById('loginSubmitBtn');
                const alertEl = document.getElementById('loginAlert');
                alertEl.classList.add('d-none');
                setFormLoading(btn, true);

                try {
                    const formData = Object.fromEntries(new FormData(loginForm).entries());
                    const res = await fetch('api/login.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(formData),
                    });
                    const data = await res.json();

                    if (!data.success) {
                        showFormAlert(alertEl, data.message || 'Login failed.');
                    } else {
                        showFormAlert(alertEl, data.message, false);
                        updateNavbarAuth(data.user);
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
                            if (modal) modal.hide();
                            // Refresh shortlist count if on non-React pages
                            if (window.location.pathname.endsWith('dashboard.php')) {
                                window.location.reload();
                            }
                        }, 450);
                    }
                } catch (err) {
                    showFormAlert(alertEl, 'Network error. Please try again.');
                } finally {
                    setFormLoading(btn, false);
                }
            });
        }

        // AJAX Signup
        const signupForm = document.getElementById('signupForm');
        if (signupForm) {
            signupForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = document.getElementById('signupSubmitBtn');
                const alertEl = document.getElementById('signupAlert');
                alertEl.classList.add('d-none');
                setFormLoading(btn, true);

                try {
                    const formData = Object.fromEntries(new FormData(signupForm).entries());
                    const res = await fetch('api/signup.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(formData),
                    });
                    const data = await res.json();

                    if (!data.success) {
                        showFormAlert(alertEl, data.message || 'Signup failed.');
                    } else {
                        showFormAlert(alertEl, data.message, false);
                        updateNavbarAuth(data.user);
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('signupModal'));
                            if (modal) modal.hide();
                            if (window.location.pathname.endsWith('dashboard.php')) {
                                window.location.reload();
                            }
                        }, 450);
                    }
                } catch (err) {
                    showFormAlert(alertEl, 'Network error. Please try again.');
                } finally {
                    setFormLoading(btn, false);
                }
            });
        }
    });

    return {
        showToast,
        escapeHtml,
        formatPrice,
        genderLabel,
        genderBadgeClass,
        toggleInterest,
        updateShortlistBadge,
    };
})();
