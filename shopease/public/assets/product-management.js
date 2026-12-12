document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

const input = document.querySelector('#images');
const preview = document.querySelector('#image-preview');

if (input && preview) {
    let urls = [];
    input.addEventListener('change', () => {
        urls.forEach((url) => URL.revokeObjectURL(url));
        urls = [];
        preview.replaceChildren();

        for (const file of input.files) {
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 2097152) {
                continue;
            }
            const image = document.createElement('img');
            image.className = 'thumb';
            image.alt = file.name;
            image.src = URL.createObjectURL(file);
            urls.push(image.src);
            preview.append(image);
        }
    });
}
