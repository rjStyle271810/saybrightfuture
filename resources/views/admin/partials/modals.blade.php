<!-- Custom Unsaved Changes Modal (Apex Shadcn / Brand Styled) -->
<div class="modal fade unsaved-modal" id="unsavedChangesModal" tabindex="-1" aria-labelledby="unsavedChangesModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-lg);">
            <div class="modal-header px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle d-inline-flex p-1 text-warning" style="background: rgba(255, 255, 255, 0.15);">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </span>
                    <h6 class="modal-title fw-bold m-0" id="unsavedChangesModalLabel">Unsaved Changes Detected</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-semibold mb-2">You have unsaved edits on this page.</h6>
                <p class="text-muted small mb-0">If you leave without saving, your newly modified content will be discarded. What would you like to do?</p>
            </div>
            <div class="modal-footer px-4 py-3 d-flex justify-content-end gap-2 flex-nowrap">
                <button type="button" class="btn btn-brand px-4 text-nowrap" data-bs-dismiss="modal" id="stayHereBtn">
                    Stay Here
                </button>
                <button type="button" class="btn btn-outline-danger px-4 text-nowrap" id="discardExitBtn">
                    Discard &amp; Exit
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Custom Confirmation Modal (Apex Shadcn / Brand Styled) -->
<div class="modal fade custom-confirm-modal" id="customConfirmModal" tabindex="-1" aria-labelledby="customConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-lg);">
            <div class="modal-body p-4 text-center">
                <div class="confirm-icon-box mx-auto mb-3" id="customConfirmIconBox">
                    <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h5 class="fw-bold mb-2" id="customConfirmTitle">Confirm Action</h5>
                <p class="text-muted small mb-4" id="customConfirmMessage">Are you sure you want to proceed?</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal" id="customConfirmCancelBtn">Cancel</button>
                    <button type="button" class="btn btn-danger px-3" id="customConfirmProceedBtn">Proceed</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Logout Confirmation Modal -->
<div class="modal fade custom-confirm-modal" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-lg);">
            <div class="modal-body p-4 text-center">
                <div class="confirm-icon-box mx-auto mb-3">
                    <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </div>
                <h5 class="fw-bold mb-2">Sign Out Confirmation</h5>
                <p class="text-muted small mb-4">Are you sure you want to end your administration session?</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-3" onclick="document.getElementById('adminLogoutForm').submit()">
                        Sign Out
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('logout') }}" id="adminLogoutForm" class="d-none">
    @csrf
</form>

<!-- Reusable Toast Notification Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="adminToastContainer" style="z-index: 1090;"></div>

<script>
    // Global Unsaved Changes Guard
    let isFormDirty = false;
    let pendingNavigationUrl = null;

    // Global Custom Confirmation Modal Helper
    window.showCustomConfirm = function(title, message, onConfirmCallback, options = {}) {
        if (typeof message === 'function') {
            options = onConfirmCallback || {};
            onConfirmCallback = message;
            message = title;
            title = (options && options.title) ? options.title : 'Confirm Action';
        }

        const modalEl = document.getElementById('customConfirmModal');
        if (!modalEl || !window.bootstrap) {
            if (typeof onConfirmCallback === 'function') {
                onConfirmCallback();
            }
            return;
        }

        const titleEl = document.getElementById('customConfirmTitle');
        const msgEl = document.getElementById('customConfirmMessage');
        const proceedBtn = document.getElementById('customConfirmProceedBtn');
        const cancelBtn = document.getElementById('customConfirmCancelBtn');

        if (titleEl) titleEl.textContent = title || 'Confirm Action';
        if (msgEl) msgEl.textContent = message || 'Are you sure you want to proceed?';

        if (proceedBtn) {
            proceedBtn.textContent = (options && options.confirmText) ? options.confirmText : 'Proceed';
            proceedBtn.className = (options && options.btnClass) ? options.btnClass : 'btn btn-danger px-3';
        }
        if (cancelBtn) {
            cancelBtn.textContent = (options && options.cancelText) ? options.cancelText : 'Cancel';
        }

        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

        const newProceedBtn = proceedBtn.cloneNode(true);
        proceedBtn.parentNode.replaceChild(newProceedBtn, proceedBtn);

        newProceedBtn.addEventListener('click', function () {
            modal.hide();
            if (typeof onConfirmCallback === 'function') {
                onConfirmCallback();
            }
        });

        modal.show();
    };

    // Global Admin Toast Notification Helper
    window.showAdminToast = function(message, type = 'success') {
        let container = document.getElementById('adminToastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'adminToastContainer';
            container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            container.style.zIndex = '1090';
            document.body.appendChild(container);
        }

        const toastId = 'toast_' + Date.now() + '_' + Math.random().toString(36).substr(2, 5);

        let iconSvg = '';
        if (type === 'success') {
            iconSvg = '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
        } else if (type === 'danger' || type === 'error') {
            iconSvg = '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>';
        } else if (type === 'warning') {
            iconSvg = '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
        } else {
            iconSvg = '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
        }

        const toastHtml = `
            <div id="${toastId}" class="toast admin-toast admin-toast-${type} shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500">
                <div class="toast-body d-flex align-items-center gap-3">
                    <span class="toast-icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
                        ${iconSvg}
                    </span>
                    <div class="toast-message flex-grow-1 fw-medium">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', toastHtml);
        const toastEl = document.getElementById(toastId);
        if (window.bootstrap && bootstrap.Toast) {
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
            toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
        } else {
            toastEl.style.display = 'block';
            setTimeout(() => toastEl.remove(), 4500);
        }
    };

    if (typeof window.__acfPrevPath === 'undefined') {
        window.__acfPrevPath = sessionStorage.getItem('acf_last_path');
        sessionStorage.setItem('acf_last_path', window.location.pathname);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const watchedForms = Array.from(document.querySelectorAll('form:not(#adminLogoutForm):not(#uploadMediaForm):not(#deleteMediaForm)'))
            .filter(form => (form.getAttribute('method') || 'get').toLowerCase() !== 'get' && !form.hasAttribute('data-no-dirty-track'));

        const serializeForm = (form) => {
            const entries = [];
            const data = new FormData(form);
            for (const [key, val] of data.entries()) {
                if (key === '_token' || key === '_method') continue;
                entries.push([key, val instanceof File ? val.name : String(val)]);
            }
            return JSON.stringify(entries);
        };

        const initialSnapshots = new Map();
        // Capture baseline after initial page scripts settle
        setTimeout(() => {
            watchedForms.forEach(form => initialSnapshots.set(form, serializeForm(form)));
        }, 150);

        let isSubmitting = false;
        let historyPushed = false;

        const hasActualChanges = () => {
            if (isSubmitting) return false;
            return watchedForms.some(form => {
                const baseline = initialSnapshots.get(form);
                return baseline !== undefined && serializeForm(form) !== baseline;
            });
        };

        watchedForms.forEach(form => {
            const syncDirtyState = () => {
                isFormDirty = hasActualChanges();
                if (isFormDirty && !historyPushed) {
                    historyPushed = true;
                    try {
                        window.history.pushState({ unsavedChanges: true }, document.title, window.location.href);
                    } catch (err) {}
                }
            };

            form.addEventListener('input', syncDirtyState);
            form.addEventListener('change', syncDirtyState);
            form.addEventListener('submit', () => {
                isSubmitting = true;
                isFormDirty = false;
            });
        });

        let pendingAction = null; // 'url' | 'reload' | 'back'

        // Intercept keyboard refresh (F5 / Ctrl+R / Cmd+R) with custom modal instead of native browser popup
        document.addEventListener('keydown', function (e) {
            const isRefreshKey = e.key === 'F5' || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'r');
            if (!isRefreshKey || !hasActualChanges()) return;
            e.preventDefault();
            e.stopPropagation();
            pendingAction = 'reload';
            pendingNavigationUrl = null;
            const modalEl = document.getElementById('unsavedChangesModal');
            if (modalEl && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });

        // Auto-save new post as Draft if user leaves/refreshes after filling fields
        window.addEventListener('pagehide', function () {
            if (!hasActualChanges()) return;
            const createForm = watchedForms.find(form => {
                const methodInput = form.querySelector('input[name="_method"]');
                const isCreate = !methodInput || methodInput.value.toUpperCase() === 'POST';
                const statusSelect = form.querySelector('select[name="status"]');
                const titleInput = form.querySelector('input[name="title"], input[name="question"]');
                return isCreate && statusSelect && titleInput && titleInput.value.trim() !== '';
            });
            if (createForm) {
                const fd = new FormData(createForm);
                fd.set('status', 'draft');
                try {
                    fetch(createForm.action, { method: 'POST', body: fd, keepalive: true, credentials: 'same-origin' });
                } catch (err) {}
            }
        });

        // Intercept all in-page link navigation when form is actually dirty
        document.addEventListener('click', function (e) {
            isFormDirty = hasActualChanges();
            if (!isFormDirty) return;

            const link = e.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank') {
                return;
            }
            if (link.hasAttribute('data-bs-toggle') || link.classList.contains('dropdown-toggle')) {
                return;
            }

            e.preventDefault();
            e.stopPropagation();
            pendingAction = 'url';
            pendingNavigationUrl = link.href;

            const modalEl = document.getElementById('unsavedChangesModal');
            if (modalEl && window.bootstrap) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                const searchModal = link.closest('#adminSearchModal.show');
                if (searchModal) {
                    searchModal.addEventListener('hidden.bs.modal', () => modal.show(), { once: true });
                    bootstrap.Modal.getInstance(searchModal)?.hide();
                } else {
                    modal.show();
                }
            }
        }, true);

        // Intercept browser back button if dirty
        window.addEventListener('popstate', function (e) {
            isFormDirty = hasActualChanges();
            if (isFormDirty) {
                // Keep the current URL state intact
                try {
                    window.history.pushState({ unsavedChanges: true }, document.title, window.location.href);
                } catch (err) {}
                pendingAction = 'back';
                pendingNavigationUrl = null;
                const modalEl = document.getElementById('unsavedChangesModal');
                if (modalEl && window.bootstrap) {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();
                }
            }
        });

        // Discard & Exit button action
        const discardBtn = document.getElementById('discardExitBtn');
        if (discardBtn) {
            discardBtn.addEventListener('click', function () {
                isSubmitting = true;
                isFormDirty = false;
                const modalEl = document.getElementById('unsavedChangesModal');
                if (modalEl && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                }
                if (pendingAction === 'reload') {
                    window.location.reload();
                } else if (pendingNavigationUrl) {
                    window.location.href = pendingNavigationUrl;
                } else {
                    window.history.back();
                }
            });
        }
    });

    function promptLogout() {
        const modalEl = document.getElementById('logoutConfirmModal');
        if (modalEl && window.bootstrap) {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }
    }
</script>
