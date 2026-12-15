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

/* AAF Heartland | A single, time-based paper tear. No libraries or external assets. */
(() => {
  'use strict';
  const release = 1.04, duration = 1.86;
  const unit = Math.SQRT1_2;
  const clamp = v => Math.min(1, Math.max(0, v));
  const smooth = v => (v = clamp(v), v*v*(3 - 2*v));
  const ease = (a,b,t) => smooth((t-a)/(b-a));
  const reduce = matchMedia('(prefers-reduced-motion: reduce)');

  // The same sampled punches form both outlines. Whole holes only, with
  // equal clearance to the two corner notches at every ticket height.
  function perforation(h, narrow) {
    const r = narrow ? 10 : 15, hole = narrow ? 2.1 : 2.5;
    const count = Math.max(1, Math.round((h-2*r)/(narrow ? 10 : 11)));
    const pitch = (h-2*r)/count;
    const points = [];
    for (let i=0; i<=24; i++) {
      const a = i*Math.PI/48;
      points.push([r*Math.cos(a), r*Math.sin(a), 0]);
    }
    for (let k=0; k<count; k++) {
      const y = r + pitch*(k+.5);
      // Tiny matching deviations in the paper between punches.
      for (let i=0; i<5; i++) {
        const j = 5*k+i;
        const tooth = .56*Math.sin(j*71.9) + .28*Math.sin(j*17.5);
        const start = k ? pitch/2-hole : 0;
        points.push([0, r+k*pitch-start+(start+pitch/2-hole)*i/5, tooth]);
      }
      for (let i=0; i<=12; i++) {
        const a = (i/12-.5)*Math.PI;
        points.push([hole*Math.cos(a), y+hole*Math.sin(a), 0]);
      }
    }
    for (let i=0; i<=24; i++) {
      const a = i*Math.PI/48;
      points.push([r*Math.sin(a), h-r*Math.cos(a), 0]);
    }
    return {points, r};
  }

  function mount(card) {
    const main = card.querySelector('.ticket-main'), stub = card.querySelector('.ticket-stub');
    if (!main || !stub || card.classList.contains('ht-paper') ||
        !getComputedStyle(card).getPropertyValue('--ht-ready')) return;
    const labels = ['.stub-script','.stub-text','.stub-time','.stub-time small'].map(q=>stub.querySelector(q));
    if (labels.some(x=>!x) || !window.ResizeObserver || !window.IntersectionObserver ||
        !CSS.supports('clip-path','path("M0 0 L1 1 Z")')) return;
    const ink = document.createElement('canvas'), shade = document.createElement('canvas');
    const ctx = ink.getContext('2d'), shadow = shade.getContext('2d');
    if (!ctx || !shadow) return;
    shade.className = 'ht-shade';
    ink.setAttribute('aria-hidden','true');
    shade.setAttribute('aria-hidden','true');
    card.append(shade,ink);
    card.classList.add('ht-paper');

    let w, h, scale, cuts, type, boundary, allowance, pad, ratio;
    let time = reduce.matches ? duration : 0, playing = false, raf = 0, last = null;
    function measure() {
      const cs = getComputedStyle(card);
      w = parseFloat(getComputedStyle(stub).width);
      h = parseFloat(getComputedStyle(stub).height);
      if (!w || !h) return;
      const x = parseFloat(getComputedStyle(main).width);
      const narrow = w < 100;
      cuts = perforation(h,narrow);
      const edge = cuts.points.map(([u,v,j])=>'L'+(x-u+j).toFixed(2)+' '+v.toFixed(2)).join('');
      card.style.setProperty('--ht-cut','path("M0 0'+edge+'L0 '+h+'Z")');
      allowance = Math.max(16, (card.closest('#date').clientWidth-x-w)*.5 - (parseFloat(cs.left)||0) - 7);
      scale = Math.min(1, allowance/(.275*h));
      pad = 48;
      ratio = Math.min(2.5, Math.max(1.75, devicePixelRatio || 1));
      const width = Math.ceil(w+pad*2+Math.min(allowance,.34*h));
      const height = Math.ceil(h+pad*2+.23*h);
      for (const el of [ink,shade]) {
        const d = el === ink ? ratio : .5;
        el.style.cssText = 'left:'+(x-pad)+'px;top:'+(-pad)+'px;width:'+width+'px;height:'+height+'px';
        el.width = Math.ceil(width*d);
        el.height = Math.ceil(height*d);
      }
      // Non-perforated sides are sampled too, so the full outline bends.
      boundary = [];
      const add = (u,v)=>boundary.push([u,v,0]);
      const R = 18;
      for (let u=cuts.r; u<w-R; u+=5) add(u,0);
      for (let i=0; i<=24; i++) add(w-R+R*Math.sin(i*Math.PI/48), R-R*Math.cos(i*Math.PI/48));
      for (let v=R; v<h-R; v+=5) add(w,v);
      for (let i=0; i<=24; i++) add(w-R+R*Math.cos(i*Math.PI/48), h-R+R*Math.sin(i*Math.PI/48));
      for (let u=w-R; u>cuts.r; u-=5) add(u,h);
      boundary.push(...cuts.points.slice().reverse());

      // Read the existing stub. Main ticket, schedule and countdown stay HTML.
      type = labels.map((el,i)=>{
        const style = getComputedStyle(el);
        const font = style.fontWeight+' '+style.fontSize+' '+style.fontFamily;
        const value = (i===2 ? el.firstChild.textContent : el.textContent).trim();
        const text = style.textTransform === 'uppercase' ? value.toUpperCase() : value;
        const size = parseFloat(style.fontSize);
        const y = el.offsetTop+(i===3 ? labels[2].offsetTop : 0)+(i===2 ? size : el.offsetHeight)/2;
        return {font,text,y,size,color:style.color,spacing:parseFloat(style.letterSpacing)||0};
      });
      draw(time);
    }

    function draw(t) {
      if (!h || !w) return;
      const ramp = (a,b)=>ease(a,b,t);
      const s = scale, travel = h*s;
      const p = clamp((t-.07)/(release-.07));
      // Ease into the first punch, pick up speed, catch briefly near the end.
      const pull = p*p*(1.87-.87*p)+.022*Math.sin(4*Math.PI*p)*Math.sin(Math.PI*p);
      const hinge = (cuts.r+(h-2*cuts.r)*pull + h*.135*(1-(1-clamp((t-release)/.24))**2))*unit;
      const bend = Math.min(80,h*.19);
      const a = Math.sqrt(s) * (1.015*ramp(.035,.41)-.175*ramp(.46,release))*(1-ramp(release,1.51));
      const grip = .245*ramp(0,.29)*(1-ramp(.77,1.33));
      const light = ramp(0,.32)*(1-ramp(1.04,1.52));
      const lift = 14*ramp(1.035,1.24)*(1-ramp(1.26,1.63));
      const kx = .13*Math.sqrt(s), ky = -.12*Math.sqrt(s);
      const pivot = h-cuts.r;
      const toe = travel*(.042*ramp(release,1.185)+.074*ramp(release,1.35)-.055*ramp(1.35,1.75)+.003*ramp(1.75,duration));
      const drop = h*(.027*ramp(release,1.205)+.062*ramp(release,1.345)-.04*ramp(1.345,1.69)+.004*ramp(1.69,duration));
      // Integrate a circular bend into a straight, lifted flap. All points
      // below the moving fold remain on the page, including the last bridge.
      function curl(u,v) {
        const d = Math.max(0,hinge-(u+v)*unit);
        const arc = Math.min(d,bend), straight = d-arc;
        const phi = a*arc/bend;
        const rolled = a>.00001 ? bend/a*Math.sin(phi) : arc;
        const z = (a>.00001 ? bend/a*(1-Math.cos(phi)) : 0)+straight*Math.sin(phi);
        const short = (d-rolled-straight*Math.cos(phi))*unit;
        return [u*Math.cos(grip)+short+kx*z, v+short+ky*z-u*.08*Math.sin(grip), z+u*Math.sin(grip)];
      }
      let angle = 0;
      if (t>release) {
        // Continuous position and speed through the last punch. The free
        // end travels farther, then both corners come to rest on the table.
        const top = curl(0,0);
        const extension = clamp((t-release)/.205);
        const end = (h-cuts.r)*unit;
        const A = .84*Math.sqrt(s);
        const dx = unit*(1-Math.cos(A))+kx*Math.sin(A);
        const start = unit*(bend-bend*Math.sin(A)/A)+kx*bend*(1-Math.cos(A))/A+(end-bend)*dx;
        const peak = .259*travel;
        const target = start+(peak-start)*smooth(extension)+dx*h*unit*.23*extension*(1-extension)**2
                      -.087*travel*ramp(1.245,1.72)+.005*travel*ramp(1.72,duration);
        angle = Math.asin(Math.max(-.4,Math.min(.4,(target-toe-top[0])/(pivot-top[1]))));
      }
      const cr = Math.cos(angle), sr = Math.sin(angle);
      function project(u,v) {
        const [x,y,z] = curl(u,v);
        return [toe+x*cr-(y-pivot)*sr, drop+pivot+x*sr+(y-pivot)*cr, z+lift];
      }
      const tug = s*(-4*ramp(0,.92)-2*ramp(.93,release)+4*ramp(release,1.235)-.8*ramp(1.235,1.58));
      card.style.translate = tug.toFixed(2)+'px 0';
      const shape = new Path2D(), cast = new Path2D(), fibers = new Path2D();
      for (let i=0; i<boundary.length; i++) {
        const [u,v,j] = boundary[i], [x,y,z] = project(u+j,v);
        const seam = i>=boundary.length-cuts.points.length;
        // A subpixel bleed on attached bridges hides antialiasing between layers.
        const bleed = seam ? .7*(1-smooth((x-u-j)/1.8))*(1-clamp(u/2)) : 0;
        shape.lineTo(x-bleed,y);
        cast.lineTo(x+z*.08,y+12+z*.105);
        if (seam) fibers.lineTo(x+.44,y);
      }
      shape.closePath();
      cast.closePath();
      for (const c of [ctx,shadow]) {
        const el = c.canvas, sx = el.width/parseFloat(el.style.width), sy = el.height/parseFloat(el.style.height);
        c.resetTransform();
        c.clearRect(0,0,el.width,el.height);
        c.setTransform(sx,0,0,sy,sx*pad,sy*pad);
      }
      shadow.fillStyle = 'rgba(34,38,70,.30)';
      shadow.fill(cast);
      ctx.save();
      ctx.translate(0,1.65+light*.5);
      ctx.fillStyle = '#d7bd93';
      ctx.fill(shape);
      ctx.restore();
      ctx.save();
      ctx.clip(shape);
      const base = ctx.createLinearGradient(0,0,w*.8,h+drop);
      base.addColorStop(0,'#fbf4e4');
      base.addColorStop(1,'#f3e5c8');
      ctx.fillStyle = base;
      ctx.fillRect(-4,-pad,w+travel*.4+12,h+pad*2+.23*h);

      // The print runs parallel to the curl axis. Project each edge of each stripe.
      ctx.fillStyle = 'rgba(212,23,45,.064)';
      ctx.beginPath();
      for (let n=10; n<(w+h)*unit; n+=20) {
        const v = n/unit, next = (n+10)/unit;
        const l = project(-4,v+4), r = project(w+4,v-w-4);
        const b = project(w+4,next-w-4), e = project(-4,next+4);
        ctx.moveTo(l[0],l[1]); ctx.lineTo(r[0],r[1]); ctx.lineTo(b[0],b[1]); ctx.lineTo(e[0],e[1]);
        ctx.closePath();
      }
      ctx.fill();

      // Print in the local tangent plane. Short individual letters on the
      // long spine follow the changing surface normal as the curl passes.
      function print(text,x,y,rotation,maxWidth) {
        const m=project(x,y), u=project(x+1,y), v=project(x,y+1);
        ctx.save();
        ctx.transform(u[0]-m[0],u[1]-m[1],v[0]-m[0],v[1]-m[1],m[0],m[1]);
        ctx.rotate(rotation);
        ctx.fillText(text,0,0,maxWidth);
        ctx.restore();
      }
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      type.forEach(({text,font,size,spacing,y,color},i)=>{
        ctx.font = font;
        ctx.fillStyle = color;
        if ('letterSpacing' in ctx) ctx.letterSpacing = (i===1 ? 0 : spacing)+'px';
        if (i!==1) {
          print(text,w/2,y+(i===0 ? size*.075 : 0),i===0 ? -.14 : 0,w*.88);
        } else {
          const glyphs = Array.from(text), widths = glyphs.map(c=>ctx.measureText(c).width+spacing);
          let at = y+widths.reduce((sum,n)=>sum+n,0)/2;
          glyphs.forEach((c,j)=>{
            print(c,w/2,at-widths[j]/2,-Math.PI/2,w);
            at -= widths[j];
          });
        }
      });
      if (light>.001) {
        const lo = project(0,(hinge-bend)/unit), hi = project(0,hinge/unit);
        const nx = (cr-sr)*unit, ny = (cr+sr)*unit;
        const length = (hi[0]-lo[0])*nx+(hi[1]-lo[1])*ny;
        const tone = ctx.createLinearGradient(lo[0]-nx*length,lo[1]-ny*length,lo[0]+nx*length*1.25,lo[1]+ny*length*1.25);
        tone.addColorStop(0,'rgba(108,56,32,.13)');
        tone.addColorStop(.41,'rgba(118,58,34,.185)');
        tone.addColorStop(.66,'rgba(255,254,237,.42)');
        tone.addColorStop(.86,'rgba(255,251,221,.08)');
        tone.addColorStop(1,'rgba(255,251,221,0)');
        ctx.globalAlpha=light;
        ctx.fillStyle=tone;
        ctx.fill(shape);
        ctx.globalAlpha=1;
      }
      ctx.strokeStyle='rgba(255,253,243,.9)';
      ctx.lineWidth=1.4;
      ctx.stroke(fibers);
      ctx.restore();
    }

    // One pass. Offscreen or hidden tabs pause the clock. Scrolling up
    // never reverses a completed tear. The wrapper itself does not move.
    let visible=false, started=false;
    function tick(now) {
      raf=0;
      if (!playing || !visible || document.hidden) return;
      if (last!==null) time=Math.min(duration,time+Math.min(50,now-last)/1000);
      last=now;
      draw(time);
      if (time<duration) raf=requestAnimationFrame(tick);
      else { playing=false; card.classList.remove('ht-moving'); }
    }
    function update() {
      cancelAnimationFrame(raf);
      last=null;
      card.classList.toggle('ht-moving',visible && !document.hidden && playing);
      if (visible && !document.hidden && playing) raf=requestAnimationFrame(tick);
    }
    const io = new IntersectionObserver(entries=>{
      const entry=entries[entries.length-1];
      const span=Math.min(entry.boundingClientRect.height,entry.rootBounds?.height || innerHeight);
      const before=visible && playing;
      visible=entry.isIntersecting;
      if (!started && visible && entry.intersectionRect.height>=span*.76) {
        started=true;
        playing=time<duration;
      }
      if (before !== (visible && playing)) update();
    },{threshold:Array.from({length:21},(_,i)=>i/20)});
    io.observe(card.parentElement);
    const resized = new ResizeObserver(measure);
    resized.observe(card);
    resized.observe(stub);
    resized.observe(card.closest('#date'));
    document.addEventListener('visibilitychange',update);
    reduce.addEventListener?.('change',()=>{
      if (reduce.matches) {
        time=duration; playing=false; update(); draw(time);
      }
    });
    if (document.fonts) document.fonts.ready.then(measure);
    measure();
  }
  function init() { document.querySelectorAll('#date .ticket-w').forEach(mount); }
  if (document.readyState==='loading') document.addEventListener('DOMContentLoaded',init,{once:true});
  else init();
})();

/* Sponsor medals as 3D coins (css: .medal.is-3d). Each one rests turned a little so its
   reeded edge shows; pointing at (or tapping) its card flicks it round once. It spins on a
   spring, so it slows, swings a few degrees past and settles, and the light on its faces
   and edge follows the turn. As it settles it glints. Without scripts, or with reduced
   motion, the medal keeps its flat look or stays at rest. */
(function () {
  "use strict";
  var medals = document.querySelectorAll(".tier-w .medal");
  if (!medals.length || !window.CSS || !CSS.supports("transform-style", "preserve-3d")) return;
  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)");
  var FACETS = 40;                       /* facets around the edge */
  var REST_X = 10, REST_Y = -22;         /* resting turn, degrees */
  var RAD = Math.PI / 180;
  var L = unit([-0.5, -0.6, 1]);         /* light from the upper left, in front */
  function unit(v) { var n = Math.hypot(v[0], v[1], v[2]); return [v[0] / n, v[1] / n, v[2] / n]; }
  function el(tag, cls) { var e = document.createElement(tag); if (cls) e.className = cls; return e; }

  Array.prototype.forEach.call(medals, function (medal) {
    var star = medal.querySelector("svg");
    if (!star) return;
    var R = medal.offsetWidth / 2;
    var coin = el("span", "coin"), edge = el("span", "coin-edge"), facets = [], faces = [];
    medal.style.setProperty("--seg", (2 * Math.PI * R / FACETS + 0.7).toFixed(2) + "px");
    for (var i = 0; i < FACETS; i++) {
      var th = 360 * i / FACETS, f = el("i");
      f.style.transform = "rotateZ(" + th + "deg) translateX(" + (R - 0.5) + "px) rotateY(90deg)";
      edge.appendChild(f);
      facets.push({ el: f, c: Math.cos(th * RAD), s: Math.sin(th * RAD), shade: "" });
    }
    coin.appendChild(edge);
    ["coin-back", "coin-front"].forEach(function (name, k) {
      var face = el("span", "coin-face " + name);
      face.appendChild(star.cloneNode(true));
      var shade = el("span", "coin-shade"), sheen = el("span", "coin-sheen");
      face.appendChild(shade);
      face.appendChild(sheen);
      if (k) face.appendChild(el("span", "coin-glint"));
      coin.appendChild(face);
      faces.push({ shade: shade, sheen: sheen, z: k ? 1 : -1, last: "" });
    });
    star.remove();
    medal.appendChild(coin);
    medal.classList.add("is-3d");

    /* light a surface from its normal after the coin's turn: a little darker turned
       away from the light, a little brighter toward it */
    function tone(n, lift) {
      var d = n[0] * L[0] + n[1] * L[1] + n[2] * L[2];
      var k = 0.45 + 0.75 * Math.max(0, d) - 0.92;
      return k < 0 ? "rgb(20 12 0 / " + Math.min(0.6, -k * 0.9).toFixed(3) + ")" : "rgb(255 250 230 / " + Math.min(lift, k * 0.8).toFixed(3) + ")";
    }
    var phi = 0, vel = 0, spinning = false, glinted = false, last = 0, acc = 0;
    function pose() {
      var y = (REST_Y + phi) * RAD, x = REST_X * RAD, cy = Math.cos(y), sy = Math.sin(y), cx = Math.cos(x), sx = Math.sin(x);
      coin.style.transform = "rotateX(" + REST_X + "deg) rotateY(" + (REST_Y + phi).toFixed(2) + "deg)";
      /* turn a normal by rotateY then rotateX, as the transform does */
      function turn(n) { var a = n[0] * cy + n[2] * sy, b = n[1], c = -n[0] * sy + n[2] * cy; return [a, b * cx - c * sx, b * sx + c * cx]; }
      faces.forEach(function (fc) {
        var n = turn([0, 0, fc.z]), t = tone(n, 0.45);
        if (t !== fc.last) { fc.shade.style.setProperty("--shade", t); fc.last = t; }
        fc.sheen.style.setProperty("--sheen", (100 + 160 * n[0] * fc.z).toFixed(1) + "%");
      });
      facets.forEach(function (fa) {
        var n = turn([fa.c, fa.s, 0]);
        if (n[2] <= 0) return;   /* facing away: hidden anyway */
        var t = tone(n, 0.18);
        if (t !== fa.shade) { fa.el.style.setProperty("--shade", t); fa.shade = t; }
      });
      medal.style.setProperty("--sw", Math.max(0.12, Math.abs(Math.cos(y)) * 0.92 + 0.08).toFixed(3));
    }
    function step(now) {
      if (!last) last = now;
      acc += Math.min(0.05, (now - last) / 1000);
      last = now;
      for (; acc >= 1 / 240; acc -= 1 / 240) {   /* a spring toward one full turn */
        vel += (20.25 * (360 - phi) - 7.02 * vel) / 240;
        phi += vel / 240;
      }
      if (!glinted && phi > 350 && Math.abs(vel) < 60) {   /* glint once, as it settles */
        glinted = true;
        medal.classList.add("shine");
      }
      if (Math.abs(360 - phi) < 0.3 && Math.abs(vel) < 4) {
        phi = 0; vel = 0; spinning = false; pose();
        return;
      }
      pose();
      window.requestAnimationFrame(step);
    }
    medal.addEventListener("animationend", function (e) {
      if (e.animationName === "coin-glint") medal.classList.remove("shine");
    });
    medal.closest(".tier-w").addEventListener("pointerenter", function () {
      if (spinning || reduce.matches) return;
      spinning = true; glinted = false; phi = 0; vel = 800; last = 0; acc = 0;
      medal.classList.remove("shine");
      window.requestAnimationFrame(step);
    });
    pose();
  });
})();
