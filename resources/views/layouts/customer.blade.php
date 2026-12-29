<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)">
<title>@yield('title', 'Sistem Pakar') — anaMac Komputer</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

{{-- Dark mode: apply class sebelum render agar tidak flicker --}}
<script>
  (function(){
    var mode = localStorage.getItem('amk-theme') || 'light';
    if (mode === 'dark') document.documentElement.classList.add('dark');
  })();
</script>

<style>
/* ── DARK MODE VARIABLES ── */
html.dark {
  --white:        #1e2130;
  --page-bg:      #161825;
  --text-dark:    #f1f5f9;
  --text-mid:     #cbd5e1;
  --text-muted:   #94a3b8;
  --text-light:   #64748b;
  --border:       #2e3347;
  --border-light: #252838;
  --navy-bg:      #1a2744;
  --navy-light:   #2a3f6e;
  --orange-bg:    #2a1f0e;
  --orange-light: #7c4a10;
  --lblue-bg:     #0d2233;
  --lblue-light:  #1a3d55;
  --gray-50:      #1e2130;
  --gray-100:     #252838;
  --gray-200:     #2e3347;
  --shadow-xs:    0 1px 2px rgba(0,0,0,.3);
  --shadow-sm:    0 1px 4px rgba(0,0,0,.4), 0 2px 8px rgba(0,0,0,.3);
  --shadow:       0 4px 12px rgba(0,0,0,.4), 0 1px 4px rgba(0,0,0,.3);
}

html.dark body              { background: var(--page-bg); color: var(--text-dark); }
html.dark .navbar-amk       { background: #1e2130; border-bottom-color: var(--border); }
html.dark .navbar-amk .nav-link { color: var(--text-mid); }
html.dark .navbar-amk .nav-link:hover,
html.dark .navbar-amk .nav-link.active { color: var(--orange); background: var(--orange-bg); }
html.dark .navbar-toggler i { color: var(--text-mid) !important; }
html.dark .brand-name       { color: var(--text-dark); }
html.dark .btn-admin-login  { border-color: var(--border); color: var(--text-mid) !important; }
html.dark .btn-admin-login:hover { background: var(--border); color: var(--text-dark) !important; }

html.dark .amk-card         { background: #1e2130; border-color: var(--border); }
html.dark .feature-card     { background: #1e2130; border-color: var(--border); }
html.dark .stat-mini        { background: #1e2130; border-color: var(--border); }
html.dark .k-card           { background: #1e2130; border-color: var(--border); }
html.dark .k-card-head      { background: #252838; border-bottom-color: var(--border); }

html.dark .form-control,
html.dark .form-select      { background: #252838; border-color: var(--border); color: var(--text-dark); }
html.dark .form-control:focus,
html.dark .form-select:focus { background: #252838; border-color: var(--orange); }
html.dark .form-control::placeholder { color: var(--text-light); }
html.dark .form-label       { color: var(--text-mid); }

html.dark .alert-success    { background: #0d2a1a; color: #4ade80; }
html.dark .alert-danger     { background: #2a0d0d; color: #f87171; }
html.dark .warning-note     { background: #2a1f0e; border-color: #7c4a10; color: #fbbf24; }
html.dark .info-note        { background: var(--navy-bg); border-color: var(--navy-light); color: #93c5fd; }

html.dark .gejala-item:hover    { background: var(--orange-bg); }
html.dark .gejala-item.selected { background: var(--orange-bg); }
html.dark .gejala-badge         { background: var(--lblue-bg); border-color: var(--lblue-light); }

html.dark h1,html.dark h2,html.dark h3,
html.dark h4,html.dark h5,html.dark h6 { color: var(--text-dark); }
html.dark .text-muted           { color: var(--text-muted) !important; }
html.dark .section-title        { color: var(--text-dark); }

html.dark .footer-amk           { background: #111320; }
html.dark #navCustomer          { background: #1e2130; border-bottom-color: var(--border); }

html.dark .wa-tooltip           { background: #f1f5f9; color: #111827; }
html.dark .wa-tooltip::after    { border-left-color: #f1f5f9; }

/* Tombol dark mode */
#btn-dark-mode {
  background: none;
  border: 1.5px solid var(--border);
  border-radius: 50px;
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: var(--text-mid);
  transition: all .2s;
  font-size: 1rem;
  flex-shrink: 0;
}
#btn-dark-mode:hover { border-color: var(--orange); color: var(--orange); background: var(--orange-bg); }
html.dark #btn-dark-mode { border-color: var(--border); color: #fbbf24; }
html.dark #btn-dark-mode:hover { border-color: #fbbf24; background: var(--orange-bg); }
</style>

@stack('styles')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-amk sticky-top">
  <div style="width:100%;display:flex;align-items:center;padding:0 clamp(1rem,4vw,2.5rem);gap:1rem;">

    {{-- Brand / Logo --}}
    <a class="navbar-brand me-auto" href="{{ route('beranda') }}" style="flex-shrink:0;">
      @php $logoPath = \App\Models\SiteSetting::get('logo'); @endphp
      @if($logoPath)
        <img src="{{ asset('storage/' . $logoPath) }}" alt="aMK Logo"
             style="height:80px;width:auto;object-fit:contain;">
      @else
        <div style="display:flex;align-items:center;gap:.75rem;">
          <div class="brand-icon"><i class="bi bi-laptop"></i></div>
          <div>
            <div class="brand-name">aMK</div>
            <div class="brand-sub d-none d-sm-block">anaMac Komputer</div>
          </div>
        </div>
      @endif
    </a>

    {{-- Toggle mobile --}}
    <button class="navbar-toggler border-0 ms-auto" type="button"
            data-bs-toggle="collapse" data-bs-target="#navCustomer"
            aria-controls="navCustomer" aria-expanded="false" aria-label="Toggle navigation">
      <i class="bi bi-list" style="color:var(--navy);font-size:1.5rem;"></i>
    </button>

    {{-- Menu items --}}
    <div class="collapse navbar-collapse flex-grow-0" id="navCustomer">
      <ul class="navbar-nav align-items-lg-center gap-lg-1 py-2 py-lg-0 mobile-menu">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">
            <i class="bi bi-house-door d-lg-none me-2"></i>Beranda
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('panduan') ? 'active' : '' }}" href="{{ route('panduan') }}">
            <i class="bi bi-book d-lg-none me-2"></i>Panduan
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('informasi') ? 'active' : '' }}" href="{{ route('informasi') }}">
            <i class="bi bi-info-circle d-lg-none me-2"></i>Info Kerusakan
          </a>
        </li>
        <li class="nav-item ms-lg-2">
          <a class="btn-amk" href="{{ route('konsultasi') }}">
            <i class="bi bi-stethoscope me-1"></i>Mulai Konsultasi
          </a>
        </li>
        <li class="nav-item ms-lg-2">
          <a class="btn-admin-login" href="{{ route('admin.login') }}">
            <i class="bi bi-person-lock me-1"></i>Admin
          </a>
        </li>
        <li class="nav-item ms-lg-1">
          <button id="btn-dark-mode" title="Ganti mode tampilan" aria-label="Toggle dark mode">
            <i class="bi bi-moon-stars-fill" id="icon-dark"></i>
          </button>
        </li>
      </ul>
    </div>


  </div>
</nav>

{{-- FLASH MESSAGES --}}
@if(session('success') || session('error'))
<div class="container mt-3">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible alert-auto-dismiss fade show" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible alert-auto-dismiss fade show" role="alert">
      <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
</div>
@endif

{{-- MAIN CONTENT --}}
<main>
  @yield('content')
</main>

{{-- FOOTER --}}
<footer class="footer-amk no-print mt-auto">
  <div class="container py-3">
    <div class="row g-4 align-items-center">
      <div class="col-md-5">
        <div class="d-flex align-items-center gap-2 mb-2">
          <div style="width:30px;height:30px;background:var(--orange);border-radius:7px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.85rem;">
            <i class="bi bi-laptop"></i>
          </div>
          <div>
            <span class="fw-800 text-orange" style="font-weight:800;">aMK</span>
            <span style="color:rgba(255,255,255,.5);font-size:.82rem;margin-left:.3rem;">anaMac Komputer</span>
          </div>
        </div>
        <p style="color:rgba(255,255,255,.4);font-size:.8rem;margin:0;line-height:1.6;">
          Toko layanan perbaikan MacBook terpercaya.<br>
          Sistem Pakar Diagnosis Kerusakan MacBook.
        </p>
      </div>
      <div class="col-md-7 text-md-end">
        <p style="color:rgba(255,255,255,.35);font-size:.78rem;margin-bottom:.3rem;">
          <i class="bi bi-shield-check me-1" style="color:var(--orange);"></i>
          Hasil diagnosis bersifat perkiraan awal, bukan pengganti pemeriksaan teknisi.
        </p>
        <p style="color:rgba(255,255,255,.25);font-size:.75rem;margin:0;">
          &copy; {{ date('Y') }} Sistem Pakar Diagnosis MacBook &mdash; anaMac Komputer
        </p>
      </div>
    </div>
  </div>
</footer>

{{-- WHATSAPP FLOATING BUTTON --}}
<a id="wa-float" href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer"
   aria-label="Chat WhatsApp anaMac Komputer"
   title="Chat via WhatsApp">
  <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
    <!-- Background hijau bulat -->
    <circle cx="24" cy="24" r="24" fill="#25D366"/>
    <!-- Bubble chat WhatsApp -->
    <path fill="#fff" d="M24 10C16.27 10 10 16.27 10 24c0 2.52.68 4.88 1.86 6.92L10 38l7.28-1.84A13.93 13.93 0 0024 38c7.73 0 14-6.27 14-14S31.73 10 24 10z"/>
    <!-- Handset icon dalam bubble -->
    <path fill="#25D366" d="M31.78 27.7c-.38-.19-2.24-1.1-2.59-1.23-.35-.12-.6-.19-.86.19-.25.38-1 1.23-1.22 1.48-.22.25-.44.28-.82.09-.38-.19-1.6-.59-3.05-1.88-1.13-1-1.89-2.23-2.11-2.61-.22-.38-.02-.58.17-.77.17-.17.38-.44.57-.66.19-.22.25-.38.38-.63.13-.25.06-.47-.03-.66-.09-.19-.86-2.07-1.18-2.83-.31-.74-.63-.64-.86-.65h-.73c-.25 0-.65.09-.99.47-.34.38-1.3 1.27-1.3 3.09 0 1.82 1.33 3.58 1.52 3.83.19.25 2.62 4 6.35 5.61.89.38 1.58.61 2.12.78.89.28 1.7.24 2.34.15.71-.1 2.19-.9 2.5-1.76.31-.87.31-1.61.22-1.76-.09-.16-.34-.25-.72-.44z"/>
  </svg>
  <span class="wa-tooltip">Hubungi Kami</span>
</a>

<style>
#wa-float {
  position: fixed;
  right: 24px;
  bottom: 32px;
  width: 58px;
  height: 58px;
  border-radius: 50%;
  background: transparent;
  box-shadow: 0 4px 16px rgba(37,211,102,.45), 0 2px 6px rgba(0,0,0,.15);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  cursor: grab;
  transition: box-shadow .2s, transform .2s;
  text-decoration: none;
  user-select: none;
  -webkit-user-select: none;
}
#wa-float:active  { cursor: grabbing; }
#wa-float:hover   { box-shadow: 0 6px 24px rgba(37,211,102,.6); transform: scale(1.07); }
#wa-float.dragging { transition: none; cursor: grabbing; }
#wa-float svg     { width: 58px; height: 58px; pointer-events: none; border-radius: 50%; }

/* Tooltip */
.wa-tooltip {
  position: absolute;
  right: calc(100% + 10px);
  top: 50%;
  transform: translateY(-50%);
  background: #111827;
  color: #fff;
  font-size: .75rem;
  font-weight: 600;
  padding: .35rem .75rem;
  border-radius: 8px;
  white-space: nowrap;
  opacity: 0;
  pointer-events: none;
  transition: opacity .2s;
  font-family: 'Inter', sans-serif;
}
.wa-tooltip::after {
  content: '';
  position: absolute;
  left: 100%;
  top: 50%;
  transform: translateY(-50%);
  border: 5px solid transparent;
  border-left-color: #111827;
}
#wa-float:hover .wa-tooltip { opacity: 1; }

/* Ping animation */
#wa-float::after {
  content: '';
  position: absolute;
  inset: -4px;
  border-radius: 50%;
  border: 2px solid rgba(37,211,102,.5);
  animation: wa-ping 2s ease-out infinite;
}
@keyframes wa-ping {
  0%   { transform: scale(1);   opacity: .7; }
  70%  { transform: scale(1.35);opacity: 0; }
  100% { transform: scale(1.35);opacity: 0; }
}
</style>

<script>
(function () {
  'use strict';
  var btn = document.getElementById('wa-float');
  if (!btn) return;

  var isDragging = false;
  var hasMoved   = false;
  var startX, startY, origRight, origBottom;

  /* ── Restore posisi dari localStorage ── */
  var saved = JSON.parse(localStorage.getItem('wa-pos') || 'null');
  if (saved) {
    btn.style.right  = saved.right;
    btn.style.bottom = saved.bottom;
    btn.style.left   = 'auto';
    btn.style.top    = 'auto';
  }

  function getPos() {
    var rect = btn.getBoundingClientRect();
    return {
      right:  (window.innerWidth  - rect.right)  + 'px',
      bottom: (window.innerHeight - rect.bottom) + 'px',
    };
  }

  /* ── Mouse ── */
  btn.addEventListener('mousedown', function (e) {
    if (e.button !== 0) return;
    isDragging = true;
    hasMoved   = false;
    startX = e.clientX;
    startY = e.clientY;
    var p = getPos();
    origRight  = parseFloat(p.right);
    origBottom = parseFloat(p.bottom);
    btn.classList.add('dragging');
    e.preventDefault();
  });

  document.addEventListener('mousemove', function (e) {
    if (!isDragging) return;
    var dx = startX - e.clientX;
    var dy = startY - e.clientY;
    if (Math.abs(dx) > 3 || Math.abs(dy) > 3) hasMoved = true;
    var newRight  = Math.max(8, Math.min(origRight  + dx, window.innerWidth  - 70));
    var newBottom = Math.max(8, Math.min(origBottom + dy, window.innerHeight - 70));
    btn.style.right  = newRight  + 'px';
    btn.style.bottom = newBottom + 'px';
    btn.style.left   = 'auto';
    btn.style.top    = 'auto';
  });

  document.addEventListener('mouseup', function () {
    if (!isDragging) return;
    isDragging = false;
    btn.classList.remove('dragging');
    localStorage.setItem('wa-pos', JSON.stringify({
      right:  btn.style.right,
      bottom: btn.style.bottom,
    }));
  });

  /* ── Touch ── */
  btn.addEventListener('touchstart', function (e) {
    var t = e.touches[0];
    isDragging = true;
    hasMoved   = false;
    startX = t.clientX;
    startY = t.clientY;
    var p = getPos();
    origRight  = parseFloat(p.right);
    origBottom = parseFloat(p.bottom);
    btn.classList.add('dragging');
  }, { passive: true });

  document.addEventListener('touchmove', function (e) {
    if (!isDragging) return;
    var t = e.touches[0];
    var dx = startX - t.clientX;
    var dy = startY - t.clientY;
    if (Math.abs(dx) > 3 || Math.abs(dy) > 3) hasMoved = true;
    var newRight  = Math.max(8, Math.min(origRight  + dx, window.innerWidth  - 70));
    var newBottom = Math.max(8, Math.min(origBottom + dy, window.innerHeight - 70));
    btn.style.right  = newRight  + 'px';
    btn.style.bottom = newBottom + 'px';
    btn.style.left   = 'auto';
    btn.style.top    = 'auto';
    e.preventDefault();
  }, { passive: false });

  document.addEventListener('touchend', function () {
    if (!isDragging) return;
    isDragging = false;
    btn.classList.remove('dragging');
    localStorage.setItem('wa-pos', JSON.stringify({
      right:  btn.style.right,
      bottom: btn.style.bottom,
    }));
  });

  /* ── Cegah buka link kalau sedang drag ── */
  btn.addEventListener('click', function (e) {
    if (hasMoved) e.preventDefault();
  });
})();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/main.js') }}"></script>

<script>
/* ── DARK MODE TOGGLE ── */
(function () {
  var html = document.documentElement;
  var btn  = document.getElementById('btn-dark-mode');
  var icon = document.getElementById('icon-dark');

  function applyTheme(mode) {
    if (mode === 'dark') {
      html.classList.add('dark');
      icon.className = 'bi bi-sun-fill';
    } else {
      html.classList.remove('dark');
      icon.className = 'bi bi-moon-stars-fill';
    }
  }

  // Apply saved theme on load
  applyTheme(localStorage.getItem('amk-theme') || 'light');

  if (btn) {
    btn.addEventListener('click', function () {
      var isDark = html.classList.contains('dark');
      var next   = isDark ? 'light' : 'dark';
      localStorage.setItem('amk-theme', next);
      applyTheme(next);
    });
  }
})();
</script>

@stack('scripts')
</body>
</html>
