<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPBD Kota Bitung - <?= $data['judul']; ?></title>
    <link rel="icon" href="<?= BASEURL; ?>/img/bpbd.jpg" type="image/png">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'orange-bpbd': '#e67e22',
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
</head>

<body class="flex flex-col min-h-screen">

<nav class="bg-white text-black shadow-lg fixed top-0 w-full z-[9999]">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20 relative z-[9999]">

        <a class="text-2xl font-bold flex items-center tracking-wide hover:scale-105 transition-transform duration-300" href="<?= BASEURL; ?>">
            <img src="<?= BASEURL; ?>/img/bpbd.jpg" alt="BPBD Kota Bitung" class="w-10 h-10 mr-3 rounded-full">
            <span class="text-black transition-colors duration-300">BPBD KOTA BITUNG</span>
        </a>

        <div class="flex items-center">
            <ul class="hidden lg:flex lg:flex-row lg:space-x-2">
                <li>
                    <a class="block px-4 py-2 text-black font-semibold nav-link-hover transition-all duration-300" href="<?= BASEURL; ?>">
                        Beranda
                    </a>
                </li>

                <li class="relative group">
                    <button class="block px-4 py-2 text-black font-semibold flex items-center nav-link-hover transition-all duration-300 focus:outline-none">
                        Profil
                        <svg class="ml-2 w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="absolute top-full left-0 mt-4 bg-white text-black shadow-2xl rounded-xl w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 z-30 border border-gray-100">
                        <div class="p-2">
                        <a class="block px-4 py-3 rounded-lg hover:bg-orange-100 hover:text-black transition-colors duration-200" href="<?= BASEURL; ?>/profil/tentangkami">
                                Tentang Kami
                            </a>
                            <a class="block px-4 py-3 rounded-lg hover:bg-orange-100 hover:text-black transition-colors duration-200" href="<?= BASEURL; ?>/profil/struktur">
                                Struktur Organisasi
                            </a>
                            <a class="block px-4 py-3 rounded-lg hover:bg-orange-100 hover:text-black transition-colors duration-200" href="<?= BASEURL; ?>/profil/pejabat">
                                Profil Pimpinan
                            </a>
                        </div>
                    </div>
                </li>

                <li class="relative group">
                    <button class="block px-4 py-2 text-black font-semibold flex items-center nav-link-hover transition-all duration-300 focus:outline-none">
                        Informasi
                        <svg class="ml-2 w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="absolute top-full left-0 mt-4 bg-white text-black shadow-2xl rounded-xl w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 z-30 border border-gray-100">
                        <div class="p-2">
                        <a class="block px-4 py-3 rounded-lg hover:bg-orange-100 hover:text-black transition-colors duration-200" href="<?= BASEURL; ?>/informasi/dokumen">
                                Dokumen
                            </a>
                            <a class="block px-4 py-3 rounded-lg hover:bg-orange-100 hover:text-black transition-colors duration-200" href="<?= BASEURL; ?>/informasi/galeri">
                                Galeri
                            </a>
                        </div>
                    </div>
                </li>

                <li class="relative group">
                    <button class="block px-4 py-2 text-black font-semibold flex items-center nav-link-hover transition-all duration-300 focus:outline-none">
                        Layanan
                        <svg class="ml-2 w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="absolute top-full left-0 mt-4 bg-white text-black shadow-2xl rounded-xl w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 z-30 border border-gray-100">
                        <div class="p-2">
                        <a class="block px-4 py-3 rounded-lg hover:bg-orange-100 hover:text-black transition-colors duration-200" href="<?= BASEURL; ?>/layanan/skm">
                                SKM
                            </a>
                            <a class="block px-4 py-3 rounded-lg hover:bg-orange-100 hover:text-black transition-colors duration-200" href="<?= BASEURL; ?>/layanan/peta">
                                Peta Bencana Kota Bitung
                            </a>
                        </div>
                    </div>
                </li>

                <li>
                    <a class="block px-4 py-2 text-black font-semibold nav-link-hover transition-all duration-300" href="<?= BASEURL; ?>/berita">
                        Berita
                    </a>
                </li>


            </ul>

            <button id="search-button-desktop" class="hidden lg:flex items-center justify-center ml-6 w-12 h-12 bg-gray-200 hover:bg-gray-300 text-black rounded-full transition-colors duration-300">
                <i class="bi bi-search text-xl"></i>
            </button>

            <button id="menu-button" class="lg:hidden ml-4 p-2 rounded-md text-black hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-black z-50">
                <i id="hamburger-icon" class="bi bi-list text-xl"></i>
            </button>
        </div>
    </div>

    <div id="nav-menu" class="lg:hidden absolute top-0 left-0 w-full bg-white shadow-lg pt-20 transform -translate-x-full transition-transform duration-300 ease-in-out z-40">
        <div class="container mx-auto px-6 py-6">
            <ul class="flex flex-col space-y-2">
                <li>
                    <a class="block p-4 rounded-xl text-black font-semibold hover:bg-gray-200 transition-colors duration-200" href="<?= BASEURL; ?>">
                        <i class="bi bi-house mr-3"></i>Beranda
                    </a>
                </li>

                <li class="relative">
                    <button id="profil-dropdown-mobile-btn" class="block w-full p-4 rounded-xl text-black font-semibold flex items-center justify-between focus:outline-none hover:bg-gray-200 transition-colors duration-200">
                        <span><i class="bi bi-person mr-3"></i>Profil</span>
                        <svg class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mt-2 bg-gray-200 rounded-xl w-full overflow-hidden max-h-0 transition-all duration-500 ease-in-out" id="profil-submenu-mobile">
                        <a class="block px-6 py-4 text-black hover:bg-gray-300 transition-colors duration-200" href="<?= BASEURL; ?>/profil/tentangkami">
                            Tentang Kami
                        </a>
                        <a class="block px-6 py-4 text-black hover:bg-gray-300 transition-colors duration-200" href="<?= BASEURL; ?>/profil/struktur">
                            Struktur Organisasi
                        </a>
                        <a class="block px-6 py-4 text-black hover:bg-gray-300 transition-colors duration-200" href="<?= BASEURL; ?>/profil/pejabat">
                            Profil Pimpinan
                        </a>
                    </div>
                </li>

                <li class="relative">
                    <button id="informasi-dropdown-mobile-btn" class="block w-full p-4 rounded-xl text-black font-semibold flex items-center justify-between focus:outline-none hover:bg-gray-200 transition-colors duration-200">
                        <span><i class="bi bi-info-circle mr-3"></i>Informasi</span>
                        <svg class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mt-2 bg-gray-200 rounded-xl w-full overflow-hidden max-h-0 transition-all duration-500 ease-in-out" id="informasi-submenu-mobile">
                        <a class="block px-6 py-4 text-black hover:bg-gray-300 transition-colors duration-200" href="<?= BASEURL; ?>/informasi/dokumen">
                            Dokumen
                        </a>
                        <a class="block px-6 py-4 text-black hover:bg-gray-300 transition-colors duration-200" href="<?= BASEURL; ?>/informasi/galeri">
                            Galeri
                        </a>
                    </div>
                </li>

                <li class="relative">
                    <button id="layanan-dropdown-mobile-btn" class="block w-full p-4 rounded-xl text-black font-semibold flex items-center justify-between focus:outline-none hover:bg-gray-200 transition-colors duration-200">
                        <span><i class="bi bi-gear mr-3"></i>Layanan</span>
                        <svg class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mt-2 bg-gray-200 rounded-xl w-full overflow-hidden max-h-0 transition-all duration-500 ease-in-out" id="layanan-submenu-mobile">
                        <a class="block px-6 py-4 text-black hover:bg-gray-300 transition-colors duration-200" href="<?= BASEURL; ?>/layanan/skm">
                            SKM
                        </a>
                        <a class="block px-6 py-4 text-black hover:bg-gray-300 transition-colors duration-200" href="<?= BASEURL; ?>/layanan/peta">
                            Peta Bencana Kota Bitung
                        </a>
                    </div>
                </li>

                <li>
                    <a class="block p-4 rounded-xl text-black font-semibold hover:bg-gray-200 transition-colors duration-200" href="<?= BASEURL; ?>/berita">
                        <i class="bi bi-newspaper mr-3"></i>Berita
                    </a>
                </li>
            </ul>

            <div class="mt-6">
                <button id="search-button-mobile" class="w-full flex items-center justify-center bg-gray-200 text-black font-semibold px-5 py-3 rounded-lg transition-colors duration-300 hover:bg-gray-300">
                    <i class="bi bi-search mr-2"></i> Cari berita...
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- Search Modal -->
<div id="search-modal" class="fixed inset-0 bg-black bg-opacity-70 z-[100] hidden items-start justify-center pt-20 px-4">
    <div id="search-modal-content" class="bg-white rounded-xl shadow-2xl w-full max-w-2xl transform -translate-y-12 transition-transform duration-300 ease-out">
        <div class="p-2">
            <form action="<?= BASEURL; ?>/search" method="POST" class="flex items-center">
                <label for="search-input" class="pl-4 pr-2 text-gray-500">
                    <i class="bi bi-search text-xl"></i>
                </label>
                <input type="search" id="search-input" name="keyword" placeholder="Cari dokumen dan berita..." class="w-full py-4 bg-transparent text-gray-800 placeholder-gray-400 text-lg focus:outline-none focus:ring-0 border-0">
                <button type="button" id="close-search-modal" class="p-4 text-gray-400 hover:text-gray-700">
                    <i class="bi bi-x-lg text-xl"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<main role="main" class="flex-grow pt-20">

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchModal = document.getElementById('search-modal');
    const searchModalContent = document.getElementById('search-modal-content');
    const searchInput = document.getElementById('search-input');
    const openSearchButtons = [document.getElementById('search-button-desktop'), document.getElementById('search-button-mobile')];
    const closeSearchButton = document.getElementById('close-search-modal');

    const openModal = () => {
        searchModal.classList.remove('hidden');
        searchModal.classList.add('flex');
        setTimeout(() => {
            searchModalContent.classList.remove('-translate-y-12');
            searchInput.focus();
        }, 50);
    };

    const closeModal = () => {
        searchModal.classList.add('hidden');
        searchModal.classList.remove('flex');
        searchModalContent.classList.add('-translate-y-12');
    };

    openSearchButtons.forEach(btn => btn.addEventListener('click', openModal));
    closeSearchButton.addEventListener('click', closeModal);
    searchModal.addEventListener('click', (e) => {
        if (e.target === searchModal) {
            closeModal();
        }
    });

    // Hamburger menu toggle
    const menuButton = document.getElementById('menu-button');
    const navMenu = document.getElementById('nav-menu');
    const hamburgerIcon = document.getElementById('hamburger-icon');

    const closeMenu = () => {
        navMenu.classList.remove('translate-x-0');
        navMenu.classList.add('-translate-x-full');
        menuButton.classList.remove('open');
        hamburgerIcon.className = 'bi bi-list text-xl';

        // Close all open dropdowns
        const dropdownButtons = [
            { btn: 'profil-dropdown-mobile-btn', menu: 'profil-submenu-mobile' },
            { btn: 'informasi-dropdown-mobile-btn', menu: 'informasi-submenu-mobile' },
            { btn: 'layanan-dropdown-mobile-btn', menu: 'layanan-submenu-mobile' }
        ];
        dropdownButtons.forEach(({ menu }) => {
            const submenu = document.getElementById(menu);
            submenu.style.maxHeight = '0px';
            const icon = submenu.previousElementSibling.querySelector('svg');
            if (icon) icon.style.transform = 'rotate(0deg)';
        });
    };

    menuButton.addEventListener('click', () => {
        const isOpen = navMenu.classList.contains('translate-x-0');
        if (isOpen) {
            closeMenu();
        } else {
            navMenu.classList.remove('-translate-x-full');
            navMenu.classList.add('translate-x-0');
            menuButton.classList.add('open');
            hamburgerIcon.className = 'bi bi-x text-xl';
        }
    });

    // Mobile dropdown toggles
    const dropdownButtons = [
        { btn: 'profil-dropdown-mobile-btn', menu: 'profil-submenu-mobile' },
        { btn: 'informasi-dropdown-mobile-btn', menu: 'informasi-submenu-mobile' },
        { btn: 'layanan-dropdown-mobile-btn', menu: 'layanan-submenu-mobile' }
    ];

    dropdownButtons.forEach(({ btn, menu }) => {
        const button = document.getElementById(btn);
        const submenu = document.getElementById(menu);
        const icon = button.querySelector('svg');

        button.addEventListener('click', () => {
            const isOpen = submenu.style.maxHeight !== '0px' && submenu.style.maxHeight !== '';
            if (isOpen) {
                submenu.style.maxHeight = '0px';
                icon.style.transform = 'rotate(0deg)';
            } else {
                submenu.style.maxHeight = submenu.scrollHeight + 'px';
                icon.style.transform = 'rotate(180deg)';
            }
        });
    });
});
</script>
