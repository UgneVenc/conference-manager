import Alpine from 'alpinejs';

Alpine.data('navigation', () => ({
    menuOpen: false,

    toggleMenu() {
        this.menuOpen = !this.menuOpen;
    },

    get menuExpanded() {
        return String(this.menuOpen);
    },
}));

Alpine.data('deleteConfirmation', () => ({
    confirmDelete(event) {
        if (!window.confirm(event.currentTarget.dataset.confirmMessage)) {
            event.preventDefault();
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();
