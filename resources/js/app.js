const menuButton = document.getElementById('menu-button');
const drawer = document.getElementById('menu-drawer');

if (menuButton && drawer) {
    const panel = drawer.querySelector('[role="dialog"]');
    const closeButtons = drawer.querySelectorAll('[data-menu-close]');
    const overlay = drawer.querySelector('[data-menu-overlay]');
    const focusableSelector =
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

    const openDrawer = () => {
        drawer.hidden = false;
        menuButton.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');

        const firstFocusable = panel.querySelector(focusableSelector);
        firstFocusable?.focus();
    };

    const closeDrawer = () => {
        drawer.hidden = true;
        menuButton.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('overflow-hidden');
        menuButton.focus();
    };

    menuButton.addEventListener('click', () => {
        if (drawer.hidden) {
            openDrawer();
        } else {
            closeDrawer();
        }
    });

    closeButtons.forEach((button) => button.addEventListener('click', closeDrawer));
    overlay?.addEventListener('click', closeDrawer);

    // Keep Tab inside the open drawer, and let Escape close it.
    drawer.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            closeDrawer();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = Array.from(panel.querySelectorAll(focusableSelector));
        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last?.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first?.focus();
        }
    });
}
