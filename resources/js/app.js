import { mountWorkspaceNavigation } from './workspace-navigation';

const publicMenu = document.querySelector('[data-public-menu]');

if (publicMenu) {
    const menuToggle = publicMenu.querySelector('summary');

    publicMenu.addEventListener('click', (event) => {
        if (event.target.closest('nav a')) {
            publicMenu.open = false;
        }
    });

    publicMenu.addEventListener('focusout', (event) => {
        if (!publicMenu.contains(event.relatedTarget)) {
            publicMenu.open = false;
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !publicMenu.open) {
            return;
        }

        const focusInMenu = publicMenu.contains(document.activeElement);
        publicMenu.open = false;
        if (focusInMenu) {
            menuToggle.focus();
        }
    });
}

const workspace = document.getElementById('offer-workspace');

if (workspace) {
    mountWorkspaceNavigation(workspace.querySelector('[data-mobile-navigation]'));
    import('./package-offers').then(({ mountPackageOffers }) => mountPackageOffers(workspace));
}

const admin = document.querySelector('[data-platform-admin]');
if (admin) {
    import('./platform-admin').then(({ mountPlatformAdmin }) => mountPlatformAdmin(admin));
}
