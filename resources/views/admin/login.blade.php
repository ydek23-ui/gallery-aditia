@extends('layouts.app')

@section('title', 'Login Admin — Galeri Sekolah')
@section('body-class', 'admin-body')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
@endpush

@section('content')
    <main class="login-wrap">
        <div class="login-card">
            <a class="brand" href="{{ route('gallery') }}">
                <img class="brand-mark" src="{{ asset('images/logo.png') }}" width="48" height="48" alt="Logo">
                <span class="brand-text">
                    <strong>SMA Nusantara Cendekia</strong>
                    <small>Panel Admin</small>
                </span>
            </a>

            <p class="eyebrow" style="margin-top:2rem">Akses terbatas</p>
            <h1>Masuk sebagai admin</h1>
            <p class="login-lede">Kelola foto, kategori, komentar, dan suka pada galeri sekolah.</p>

            <form method="POST" action="{{ route('admin.login.store') }}" class="login-form">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@sekolah.test">
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                </div>

                <label class="checkbox">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Ingat saya
                </label>

                @if ($errors->any())
                    <p class="form-error" role="alert">{{ $errors->first() }}</p>
                @endif

                <button type="submit" class="primary-btn">Masuk</button>
            </form>

            <p class="hint">
                Akun contoh: <code>admin@sekolah.test</code> / <code>admin123</code>.
                Ganti kata sandi lewat <code>DatabaseSeeder</code> atau halaman pengguna.
            </p>
        </div>

        <a class="back-link" href="{{ route('gallery') }}">&larr; Kembali ke galeri</a>
    </main>
@endsection
