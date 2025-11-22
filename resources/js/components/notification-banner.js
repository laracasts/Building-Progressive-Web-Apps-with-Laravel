const urlBase64ToUint8Array = function (base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding)
        .replace(/-/g, '+')
        .replace(/_/g, '/');

    const rawData = atob(base64);
    const outputArray = new Uint8Array(rawData.length);

    for (let i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i);
    }

    return outputArray;
};

document.addEventListener('alpine:init', () => {
    Alpine.data('notificationBanner', () => {
        return {
            message: '',
            state: 'default',
            subscribed: false,

            async init() {
                if (!('Notification' in window)) {
                    this.state = 'unsupported';
                    this.message = 'This browser does not support notifications';
                    return;
                }

                this.state = Notification.permission; // 'default', 'granted', 'denied'

                if (this.state === 'denied') {
                    this.message = 'You blocked notifications in your browser settings.';
                }

                if (this.state !== 'granted') {
                    return;
                }

                const registration = await navigator.serviceWorker.ready;
                const existing = await registration.pushManager.getSubscription();

                this.subscribed = !!existing;
            },
            async request() {
                try {
                    const result = await Notification.requestPermission();
                    this.state = result;

                    if (this.state === 'granted') {
                        this.message = `Thanks! We'll notify you of new activity`;
                    } else if (this.state === 'denied') {
                        this.message = 'You blocked notifications in your browser settings';
                    }
                } catch (e) {
                    console.log(e);
                    this.message = 'something went wrong requesting permission';
                }
            },
            async setupPushNotifications() {
                await this.request();

                if (this.state === 'granted') {
                    this.subscribe();
                }
            },
            async storeSubscription(subscription) {
                const csrfToken = document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute('content');

                await fetch('/push-subscriptions', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(subscription)
                });
            },
            async subscribe() {
                try {
                    const registration = await navigator.serviceWorker.ready;
                    const existing = await registration.pushManager.getSubscription();

                    if (existing) {
                        this.subscribed = true;
                        this.message = 'Already subscribed';
                        return;
                    }

                    const vapidKey = document
                        .querySelector('meta[name="vapid-public-key"]')
                        ?.getAttribute('content');

                    const applicationServerKey = urlBase64ToUint8Array(vapidKey);

                    const subscription = await registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey
                    });

                    await this.storeSubscription(subscription);

                    this.subscribed = true;
                    this.message = 'Push subscription saved';
                } catch (e) {
                    console.error(e);
                    this.message = 'Unable to subscribe to push.';
                }
            }
        };
    });
});