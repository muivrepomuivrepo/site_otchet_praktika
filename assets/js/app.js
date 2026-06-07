const page = document.documentElement;
const accessibilityButton = document.getElementById('accessibilityToggle');
const menuButton = document.querySelector('.menu-toggle');
const menu = document.getElementById('mainMenu');

function updateAccessibilityButton() {
    if (!accessibilityButton) {
        return;
    }

    const enabled = page.dataset.theme === 'accessible';
    accessibilityButton.setAttribute('aria-pressed', enabled ? 'true' : 'false');
    accessibilityButton.textContent = enabled ? 'Обычная версия' : 'Версия для слабовидящих';
}

if (accessibilityButton) {
    accessibilityButton.addEventListener('click', function () {
        if (page.dataset.theme === 'accessible') {
            page.dataset.theme = 'standard';
        } else {
            page.dataset.theme = 'accessible';
        }

        localStorage.setItem('siteTheme', page.dataset.theme);
        updateAccessibilityButton();
    });
}

if (menuButton && menu) {
    menuButton.addEventListener('click', function () {
        const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
        menu.classList.toggle('open', !isOpen);
    });
}

document.querySelectorAll('[data-confirm]').forEach(function (button) {
    button.addEventListener('click', function (event) {
        const message = button.getAttribute('data-confirm');

        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
});

updateAccessibilityButton();
