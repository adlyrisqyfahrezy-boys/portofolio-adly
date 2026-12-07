import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

window.Alpine = Alpine;

Alpine.plugin(focus);
Alpine.start();

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!prefersReducedMotion && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -8% 0px',
        },
    );

    document.querySelectorAll('[data-reveal]').forEach((element, index) => {
        if (element.getBoundingClientRect().top > window.innerHeight) {
            element.classList.add('reveal-pending');
            element.style.setProperty('--reveal-delay', `${(index % 4) * 90}ms`);
        }

        observer.observe(element);
    });
}
