const CACHE_NAME = 'horizonlocal-cache-v1';
const urlsToCache = [
    '/',
    '/offline' // Une page de secours si tu veux la créer plus tard
];

// Installation du Service Worker
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => {
            return cache.addAll(urlsToCache);
        })
    );
});

// Récupération des ressources
self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request).then(response => {
            return response || fetch(event.request);
        })
    );
});