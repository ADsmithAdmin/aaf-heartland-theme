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

  /* ---------- The ticket tear ----------
     A small physics simulation, played once when the ticket comes into view. Someone
     pulls the stub's far corner: tension builds and the corner curls back. When it beats
     the next perforation hole the paper gives and the rip runs on, the tension eases, and
     it catches again; every hole holds a little differently, so the rip surges and
     hesitates unevenly, like real paper (stick-slip). What you see follows that rip
     smoothly, so each surge eases in and out rather than jumping. The torn part leans away
     about the point where it is still attached; once the last hole lets go, the stub
     drops, sways and settles, and the ticket gives a small recoil.
     The ticket stays real HTML. Its stub is swapped for copies laid exactly over it: the
     part still attached and the torn part, their paper above the ticket and their shadow
     beneath it (css: .ticket-tear). They sit outside the ticket, so only these small
     pieces are redrawn as they move, not the whole ticket and its soft shadow, which keeps
     every frame quick.
     The motion is worked out in fixed small steps, so it plays the same at any screen
     refresh rate. */
  function tearTicket(t) {
    var stub = t.querySelector(".ticket-stub");
    if (!stub) return;
    function layer(name) {
      var l = document.createElement("div");
      l.className = "ticket-tear is-moving " + name;
      l.setAttribute("aria-hidden", "true");
      return l;
    }
    function part(l, name) {   /* a piece moves as a whole; inside it, its shadow or paper (.tear-ink) and the copy */
      var p = document.createElement("div"), ink = document.createElement("div");
      p.className = "tear-part " + name;
      ink.className = "tear-ink";
      ink.appendChild(stub.cloneNode(true));
      p.appendChild(ink);
      l.appendChild(p);
      return p;
    }
    /* each layer shares the ticket's grid cell and columns, so it lies exactly over it */
    var under = layer("tear-shadow"), over = layer("tear-paper");
    var restParts = [part(under, "tear-rest"), part(over, "tear-rest")];
    var flapParts = [part(under, "tear-flap"), part(over, "tear-flap")];
    t.parentNode.insertBefore(under, t);
    t.parentNode.insertBefore(over, t.nextSibling);
    t.classList.add("is-torn");
    var W = stub.offsetWidth, H = stub.offsetHeight, k = W / 150;   /* k scales the motion to the stub */
    /* The lean is sized to the stub, so its top never moves more than about half the stub's
       width, and to the room beside it, so on a phone, where the ticket nearly meets the
       edge of the screen, it leans less and the loose stub slides back a little to stay in view. */
    var RAD = Math.PI / 180, room = document.documentElement.clientWidth - stub.getBoundingClientRect().right;
    var natural = Math.atan(0.55 * W / H) / RAD;
    var MAXDEG = Math.min(natural, Math.asin(Math.max(0, Math.min(1, (room + 10) / H))) / RAD);
    var REST = Math.min(natural * 0.85, MAXDEG);   /* the angle the loose stub settles at */
    var SLIDE = Math.min(18 * k, room - 6 - (W * Math.cos(REST * RAD) + H * Math.sin(REST * RAD) - W));
    var DROP = 24 * k, CURL = 34 * k;
    var HOLES = Math.max(6, Math.round(H / 44)), hold = [], h;
    for (h = 0; h < HOLES; h++) hold.push(h === 0 ? 1 : 0.4 + Math.random() * 0.45);
    var F = 0, rip = 0, slipping = false;   /* the pull, and how far the paper has actually given */
    var front = 0, fv = 0;                  /* where the rip is drawn, easing after it */
    var curl = 0, rot = 0, rv = 0, free = false, fx = 0, fxv = 0, fy = 0, fyv = 0;
    /* a spring pulling x toward its target: w sets how quick, z how much it overshoots (1 = none) */
    function pull(x, v, to, w, z, dt) { return v + (w * w * (to - x) - 2 * z * w * v) * dt; }
    function sim(dt) {
      if (!free) {
        F += 3.4 * dt;
        var hole = Math.min(HOLES - 1, Math.floor(rip * HOLES + 1e-6));
        if (!slipping && F >= hold[hole]) slipping = true;
        if (slipping) {
          var adv = 2.4 * dt;
          rip = Math.min(1, rip + adv);
          F -= 3 * adv;
          if (F <= 0.25) slipping = false;
        }
      }
      fv = pull(front, fv, rip, 15, 1, dt);
      front = Math.max(0, Math.min(1, front + fv * dt));
      if (!free && rip >= 1 && front > 0.995) { free = true; front = 1; rv += MAXDEG * 1.5; }   /* the last hole lets go */
      curl += ((free ? 0 : Math.min(1, F) * CURL) - curl) * (1 - Math.exp(-7 * dt));
      rv = free ? pull(rot, rv, REST, 8, 0.4, dt) : pull(rot, rv, MAXDEG * Math.min(1, front * 1.1), 13, 0.8, dt);
      rot += rv * dt;
      if (free) {
        fyv = pull(fy, fyv, DROP, 10, 0.6, dt); fy += fyv * dt;
        fxv = pull(fx, fxv, SLIDE, 7, 0.9, dt); fx += fxv * dt;
      }
    }
    var shown = {};
    function put(parts, inner, prop, value) {   /* only touch the page when something visibly changes */
      var key = parts[0].className + inner + prop;
      if (shown[key] === value) return;
      shown[key] = value;
      parts.forEach(function (p) {
        var el = inner ? p.firstChild.firstChild : p;
        if (prop.charAt(0) === "-") el.style.setProperty(prop, value); else el.style[prop] = value;
      });
    }
    function draw(done) {
      var f = +(front * H).toFixed(1), c = +curl.toFixed(1), d = Math.max(0, c - f), m = Math.min(c, f);
      /* the paper below the rip stays on the ticket; above it is the torn part. The pulled
         corner is cut away where it curls back, across whichever part holds it, and the
         curl (::after) shows the paper's underside folded over it */
      put(restParts, 1, "clipPath", done ? "inset(100% 0 0 0)" :
        "polygon(0 " + f + "px, calc(100% - " + d + "px) " + f + "px, 100% " + (f + d) + "px, 100% 100%, 0 100%)");
      put(flapParts, 1, "clipPath", done ? "none" :
        "polygon(0 0, calc(100% - " + c + "px) 0, calc(100% - " + d + "px) " + m + "px, calc(100% - " + d + "px) " + f + "px, 0 " + f + "px)");
      put(restParts, 1, "--curl", c + "px");
      put(flapParts, 1, "--curl", c + "px");
      put(flapParts, 0, "transformOrigin", done ? "0 100%" : "0 " + f + "px");
      put(flapParts, 0, "transform", "translate(" + fx.toFixed(1) + "px, " + fy.toFixed(1) + "px) rotate(" + rot.toFixed(2) + "deg)");
    }
    var STEP = 1 / 240, acc = 0, last = 0, began = 0;
    function frame(now) {
      if (!began) began = last = now;
      acc += Math.min(0.05, (now - last) / 1000);
      last = now;
      while (acc >= STEP) { sim(STEP); acc -= STEP; }
      var settled = free && Math.abs(rot - REST) < 0.05 && Math.abs(rv) < 0.3 && Math.abs(fy - DROP) < 0.1 && Math.abs(fyv) < 1 &&
        Math.abs(fx - SLIDE) < 0.1 && Math.abs(fxv) < 1;
      if (settled || now - began > 7000) {
        free = true; front = 1; curl = 0; rot = REST; fx = SLIDE; fy = DROP;
        draw(true);
        under.classList.remove("is-moving");
        over.classList.remove("is-moving");
        return;
      }
      draw(false);
      window.requestAnimationFrame(frame);
    }
    draw(false);
    window.requestAnimationFrame(frame);
  }
  var tickets = document.querySelectorAll(".ticket-w");
  if (tickets.length && !reduce.matches && "IntersectionObserver" in window) {
    var tearIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        tearIO.unobserve(e.target);
        var t = e.target, waited = 0;
        setTimeout(function still() {   /* a beat after it has finished rising into view */
          var cs = getComputedStyle(t);
          if ((cs.transform !== "none" || cs.opacity !== "1") && (waited += 100) < 3000) { setTimeout(still, 100); return; }
          tearTicket(t);
        }, 450);
      });
    }, { threshold: 0.7 });
    Array.prototype.forEach.call(tickets, function (t) { tearIO.observe(t); });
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
    var hostRect = [], i;
    for (i = 0; i < layers.length; i++) {
      hostRect[i] = awake(layers[i].section) ? layers[i].host.getBoundingClientRect() : null;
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
  if (layers.length) {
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
