<!DOCTYPE html>
<html lang="en" class="scroll-smooth scroll-pt-24">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPBD Admin - <?= $data['judul']; ?></title>
    <link rel="icon" href="<?= BASEURL; ?>img/bpbd.jpg" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASEURL; ?>css/admin.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php
        // --- LOGIKA PHP (Untuk Active State saat Halaman Baru Dimuat) ---
        $uri = $_SERVER['REQUEST_URI'];
        
        // Cek Page Level (Untuk menu yang tidak punya sub-section hash)
        $isDashboardActive = (strpos($uri, 'admin/dashboard') !== false);
        $isCarouselActive = (strpos($uri, 'admin/carousel') !== false);
        $isSkmActive = (strpos($uri, 'admin/layanan') !== false); // Asumsi layanan saat ini hanya SKM
        $isBeritaActive = (strpos($uri, 'admin/berita') !== false);
        $isPetaBencanaActive = (strpos($uri, 'admin/petabencana') !== false);

        // Helper Class Tailwind (Disimpan di variabel PHP agar konsisten)
        // classActive: Style saat menu menyala
        $classActive = 'bg-orange-50 text-orange-600 font-semibold border-r-4 border-orange-500 shadow-sm';
        // classInactive: Style saat menu mati
        $classInactive = 'text-gray-600 hover:bg-gray-50 hover:text-orange-500 border-r-4 border-transparent';
    ?>
    <script>
        function logout(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin ingin keluar?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, keluar!',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "<?= BASEURL; ?>admin/logout";
                }
            })
        }

        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profile-dropdown');
            dropdown.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('profile-dropdown');
            const button = document.getElementById('profile-dropdown-button');
            if (!dropdown.classList.contains('hidden') && !button.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</head>
<body class="bg-gray-100 font-sans antialiased">
    <?php Flasher::flash(); ?>
    <div class="flex h-screen overflow-hidden">
        
        <div class="bg-white w-64 flex-shrink-0 border-r border-gray-200 flex flex-col shadow-lg z-20">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="<?= BASEURL; ?>img/bpbd.jpg" alt="BPBD Logo" class="w-10 h-10 rounded-full shadow-md object-cover ring-2 ring-orange-100">
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-800 leading-tight">BPBD Admin</h1>
                        <p class="text-xs text-orange-500 font-medium tracking-wide">Panel Kontrol</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 px-3 custom-scrollbar">
                <ul class="space-y-1">
                    <li>
                        <a href="<?= BASEURL; ?>admin/dashboard" 
                           class="nav-item flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $isDashboardActive ? $classActive : $classInactive; ?>">
                            <i class="bi bi-house text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>admin/carousel" 
                           class="nav-item flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $isCarouselActive ? $classActive : $classInactive; ?>">
                            <i class="bi bi-images text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            Carousel
                        </a>
                    </li>

                    <li class="px-4 pt-6 pb-2">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Profil</span>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>admin/profil#tentang-kami" data-target="#tentang-kami"
                           class="nav-link-scroll flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $classInactive; ?>">
                            <i class="bi bi-info-square text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>admin/profil#struktur-organisasi" data-target="#struktur-organisasi"
                           class="nav-link-scroll flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $classInactive; ?>">
                            <i class="bi bi-diagram-3 text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            Struktur Organisasi
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>admin/profil#profil-pimpinan" data-target="#profil-pimpinan"
                           class="nav-link-scroll flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $classInactive; ?>">
                            <i class="bi bi-person-badge text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            Profil Pimpinan
                        </a>
                    </li>

                    <li class="px-4 pt-6 pb-2">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Informasi</span>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>admin/informasi#kelola-dokumen" data-target="#kelola-dokumen"
                           class="nav-link-scroll flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $classInactive; ?>">
                            <i class="bi bi-file-earmark-text text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            Dokumen
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>admin/informasi#kelola-galeri" data-target="#kelola-galeri"
                           class="nav-link-scroll flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $classInactive; ?>">
                            <i class="bi bi-camera text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            Galeri
                        </a>
                    </li>

                    <li class="px-4 pt-6 pb-2">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Layanan & Berita</span>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>admin/layanan#kelola-skm" data-target="#kelola-skm"
                           class="nav-link-scroll flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $isSkmActive ? $classActive : $classInactive; ?>">
                            <i class="bi bi-card-checklist text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            SKM
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>admin/berita" 
                           class="nav-item flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $isBeritaActive ? $classActive : $classInactive; ?>">
                            <i class="bi bi-newspaper text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            Berita
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>admin/petabencana" 
                           class="nav-item flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 group <?= $isPetaBencanaActive ? $classActive : $classInactive; ?>">
                            <i class="bi bi-map text-lg mr-3 transition-transform group-hover:scale-110"></i>
                            Peta Bencana
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="p-4 border-t border-gray-200">
                <div class="text-xs text-center text-gray-400">
                    &copy; <?= date('Y'); ?> BPBD Kota Bitung
                </div>
            </div>
        </div>

        <div class="flex-1 flex flex-col overflow-hidden bg-gray-50 relative">
            <header class="bg-white shadow-sm border-b border-gray-200 z-10 sticky top-0">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-gray-800"><?= $data['judul']; ?></h2>
                            <p class="text-xs text-gray-500 mt-0.5">Selamat datang di panel administrasi</p>
                        </div>
                        <div class="relative">
                            <button id="profile-dropdown-button" onclick="toggleProfileDropdown()" class="flex items-center space-x-3 text-gray-600 hover:text-orange-600 focus:outline-none transition-colors duration-200 bg-gray-50 hover:bg-orange-50 py-2 px-4 rounded-full border border-gray-200">
                                <span class="text-sm font-semibold hidden md:block">Administrator</span>
                                <i class="bi bi-person-circle text-2xl"></i>
                                <i class="bi bi-chevron-down text-xs"></i>
                            </button>
                            <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl py-1 z-50 border border-gray-100 transform transition-all">
                                <div class="px-4 py-3 text-sm text-gray-700 border-b border-gray-100">
                                    <p class="font-bold">Admin User</p>
                                    <p class="text-xs text-gray-500">admin@bpbd.bitung</p>
                                </div>
                                <a href="#" onclick="logout(event)" class="flex items-center w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="bi bi-box-arrow-right mr-2"></i>
                                    Keluar Sistem
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main id="main-content" class="flex-1 overflow-y-auto p-6 scroll-smooth">

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Definisi Class Active dan Inactive sama dengan PHP
                    // Agar JavaScript bisa menukar class dengan mulus
                    const activeClasses = ['bg-orange-50', 'text-orange-600', 'font-semibold', 'border-r-4', 'border-orange-500', 'shadow-sm'];
                    const inactiveClasses = ['text-gray-600', 'hover:bg-gray-50', 'hover:text-orange-500', 'border-r-4', 'border-transparent'];

                    // Ambil semua link sidebar yang memiliki data-target (Link Profil & Informasi)
                    const navLinks = document.querySelectorAll('.nav-link-scroll');
                    
                    // Ambil elemen Main Content untuk dipantau scrollnya
                    const mainContent = document.getElementById('main-content');

                    // Fungsi untuk mengaktifkan Link
                    function activateLink(link) {
                        // Reset semua link scroll ke inactive
                        navLinks.forEach(l => {
                            l.classList.remove(...activeClasses);
                            l.classList.add(...inactiveClasses);
                        });

                        // Set link target ke active
                        if(link) {
                            link.classList.remove(...inactiveClasses);
                            link.classList.add(...activeClasses);
                        }
                    }

                    // 1. INTERSECTION OBSERVER (Untuk deteksi saat scroll)
                    // Opsi observer: trigger saat 30% elemen terlihat
                    const observerOptions = {
                        root: mainContent,
                        rootMargin: '-20% 0px -60% 0px', 
                        threshold: 0
                    };

                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                // Ambil ID section yang sedang terlihat
                                const id = entry.target.getAttribute('id');
                                // Cari link sidebar yang sesuai dengan ID tersebut
                                const activeLink = document.querySelector(`.nav-link-scroll[data-target="#${id}"]`);
                                if (activeLink) {
                                    activateLink(activeLink);
                                }
                            }
                        });
                    }, observerOptions);

                    // Mulai observe semua section yang ada targetnya di sidebar
                    navLinks.forEach(link => {
                        const targetId = link.getAttribute('data-target');
                        if(targetId) {
                            const section = document.querySelector(targetId);
                            if (section) {
                                observer.observe(section);
                            }
                        }
                    });

                    // 2. LOGIKA SAAT LOAD (Jika user buka langsung ke URL #hash)
                    const hash = window.location.hash;
                    if (hash) {
                        const activeLink = document.querySelector(`.nav-link-scroll[data-target="${hash}"]`);
                        if (activeLink) {
                            activateLink(activeLink);
                            // Scroll manual ke elemen (timeout agar render selesai)
                            setTimeout(() => {
                                const el = document.querySelector(hash);
                                if(el) el.scrollIntoView(); 
                            }, 100);
                        }
                    } else {
                        // Jika tidak ada hash, tapi kita berada di halaman Profil/Informasi
                        // Default nyalakan yang pertama
                        if(navLinks.length > 0 && window.location.href.includes('profil')) {
                            activateLink(navLinks[0]); 
                        }
                        else if(navLinks.length > 0 && window.location.href.includes('informasi')) {
                            activateLink(navLinks[0]);
                        }
                    }
                });
            </script>