import './bootstrap';
import './components/notification-banner.js';
import './components/push-unsubscribe.js';
import './components/reading-form.js';
import { ensurePwaToken } from './storage/pwa-storage.js';



document.addEventListener('alpine:init', () => {
    
    ensurePwaToken();

    Alpine.store('net', {
        online: navigator.onLine,
        lastChangedAt: null,
        confirmedOnline: navigator.onLine,

        init() {
            this.online = navigator.onLine;

            // setInterval(() => {
            //     if (this.online) {
            //         this.probe();
            //     }
            // }, 3000);

            window.addEventListener('online', () => this.setStatus(true));
            window.addEventListener('offline', () => this.setStatus(false));
        },

        async probe() {
            try {
                const res = await fetch('/health', {cache: 'no-store'});
                this.confirmedOnline = res.ok || res.status === 204;
            } catch {
                this.confirmedOnline = false;
            }
        },

        setStatus(value) {
            this.online = value;
            this.lastChangedAt = (new Date()).toISOString();
            this.confirmedOnline = value;
        }

    });
})