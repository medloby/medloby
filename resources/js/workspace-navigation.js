export function mountWorkspaceNavigation(container) {
    const toggle = container.querySelector('[data-mobile-toggle]');
    const menu = container.querySelector('#' + toggle.getAttribute('aria-controls'));

    function setOpen(open) {
        toggle.setAttribute('aria-expanded', String(open));
    }

    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));

    container.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getClientRects().length && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });

    menu.addEventListener('click', (event) => {
        if (event.target.closest('a') && toggle.getClientRects().length) {
            const focusInMenu = menu.contains(document.activeElement);
            setOpen(false);
            if (focusInMenu) {
                toggle.focus();
            }
        }
    });
}
