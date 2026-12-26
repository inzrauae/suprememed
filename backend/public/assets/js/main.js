/* Supra by Supreme Med — site scripts */
(function () {
  "use strict";

  // ----- Header shadow on scroll -----
  var header = document.querySelector(".site-header");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 8); };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  // ----- Mobile menu (bottom sheet) -----
  var nav = document.querySelector(".nav");
  var backdrop = document.querySelector(".sheet-backdrop");
  var openers = document.querySelectorAll(".menu-toggle, .tabbar__menu");
  function setMenu(open) {
    if (!nav) return;
    nav.classList.toggle("is-open", open);
    document.documentElement.classList.toggle("sheet-open", open);
    if (backdrop) backdrop.hidden = !open;
    openers.forEach(function (b) { b.setAttribute("aria-expanded", open ? "true" : "false"); });
  }
  openers.forEach(function (b) {
    b.addEventListener("click", function () { setMenu(!nav.classList.contains("is-open")); });
  });
  if (backdrop) backdrop.addEventListener("click", function () { setMenu(false); });
  // Swipe the sheet down to close it
  if (nav) {
    var startY = null;
    nav.addEventListener("touchstart", function (e) { startY = nav.scrollTop <= 0 ? e.touches[0].clientY : null; }, { passive: true });
    nav.addEventListener("touchend", function (e) {
      if (startY !== null && e.changedTouches[0].clientY - startY > 70) setMenu(false);
      startY = null;
    }, { passive: true });
  }

  // ----- Products dropdown (click / keyboard; hover handled in CSS) -----
  document.querySelectorAll(".dropdown").forEach(function (dd) {
    var btn = dd.querySelector("button");
    btn.addEventListener("click", function (e) {
      e.stopPropagation();
      var open = dd.classList.toggle("is-open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    });
  });
  document.addEventListener("click", function (e) {
    document.querySelectorAll(".dropdown.is-open").forEach(function (dd) {
      if (!dd.contains(e.target)) {
        dd.classList.remove("is-open");
        dd.querySelector("button").setAttribute("aria-expanded", "false");
      }
    });
  });
  document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape") return;
    document.querySelectorAll(".dropdown.is-open").forEach(function (dd) { dd.classList.remove("is-open"); });
    setMenu(false);
  });
  // Close mobile menu after following an in-page link
  document.querySelectorAll(".nav a").forEach(function (a) {
    a.addEventListener("click", function () { setMenu(false); });
  });

  // ----- Reveal on scroll -----
  var reveals = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("is-visible"); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add("is-visible"); });
  }

  // ----- Products page: highlight current category -----
  var catLinks = document.querySelectorAll(".cat-nav__list a");
  if (catLinks.length && "IntersectionObserver" in window) {
    var map = {};
    catLinks.forEach(function (a) { map[a.getAttribute("href").slice(1)] = a; });
    var catIo = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting && map[en.target.id]) {
          catLinks.forEach(function (a) { a.classList.remove("is-active"); });
          map[en.target.id].classList.add("is-active");
          map[en.target.id].scrollIntoView({ block: "nearest", inline: "center" });
        }
      });
    }, { rootMargin: "-45% 0px -50% 0px" });
    document.querySelectorAll(".category").forEach(function (s) { catIo.observe(s); });
  }

  // ----- Footer year -----
  document.querySelectorAll("[data-year]").forEach(function (el) { el.textContent = new Date().getFullYear(); });

  // ----- Back to top -----
  var toTop = document.querySelector(".to-top");
  if (toTop) {
    var onScrollTop = function () { toTop.classList.toggle("is-visible", window.scrollY > 700); };
    window.addEventListener("scroll", onScrollTop, { passive: true });
    onScrollTop();
    toTop.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });
  }

  // ----- Print a single product spec sheet -----
  document.querySelectorAll("[data-print]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var item = btn.closest(".item");
      if (!item) return;
      item.classList.add("is-printing");
      document.body.classList.add("print-one");
      window.print();
    });
  });
  window.addEventListener("afterprint", function () {
    document.body.classList.remove("print-one");
    document.querySelectorAll(".item.is-printing").forEach(function (el) { el.classList.remove("is-printing"); });
  });

  // ----- Offline support / app install -----
  if ("serviceWorker" in navigator && (location.protocol === "https:" || location.hostname === "localhost")) {
    var worker = new URL("../../sw.js", document.currentScript.src).pathname; // same file from /blog/... pages
    window.addEventListener("load", function () { navigator.serviceWorker.register(worker).catch(function () {}); });
  }

  // ----- Quote form -----
  var form = document.getElementById("quote-form");
  if (!form) return;

  // Pre-select a product passed as ?product=slug
  var params = new URLSearchParams(window.location.search);
  var wanted = params.get("product");
  if (wanted) {
    wanted.split(",").forEach(function (slug) {
      var box = form.querySelector('input[name="products[]"][value="' + slug.trim() + '"]');
      if (box) box.checked = true;
    });
  }

  function collect() {
    var data = new FormData(form);
    var products = [];
    form.querySelectorAll('input[name="products[]"]:checked').forEach(function (b) {
      products.push(b.getAttribute("data-label"));
    });
    return {
      name: (data.get("name") || "").trim(),
      company: (data.get("company") || "").trim(),
      email: (data.get("email") || "").trim(),
      phone: (data.get("phone") || "").trim(),
      country: (data.get("country") || "").trim(),
      quantity: (data.get("quantity") || "").trim(),
      message: (data.get("message") || "").trim(),
      products: products
    };
  }

  function buildText(d) {
    var fields = [
      ["Name", d.name],
      ["Company", d.company],
      ["Email", d.email],
      ["Phone", d.phone],
      ["Country", d.country],
      ["Products", d.products.length ? d.products.join(", ") : "Not specified"],
      ["Estimated quantity", d.quantity]
    ].filter(function (f) { return f[1]; }).map(function (f) { return f[0] + ": " + f[1]; });
    var text = "Quotation request - Supra disposable products\n\n" + fields.join("\n");
    if (d.message) text += "\n\nDetails: " + d.message;
    return text;
  }

  var errorEl = form.querySelector(".form-error");
  function valid(d) {
    var msg = "";
    if (!d.name) msg = "Please enter your name.";
    else if (!d.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(d.email)) msg = "Please enter a valid email address.";
    if (errorEl) { errorEl.textContent = msg; errorEl.style.display = msg ? "block" : "none"; }
    return !msg;
  }

  var successEl = form.querySelector(".form-success");
  var buttons = form.querySelectorAll('button[type="submit"]');

  function showError(msg) {
    errorEl.textContent = msg;
    errorEl.style.display = "block";
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    var d = collect();
    successEl.hidden = true;
    if (!valid(d)) return;
    var whatsapp = !!(e.submitter && e.submitter.value === "whatsapp");
    var body = new FormData(form);
    body.set("via", whatsapp ? "whatsapp" : "website");

    // Open WhatsApp during the click: browsers block windows opened after a network reply.
    if (whatsapp) {
      window.open("https://wa.me/" + form.getAttribute("data-whatsapp") + "?text=" + encodeURIComponent(buildText(d)), "_blank", "noopener");
    }

    buttons.forEach(function (b) { b.disabled = true; });
    fetch(form.action, { method: "POST", body: body, headers: { Accept: "application/json" }, credentials: "same-origin" })
      .then(function (res) {
        return res.json().catch(function () { return {}; }).then(function (json) {
          if (res.ok) {
            successEl.textContent = whatsapp ? "Finish by sending the message in WhatsApp. We have saved a copy of your request." : json.message;
            successEl.hidden = false;
            form.reset();
            return;
          }
          if (whatsapp) return; // WhatsApp has the full message already.
          if (res.status === 422) return showError(json.message || "Please check the form and try again.");
          if (res.status === 419) return showError("This page has been open for a while. Please reload it and send again.");
          if (res.status === 429) return showError("Too many requests. Please wait a minute and try again.");
          showError("Your request could not be sent. Please try again, or contact us by phone or WhatsApp.");
        });
      })
      .catch(function () {
        if (!whatsapp) showError("No connection. Please check your internet and try again.");
      })
      .then(function () { buttons.forEach(function (b) { b.disabled = false; }); });
  });
})();
