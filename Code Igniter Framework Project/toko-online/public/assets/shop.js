const toast = document.querySelector('#cart-toast');
let toastTimer;

document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
        return;
    }
    if (!form.matches('[data-add-to-cart]') || !toast || !window.fetch) {
        return;
    }

    event.preventDefault();
    const button = form.querySelector('button');
    button.disabled = true;
    toast.classList.remove('is-error');
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        });
        const result = await response.json();
        toast.textContent = result.message;
        if (!response.ok) {
            toast.classList.add('is-error');
        } else {
            document.querySelector('#cart-count').textContent = result.count;
        }
    } catch {
        toast.textContent = 'Keranjang belum dapat diperbarui. Muat ulang halaman sebelum mencoba lagi.';
        toast.classList.add('is-error');
    } finally {
        button.disabled = false;
        toast.classList.add('is-visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 5500);
    }
});

document.querySelector('[data-print]')?.addEventListener('click', () => window.print());

