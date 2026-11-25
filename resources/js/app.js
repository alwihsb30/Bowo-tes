/**
 * BOWO — Vanilla JS Foundation Helpers
 * Handles: flash dismissals, password visibility toggles, and mobile drawers.
 */

(function () {
    'use strict';

    // Prevent browser form resubmission prompts on back/refresh
    if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', window.location.href);
    }

    // 1. Global Flash Dismiss ([data-flash-dismiss])
    function dismissAlert(alertEl) {
        if (!alertEl || alertEl.dataset.dismissing === '1') return;
        alertEl.dataset.dismissing = '1';
        alertEl.classList.add('flash-dismissing');
        window.setTimeout(function () {
            alertEl.remove();
        }, 180);
    }

    document.addEventListener('click', function (event) {
        const dismissBtn = event.target.closest('[data-flash-dismiss]');
        if (!dismissBtn) return;

        const alertEl = dismissBtn.closest('[data-flash-alert], [role="alert"]');
        if (alertEl) {
            dismissAlert(alertEl);
        }
    });

    // Optional auto-dismiss for alerts marked with data-flash-autodismiss
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-flash-alert][data-flash-autodismiss]').forEach(function (alertEl) {
            const delay = parseInt(alertEl.getAttribute('data-flash-autodismiss'), 10) || 6000;
            window.setTimeout(function () {
                dismissAlert(alertEl);
            }, delay);
        });
    });

    // 2. Global Password Visibility Toggle ([data-toggle-password])
    document.addEventListener('click', function (event) {
        const toggleBtn = event.target.closest('[data-toggle-password]');
        if (!toggleBtn) return;

        const targetSelector = toggleBtn.getAttribute('data-toggle-password');
        let input = null;

        if (targetSelector) {
            input = document.getElementById(targetSelector) || document.querySelector(targetSelector);
        }
        if (!input) {
            const group = toggleBtn.closest('[data-password-group]');
            if (group) {
                input = group.querySelector('input[type="password"], input[type="text"]');
            }
        }
        if (!input) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        toggleBtn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
        toggleBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');

        const eyeOpen = toggleBtn.querySelector('[data-eye-open]');
        const eyeClosed = toggleBtn.querySelector('[data-eye-closed]');
        if (eyeOpen && eyeClosed) {
            eyeOpen.classList.toggle('hidden', isPassword);
            eyeClosed.classList.toggle('hidden', !isPassword);
        }
    });

    // 3. Mobile Drawer / Sidebar Toggle Helpers
    function setDrawerState(drawerId, open) {
        const drawer = document.getElementById(drawerId);
        if (!drawer) return;

        const backdropId = drawer.getAttribute('data-drawer-backdrop') || (drawerId + '-backdrop');
        const backdrop = document.getElementById(backdropId) || document.querySelector('[data-drawer-backdrop="' + drawerId + '"]');
        const triggers = document.querySelectorAll('[data-drawer-toggle="' + drawerId + '"]');

        if (open) {
            drawer.classList.remove('-translate-x-full', 'translate-x-full', 'hidden');
            drawer.setAttribute('data-drawer-open', 'true');
            if (backdrop) {
                backdrop.classList.remove('hidden');
            }
            document.body.classList.add('overflow-hidden');
        } else {
            const closeDir = drawer.getAttribute('data-drawer-direction') === 'right' ? 'translate-x-full' : '-translate-x-full';
            if (drawer.getAttribute('data-drawer-mode') === 'hidden') {
                drawer.classList.add('hidden');
            } else {
                drawer.classList.add(closeDir);
            }
            drawer.removeAttribute('data-drawer-open');
            if (backdrop) {
                backdrop.classList.add('hidden');
            }
            document.body.classList.remove('overflow-hidden');
        }

        triggers.forEach(function (btn) {
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    function closeAllDrawers() {
        document.querySelectorAll('[data-drawer-open="true"]').forEach(function (drawer) {
            if (drawer.id) {
                setDrawerState(drawer.id, false);
            }
        });
    }

    document.addEventListener('click', function (event) {
        const toggleTrigger = event.target.closest('[data-drawer-toggle]');
        if (toggleTrigger) {
            const drawerId = toggleTrigger.getAttribute('data-drawer-toggle');
            const drawer = document.getElementById(drawerId);
            if (!drawer) return;
            const isOpen = drawer.getAttribute('data-drawer-open') === 'true';
            setDrawerState(drawerId, !isOpen);
            return;
        }

        const closeTrigger = event.target.closest('[data-drawer-close]');
        if (closeTrigger) {
            const drawerId = closeTrigger.getAttribute('data-drawer-close');
            if (drawerId) {
                setDrawerState(drawerId, false);
            } else {
                closeAllDrawers();
            }
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAllDrawers();
        }
    });

    window.addEventListener('resize', function () {
        document.querySelectorAll('[data-drawer-open="true"]').forEach(function (drawer) {
            const bp = parseInt(drawer.getAttribute('data-drawer-breakpoint') || '768', 10);
            if (window.innerWidth >= bp && drawer.id) {
                setDrawerState(drawer.id, false);
            }
        });
    });
})();
