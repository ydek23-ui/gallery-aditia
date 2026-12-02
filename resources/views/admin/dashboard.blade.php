@extends('layouts.app')

@section('title', 'Panel Admin — Galeri Sekolah')
@section('body-class', 'admin-body')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
@endpush

@section('content')
            <header class="admin-bar">
        <a class="brand" href="{{ route('gallery') }}">
            <img class="brand-mark" src="{{ asset('images/logo.png') }}" width="48" height="48" alt="Logo">
            <span class="brand-text">
                <strong>SMK TI DWI GUNA</strong>
                <small>Panel Admin</small>
            </span>
        </a>
        <div class="admin-bar-actions">
            <a class="admin-user" href="{{ route('admin.profile') }}">
                @if (auth()->user()->avatar_url)
                    <img class="admin-avatar" src="{{ auth()->user()->avatar_url }}" alt="" width="34" height="34">
                @else
                    <span class="admin-avatar admin-avatar-fallback" aria-hidden="true">{{ auth()->user()->avatar_initial }}</span>
                @endif
                <span>Profil</span>
            </a>
            <a class="ghost-btn" href="{{ route('gallery') }}">Lihat galeri</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="ghost-btn">Keluar</button>
            </form>
        </div>
    </header>

    <main class="admin-main">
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

        <div class="stats-row">
            <div class="stat"><span>Foto</span><strong>{{ $photos->count() }}</strong></div>
            <div class="stat"><span>Kategori</span><strong>{{ $categories->count() }}</strong></div>
            <div class="stat"><span>Komentar</span><strong>{{ $comments->count() }}</strong></div>
            <div class="stat"><span>Suka</span><strong>{{ $photos->sum('likes_count') }}</strong></div>
        </div>

        <div class="admin-grid">
            <section class="panel">
                <div class="panel-head">
                    <h2 id="form-title">Tambah foto</h2>
                    <span class="badge" id="form-mode">Baru</span>
                </div>

                <form id="photo-form" method="POST" action="{{ route('admin.photos.store') }}"
                    enctype="multipart/form-data"
                    data-store-action="{{ route('admin.photos.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="form-method" disabled>

                    <div class="field">
                        <label for="title">Judul foto</label>
                        <input id="title" name="title" type="text" maxlength="120" required value="{{ old('title') }}" placeholder="Contoh: Latihan Paskibra">
                    </div>

                    <div class="field">
                        <label for="category">Kategori</label>
                        <input id="category" name="category" type="text" maxlength="60" required list="category-options" value="{{ old('category') }}" placeholder="Kegiatan Belajar">
                        <datalist id="category-options">
                            @foreach ($categories as $category)
                                <option value="{{ $category }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="field">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" rows="3" maxlength="600" placeholder="Ceritakan momen pada foto ini.">{{ old('description') }}</textarea>
                    </div>

                    <div class="field">
                        <label for="image">Gambar</label>
                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                        <p class="hint" id="image-hint" hidden>Kosongkan bila tidak ingin mengganti gambar.</p>
                        <p class="hint">Format JPG, PNG, atau WebP. Maksimal 8 MB.</p>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="primary-btn" id="submit-btn">Simpan foto</button>
                        <button type="button" class="ghost-btn" id="cancel-edit" hidden>Batal edit</button>
                    </div>
                </form>
            </section>

            <section class="panel panel-list">
                <div class="panel-head">
                    <h2>Daftar foto</h2>
                    <span class="badge">{{ $photos->count() }}</span>
                </div>

                <ul class="photo-list">
                    @forelse ($photos as $photo)
                        <li class="photo-row"
                            data-photo="{{ json_encode([
                                'id' => $photo->id,
                                'title' => $photo->title,
                                'category' => $photo->category,
                                'description' => $photo->description,
                                'image' => $photo->image_url,
                                'updateUrl' => route('admin.photos.update', $photo),
                            ]) }}">
                            <img class="photo-thumb" src="{{ $photo->image_url }}" alt="" width="96" height="96" loading="lazy">

                            <div class="photo-row-main">
                                <strong>{{ $photo->title }}</strong>
                                <span class="photo-cat">{{ $photo->category }}</span>
                                <span class="photo-meta">{{ $photo->likes_count }} suka &middot; {{ $photo->comments_count }} komentar</span>
                            </div>

                            <div class="photo-row-actions">
                                <button type="button" class="ghost-btn" data-edit>Edit</button>
                                <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini beserta komentarnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger-btn">Hapus</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="empty-state">Belum ada foto. Unggah foto pertama lewat formulir.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <section class="panel">
            <div class="panel-head">
                <h2>Moderasi komentar</h2>
                <span class="badge">{{ $comments->count() }}</span>
            </div>

            <ul class="comment-admin-list">
                @forelse ($comments as $comment)
                    <li class="comment-admin-row">
                        <div class="comment-admin-main">
                            <div class="comment-admin-head">
                                <strong>{{ $comment->name }}</strong>
                                <span>{{ $comment->created_at->locale('id')->diffForHumans() }}</span>
                            </div>
                            <p>{{ $comment->body }}</p>
                            <p class="comment-admin-photo">pada &ldquo;{{ $comment->photo?->title }}&rdquo;</p>
                        </div>
                        <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger-btn">Hapus</button>
                        </form>
                    </li>
                @empty
                    <li class="empty-state">Belum ada komentar dari pengunjung.</li>
                @endforelse
            </ul>
        </section>
    </main>

    <div class="toast" id="toast" role="status" hidden></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin.js') }}" defer></script>
@endpush
