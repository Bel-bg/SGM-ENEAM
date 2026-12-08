import Alpine from 'alpinejs';
import { enregistrerAccueil, initialiserAnimationsAccueil } from './accueil';

window.Alpine = Alpine;

enregistrerAccueil(Alpine);
Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiserAnimationsAccueil);
} else {
    initialiserAnimationsAccueil();
}