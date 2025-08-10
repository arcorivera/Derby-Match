const CACHE = "derby-cache-v1";
self.addEventListener('install', e=> {
  e.waitUntil(
    caches.open(CACHE).then(cache => cache.addAll(['/','/css/app.css','/js/app.js']).catch(()=>{}))
  );
  self.skipWaiting();
});

self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request).then(r => r || fetch(event.request))
  );
});
