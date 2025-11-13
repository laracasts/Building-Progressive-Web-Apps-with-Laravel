import './bootstrap';

document.addEventListener('alpine:init', () => {
    Alpine.store('net', {
        online: navigator.onLine,
        lastChangedAt: null,

        init() {
            this.online = navigator.onLine;

            window.addEventListener('online', () => this.setStatus(true));
            window.addEventListener('offline', () => this.setStatus(false));
        },

        setStatus(value) {
            this.online = value;
            this.lastChangedAt = (new Date()).toISOString();
        }

    });
})