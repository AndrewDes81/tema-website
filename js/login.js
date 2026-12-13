document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-password-toggle]');
    const password = document.getElementById('password');

    if (!toggle || !password) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isVisible = password.type === 'text';
        password.type = isVisible ? 'password' : 'text';
        toggle.setAttribute('aria-label', isVisible ? 'Mostra password' : 'Nascondi password');
        toggle.setAttribute('aria-pressed', String(!isVisible));
        toggle.querySelector('[data-password-icon="show"]').hidden = !isVisible;
        toggle.querySelector('[data-password-icon="hide"]').hidden = isVisible;
    });
});
