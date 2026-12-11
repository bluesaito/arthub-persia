/**
 * Service Worker ساده‌ی ArtHub Persia
 * چون این سایت پویاست (PHP + دیتابیس)، صفحات HTML کش نمی‌شن —
 * فقط فایل‌های ثابت (CSS/آیکون) کش می‌شن و یک صفحه‌ی آفلاین نشون داده می‌شه
 * وقتی اتصال اینترنت قطع باشد.
 */
const CACHE_NAME = 'arthub-persia-v2';
const OFFLINE_URL = './offline.html';
const PRECACHE_ASSETS = [
  OFFLINE_URL,
  './assets/css/style.css',
  './assets/img/icons/icon-192.png',
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => cache.addAll(PRECACHE_ASSETS))
      .catch(() => {}) // اگه یکی از فایل‌ها موقع نصب پیدا نشد، کل نصب رو خراب نکنه
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const req = event.request;

  // ناوبری بین صفحات: همیشه از شبکه بخون؛ فقط اگه آفلاین بود، صفحه‌ی آفلاین رو نشون بده
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).catch(() => caches.match(OFFLINE_URL))
    );
    return;
  }

  // فایل‌های ثابت (CSS/فونت/آیکون): اول از کش، اگه نبود از شبکه
  if (['style', 'image', 'font'].includes(req.destination)) {
    event.respondWith(
      caches.match(req).then((cached) => cached || fetch(req))
    );
  }
});
