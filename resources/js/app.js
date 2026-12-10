/**
 * "Glory in the Manger" — page interactions.
 *
 * Alpine.js handles the countdown, dress-code palette and RSVP flow.
 * This file provides the subtle fade-up scroll reveals with a graceful
 * fallback for browsers without IntersectionObserver.
 */
const revealElements = document.querySelectorAll('[data-reveal]');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const showAll = () => {
    revealElements.forEach((element) => element.classList.add('is-visible'));
};

if (reduceMotion || !('IntersectionObserver' in window)) {
    showAll();
} else {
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
            rootMargin: '0px 0px -7% 0px',
        },
    );

    revealElements.forEach((element) => {
        // Optional stagger: data-reveal-delay="120" (milliseconds).
        const delay = Number(element.dataset.revealDelay ?? 0);

        if (delay > 0) {
            element.style.transitionDelay = `${delay}ms`;
        }

        observer.observe(element);
    });
}
