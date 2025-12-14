import {getAllOutboxItems, deleteOutboxItem} from './outbox.js';

export async function processOutbox({dryRun = false} = {}) {
    const items = await getAllOutboxItems();

    if (items.length === 0) {
        console.log('[SW] Outbox is empty; nothing to process.');
        return;
    }

    items.sort((a, b) => a.createdAt.localeCompare(b.createdAt));

    for (const item of items) {
        console.log('[SW] Outbox item: ', item);

        if (dryRun) {
            console.log('[SW] Dry run.');
            continue;
        }

        try {
            const respose = await fetch(item.endpoint, {
                method: item.method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(item.payload)
            });

            if (response.ok) {
                console.log('[SW] synced item.', item.id);
                deleteOutboxItem(item.id);
            } else {
                console.warn('[SW] server rejected item: ', item.id);
            }
        } catch (err) {
            console.warn('[SW] network error.', item.id);
        }
    }
}