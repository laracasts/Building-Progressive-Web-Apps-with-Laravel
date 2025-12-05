document.addEventListener('alpine:init', () => {
    Alpine.data('pushUnsubscribe', () => {
        return {
            async disable() {
                if (!('Notification' in window)) {
                    alert('This browser does not support notifications');
                    return;
                }

                try {
                    const registration = await navigator.serviceWorker.ready;
                    const subscription = await registration.pushManager.getSubscription();

                    if (!subscription) {
                        alert('This device is not currently subscribed');
                        return;
                    }

                    const endpoint = subscription.endpoint;
                    const unsubbed = await subscription.unsubscribe();

                    if (!unsubbed) {
                        console.warn('Subscription reported as not unsubscribed');
                    }

                    const csrfToken = document.querySelector('meta[name="csrf-token"]')
                        ?.getAttribute('content');

                    await fetch('/push-subscriptions', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type' : 'application/json',
                            'Accept' : 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({endpoint})
                    });

                    alert('Notifications have been disabled on this device.');
                } catch (error) {
                    console.log(error);
                    alert('Unable to disable notifications for this device');
                }
            }
        };
    });
});