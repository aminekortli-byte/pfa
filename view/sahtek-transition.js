document.addEventListener("DOMContentLoaded", () => {
    const transitionContainer = document.querySelector('.sahtek-transition');
    
    // Si la page n'a pas la div de transition, on arrête le script pour éviter les erreurs
    if (!transitionContainer) return;

    // 1. Animation d'entrée (Quand la nouvelle page charge)
    document.body.classList.add('is-entering');
    setTimeout(() => {
        document.body.classList.remove('is-entering');
        document.body.classList.add('reset-position');
        void transitionContainer.offsetWidth; // Force le navigateur à recalculer l'affichage
        document.body.classList.remove('reset-position');
    }, 800);

    // 2. Interception des clics (Animation de sortie)
    const internalLinks = document.querySelectorAll('a[href]:not([target="_blank"])');
    internalLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            
            // Ignorer les ancres, emails, et liens JS
            if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('javascript:')) return;

            e.preventDefault(); // Empêcher le changement de page immédiat
            document.body.classList.add('is-leaving'); // Lancer le sweep

            // Attendre que l'animation finisse (650ms) avant de changer de page
            setTimeout(() => {
                window.location.href = href;
            }, 650);
        });
    });
        // FIX BFCache (Back-Forward Cache) Issue
// When the user clicks the browser's 'Back' button, remove the 'is-leaving' class
    window.addEventListener('pageshow', (event) => {
    // If the page is loaded from the browser's history cache
        if (event.persisted) {
            document.body.classList.remove('is-leaving');
        } else {
        // Fallback for older browsers
            document.body.classList.remove('is-leaving');
        }
    });

});