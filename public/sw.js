const CACHE_NAME = 'psda-mobile-v1';
const assetsToCache = [
    '/dashboard',
    '/manifest.json',
    '/images/logo-psda.png'
];

// Pasang Service Worker
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => {
            return cache.addAll(assetsToCache).catch(err => console.log("Gagal memuat cache awal: ", err));
        })
    );
});

// Aktifkan Service Worker dan hapus cache lama jika ada perubahan
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys => {
            return Promise.all(
                keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key))
            );
        })
    );
});

// Respon permintaan jaringan
self.addEventListener('fetch', event => {
    event.respondWith(
        fetch(event.request).catch(() => {
            return caches.match(event.request);
        })
    );
});