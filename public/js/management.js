(() => {
    const shell = document.querySelector('[data-management-shell]');
    if (!shell) {
        return;
    }

    const sidebar = shell.querySelector('#management-sidebar');
    const toggle = shell.querySelector('[data-sidebar-toggle]');
    const backdrop = shell.querySelector('[data-sidebar-backdrop]');
    const mobileQuery = window.matchMedia('(max-width: 720px)');

    const closeSidebar = (restoreFocus = false) => {
        shell.classList.remove('is-sidebar-open');
        if (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', toggle.dataset.openLabel || 'Open navigation menu');
        }
        if (backdrop) {
            backdrop.hidden = true;
        }
        document.body.classList.remove('admin-navigation-open');
        if (restoreFocus && toggle) {
            toggle.focus();
        }
    };

    const openSidebar = () => {
        shell.classList.add('is-sidebar-open');
        if (toggle) {
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', toggle.dataset.closeLabel || 'Close navigation menu');
        }
        if (backdrop) {
            backdrop.hidden = false;
        }
        document.body.classList.add('admin-navigation-open');
        const firstLink = sidebar ? sidebar.querySelector('a[href]') : null;
        if (firstLink) {
            firstLink.focus();
        }
    };

    if (toggle && sidebar && backdrop) {
        toggle.addEventListener('click', () => {
            if (shell.classList.contains('is-sidebar-open')) {
                closeSidebar(true);
            } else {
                openSidebar();
            }
        });

        backdrop.addEventListener('click', () => closeSidebar(true));

        sidebar.querySelectorAll('[data-sidebar-link]').forEach((link) => {
            link.addEventListener('click', () => {
                if (mobileQuery.matches) {
                    closeSidebar();
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && shell.classList.contains('is-sidebar-open')) {
                closeSidebar(true);
                return;
            }

            if (event.key === 'Tab' && mobileQuery.matches && shell.classList.contains('is-sidebar-open')) {
                const focusable = [...sidebar.querySelectorAll('a[href]'), toggle];
                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        mobileQuery.addEventListener('change', (event) => {
            if (!event.matches) {
                closeSidebar();
            } else if (sidebar.contains(document.activeElement) && toggle) {
                toggle.focus();
            }
        });
    }

    document.querySelectorAll('[data-management-toast]').forEach((toast) => {
        const dismiss = () => {
            toast.classList.add('is-leaving');
            window.setTimeout(() => toast.remove(), 180);
        };
        const dismissButton = toast.querySelector('[data-toast-dismiss]');

        if (dismissButton) {
            dismissButton.addEventListener('click', dismiss);
        }

        if (toast.hasAttribute('data-toast-autohide')) {
            window.setTimeout(dismiss, 6000);
        }
    });
})();
