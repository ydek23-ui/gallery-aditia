/* Panel admin — mode edit foto. */
(() => {
    'use strict';

    const form = document.getElementById('photo-form');
    if (!form) return;

    const storeAction = form.dataset.storeAction;
    const methodInput = document.getElementById('form-method');
    const formTitle = document.getElementById('form-title');
    const formMode = document.getElementById('form-mode');
    const submitBtn = document.getElementById('submit-btn');
    const cancelBtn = document.getElementById('cancel-edit');
    const imageInput = document.getElementById('image');
    const imageHint = document.getElementById('image-hint');
    const titleInput = document.getElementById('title');
    const categoryInput = document.getElementById('category');
    const descriptionInput = document.getElementById('description');
    const toast = document.getElementById('toast');

    let toastTimer = null;

    function showToast(message) {
        if (!toast) return;
        toast.textContent = message;
        toast.hidden = false;
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => { toast.hidden = true; }, 2600);
    }

    function resetForm() {
        form.action = storeAction;
        methodInput.value = 'POST';
        methodInput.disabled = true;
        form.reset();

        imageInput.required = true;
        imageHint.hidden = true;
        formTitle.textContent = 'Tambah foto';
        formMode.textContent = 'Baru';
        submitBtn.textContent = 'Simpan foto';
        cancelBtn.hidden = true;
    }

    function enterEditMode(photo) {
        form.action = photo.updateUrl;
        methodInput.value = 'PUT';
        methodInput.disabled = false;

        titleInput.value = photo.title;
        categoryInput.value = photo.category;
        descriptionInput.value = photo.description || '';

        imageInput.value = '';
        imageInput.required = false;
        imageHint.hidden = false;

        formTitle.textContent = 'Edit foto';
        formMode.textContent = 'Mode edit';
        submitBtn.textContent = 'Simpan perubahan';
        cancelBtn.hidden = false;

        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        titleInput.focus({ preventScroll: true });
        showToast(`Mengedit “${photo.title}”.`);
    }

    document.querySelectorAll('.photo-row').forEach((row) => {
        const editButton = row.querySelector('[data-edit]');
        if (!editButton) return;

        editButton.addEventListener('click', () => {
            try {
                enterEditMode(JSON.parse(row.dataset.photo));
            } catch (error) {
                showToast('Data foto tidak dapat dibaca.');
            }
        });
    });

    cancelBtn.addEventListener('click', () => {
        resetForm();
        showToast('Formulir kembali ke mode tambah.');
    });

    resetForm();
})();
