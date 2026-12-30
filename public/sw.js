self.addEventListener('push', function (event) {
    if (!event.data) return;

    const payload = event.data.json();
    const title = payload.title || 'Notifikasi Baru';
    const options = {
        body: payload.body || '',
        icon: payload.icon || '/favicon.ico',
        data: payload.data || { url: '/' },
    };

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    const targetUrl = (event.notification.data && event.notification.data.url) ? event.notification.data.url : '/';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            for (const client of clientList) {
                if (client.url === targetUrl && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});