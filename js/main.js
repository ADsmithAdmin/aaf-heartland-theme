/* AAF Heartland — site behaviour (no dependencies) */
(function () {
  "use strict";

  /* Mobile navigation */
  var header = document.querySelector(".site-header");
  var toggle = document.querySelector(".nav-toggle");
  if (header && toggle) {
    toggle.addEventListener("click", function () {
      var open = header.toggleAttribute("data-open");
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && header.hasAttribute("data-open")) {
        header.removeAttribute("data-open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.focus();
      }
    });
  }

  /* Awards-night countdown: <p data-countdown="ISO date"><strong>96</strong> days to showtime</p> */
  document.querySelectorAll("[data-countdown]").forEach(function (el) {
    var target = new Date(el.getAttribute("data-countdown")).getTime();
    if (isNaN(target)) return;
    var days = Math.ceil((target - Date.now()) / 86400000);
    if (days > 1) {
      el.querySelector("strong").textContent = days;
    } else if (days === 1) {
      el.innerHTML = "<strong>1</strong> day to showtime";
    } else if (days === 0) {
      el.textContent = "Tonight is the night";
    } else {
      el.hidden = true;
    }
  });

  /* Event card: leans under the pointer as if its weight pressed that spot down,
     and glides back when the pointer leaves (quick at first, easing to rest). */
  var card = document.querySelector("[data-press]");
  if (card) {
    var fine = window.matchMedia("(pointer: fine)");
    var still = window.matchMedia("(prefers-reduced-motion: reduce)");
    var TILT_X = 3, TILT_Y = 4, EASE = 0.14; // degrees, degrees, seconds
    var cur = { x: 0, y: 0, p: 0 };
    var goal = { x: 0, y: 0, p: 0 };
    var last = 0;
    var running = false;
    var step = function (t) {
      var dt = last ? Math.min(0.05, (t - last) / 1000) : 1 / 60;
      last = t;
      var a = 1 - Math.exp(-dt / EASE);
      cur.x += (goal.x - cur.x) * a;
      cur.y += (goal.y - cur.y) * a;
      cur.p += (goal.p - cur.p) * a;
      var done = Math.abs(goal.x - cur.x) < 0.001 && Math.abs(goal.y - cur.y) < 0.001 && Math.abs(goal.p - cur.p) < 0.002;
      if (done) { cur.x = goal.x; cur.y = goal.y; cur.p = goal.p; }
      card.style.setProperty("--rx", (-cur.y * 2 * TILT_X).toFixed(3) + "deg");
      card.style.setProperty("--ry", (cur.x * 2 * TILT_Y).toFixed(3) + "deg");
      card.style.setProperty("--press", cur.p.toFixed(3));
      if (done) {
        running = false;
        last = 0;
      } else {
        window.requestAnimationFrame(step);
      }
    };
    var kick = function () {
      if (!running) {
        running = true;
        window.requestAnimationFrame(step);
      }
    };
    card.addEventListener("pointermove", function (e) {
      if (!fine.matches || still.matches) return;
      var r = card.getBoundingClientRect();
      goal.x = Math.max(-0.5, Math.min(0.5, (e.clientX - r.left) / r.width - 0.5));
      goal.y = Math.max(-0.5, Math.min(0.5, (e.clientY - r.top) / r.height - 0.5));
      goal.p = 1;
      kick();
    });
    card.addEventListener("pointerleave", function () {
      goal.x = goal.y = goal.p = 0;
      kick();
    });
  }

  /* Footer year */
  document.querySelectorAll("[data-year]").forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });

  /* Copy-to-clipboard buttons: <button data-copy="text"> */
  document.querySelectorAll("[data-copy]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var text = btn.getAttribute("data-copy");
      var label = btn.textContent;
      var done = function (msg) {
        btn.textContent = msg;
        setTimeout(function () { btn.textContent = label; }, 1800);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(
          function () { done("Copied"); },
          function () { selectSibling(btn); done("Press Ctrl+C"); }
        );
      } else {
        selectSibling(btn);
        done("Press Ctrl+C");
      }
    });
  });
  function selectSibling(btn) {
    var code = btn.parentElement && btn.parentElement.querySelector("code");
    if (!code) return;
    var range = document.createRange();
    range.selectNodeContents(code);
    var sel = window.getSelection();
    sel.removeAllRanges();
    sel.addRange(range);
  }

  /* Contact form
     - If the form has data-endpoint (e.g. a Formspree, WPForms or Netlify URL), it POSTs there.
     - Otherwise it opens the visitor's email app with the message filled in. */
  var form = document.getElementById("contact-form");
  if (form) {
    var status = form.querySelector(".form-status");
    var to = form.getAttribute("data-to") || "board@aafheartland.com";
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!form.reportValidity()) return;
      var data = new FormData(form);
      if (data.get("website")) return; /* honeypot */

      var endpoint = form.getAttribute("data-endpoint");
      if (endpoint) {
        var btn = form.querySelector("[type=submit]");
        btn.disabled = true;
        fetch(endpoint, { method: "POST", body: data, headers: { Accept: "application/json" } })
          .then(function (r) {
            if (!r.ok) throw new Error("bad status");
            form.reset();
            setStatus("ok", "Thanks. Your message is on its way to the board, and someone will reply within a few business days.");
          })
          .catch(function () {
            setStatus("error", "Your message didn't send. Please email " + to + " directly.");
          })
          .then(function () { btn.disabled = false; });
        return;
      }

      var subject = "[" + data.get("topic") + "] Message from " + data.get("name");
      var body = data.get("message") + "\n\n" + data.get("name") + "\n" + data.get("email") +
        (data.get("org") ? "\n" + data.get("org") : "");
      window.location.href = "mailto:" + to + "?subject=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(body);
      setStatus("ok", "Your email app should open with the message filled in. If nothing opens, email " + to + ".");
    });
    function setStatus(state, msg) {
      status.setAttribute("data-state", state);
      status.textContent = msg;
    }
  }
})();
