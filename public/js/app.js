document.addEventListener('DOMContentLoaded', () => {
    // Animation de l'apparition du contenu principal
    gsap.from('.main-content', { duration: 1, y: -50, opacity: 0, ease: 'power3.out' });

    // Animation des formulaires
    gsap.from('form', { duration: 0.8, y: 20, opacity: 0, ease: 'power2.out', delay: 0.5 });

    // Animation des boutons
    gsap.from('button', { duration: 0.6, scale: 0.8, opacity: 0, ease: 'back.out(1.7)', stagger: 0.1, delay: 1 });

    // Animation des lignes de tableau
    gsap.from('table tbody tr', { duration: 0.6, x: -20, opacity: 0, ease: 'power1.out', stagger: 0.05, delay: 1.2 });

    // Animation des liens de la sidebar
    gsap.from('.sidebar ul li a', { duration: 0.5, x: -20, opacity: 0, ease: 'power1.out', stagger: 0.05, delay: 0.8 });
});