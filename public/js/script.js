document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.getElementById('menu-button');
    const navMenu = document.getElementById('nav-menu');

    // Dropdown Buttons and Submenus
    const dropdowns = [
        { btn: document.getElementById('profil-dropdown-mobile-btn'), menu: document.getElementById('profil-submenu-mobile') },
        { btn: document.getElementById('informasi-dropdown-mobile-btn'), menu: document.getElementById('informasi-submenu-mobile') },
        { btn: document.getElementById('layanan-dropdown-mobile-btn'), menu: document.getElementById('layanan-submenu-mobile') }
    ];





    // 3. Hide all menus on resize to desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            menuButton.classList.remove('is-active');
            navMenu.classList.add('-translate-x-full');
            
            // Close all dropdowns
            dropdowns.forEach(dropdown => {
                if (dropdown.menu) {
                    dropdown.menu.style.maxHeight = null;
                    dropdown.btn.querySelector('svg').classList.remove('rotate-180');
                }
            });
        }
    });
});
