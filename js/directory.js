/* AAF Heartland: member directory search, sliding level filter and "Read more" (no dependencies) */
(function () {
  "use strict";

  var root = document.querySelector(".dir");
  if (!root) return;

  var input = root.querySelector("[data-dir-q]");
  var chips = [].slice.call(root.querySelectorAll(".dir-chip"));
  var groups = [].slice.call(root.querySelectorAll(".dir-group"));
  var cards = [].slice.call(root.querySelectorAll(".dir-card"));
  var count = root.querySelector("[data-dir-count]");
  var empty = root.querySelector("[data-dir-empty]");
  var reset = root.querySelector("[data-dir-reset]");
  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var level = "all";

  function norm(s) {
    return s.toLowerCase().normalize("NFD").replace(/[̀-ͯ]/g, "").replace(/[‘’]/g, "'").replace(/\s+/g, " ");
  }
  var index = cards.map(function (c) { return norm(c.textContent); });

  /* Long profiles: clipped to five lines by CSS; reveal "Read more" where text is cut. */
  function measure() {
    root.querySelectorAll("[data-dir-profile]").forEach(function (p) {
      if (p.classList.contains("is-open") || !p.offsetParent) return;
      var btn = p.nextElementSibling;
      p.classList.remove("is-short");
      var cut = p.scrollHeight > p.clientHeight + 2;
      p.classList.toggle("is-short", !cut);
      if (btn && btn.classList.contains("dir-more")) btn.hidden = !cut;
    });
  }
  root.querySelectorAll(".dir-more").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var p = btn.previousElementSibling;
      var open = p.classList.toggle("is-open");
      btn.setAttribute("aria-expanded", String(open));
      btn.textContent = open ? "Show less" : "Read more";
      if (!open) {
        var card = btn.closest(".dir-card");
        if (card && card.getBoundingClientRect().top < 0) card.scrollIntoView({ block: "start" });
      }
    });
  });

  /* Search and level filter */
  function apply(animate) {
    if (!input) return;
    var terms = norm(input.value.trim()).split(" ").filter(Boolean);
    var shown = 0;
    var n = 0;
    cards.forEach(function (c, i) {
      var ok = (level === "all" || c.getAttribute("data-level") === level) &&
        terms.every(function (t) { return index[i].indexOf(t) !== -1; });
      c.hidden = !ok;
      c.classList.remove("is-pop");
      if (ok) {
        shown++;
        if (animate && !reduce) {
          c.style.setProperty("--i", Math.min(n++, 9));
          void c.offsetWidth;
          c.classList.add("is-pop");
        }
      }
    });
    groups.forEach(function (g) { g.hidden = !g.querySelector(".dir-card:not([hidden])"); });
    if (empty) empty.hidden = shown !== 0;
    if (count) {
      count.textContent = shown === cards.length
        ? "Showing all " + shown + " members"
        : "Showing " + shown + " of " + cards.length + (cards.length === 1 ? " member" : " members");
    }
    measure();
    try {
      var url = new URL(window.location.href);
      if (input.value.trim()) url.searchParams.set("q", input.value.trim()); else url.searchParams.delete("q");
      if (level !== "all") url.searchParams.set("level", level); else url.searchParams.delete("level");
      window.history.replaceState(null, "", url.toString());
    } catch (e) { /* address bar is optional */ }
  }

  /* One pill behind the chips that slides to the chosen one */
  var filters = root.querySelector(".dir-filters");
  var thumb = null;
  function placeThumb(animate) {
    if (!thumb) return;
    var on = chips.filter(function (c) { return c.getAttribute("aria-pressed") === "true"; })[0];
    if (!on) return;
    if (!animate) thumb.classList.add("is-instant");
    var f = filters.getBoundingClientRect();
    var c = on.getBoundingClientRect();
    thumb.style.setProperty("--x", (c.left - f.left - filters.clientLeft) + "px");
    thumb.style.setProperty("--y", (c.top - f.top - filters.clientTop) + "px");
    thumb.style.setProperty("--w", c.width + "px");
    thumb.style.setProperty("--h", c.height + "px");
    if (!animate) {
      void thumb.offsetWidth;
      thumb.classList.remove("is-instant");
    }
  }
  if (filters && chips.length) {
    thumb = document.createElement("span");
    thumb.className = "dir-thumb";
    thumb.setAttribute("aria-hidden", "true");
    filters.insertBefore(thumb, filters.firstChild);
    filters.classList.add("has-thumb");
    if ("ResizeObserver" in window) {
      new ResizeObserver(function () { placeThumb(false); }).observe(filters);
    }
  }

  function setLevel(next, animate) {
    level = next;
    chips.forEach(function (chip) {
      chip.setAttribute("aria-pressed", String(chip.getAttribute("data-level") === level));
    });
    placeThumb(animate);
  }

  chips.forEach(function (chip) {
    chip.addEventListener("click", function () {
      if (chip.getAttribute("data-level") === level) return;
      setLevel(chip.getAttribute("data-level"), true);
      apply(true);
    });
  });

  if (input) {
    var timer;
    input.addEventListener("input", function () {
      clearTimeout(timer);
      timer = setTimeout(function () { apply(false); }, 80);
    });
    input.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && input.value) { input.value = ""; apply(false); }
    });
  }

  if (reset) {
    reset.addEventListener("click", function () {
      input.value = "";
      setLevel("all", true);
      apply(true);
      input.focus();
    });
  }

  root.addEventListener("animationend", function (e) {
    if (e.target.classList && e.target.classList.contains("is-pop")) e.target.classList.remove("is-pop");
  });

  /* Start from ?q= and ?level= in the address, so a filtered view can be shared */
  try {
    var params = new URL(window.location.href).searchParams;
    if (input && params.get("q")) input.value = params.get("q");
    var start = params.get("level");
    if (start && chips.some(function (c) { return c.getAttribute("data-level") === start; })) setLevel(start, false);
  } catch (e) { /* ignore */ }
  placeThumb(false);
  apply(false);

  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { measure(); placeThumb(false); });
  var resizeTimer;
  window.addEventListener("resize", function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(measure, 150);
  });
})();
