document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('#sidebarToggle');
    const desktop = window.matchMedia('(min-width: 992px)');

    if (toggle) {
        const updateExpanded = () => {
            const toggled = document.body.classList.contains('sb-sidenav-toggled');
            toggle.setAttribute('aria-expanded', String(desktop.matches ? !toggled : toggled));
        };

        toggle.addEventListener('click', () => queueMicrotask(updateExpanded));
        desktop.addEventListener('change', updateExpanded);
        updateExpanded();
    }

    for (const form of document.querySelectorAll('form[data-confirm]')) {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    }
});
