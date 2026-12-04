document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('fu-list-input');
    const preview = document.getElementById('chip-image-preview');
    const placeholder = document.getElementById('chip-image-placeholder');
    const error = document.getElementById('chip-image-preview-error');

    if (!input || !preview || !placeholder || !error) {
        return;
    }

    let previewUrl = null;

    input.addEventListener('change', () => {
        const image = input.files?.[0];

        error.hidden = true;
        error.textContent = '';

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (!image) {
            preview.removeAttribute('src');
            preview.hidden = true;
            placeholder.hidden = false;

            return;
        }

        if (!['image/jpeg', 'image/png'].includes(image.type)) {
            input.value = '';
            preview.removeAttribute('src');
            preview.hidden = true;
            placeholder.hidden = false;
            error.textContent = 'Choisissez une image au format JPG ou PNG.';
            error.hidden = false;

            return;
        }

        if (image.size > 2 * 1024 * 1024) {
            input.value = '';
            preview.removeAttribute('src');
            preview.hidden = true;
            placeholder.hidden = false;
            error.textContent = 'L’image ne doit pas dépasser 2 Mo.';
            error.hidden = false;

            return;
        }

        previewUrl = URL.createObjectURL(image);
        preview.src = previewUrl;
        preview.hidden = false;
        placeholder.hidden = true;
    });
});
