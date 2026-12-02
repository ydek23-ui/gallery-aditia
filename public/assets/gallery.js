/* Galeri Sekolah — filter, lightbox, suka, dan komentar. */
(() => {
    'use strict';

    const gallery = document.getElementById('gallery');
    if (!gallery) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const countLabel = document.getElementById('gallery-count');
    const emptyLabel = document.getElementById('gallery-empty');
    const filterButtons = Array.from(document.querySelectorAll('[data-filter]'));

    const lightbox = document.getElementById('lightbox');
    const lbImage = document.getElementById('lb-image');
    const lbTitle = document.getElementById('lb-title');
    const lbCategory = document.getElementById('lb-category');
    const lbDesc = document.getElementById('lb-desc');
    const lbCounter = document.getElementById('lb-counter');
    const lbLike = document.getElementById('lb-like');
    const lbLikeCount = document.getElementById('lb-like-count');
    const lbCommentCount = document.getElementById('lb-comment-count');
    const lbClose = document.getElementById('lb-close');
    const lbPrev = document.getElementById('lb-prev');
    const lbNext = document.getElementById('lb-next');

    const commentList = document.getElementById('comment-list');
    const commentEmpty = document.getElementById('comment-empty');
    const commentLoading = document.getElementById('comment-loading');
    const commentForm = document.getElementById('comment-form');
    const commentName = document.getElementById('comment-name');
    const commentBody = document.getElementById('comment-body');
    const commentError = document.getElementById('comment-error');
    const commentSubmit = document.getElementById('comment-submit');

    const cards = () => Array.from(gallery.querySelectorAll('.card'));
    let visible = cards();
    let current = 0;
    let activeId = null;

    /* ---------------- Identitas pengunjung ---------------- */

    function clientId() {
        const key = 'galeri-client-id';
        try {
            let id = localStorage.getItem(key);
            if (!id || !/^[A-Za-z0-9-]{8,64}$/.test(id)) {
                id = (window.crypto && crypto.randomUUID)
                    ? crypto.randomUUID()
                    : `c-${Date.now()}-${Math.random().toString(16).slice(2)}`;
                localStorage.setItem(key, id);
            }
            return id;
        } catch (error) {
            return `c-${Date.now()}-${Math.random().toString(16).slice(2)}`;
        }
    }

    const visitorId = clientId();

    /* ---------------- Suka ---------------- */

    function paintLike(card) {
        const liked = card.dataset.liked === '1';
        const count = card.dataset.likes || '0';
        const button = card.querySelector('[data-like]');

        if (button) {
            button.classList.toggle('is-liked', liked);
            button.setAttribute('aria-pressed', String(liked));
            const label = button.querySelector('[data-like-count]');
            if (label) label.textContent = count;
        }

        if (activeId === card.dataset.id) {
            lbLike.classList.toggle('is-liked', liked);
            lbLike.setAttribute('aria-pressed', String(liked));
            lbLikeCount.textContent = count;
        }
    }

    async function toggleLike(card) {
        if (!card) return;
        const button = card.querySelector('[data-like]');
        if (button && button.disabled) return;
        if (button) button.disabled = true;

        try {
            const response = await fetch(`/photos/${card.dataset.id}/like`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Client-Id': visitorId,
                },
            });

            if (!response.ok) throw new Error('Gagal menyimpan suka.');

            const data = await response.json();
            card.dataset.liked = data.liked ? '1' : '0';
            card.dataset.likes = String(data.likes);
            paintLike(card);
        } catch (error) {
            /* Diamkan: tombol bisa dicoba lagi. */
        } finally {
            if (button) button.disabled = false;
        }
    }

    const syncLiked = fetch('/photos/likes', {
        headers: { 'Accept': 'application/json', 'X-Client-Id': visitorId },
    })
        .then((response) => (response.ok ? response.json() : null))
        .then((data) => {
            if (!data || !Array.isArray(data.liked)) return;
            data.liked.forEach((id) => {
                const card = gallery.querySelector(`.card[data-id="${id}"]`);
                if (card) {
                    card.dataset.liked = '1';
                    paintLike(card);
                }
            });
        })
        .catch(() => {});

    /* ---------------- Filter ---------------- */

    function applyFilter(value) {
        filterButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.filter === value));
        });

        let shown = 0;
        cards().forEach((card) => {
            const match = value === 'Semua' || card.dataset.category === value;
            card.classList.toggle('is-hidden', !match);
            if (match) {
                shown += 1;
                card.classList.add('is-visible');
            }
        });

        visible = cards().filter((card) => !card.classList.contains('is-hidden'));
        emptyLabel.hidden = shown > 0;
        countLabel.textContent = value === 'Semua'
            ? `Menampilkan semua ${shown} foto.`
            : `${shown} foto dalam kategori ${value}.`;
    }

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => applyFilter(button.dataset.filter));
    });

    /* ---------------- Lightbox ---------------- */

    function paintLightbox() {
        const card = visible[current];
        if (!card) return;

        activeId = card.dataset.id;
        lbImage.src = card.dataset.image;
        lbImage.alt = card.dataset.title;
        lbTitle.textContent = card.dataset.title;
        lbCategory.textContent = card.dataset.category;
        lbDesc.textContent = card.dataset.description || '';
        lbCounter.textContent = `${current + 1} / ${visible.length}`;
        lbCommentCount.textContent = card.dataset.comments || '0';

        paintLike(card);

        if (visible.length > 1) {
            [current - 1, current + 1].forEach((offset) => {
                const target = visible[(offset + visible.length) % visible.length];
                const preload = new Image();
                preload.src = target.dataset.image;
            });
        }
    }

    function openCard(card) {
        visible = cards().filter((item) => !item.classList.contains('is-hidden'));
        current = Math.max(0, visible.indexOf(card));
        paintLightbox();

        lightbox.hidden = false;
        document.body.classList.add('no-scroll');
        lbClose.focus();
        loadComments(card.dataset.id);
    }

    function closeLightbox() {
        lightbox.hidden = true;
        document.body.classList.remove('no-scroll');
        lbImage.removeAttribute('src');
        activeId = null;
    }

    function step(direction) {
        if (visible.length < 2) return;
        current = (current + direction + visible.length) % visible.length;
        paintLightbox();
        loadComments(visible[current].dataset.id);
    }

    gallery.addEventListener('click', (event) => {
        const likeButton = event.target.closest('[data-like]');
        if (likeButton) {
            event.preventDefault();
            toggleLike(likeButton.closest('.card'));
            return;
        }

        const openButton = event.target.closest('.card-open');
        if (openButton) openCard(openButton.closest('.card'));
    });

    lbLike.addEventListener('click', () => {
        const card = visible[current];
        if (card) toggleLike(card);
    });

    lbClose.addEventListener('click', closeLightbox);
    lbPrev.addEventListener('click', () => step(-1));
    lbNext.addEventListener('click', () => step(1));

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', (event) => {
        if (lightbox.hidden) return;

        if (event.key === 'Escape') {
            closeLightbox();
        } else if (event.key === 'ArrowLeft') {
            step(-1);
        } else if (event.key === 'ArrowRight') {
            step(1);
        } else if (event.key === 'Tab') {
            const focusable = [lbClose, lbPrev, lbNext, lbLike, commentName, commentBody, commentSubmit]
                .filter((element) => element && element.offsetParent !== null);
            if (focusable.length === 0) return;
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    let touchStartX = null;
    lightbox.addEventListener('touchstart', (event) => {
        touchStartX = event.changedTouches[0].clientX;
    }, { passive: true });
    lightbox.addEventListener('touchend', (event) => {
        if (touchStartX === null) return;
        const delta = event.changedTouches[0].clientX - touchStartX;
        if (Math.abs(delta) > 60) step(delta > 0 ? -1 : 1);
        touchStartX = null;
    }, { passive: true });

    /* ---------------- Komentar ---------------- */

    function showCommentError(message) {
        commentError.textContent = message;
        commentError.hidden = false;
    }

    function commentItem(comment) {
        const item = document.createElement('li');
        item.className = 'comment';

        const avatar = document.createElement('span');
        avatar.className = 'comment-avatar';
        avatar.setAttribute('aria-hidden', 'true');
        avatar.textContent = (comment.name || '?').trim().charAt(0).toUpperCase();

        const main = document.createElement('div');
        main.className = 'comment-main';

        const head = document.createElement('div');
        head.className = 'comment-head';

        const name = document.createElement('span');
        name.className = 'comment-name';
        name.textContent = comment.name;

        const time = document.createElement('span');
        time.className = 'comment-time';
        time.textContent = comment.time;

        head.append(name, time);

        const text = document.createElement('p');
        text.className = 'comment-text';
        text.textContent = comment.body;

        main.append(head, text);
        item.append(avatar, main);

        return item;
    }

    function renderComments(comments) {
        commentList.textContent = '';
        comments.forEach((comment) => commentList.append(commentItem(comment)));
        commentEmpty.hidden = comments.length > 0;
    }

    async function loadComments(photoId) {
        commentList.textContent = '';
        commentEmpty.hidden = true;
        commentLoading.hidden = false;
        commentError.hidden = true;

        try {
            const response = await fetch(`/photos/${photoId}/comments`, {
                headers: { 'Accept': 'application/json' },
            });

            if (!response.ok) throw new Error('gagal');

            const data = await response.json();
            if (activeId !== photoId) return;

            renderComments(data.comments || []);
            lbCommentCount.textContent = data.count;
            syncCommentCount(photoId, data.count);
        } catch (error) {
            if (activeId === photoId) {
                renderComments([]);
                commentEmpty.textContent = 'Komentar tidak dapat dimuat. Coba muat ulang halaman.';
            }
        } finally {
            commentLoading.hidden = true;
        }
    }

    function syncCommentCount(photoId, count) {
        const card = gallery.querySelector(`.card[data-id="${photoId}"]`);
        if (!card) return;
        card.dataset.comments = String(count);
        const label = card.querySelector('[data-comment-count]');
        if (label) label.textContent = count;
        if (activeId === photoId) lbCommentCount.textContent = count;
    }

    commentForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!activeId) return;

        const name = commentName.value.trim();
        const body = commentBody.value.trim();
        commentError.hidden = true;

        if (name.length < 2) return showCommentError('Nama minimal 2 karakter.');
        if (body.length < 3) return showCommentError('Komentar minimal 3 karakter.');

        commentSubmit.disabled = true;
        commentSubmit.textContent = 'Mengirim…';

        try {
            const response = await fetch(`/photos/${activeId}/comments`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ name, body }),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                const firstError = data.errors ? Object.values(data.errors).flat()[0] : data.message;
                showCommentError(firstError || 'Komentar gagal dikirim.');
                return;
            }

            commentList.prepend(commentItem(data.comment));
            commentEmpty.hidden = true;
            commentBody.value = '';
            syncCommentCount(activeId, data.count);
            commentBody.focus();

            try {
                localStorage.setItem('galeri-comment-name', name);
            } catch (error) { /* localStorage bisa diblokir. */ }
        } catch (error) {
            showCommentError('Koneksi bermasalah. Coba lagi.');
        } finally {
            commentSubmit.disabled = false;
            commentSubmit.textContent = 'Kirim komentar';
        }
    });

    try {
        const savedName = localStorage.getItem('galeri-comment-name');
        if (savedName) commentName.value = savedName;
    } catch (error) { /* abaikan */ }

    /* ---------------- Animasi muncul ---------------- */

    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        cards().forEach((card) => observer.observe(card));
    } else {
        cards().forEach((card) => card.classList.add('is-visible'));
    }

    applyFilter('Semua');
    syncLiked.then(() => {});
})();
