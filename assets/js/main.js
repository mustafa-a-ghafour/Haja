document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            const isOpen = navLinks.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // Staggered entrance animation for cards and stat boxes
    const animatedItems = document.querySelectorAll('.card, .stat-card');
    animatedItems.forEach((item, idx) => {
        item.style.animationDelay = `${Math.min(idx * 55, 420)}ms`;
    });
});
