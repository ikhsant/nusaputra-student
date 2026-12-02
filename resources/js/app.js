import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('main-header');
    const utilityBar = document.getElementById('utility-bar');
    const scrollThreshold = 50;

    const handleScroll = () => {
        if (!header || !utilityBar) {
            return;
        }

        if (window.scrollY > scrollThreshold) {
            utilityBar.style.marginTop = `-${utilityBar.offsetHeight}px`;
        } else {
            utilityBar.style.marginTop = '0px';
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    const loader = document.getElementById('page-loader');
    if (loader) {
        loader.classList.remove('opacity-100');
        loader.classList.add('opacity-0', 'pointer-events-none');
    }
});
