import './bootstrap';
import Alpine from 'alpinejs';
import ApexCharts from 'apexcharts';

window.Alpine = Alpine;
window.ApexCharts = ApexCharts;

// ─── Alpine Stores ────────────────────────────────────────────────────────────

Alpine.store('notifications', {
    items: [],
    counter: 0,

    add(type, message, duration = 4000) {
        const id = ++this.counter;
        this.items.push({ id, type, message });
        if (duration > 0) {
            setTimeout(() => this.remove(id), duration);
        }
        return id;
    },

    remove(id) {
        const idx = this.items.findIndex(n => n.id === id);
        if (idx !== -1) this.items.splice(idx, 1);
    },

    success(msg)  { return this.add('success', msg); },
    error(msg)    { return this.add('error',   msg, 6000); },
    warning(msg)  { return this.add('warning', msg, 5000); },
    info(msg)     { return this.add('info',    msg); },
});

Alpine.store('modal', {
    active: null,
    data: {},

    open(name, data = {}) {
        this.active = name;
        this.data = data;
    },
    close() {
        this.active = null;
        this.data = {};
    },
    is(name) {
        return this.active === name;
    },
});

Alpine.store('sidebar', {
    open: true,
    toggle() { this.open = !this.open; },
});

// ─── Alpine Components ────────────────────────────────────────────────────────

Alpine.data('dropdown', () => ({
    open: false,
    toggle() { this.open = !this.open; },
    close() { this.open = false; },
}));

Alpine.data('confirm', ({ message = 'Êtes-vous sûr ?', onConfirm = () => {} } = {}) => ({
    show: false,
    message,
    onConfirm,
    open(msg, fn) {
        this.message = msg || this.message;
        if (fn) this.onConfirm = fn;
        this.show = true;
    },
    confirm() {
        this.onConfirm();
        this.show = false;
    },
    cancel() { this.show = false; },
}));

Alpine.data('tabs', (initial = 0) => ({
    active: initial,
    setTab(idx) { this.active = idx; },
    isActive(idx) { return this.active === idx; },
}));

Alpine.data('tooltip', (text = '') => ({
    text,
    show: false,
}));

// ─── Livewire Events → Alpine Notifications ──────────────────────────────────

document.addEventListener('livewire:init', () => {
    Livewire.on('notify', ({ type, message }) => {
        Alpine.store('notifications').add(type, message);
    });

    Livewire.on('success', (message) => {
        Alpine.store('notifications').success(
            Array.isArray(message) ? message[0] : message
        );
    });

    Livewire.on('error', (message) => {
        Alpine.store('notifications').error(
            Array.isArray(message) ? message[0] : message
        );
    });

    Livewire.on('openModal', ({ name, data }) => {
        Alpine.store('modal').open(name, data || {});
    });

    Livewire.on('closeModal', () => {
        Alpine.store('modal').close();
    });
});

// ─── Helpers ─────────────────────────────────────────────────────────────────

window.formatCurrency = (amount, symbol = 'FCFA') => {
    return new Intl.NumberFormat('fr-FR').format(amount) + ' ' + symbol;
};

window.formatDate = (date) => {
    return new Intl.DateTimeFormat('fr-FR', {
        day: '2-digit', month: '2-digit', year: 'numeric'
    }).format(new Date(date));
};

// ─── Initialize ───────────────────────────────────────────────────────────────

Alpine.start();
