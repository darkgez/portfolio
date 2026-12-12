document.documentElement.classList.add('js-ready');

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initMobileMenu();
    initScrollReveal();
});

function initThemeToggle() {
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
    if (!toggleButtons.length) return;

    const syncIcons = () => {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('[data-theme-icon="sun"]').forEach((el) => {
            el.classList.toggle('hidden', !isDark);
        });
        document.querySelectorAll('[data-theme-icon="moon"]').forEach((el) => {
            el.classList.toggle('hidden', isDark);
        });
        toggleButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('title', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        });
    };

    syncIcons();

    toggleButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('portfolio-theme', isDark ? 'dark' : 'light');
            syncIcons();
        });
    });
}

function initMobileMenu() {
    const trigger = document.querySelector('[data-mobile-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');
    if (!trigger || !menu) return;

    const openIcon = trigger.querySelector('[data-menu-icon="open"]');
    const closeIcon = trigger.querySelector('[data-menu-icon="close"]');

    const setOpen = (open) => {
        menu.classList.toggle('hidden', !open);
        trigger.setAttribute('aria-expanded', String(open));
        if (openIcon && closeIcon) {
            openIcon.classList.toggle('hidden', open);
            closeIcon.classList.toggle('hidden', !open);
        }
    };

    trigger.addEventListener('click', () => {
        const isOpen = trigger.getAttribute('aria-expanded') === 'true';
        setOpen(!isOpen);
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });
}

function initScrollReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) return;

    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -24px 0px' }
    );

    items.forEach((el) => observer.observe(el));
}
