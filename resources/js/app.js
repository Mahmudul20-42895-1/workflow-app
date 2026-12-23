import './bootstrap';
import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;
window.lucideIcons = icons;

// Initialize Lucide icons helper
window.renderIcons = () => {
    createIcons({
        icons,
        attrs: {
            'stroke-width': 1.75,
            class: 'lucide-icon inline-block'
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    window.renderIcons();
});

// Re-render icons on Alpine mutations
document.addEventListener('alpine:initialized', () => {
    window.renderIcons();
});

Alpine.start();
