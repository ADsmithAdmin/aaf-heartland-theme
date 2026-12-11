/* AAF Heartland — 2027 awards page: parallax, reveals and poster tilt (no dependencies) */
(function () {
  "use strict";

  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)");
  var fine = window.matchMedia("(pointer: fine)");

  /* ---------- Reveal on scroll ---------- */
  var revealables = document.querySelectorAll("[data-reveal], [data-spin]");
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add("is-in");
          io.unobserve(e.target);
        }
      });
    }, { rootMargin: "0px 0px -6% 0px", threshold: 0.05 });
    revealables.forEach(function (el) { io.observe(el); });
  } else {
    revealables.forEach(function (el) { el.classList.add("is-in"); });
  }

  /* ---------- Scroll + pointer parallax ----------
     Each [data-depth] layer drifts with scroll relative to its section:
     positive depth lags behind (feels far away), negative depth runs ahead (feels close).
     In the hero, layers also lean toward the pointer. The lean glides after the
     pointer (quick at first, settling over about half a second), so it never jumps
     when the mouse enters or leaves the window. */
  /* ---------- Only what's near the screen moves ----------
     Sections more than half a screen away get data-idle: their looping animations
     pause, their layers leave the graphics card, and the parallax skips them. They
     wake up again before they scroll into view, so nothing is caught standing still. */
  var sections = Array.prototype.slice.call(document.querySelectorAll("main > *"));
  if ("IntersectionObserver" in window) {
    var idler = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) e.target.removeAttribute("data-idle");
        else e.target.setAttribute("data-idle", "");
      });
      request();
    }, { rootMargin: "50% 0px 50% 0px" });
    sections.forEach(function (s) { idler.observe(s); });
  }
  function awake(el) { return !el || !el.hasAttribute("data-idle"); }

  var layers = Array.prototype.map.call(document.querySelectorAll("[data-depth]"), function (el) {
    return {
      el: el,
      host: el.closest("[data-parallax]") || el.parentElement,
      section: el.closest("main > *"),
      depth: parseFloat(el.getAttribute("data-depth")) || 0,
      x: "", y: ""
    };
  });
  var tickets = Array.prototype.slice.call(document.querySelectorAll(".ticket-w"));
  var pointer = { x: 0, y: 0, tx: 0, ty: 0, host: null };
  var ticking = false;
  var last = 0;
  var EASE = 0.16; // seconds: how quickly the lean catches up with the pointer

  function frame(now) {
    ticking = false;
    if (reduce.matches) return;
    var dt = last ? Math.min(0.05, (now - last) / 1000) : 1 / 60;
    var a = 1 - Math.exp(-dt / EASE);
    pointer.x += (pointer.tx - pointer.x) * a;
    pointer.y += (pointer.ty - pointer.y) * a;
    var gliding = Math.abs(pointer.tx - pointer.x) > 0.0004 || Math.abs(pointer.ty - pointer.y) > 0.0004;
    if (!gliding) { pointer.x = pointer.tx; pointer.y = pointer.ty; }
    var vh = window.innerHeight;
    var amp = Math.min(200, vh * 0.22);
    /* Read every position first, then move things: reading a position right after
       moving a layer makes the browser redo the page's layout once per layer. */
    var hostRect = [], tearAt = [], i, k;
    for (i = 0; i < layers.length; i++) {
      hostRect[i] = awake(layers[i].section) ? layers[i].host.getBoundingClientRect() : null;
    }
    for (k = 0; k < tickets.length; k++) {
      tearAt[k] = awake(tickets[k].closest("main > *")) ? tickets[k].getBoundingClientRect() : null;
    }
    for (i = 0; i < layers.length; i++) {
      var L = layers[i], r = hostRect[i];
      if (!r || r.bottom < -100 || r.top > vh + 100) continue;
      var p = (r.top + r.height / 2 - vh / 2) / vh;
      var y = -p * L.depth * amp;
      var x = 0;
      if (pointer.host === L.host) {
        x = pointer.x * L.depth * -36;
        y += pointer.y * L.depth * -24;
      }
      var xs = x.toFixed(1) + "px", ys = y.toFixed(1) + "px";
      if (xs !== L.x) { L.el.style.setProperty("--px", xs); L.x = xs; }
      if (ys !== L.y) { L.el.style.setProperty("--py", ys); L.y = ys; }
    }
    /* Ticket stub tears along the perforation as the ticket travels up the screen,
       and mends again if you scroll back. */
    for (k = 0; k < tickets.length; k++) {
      var tr = tearAt[k];
      if (!tr) continue;
      var c = tr.top + tr.height / 2;
      var q = Math.max(0, Math.min(1, (vh * 0.8 - c) / (vh * 0.55)));
      tickets[k].style.setProperty("--tear", (q * q * (3 - 2 * q)).toFixed(3));
    }
    if (gliding) {
      last = now;
      request();
    } else {
      last = 0;
    }
  }
  function request() {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(frame);
    }
  }
  if (layers.length || tickets.length) {
    window.addEventListener("scroll", request, { passive: true });
    window.addEventListener("resize", request);
    request();
  }

  var hero = document.querySelector(".w-hero");
  if (hero) {
    hero.addEventListener("pointermove", function (e) {
      if (!fine.matches) return;
      var r = hero.getBoundingClientRect();
      pointer.tx = (e.clientX - r.left) / r.width - 0.5;
      pointer.ty = (e.clientY - r.top) / r.height - 0.5;
      pointer.host = hero;
      request();
    });
    hero.addEventListener("pointerleave", function () {
      pointer.tx = pointer.ty = 0;
      request();
    });
  }

  /* ---------- Navigation ----------
     At the top the header is open sky; once the page scrolls it folds into a
     floating paper ticket (css: "0. NAVIGATION"). */
  var siteHeader = document.querySelector(".site-header");
  if (siteHeader) {
    var fold = function () { siteHeader.classList.toggle("is-stuck", window.scrollY > 24); };
    fold();
    window.addEventListener("scroll", fold, { passive: true });

    /* "Join AAF" shimmer: the gradient steps along 10 times a second (one sweep every
       5 seconds). Each step is about 2px of a soft gradient, so it reads as a smooth
       flow, at a sixth of the work of a CSS animation repainting every frame. It rests
       while the page is scrolling, so scrolling gets the whole frame budget, and while
       the tab is hidden. */
    var join = siteHeader.querySelector(".nav .btn");
    if (join) {
      var flowTimer = 0, restTimer = 0;
      var flow = function () { join.style.backgroundPositionX = (100 - (Date.now() % 5000) / 50).toFixed(1) + "%"; };
      var stopFlow = function () { clearInterval(flowTimer); flowTimer = 0; };
      var startFlow = function () {
        if (flowTimer || reduce.matches || document.hidden) return;
        flow();
        flowTimer = setInterval(flow, 100);
      };
      startFlow();
      window.addEventListener("scroll", function () {
        stopFlow();
        clearTimeout(restTimer);
        restTimer = setTimeout(startFlow, 220);
      }, { passive: true });
      document.addEventListener("visibilitychange", function () { if (document.hidden) stopFlow(); else startFlow(); });
      if (reduce.addEventListener) reduce.addEventListener("change", function () {
        stopFlow();
        if (reduce.matches) join.style.backgroundPositionX = "";
        else startFlow();
      });
    }
  }

  /* ---------- Record man ----------
     He must always reach past the right edge of the screen (his shirt is cut off
     there in the artwork). His right edge sits 1.173 deck-widths right of the deck's
     centre; scale him up (--k) whenever the screen edge is further away than that. */
  var deck = document.querySelector(".deck");
  function sizeRecordMan() {
    if (!deck) return;
    var r = deck.getBoundingClientRect();
    if (!r.width) return;
    var edge = document.documentElement.clientWidth - (r.left + r.width / 2);
    var k = Math.max(1, (edge + 40) / (1.173 * r.width));
    deck.style.setProperty("--k", k.toFixed(3));
  }
  sizeRecordMan();
  window.addEventListener("resize", sizeRecordMan);
  window.addEventListener("load", sizeRecordMan);

  /* ---------- Poster tilt ---------- */
  document.querySelectorAll(".poster").forEach(function (card) {
    card.addEventListener("pointermove", function (e) {
      if (reduce.matches || !fine.matches) return;
      var r = card.getBoundingClientRect();
      var px = (e.clientX - r.left) / r.width;
      var py = (e.clientY - r.top) / r.height;
      card.style.setProperty("--ry", ((px - 0.5) * 16).toFixed(2) + "deg");
      card.style.setProperty("--rx", ((0.5 - py) * 12).toFixed(2) + "deg");
      card.style.setProperty("--gx", (px * 100).toFixed(1) + "%");
      card.style.setProperty("--gy", (py * 100).toFixed(1) + "%");
    });
    card.addEventListener("pointerleave", function () {
      card.style.setProperty("--rx", "0deg");
      card.style.setProperty("--ry", "0deg");
    });
  });
})();
