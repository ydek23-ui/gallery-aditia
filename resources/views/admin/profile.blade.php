@extends('layouts.app')

@section('title', 'Profil Admin — Galeri Sekolah')
@section('body-class', 'admin-body')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
@endpush

@section('content')
    <header class="admin-bar">
        <a class="brand" href="{{ route('gallery') }}">
            <img class="brand-mark" src="{{ asset('images/logo.png') }}" width="48" height="48" alt="Logo">
            <span class="brand-text">
                <strong>SMA Nusantara Cendekia</strong>
                <small>Panel Admin</small>
            </span>
        </a>
        <div class="admin-bar-actions">
            <a class="admin-user" href="{{ route('admin.profile') }}" aria-current="page">
                @if ($user->avatar_url)
                    <img class="admin-avatar" src="{{ $user->avatar_url }}" alt="" width="34" height="34">
                @else
                    <span class="admin-avatar admin-avatar-fallback" aria-hidden="true">{{ $user->avatar_initial }}</span>
                @endif
                <span>Profil</span>
            </a>
            <a class="ghost-btn" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="ghost-btn" href="{{ route('gallery') }}">Lihat galeri</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="ghost-btn">Keluar</button>
            </form>
        </div>
    </header>

    <main class="admin-main profile-main">
        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash flash-error" role="alert">
                <strong>Periksa kembali isian berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profile-grid">
            <section class="panel profile-card">
                <div class="avatar-preview" data-avatar-preview data-original-src="{{ $user->avatar_url }}">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="Foto profil {{ $user->name }}" data-avatar-image>
                    @endif
                    <span class="avatar-fallback" data-avatar-fallback @if ($user->avatar_url) hidden @endif>{{ $user->avatar_initial }}</span>
                </div>

                <div class="profile-identity">
                    <h1>{{ $user->name }}</h1>
                    <p>{{ $user->email }}</p>
                    <span class="badge">Admin</span>
                </div>

                <p class="hint profile-hint">Foto profil tampil di panel admin. Gunakan foto persegi agar hasilnya rapi.</p>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2>Pengaturan profil</h2>
                    <span class="badge">Admin</span>
                </div>

                <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label for="name">Nama</label>
                        <input id="name" name="name" type="text" maxlength="100" required value="{{ old('name', $user->name) }}" autocomplete="name">
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" maxlength="255" required value="{{ old('email', $user->email) }}" autocomplete="email">
                    </div>

                    <div class="field">
                        <label for="avatar">Foto profil</label>
                        <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" data-avatar-input>
                        <p class="hint">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    </div>

                    @if ($user->avatar_url)
                        <label class="checkbox">
                            <input type="checkbox" name="remove_avatar" value="1" data-avatar-remove @checked(old('remove_avatar'))>
                            Hapus foto profil saat menyimpan
                        </label>
                    @endif

                    <div class="form-actions">
                        <button type="submit" class="primary-btn">Simpan perubahan</button>
                        <a class="ghost-btn" href="{{ route('admin.dashboard') }}">Kembali ke dashboard</a>
                    </div>
                </form>
            </section>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/profile.js') }}" defer></script>
@endpush
