@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="auth-center">
    <div class="auth-center-card">
        <div class="auth-center-brand">
            <span class="brand-text">
                <b>Laundry</b>
                <small>Operations</small>
            </span>
        </div>

        <h1>Selamat datang</h1>
        <p class="auth-center-sub">Masuk dengan akun karyawan untuk melanjutkan ke dashboard.</p>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="login">Username</label>
                <div class="auth-field">
                    <span class="field-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                    </span>
                    <input class="form-control" type="text" id="login" name="login" value="{{ old('login') }}" placeholder="Username atau email karyawan" required autofocus autocomplete="username">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="auth-field">
                    <span class="field-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                    </span>
                    <input class="form-control" type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                    <button type="button" class="auth-toggle" id="togglePassword" aria-label="Tampilkan password">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <div class="auth-row">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
            </div>

            <button class="btn auth-submit w-100">Masuk</button>
        </form>
    </div>

    <div class="auth-center-foot">© {{ now()->year }} Laundry Office</div>
</div>
@endsection

@push('scripts')
<script>
const toggle = document.getElementById('togglePassword');
const password = document.getElementById('password');

toggle.addEventListener('click', () => {
    const show = password.type === 'password';
    password.type = show ? 'text' : 'password';
    toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
});

document.querySelectorAll('.demo-account').forEach((account) => {
    account.addEventListener('click', () => {
        const login = document.getElementById('login');
        login.value = account.dataset.login;
        password.value = account.dataset.password;
        login.classList.add('is-filled');
        password.classList.add('is-filled');
        setTimeout(() => {
            login.classList.remove('is-filled');
            password.classList.remove('is-filled');
        }, 900);
        login.focus();
    });
});
</script>
@endpush
