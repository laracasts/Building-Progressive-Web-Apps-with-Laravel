import {saveToOutbox} from '../storage/outbox.js';
import { ensurePwaToken } from '../storage/pwa-storage.js';

async function registerSync() {
    if ('serviceWorker' in navigator && 'SyncManager' in window) {
        try {
            const registration = await navigator.serviceWorker.ready;
            await registration.sync.register('sync-outbox');
        } catch (error) {
            console.warn('Background sync registration failed');
        }
    }
}


document.addEventListener('alpine:init', () => {
    Alpine.data('readingForm', () => {
        return {
            online: navigator.onLine,

            init() {
                window.addEventListener('online', () => this.online = true);
                window.addEventListener('offline', () => this.online = false);
            },

            async submitForm(e) {
                if (this.online) {
                    return;
                }

                e.preventDefault();

                const token = await ensurePwaToken();
                if (!token) {
                    console.warn('No token available.');
                    return;
                }

                const formData = new FormData(this.$el);
                const payload = {
                    value: formData.get('value'),
                    noted_at: formData.get('noted_at'),
                    notes: formData.get('notes'),
                };

                const item = {
                    id: crypto.randomUUID(),
                    endpoint: this.$el.action,
                    method: this.$el._method?.value ?? this.$el.method,
                    payload,
                    token,
                    createdAt: new Date().toISOString()
                };

                await saveToOutbox(item);
                await registerSync();
                
                if (item.method.toLowerCase() === 'post') {
                    this.$el.reset();
                }
            }
        };
    });
});