<!-- PWA Manifest -->
<link rel="manifest" href="/manifest.json">

<!-- Meta Tags for Mobile -->
<meta name="theme-color" content="#1e40af">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Bengkel Onderdil">

<!-- iOS Icons -->
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

<!-- Register Service Worker & Notifications -->
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(registration => {
                    console.log('ServiceWorker registration successful');
                })
                .catch(err => {
                    console.log('ServiceWorker registration failed: ', err);
                });
        });
    }

    // --- SYSTEM NOTIFICATION LOGIC ---

    // 1. Request Permission saat load
    document.addEventListener('DOMContentLoaded', () => {
        if ('Notification' in window) {
            if (Notification.permission !== 'granted' && Notification.permission !== 'denied') {
                Notification.requestPermission().then(permission => {
                    if (permission === 'granted') {
                        console.log('Notification permission granted.');
                    }
                });
            }
        }
    });

    // 2. Global Function untuk memicu notifikasi lokal/sistem
    window.showSystemNotification = (title, body, url = null) => {
        if (!('Notification' in window)) return;

        if (Notification.permission === 'granted') {
            const options = {
                body: body,
                icon: '/icons/icon-512x512.png',
                vibrate: [200, 100, 200],
                tag: 'bengkel-notification',
                badge: '/icons/icon-192x192.png'
            };

            const notification = new Notification(title, options);

            if (url && url !== '#') {
                notification.onclick = function(event) {
                    event.preventDefault();
                    window.focus();
                    window.location.href = url;
                    notification.close();
                };
            }
        }
    }
</script><?php /**PATH C:\Users\Admin 3\Herd\bengkel\resources\views/components/pwa-head.blade.php ENDPATH**/ ?>