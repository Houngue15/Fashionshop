import './bootstrap';

// Init Lucide icons after DOM ready
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) lucide.createIcons();
});
