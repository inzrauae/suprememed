/* Supra – service worker: fast repeat visits and offline access */
var VERSION = "supra-v17";
var CORE = [
  "./", "products.html", "industries.html", "wholesale.html", "about.html", "contact.html", "privacy.html",
  "assets/css/style.css", "assets/js/main.js", "assets/img/logo-icon.png", "assets/img/logo-word.png", "assets/img/favicon.png"
];
self.addEventListener("install", function (e) {
  e.waitUntil(caches.open(VERSION).then(function (c) { return c.addAll(CORE); }).then(function () { return self.skipWaiting(); }));
});
self.addEventListener("activate", function (e) {
  e.waitUntil(caches.keys().then(function (keys) {
    return Promise.all(keys.filter(function (k) { return k !== VERSION; }).map(function (k) { return caches.delete(k); }));
  }).then(function () { return self.clients.claim(); }));
});
self.addEventListener("fetch", function (e) {
  var req = e.request;
  if (req.method !== "GET") return;
  var url = new URL(req.url);
  if (url.origin !== location.origin) return;           // fonts, maps, WhatsApp: leave to the network
  if (/\/(admin|setup)(\/|$)/.test(url.pathname)) return; // private pages must never be cached
  if (url.pathname.endsWith(".pdf")) return;             // large catalogue: always from the network
  if (req.mode === "navigate") {                         // pages: network first, cached copy when offline
    e.respondWith(fetch(req).then(function (res) {
      if (res.ok) { var copy = res.clone(); caches.open(VERSION).then(function (c) { c.put(req, copy); }); }
      return res;
    }).catch(function () {
      return caches.match(req, { ignoreSearch: true }).then(function (r) { return r || caches.match("./"); });
    }));
    return;
  }
  e.respondWith(caches.match(req).then(function (hit) { // assets: cache first, refresh in background
    var net = fetch(req).then(function (res) {
      if (res.ok) { var copy = res.clone(); caches.open(VERSION).then(function (c) { c.put(req, copy); }); }
      return res;
    }).catch(function () { return hit; });
    return hit || net;
  }));
});
