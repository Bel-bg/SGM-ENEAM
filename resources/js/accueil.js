const reduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export function enregistrerAccueil(Alpine) {
    Alpine.data('heroSlider', (total, delai = 7000) => ({
        i: 0,
        t: 0,
        pause: false,
        timer: null,
        init() {
            if (reduit) return;
            this.timer = setInterval(() => {
                if (this.pause || document.hidden) return;
                this.t += 100;
                if (this.t >= delai) this.aller(this.i + 1);
            }, 100);
        },
        destroy() { clearInterval(this.timer); },
        aller(n) { this.i = (n + total) % total; this.t = 0; },
        largeur(n) { return n < this.i ? 100 : n === this.i ? Math.min(100, (this.t / delai) * 100) : 0; },
    }));
}

export function initialiserAnimationsAccueil() {
    function compter(el) {
        const cible = parseInt(el.dataset.count, 10) || 0;
        if (reduit || cible === 0) {
            el.textContent = cible.toLocaleString('fr-FR');
            return;
        }

        const debut = performance.now();
        const duree = 1600;
        const pas = (now) => {
            const progression = Math.min(1, (now - debut) / duree);
            el.textContent = Math.round(cible * (1 - Math.pow(1 - progression, 3))).toLocaleString('fr-FR');
            if (progression < 1) requestAnimationFrame(pas);
        };
        requestAnimationFrame(pas);
    }

    const observateur = new IntersectionObserver((entrees) => {
        entrees.forEach((entree) => {
            if (!entree.isIntersecting) return;
            entree.target.classList.add('is-visible');
            entree.target.querySelectorAll?.('[data-count]').forEach(compter);
            if (entree.target.matches?.('[data-count]')) compter(entree.target);
            observateur.unobserve(entree.target);
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal, .frise').forEach((el) => observateur.observe(el));

    if (!reduit) {
        document.querySelectorAll('.tilt').forEach((el) => {
            el.addEventListener('mousemove', (e) => {
                const r = el.getBoundingClientRect();
                el.style.setProperty('--ry', ((e.clientX - r.left) / r.width - 0.5) * 10 + 'deg');
                el.style.setProperty('--rx', (0.5 - (e.clientY - r.top) / r.height) * 10 + 'deg');
            });
            el.addEventListener('mouseleave', () => {
                el.style.setProperty('--rx', '0deg');
                el.style.setProperty('--ry', '0deg');
            });
        });
    }
}
