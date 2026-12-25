import 'bootstrap';

const initializeRevealAnimations = () => {
    const elements = document.querySelectorAll('.reveal:not([data-reveal-ready])');

    if (!('IntersectionObserver' in window)) {
        elements.forEach((element) => element.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    elements.forEach((element) => {
        element.dataset.revealReady = 'true';
        observer.observe(element);
    });
};

document.addEventListener('DOMContentLoaded', initializeRevealAnimations);
document.addEventListener('livewire:navigated', initializeRevealAnimations);
