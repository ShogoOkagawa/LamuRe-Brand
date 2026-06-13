/* =====================================================
   LAMURE GROUP — MAIN JAVASCRIPT  v2.1
   fix: null guards, canvas init timing, cursor
   ===================================================== */

/* =====================================================
   LOADER
   ===================================================== */
window.addEventListener("load", () => {
  setTimeout(() => {
    const loader = document.getElementById("loader");
    if (loader) loader.classList.add("out");

    setTimeout(() => {
      const pickup = document.getElementById("pickup");
      const prog = document.getElementById("prog");
      if (pickup) {
        pickup.classList.add("show");
        if (prog) prog.classList.add("pickup-on");
      }
    }, 600);

    animateHeadline();
    initBlobCanvas();
    initCurveCanvas();
  }, 2000);
});

/* =====================================================
   PICKUP BAR
   ===================================================== */
const pickupClose = document.getElementById("pickupClose");
if (pickupClose) {
  pickupClose.addEventListener("click", () => {
    const pickup = document.getElementById("pickup");
    const prog = document.getElementById("prog");
    if (pickup) pickup.classList.remove("show");
    if (prog) prog.classList.remove("pickup-on");
  });
}

/* =====================================================
   HEADLINE
   ===================================================== */
const LINES = [
  { id: "line1", text: "美しさで、", italic: false },
  { id: "line2", text: "人生に彩りを。", italic: true },
];
function animateHeadline() {
  let totalDelay = 0;
  LINES.forEach((line) => {
    const el = document.getElementById(line.id);
    if (!el) return;
    [...line.text].forEach((ch, i) => {
      const span = document.createElement("span");
      span.className = "char";
      span.textContent = ch;
      if (line.italic) {
        span.style.fontStyle = "italic";
        span.style.color = "#ffdd77";
      }
      el.appendChild(span);
      setTimeout(() => span.classList.add("in"), totalDelay + i * 80 + 300);
    });
    totalDelay += line.text.length * 80 + 120;
  });
}

/* =====================================================
   CUSTOM CURSOR
   ===================================================== */
const cur = document.getElementById("cur");
const curR = document.getElementById("curR");

if (cur && curR) {
  let mx = 0,
    my = 0,
    rx = 0,
    ry = 0;
  document.addEventListener("mousemove", (e) => {
    mx = e.clientX;
    my = e.clientY;
    cur.style.left = mx + "px";
    cur.style.top = my + "px";
  });
  (function cursorLoop() {
    rx += (mx - rx) * 0.1;
    ry += (my - ry) * 0.1;
    curR.style.left = rx + "px";
    curR.style.top = ry + "px";
    requestAnimationFrame(cursorLoop);
  })();
  document
    .querySelectorAll("a, button, .svc, .bcard, .val, .store, .ni")
    .forEach((el) => {
      el.addEventListener("mouseenter", () => {
        cur.classList.add("big");
        curR.classList.add("big");
      });
      el.addEventListener("mouseleave", () => {
        cur.classList.remove("big");
        curR.classList.remove("big");
      });
    });
}

/* =====================================================
   HEADER
   ===================================================== */
const hdrEl = document.getElementById("hdr");
const progEl = document.getElementById("prog");
const mvEl = document.getElementById("mv");

if (hdrEl) {
  function updateHeader() {
    const mvH = mvEl ? mvEl.offsetHeight : 0;
    const solid = mvH > 0 ? scrollY > mvH * 0.7 : true;
    hdrEl.classList.toggle("solid", solid);
    if (progEl) {
      const pct = document.body.scrollHeight - innerHeight;
      progEl.style.width = (pct > 0 ? (scrollY / pct) * 100 : 0) + "%";
    }
  }
  window.addEventListener("scroll", updateHeader, { passive: true });
  updateHeader();
}

/* =====================================================
   MV CANVAS — BLOB
   ===================================================== */
function initBlobCanvas() {
  const canvas = document.getElementById("mvBlobCanvas");
  if (!canvas) return;
  const ctx = canvas.getContext("2d");

  function resize() {
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width || canvas.offsetWidth || innerWidth;
    canvas.height = rect.height || canvas.offsetHeight || innerHeight;
  }
  resize();
  window.addEventListener("resize", resize);

  const blobs = [
    {
      x: 0.75,
      y: -0.1,
      r: 0.55,
      cr: [
        [74, 111, 192],
        [44, 79, 158],
      ],
      speed: 0.00018,
      phase: 0,
      amp: 0.07,
    },
    {
      x: -0.05,
      y: 0.85,
      r: 0.42,
      cr: [
        [91, 189, 228],
        [30, 150, 210],
      ],
      speed: 0.00013,
      phase: 2.1,
      amp: 0.06,
    },
    {
      x: 0.65,
      y: 0.45,
      r: 0.28,
      cr: [
        [217, 48, 37],
        [180, 30, 20],
      ],
      speed: 0.00022,
      phase: 4.2,
      amp: 0.05,
    },
    {
      x: 0.2,
      y: 0.2,
      r: 0.32,
      cr: [
        [60, 100, 200],
        [30, 60, 150],
      ],
      speed: 0.00016,
      phase: 1.0,
      amp: 0.04,
    },
  ];

  function drawBlobs(ts) {
    const W = canvas.width,
      H = canvas.height;
    if (W === 0 || H === 0) {
      requestAnimationFrame(drawBlobs);
      return;
    }
    ctx.clearRect(0, 0, W, H);
    blobs.forEach((b) => {
      const px = (b.x + Math.sin(ts * b.speed + b.phase) * b.amp) * W;
      const py = (b.y + Math.cos(ts * b.speed * 0.7 + b.phase) * b.amp) * H;
      const r = b.r * Math.max(W, H);
      const [c1, c2] = b.cr;
      const grad = ctx.createRadialGradient(px, py, 0, px, py, r);
      grad.addColorStop(0, `rgba(${c1},0.55)`);
      grad.addColorStop(0.4, `rgba(${c1},0.25)`);
      grad.addColorStop(0.7, `rgba(${c2},0.08)`);
      grad.addColorStop(1, `rgba(${c2},0)`);
      ctx.save();
      ctx.filter = "blur(48px)";
      ctx.fillStyle = grad;
      ctx.beginPath();
      ctx.ellipse(px, py, r * 0.9, r, 0, 0, Math.PI * 2);
      ctx.fill();
      ctx.restore();
    });
    requestAnimationFrame(drawBlobs);
  }
  requestAnimationFrame(drawBlobs);
}

/* =====================================================
   MV CANVAS — HAIR CURVES & STARS
   ===================================================== */
function initCurveCanvas() {
  const canvas = document.getElementById("mvCurveCanvas");
  if (!canvas) return;
  const ctx = canvas.getContext("2d");

  function resize() {
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width || canvas.offsetWidth || innerWidth;
    canvas.height = rect.height || canvas.offsetHeight || innerHeight;
  }
  resize();

  const CURVE_DEFS = [
    {
      pts: [
        [-0.05, 0.65],
        [0.18, 0.22],
        [0.48, 0.55],
        [0.78, 0.28],
        [1.08, 0.45],
      ],
      color: [255, 255, 255],
      width: 1.6,
      speed: 0.00008,
      alpha: 0.55,
    },
    {
      pts: [
        [-0.05, 0.75],
        [0.28, 0.38],
        [0.58, 0.68],
        [0.88, 0.38],
        [1.15, 0.6],
      ],
      color: [255, 255, 255],
      width: 1.0,
      speed: 0.00006,
      alpha: 0.35,
    },
    {
      pts: [
        [0, 0.3],
        [0.32, 0.58],
        [0.6, 0.32],
        [0.9, 0.65],
        [1.15, 0.4],
      ],
      color: [255, 221, 119],
      width: 1.2,
      speed: 0.0001,
      alpha: 0.45,
    },
    {
      pts: [
        [-0.05, 0.85],
        [0.15, 0.5],
        [0.4, 0.78],
        [0.7, 0.48],
        [1.0, 0.7],
        [1.2, 0.55],
      ],
      color: [255, 255, 255],
      width: 0.7,
      speed: 0.00005,
      alpha: 0.22,
    },
    {
      pts: [
        [-0.05, 0.15],
        [0.25, 0.4],
        [0.55, 0.2],
        [0.85, 0.5],
        [1.15, 0.25],
      ],
      color: [150, 210, 255],
      width: 0.9,
      speed: 0.00009,
      alpha: 0.3,
    },
  ];

  function buildPath(pts, W, H, offset) {
    return pts.map((p, i) => [
      p[0] * W + Math.sin(offset * 0.7 + i * 0.9) * 14,
      p[1] * H + Math.cos(offset * 0.5 + i * 1.1) * 10,
    ]);
  }

  function drawCurve(pts, color, width, alpha, dashOff) {
    if (pts.length < 2) return;
    ctx.save();
    ctx.strokeStyle = `rgba(${color[0]},${color[1]},${color[2]},${alpha})`;
    ctx.lineWidth = width;
    ctx.lineCap = "round";
    ctx.lineJoin = "round";
    ctx.beginPath();
    ctx.moveTo(pts[0][0], pts[0][1]);
    for (let i = 1; i < pts.length - 1; i++) {
      const mx = (pts[i][0] + pts[i + 1][0]) / 2;
      const my = (pts[i][1] + pts[i + 1][1]) / 2;
      ctx.quadraticCurveTo(pts[i][0], pts[i][1], mx, my);
    }
    ctx.lineTo(pts[pts.length - 1][0], pts[pts.length - 1][1]);
    const totalLen = 800;
    ctx.setLineDash([totalLen * 0.55, totalLen * 0.45]);
    ctx.lineDashOffset = -(dashOff % totalLen);
    ctx.stroke();
    ctx.setLineDash([]);
    ctx.globalAlpha = alpha * 0.2;
    ctx.stroke();
    ctx.restore();
  }

  let stars = [];
  function initStars() {
    stars = [];
    const W = canvas.width,
      H = canvas.height;
    const count = Math.floor((W * H) / 8000) + 28;
    for (let i = 0; i < count; i++) {
      stars.push({
        x: Math.random() * W,
        y: Math.random() * H,
        r: Math.random() * 1.8 + 0.4,
        phase: Math.random() * Math.PI * 2,
        speed: Math.random() * 0.0012 + 0.0004,
        color: Math.random() < 0.3 ? [255, 221, 119] : [255, 255, 255],
        drift: (Math.random() - 0.5) * 0.015,
      });
    }
  }
  initStars();

  function drawStars(ts) {
    stars.forEach((s) => {
      const pulse = (Math.sin(ts * s.speed + s.phase) + 1) / 2;
      const alpha = pulse * 0.75 + 0.05;
      const radius = s.r * (0.7 + pulse * 0.6);
      s.x += s.drift;
      if (s.x < -5) s.x = canvas.width + 5;
      if (s.x > canvas.width + 5) s.x = -5;
      ctx.save();
      ctx.globalAlpha = alpha;
      ctx.beginPath();
      ctx.arc(s.x, s.y, radius, 0, Math.PI * 2);
      ctx.fillStyle = `rgb(${s.color[0]},${s.color[1]},${s.color[2]})`;
      ctx.fill();
      if (pulse > 0.65) {
        const glow = ctx.createRadialGradient(
          s.x,
          s.y,
          0,
          s.x,
          s.y,
          radius * 5,
        );
        glow.addColorStop(
          0,
          `rgba(${s.color[0]},${s.color[1]},${s.color[2]},0.3)`,
        );
        glow.addColorStop(
          1,
          `rgba(${s.color[0]},${s.color[1]},${s.color[2]},0)`,
        );
        ctx.beginPath();
        ctx.arc(s.x, s.y, radius * 5, 0, Math.PI * 2);
        ctx.fillStyle = glow;
        ctx.fill();
      }
      if (pulse > 0.82) {
        ctx.globalAlpha = alpha * 0.6;
        ctx.strokeStyle = `rgb(${s.color[0]},${s.color[1]},${s.color[2]})`;
        ctx.lineWidth = 0.8;
        const arm = radius * 4;
        ctx.beginPath();
        ctx.moveTo(s.x - arm, s.y);
        ctx.lineTo(s.x + arm, s.y);
        ctx.moveTo(s.x, s.y - arm);
        ctx.lineTo(s.x, s.y + arm);
        ctx.stroke();
      }
      ctx.restore();
    });
  }

  window.addEventListener("resize", () => {
    resize();
    initStars();
  });

  const curves = CURVE_DEFS.map((d) => ({
    ...d,
    dashOff: Math.random() * 800,
  }));

  function render(ts) {
    const W = canvas.width,
      H = canvas.height;
    if (W === 0 || H === 0) {
      requestAnimationFrame(render);
      return;
    }
    ctx.clearRect(0, 0, W, H);
    curves.forEach((c) => {
      c.dashOff += c.speed * ts * 0.1 + 0.45;
      drawCurve(
        buildPath(c.pts, W, H, ts * c.speed),
        c.color,
        c.width,
        c.alpha,
        c.dashOff,
      );
    });
    drawStars(ts);
    requestAnimationFrame(render);
  }
  requestAnimationFrame(render);
}

/* =====================================================
   MV PARALLAX
   ===================================================== */
const mvContent = document.querySelector(".mv-content");
if (mvContent) {
  window.addEventListener(
    "scroll",
    () => {
      const y = scrollY;
      if (y < innerHeight) {
        mvContent.style.transform = `translateY(${y * 0.12}px)`;
        mvContent.style.opacity = String(
          Math.max(0, 1 - y / (innerHeight * 0.75)),
        );
      }
    },
    { passive: true },
  );
}

/* =====================================================
   SCROLL REVEAL
   ===================================================== */
const ro = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        e.target.classList.add("in");
        ro.unobserve(e.target);
      }
    });
  },
  { threshold: 0.12, rootMargin: "0px 0px -32px 0px" },
);
document.querySelectorAll("[data-r]").forEach((el) => ro.observe(el));

/* =====================================================
   COUNTER ANIMATION
   ===================================================== */
function runCount(el, target) {
  let start = null;
  (function step(ts) {
    if (!start) start = ts;
    const p = Math.min((ts - start) / 1800, 1);
    el.textContent = Math.floor((1 - Math.pow(1 - p, 3)) * target);
    if (p < 1) requestAnimationFrame(step);
    else el.textContent = target;
  })(performance.now());
}
const cro = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        e.target.querySelectorAll("[data-target] .cv").forEach((cv) => {
          runCount(cv, +cv.closest("[data-target]").dataset.target);
        });
        cro.unobserve(e.target);
      }
    });
  },
  { threshold: 0.35 },
);
const ctrEl = document.querySelector(".ctr");
if (ctrEl) cro.observe(ctrEl);

/* =====================================================
   HAMBURGER MENU
   ===================================================== */
const hbgEl = document.getElementById("hbg");
const drwEl = document.getElementById("drw");
if (hbgEl && drwEl) {
  hbgEl.addEventListener("click", () => {
    hbgEl.classList.toggle("on");
    drwEl.classList.toggle("on");
    drwEl.setAttribute("aria-hidden", String(!drwEl.classList.contains("on")));
    document.body.style.overflow = drwEl.classList.contains("on")
      ? "hidden"
      : "";
  });
}
function clsDrw() {
  if (hbgEl) hbgEl.classList.remove("on");
  if (drwEl) {
    drwEl.classList.remove("on");
    drwEl.setAttribute("aria-hidden", "true");
  }
  document.body.style.overflow = "";
}

/* =====================================================
   SMOOTH SCROLL
   ===================================================== */
document.querySelectorAll('a[href^="#"]').forEach((a) => {
  a.addEventListener("click", (e) => {
    const href = a.getAttribute("href");
    if (href === "#") return;
    const t = document.querySelector(href);
    if (t) {
      e.preventDefault();
      window.scrollTo({
        top: t.getBoundingClientRect().top + scrollY - 80,
        behavior: "smooth",
      });
    }
  });
});

/* =====================================================
   TICKER PAUSE ON HOVER
   ===================================================== */
const tkEl = document.querySelector(".strip-track");
if (tkEl) {
  tkEl.addEventListener(
    "mouseenter",
    () => (tkEl.style.animationPlayState = "paused"),
  );
  tkEl.addEventListener(
    "mouseleave",
    () => (tkEl.style.animationPlayState = "running"),
  );
}
