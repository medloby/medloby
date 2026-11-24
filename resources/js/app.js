import { mountWorkspaceNavigation } from './workspace-navigation';

const workspace = document.getElementById('offer-workspace');

if (workspace) {
    mountWorkspaceNavigation(workspace.querySelector('[data-mobile-navigation]'));
    import('./package-offers').then(({ mountPackageOffers }) => mountPackageOffers(workspace));
}

const admin = document.querySelector('[data-platform-admin]');
if (admin) {
    import('./platform-admin').then(({ mountPlatformAdmin }) => mountPlatformAdmin(admin));
}
