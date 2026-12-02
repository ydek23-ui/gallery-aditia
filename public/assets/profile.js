/* Panel admin — pratinjau foto profil. */
(() => {
    'use strict';

    const input = document.querySelector('[data-avatar-input]');
    const preview = document.querySelector('[data-avatar-preview]');
    if (!input || !preview) return;

    const removeCheckbox = document.querySelector('[data-avatar-remove]');
    const originalSrc = preview.dataset.originalSrc || '';
    let objectUrl = null;

    function fallbackElement() {
        return preview.querySelector('[data-avatar-fallback]');
    }

    function imageElement() {
        return preview.querySelector('[data-avatar-image]');
    }

    function showFallback() {
        const image = imageElement();
        const fallback = fallbackElement();

        if (image) {
            image.hidden = true;
        }

        if (fallback) {
            fallback.hidden = false;
        }
    }

    function showImage(src) {
        let image = imageElement();

        if (!image) {
            image = document.createElement('img');
            image.dataset.avatarImage = '';
            image.alt = 'Pratinjau foto profil';
            preview.append(image);
        }

        image.src = src;
        image.hidden = false;

        const fallback = fallbackElement();
        if (fallback) {
            fallback.hidden = true;
        }
    }

    function releaseObjectUrl() {
        if (!objectUrl) return;

        URL.revokeObjectURL(objectUrl);
        objectUrl = null;
    }

    input.addEventListener('change', () => {
        const file = input.files && input.files[0];

        if (!file) {
            releaseObjectUrl();

            if (originalSrc) {
                showImage(originalSrc);
            } else {
                showFallback();
            }

            return;
        }

        if (!file.type.startsWith('image/')) {
            input.value = '';
            return;
        }

        releaseObjectUrl();
        objectUrl = URL.createObjectURL(file);
        showImage(objectUrl);

        if (removeCheckbox) {
            removeCheckbox.checked = false;
        }
    });

    if (removeCheckbox) {
        removeCheckbox.addEventListener('change', () => {
            if (removeCheckbox.checked) {
                input.value = '';
                releaseObjectUrl();
                showFallback();

                return;
            }

            if (originalSrc) {
                showImage(originalSrc);
            }
        });
    }
})();
