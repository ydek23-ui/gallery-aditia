@extends('layouts.app')

@section('title', 'Galeri Sekolah — SMK TI DWI GUNA')

@section('content')
    <a class="skip-link" href="#galeri">Langsung ke galeri</a>

            <header class="topbar">
        <a class="brand" href="#atas" aria-label="SMK TI DWI GUNA — kembali ke atas">
            <img class="brand-mark" src="{{ asset('images/logo.png') }}" width="48" height="48" alt="Logo">
            <span class="brand-text">
                <strong>SMK TI DWI GUNA</strong>
                <small>SMK TI DWI GUNA</small>
            </span>
        </a>
        <nav class="topnav" aria-label="Navigasi utama">
            <a href="#galeri">Galeri</a>
            <a href="#tentang">Tentang</a>
            <a class="topnav-cta" href="{{ route('admin.login') }}">Login Admin</a>
        </nav>
    </header>

    <main id="atas">
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-inner">
                <p class="eyebrow">Arsip visual · Tahun Ajaran 2026/2027</p>
                <h1 id="hero-title">Galeri sekolah<br><em>yang penuh kenangan</em>.</h1>
                <p class="hero-lede">
                    Dari papan tulis yang penuh coretan hingga panggung yang penuh tepuk tangan —
                    inilah keseharian warga SMK TI DWI GUNA, direkam apa adanya.
                </p>
                <dl class="hero-stats">
                    <div><dt>Momen</dt><dd id="stat-photos">{{ $photos->count() }}</dd></div>
                    <div><dt>Kategori</dt><dd>{{ $categories->count() }}</dd></div>
                    <div><dt>Diperbarui</dt><dd>{{ now()->locale('id')->translatedFormat('M Y') }}</dd></div>
                </dl>
            </div>
            <div class="hero-deco" aria-hidden="true">
                <span class="deco-rule"></span>
                <span class="deco-number">01</span>
            </div>
        </section>

        <section class="gallery-section" id="galeri" aria-labelledby="galeri-title">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Arsip Foto</p>
                    <h2 id="galeri-title">Jelajahi momen</h2>
                </div>
                <p class="section-note" id="gallery-count" aria-live="polite">
                    Menampilkan semua {{ $photos->count() }} foto.
                </p>
            </div>

            <div class="filters" id="filters" role="group" aria-label="Saring foto berdasarkan kategori">
                <button type="button" class="chip" data-filter="Semua" aria-pressed="true">
                    Semua <span>{{ $photos->count() }}</span>
                </button>
                @foreach ($categories as $category)
                    <button type="button" class="chip" data-filter="{{ $category }}" aria-pressed="false">
                        {{ $category }} <span>{{ $photos->where('category', $category)->count() }}</span>
                    </button>
                @endforeach
            </div>

            <div class="gallery" id="gallery">
                @forelse ($photos as $photo)
                    <article class="card"
                        data-id="{{ $photo->id }}"
                        data-title="{{ $photo->title }}"
                        data-category="{{ $photo->category }}"
                        data-description="{{ $photo->description }}"
                        data-image="{{ $photo->image_url }}"
                        data-likes="{{ $photo->likes_count }}"
                        data-liked="0"
                        data-comments="{{ $photo->comments_count }}">

                        <button type="button" class="card-open" aria-label="Lihat foto: {{ $photo->title }}">
                            <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" width="1184" height="880" loading="lazy" decoding="async">
                            <span class="card-overlay">
                                <span class="card-cat">{{ $photo->category }}</span>
                                <span class="card-title">{{ $photo->title }}</span>
                                <span class="card-more">Lihat foto &rarr;</span>
                            </span>
                        </button>

                        <button type="button" class="card-like" data-like aria-pressed="false" aria-label="Sukai foto {{ $photo->title }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.3l-1.5-1.4C5.4 14.3 2 11.2 2 7.5A4.9 4.9 0 0 1 6.9 2.6c1.8 0 3.3.8 4.4 2.2h1.4c1.1-1.4 2.6-2.2 4.4-2.2A4.9 4.9 0 0 1 22 7.5c0 3.7-3.4 6.8-8.5 11.4L12 20.3z"/></svg>
                            <span data-like-count>{{ $photo->likes_count }}</span>
                        </button>

                        <span class="card-comments" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M4 3h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H9l-5 4v-4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/></svg>
                            <span data-comment-count>{{ $photo->comments_count }}</span>
                        </span>
                    </article>
                @empty
                    <p class="gallery-empty">Belum ada foto. Admin dapat menambahkannya lewat panel admin.</p>
                @endforelse
            </div>

            <p class="gallery-empty" id="gallery-empty" hidden>Belum ada foto pada kategori ini.</p>
        </section>
    </main>

    <footer class="site-footer" id="tentang">
        <div class="footer-grid">
            <div>
                <img class="brand-mark" src="{{ asset('images/logo.png') }}" width="48" height="48" alt="Logo">
                <p class="footer-title">SMK TI DWI GUNA</p>
                <p class="footer-text">Jl. Raya Citayam, Jl. H. Dul No. 100, Bojong Pondok Terong, Kec. Cipayung, Kota Depok, Jawa Barat 16444<br>Email: smk.dwiguna@gmail.com</p>
            </div>
            <div>
                <p class="footer-heading">Kunjungi</p>
                <ul>
                    <li><a href="#galeri">Galeri foto</a></li>
                    <li><a href="mailto:smk.dwiguna@gmail.com">smk.dwiguna@gmail.com</a></li>
                    <li><a href="tel:+622122762733">(021) 2276-2733</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">Panel</p>
                <ul>
                    <li><a href="{{ route('admin.login') }}">Login admin</a></li>
                    <li><span class="footer-text">Kelola foto, kategori, komentar, dan suka.</span></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ now()->year }} SMK DWIGUNA</span>
            <span>Dibangun dengan Laravel {{ Illuminate\Foundation\Application::VERSION }}.</span>
        </div>
    </footer>

    <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-labelledby="lb-title" hidden>
        <button class="lb-close" id="lb-close" type="button" aria-label="Tutup pratinjau">&#10005;</button>
        <button class="lb-nav lb-prev" id="lb-prev" type="button" aria-label="Foto sebelumnya">&#8249;</button>

        <div class="lb-body">
            <figure class="lb-figure">
                <img id="lb-image" src="" alt="">
                <figcaption class="lb-caption">
                    <div class="lb-meta">
                        <span class="lb-category" id="lb-category"></span>
                        <span class="lb-counter" id="lb-counter"></span>
                    </div>
                    <h3 id="lb-title"></h3>
                    <p id="lb-desc"></p>
                    <div class="lb-actions">
                        <button type="button" class="lb-like" id="lb-like" aria-pressed="false">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.3l-1.5-1.4C5.4 14.3 2 11.2 2 7.5A4.9 4.9 0 0 1 6.9 2.6c1.8 0 3.3.8 4.4 2.2h1.4c1.1-1.4 2.6-2.2 4.4-2.2A4.9 4.9 0 0 1 22 7.5c0 3.7-3.4 6.8-8.5 11.4L12 20.3z"/></svg>
                            <span id="lb-like-count">0</span> suka
                        </button>
                        <span class="lb-hint">Gunakan tombol &larr; &rarr; untuk berpindah foto</span>
                    </div>
                </figcaption>
            </figure>

            <aside class="lb-comments" aria-label="Komentar foto">
                <header>
                    <h4>Komentar</h4>
                    <span id="lb-comment-count">0</span>
                </header>
                <ul class="comment-list" id="comment-list"></ul>
                <p class="comment-empty" id="comment-empty">Belum ada komentar. Jadilah yang pertama.</p>
                <p class="comment-empty" id="comment-loading">Memuat komentar&hellip;</p>

                <form class="comment-form" id="comment-form">
                    <input id="comment-name" name="name" type="text" maxlength="40" placeholder="Nama Anda" autocomplete="name" required>
                    <textarea id="comment-body" name="body" rows="3" maxlength="600" placeholder="Tulis komentar&hellip;" required></textarea>
                    <p class="comment-error" id="comment-error" role="alert" hidden></p>
                    <button type="submit" class="primary-btn" id="comment-submit">Kirim komentar</button>
                </form>
            </aside>
        </div>

        <button class="lb-nav lb-next" id="lb-next" type="button" aria-label="Foto berikutnya">&#8250;</button>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/gallery.js') }}" defer></script>
@endpush
