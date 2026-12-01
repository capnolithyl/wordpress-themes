/* Reveal visible content gently; never rely on JS to make content readable. */
document.addEventListener('DOMContentLoaded', () => {
    const preference = matchMedia('(prefers-reduced-motion: reduce)');
    if (preference.matches || !('IntersectionObserver' in window) || !Element.prototype.animate) return;
    const running = new Set();
    const animate = (element, delay = 0) => {
        if (preference.matches) return;
        const animation = element.animate(
            [{ opacity: .72, transform: 'translateY(9px)' }, { opacity: 1, transform: 'translateY(0)' }],
            { duration: 350, delay, easing: 'cubic-bezier(.2,.75,.25,1)' }
        );
        running.add(animation);
        animation.onfinish = animation.oncancel = () => running.delete(animation);
    };
    const observer = new IntersectionObserver(entries => {
        let index = 0;
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            // Skip already-focused content and anything visible on initial load.
            if (!entry.target.contains(document.activeElement)) animate(entry.target, Math.min(index++, 3) * 45);
        });
    }, { threshold: .12 });
    const hero = document.querySelector('.hero-copy');
    if (hero) animate(hero);
    document.querySelectorAll('main .section-heading,main .content-card,main .schedule-panel,main .event,main .feature-inner>div,main .inner-hero>.wrap').forEach(element => {
        if (element.closest('.md-slider,.slick-slider') || element.getBoundingClientRect().top < innerHeight) return;
        observer.observe(element);
    });
    preference.addEventListener?.('change', event => {
        if (event.matches) { observer.disconnect(); running.forEach(animation => animation.cancel()); }
    });
});
