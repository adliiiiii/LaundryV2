<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laundry Office') · Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
@auth
@php($initial = strtoupper(substr(auth()->user()->name, 0, 1)))
<input type="checkbox" id="navToggle" class="nav-toggle" aria-label="Buka menu navigasi">
<header class="app-header">
    <div class="header-inner">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c3.5 4.2 6 7.1 6 10a6 6 0 1 1-12 0c0-2.9 2.5-5.8 6-10Z"/><path d="M9 14a3 3 0 0 0 3 3"/></svg>
            </span>
            <span class="brand-text"><b>Laundry</b></span>
        </a>

        <nav class="header-nav" aria-label="Navigasi utama">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                <span>Beranda</span>
            </a>
            <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
                <span>Antrean order</span>
            </a>
            <a class="nav-link {{ request()->routeIs('estimasi.*') ? 'active' : '' }}" href="{{ route('estimasi.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                <span>Jadwal selesai</span>
            </a>
            <a class="nav-link {{ request()->routeIs('categories.*', 'items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0l-7.2-7.2A2 2 0 0 1 3 12V5a2 2 0 0 1 2-2h7a2 2 0 0 1 1.4.6l7.2 7.2a2 2 0 0 1 0 2.6Z"/><circle cx="7.5" cy="7.5" r="1.3"/></svg>
                <span>Layanan &amp; harga</span>
            </a>
            <a class="nav-link {{ request()->routeIs('aktivitas.*') ? 'active' : '' }}" href="{{ route('aktivitas.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2.5-7 5 14 2.5-7h4"/></svg>
                <span>Aktivitas</span>
            </a>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>
                <span>Rekapan</span>
            </a>
        </nav>

        <div class="header-actions">
            <div class="header-user">
                <span class="avatar">{{ $initial }}</span>
                <div class="who">
                    <b>{{ auth()->user()->name }}</b>
                    <span>{{ auth()->user()->role }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn" title="Keluar" aria-label="Keluar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                    </button>
                </form>
            </div>
            <label class="nav-toggle-label" for="navToggle" aria-label="Buka menu navigasi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </label>
        </div>
    </div>
</header>

<main class="main">
    <header class="topbar">
        <div class="crumb">
            <span>Laundry</span>
            <span>/</span>
            <strong>@yield('heading', 'Ringkasan')</strong>
        </div>
        <div class="topbar-date">{{ now()->translatedFormat('l, d F Y') }}</div>
    </header>
    <section class="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </section>
</main>
@else
    @yield('content')
@endauth
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content confirm-modal">
            <div class="confirm-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></svg>
            </div>
            <h2 id="confirmTitle">Konfirmasi</h2>
            <p id="confirmMessage">Apakah Anda yakin?</p>
            <div class="confirm-actions">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmOk">Ya, lanjutkan</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.header-nav .nav-link').forEach((link) => {
    link.addEventListener('click', () => {
        const toggle = document.getElementById('navToggle');
        if (toggle) toggle.checked = false;
    });
});

(() => {
    const modalEl = document.getElementById('confirmModal');
    const okButton = document.getElementById('confirmOk');
    if (!modalEl || !okButton || typeof bootstrap === 'undefined') return;

    const dialog = new bootstrap.Modal(modalEl);
    let pendingForm = null;

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed === 'true') return;

        event.preventDefault();
        pendingForm = form;
        document.getElementById('confirmTitle').textContent = form.dataset.confirmTitle || 'Konfirmasi';
        document.getElementById('confirmMessage').textContent = form.dataset.confirm;
        okButton.textContent = form.dataset.confirmButton || 'Ya, lanjutkan';
        dialog.show();
    });

    okButton.addEventListener('click', () => {
        if (!pendingForm) return;
        const form = pendingForm;
        pendingForm = null;
        form.dataset.confirmed = 'true';
        dialog.hide();
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    });

    modalEl.addEventListener('shown.bs.modal', () => okButton.focus());

    modalEl.addEventListener('hidden.bs.modal', () => {
        pendingForm = null;
    });
})();
</script>
@stack('scripts')
</body>
</html>
