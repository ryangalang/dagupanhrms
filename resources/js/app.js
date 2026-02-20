import './bootstrap';
import { createIcons, icons } from 'lucide';

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
});

// Expose for dynamic re-init after modals/step changes
window.initIcons = () => createIcons({ icons });