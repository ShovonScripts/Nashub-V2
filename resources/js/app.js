import './bootstrap';

import Alpine from 'alpinejs';
import Collapse from '@alpinejs/collapse';


Alpine.plugin(Collapse);

window.Alpine = Alpine;

Alpine.start();



// Scroll-triggered reveal animations
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('reveal-visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-reveal]').forEach(el => {
        el.classList.add('reveal', `reveal-${el.dataset.reveal}`);
        if (el.dataset.revealDelay) {
            el.style.animationDelay = `${el.dataset.revealDelay}ms`;
        }
        revealObserver.observe(el);
    });
});
