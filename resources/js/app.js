const sidebar = document.querySelector('#app-sidebar');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarClose = document.querySelector('[data-sidebar-close]');
const sidebarBackdrop = document.querySelector('[data-sidebar-backdrop]');
const mobileViewport = window.matchMedia('(max-width: 1023px)');

if (
    sidebar instanceof HTMLElement
    && sidebarToggle instanceof HTMLButtonElement
    && sidebarClose instanceof HTMLButtonElement
    && sidebarBackdrop instanceof HTMLButtonElement
) {
    const setSidebarOpen = (isOpen, returnFocus = false) => {
        const shouldOpen = mobileViewport.matches && isOpen;

        sidebar.classList.toggle('-translate-x-full', !shouldOpen);
        sidebarBackdrop.classList.toggle('hidden', !shouldOpen);
        sidebar.inert = mobileViewport.matches && !shouldOpen;
        sidebarToggle.setAttribute('aria-expanded', String(shouldOpen));
        document.body.classList.toggle('overflow-hidden', shouldOpen);

        if (returnFocus) {
            (shouldOpen ? sidebarClose : sidebarToggle).focus();
        }
    };

    sidebar.inert = mobileViewport.matches;
    sidebarToggle.addEventListener('click', () => {
        setSidebarOpen(sidebarToggle.getAttribute('aria-expanded') !== 'true', true);
    });
    sidebarClose.addEventListener('click', () => setSidebarOpen(false, true));
    sidebarBackdrop.addEventListener('click', () => setSidebarOpen(false, true));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebarToggle.getAttribute('aria-expanded') === 'true') {
            setSidebarOpen(false, true);
        }
    });
    mobileViewport.addEventListener('change', () => setSidebarOpen(false));
}
