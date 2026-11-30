<section class="relative overflow-hidden rounded-b-[100px] shadow-lg">
    <!-- Hero Carousel -->
    <div id="carousel" class="relative w-full h-[50vh] md:h-[60vh] lg:h-[80vh] max-h-[700px]">
        <div class="carousel-inner flex w-full h-full transition-transform duration-700 ease-in-out">
            <?php if (!empty($data['carousel'])) : ?>
                <?php foreach ($data['carousel'] as $index => $image) : ?>
                    <div class="carousel-slide relative flex-shrink-0 w-full h-full">
                        <img src="<?= BASEURL . htmlspecialchars($image['image_path']); ?>" alt="Carousel Image <?= $index + 1; ?>" class="w-full h-full object-cover">
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Static Text Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center z-10 pointer-events-none">
            <div class="text-center text-white px-4">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4 drop-shadow-lg">SELAMAT DATANG</h1>
                <p class="text-lg md:text-xl lg:text-2xl font-light drop-shadow-md">di Website Resmi BPBD Kota Bitung</p>
            </div>
        </div>

        <!-- Indicators -->
        <div class="absolute bottom-5 left-1/2 transform -translate-x-1/2 flex space-x-3">
            <?php if (!empty($data['carousel'])) : foreach ($data['carousel'] as $image) : ?>
                <button class="carousel-indicator w-3 h-3 bg-white bg-opacity-50 hover:bg-opacity-75 rounded-full transition-all duration-300"></button>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<!-- Separator -->
<div class="h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>

<!-- Deskripsi Website -->
<section class="py-16 bg-gradient-to-r from-blue-50 to-orange-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">Tentang Website BPBD Kota Bitung</h2>
            <p class="text-lg text-gray-600 leading-relaxed">
                Website resmi Badan Penanggulangan Bencana Daerah (BPBD) Kota Bitung merupakan platform digital yang menyediakan informasi lengkap tentang kegiatan, layanan, dan program pencegahan bencana di Kota Bitung. Kami berkomitmen untuk memberikan pelayanan terbaik kepada masyarakat dalam menghadapi berbagai jenis bencana alam dan non-alam.
            </p>
        </div>
    </div>
</section>

<!-- Separator -->
<div class="h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>

<!-- Berita BPBD Carousel -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Berita BPBD Kota Bitung</h2>
            <p class="text-lg text-gray-600">Informasi terkini tentang kegiatan dan program BPBD Kota Bitung</p>
        </div>

        <div class="max-w-6xl mx-auto">
            <div id="news-carousel" class="relative overflow-hidden rounded-lg shadow-lg">
                <div class="news-carousel-inner flex transition-transform duration-500 ease-in-out h-64 md:h-80">
                    <?php if (!empty($data['berita_list'])): ?>
                        <?php foreach ($data['berita_list'] as $berita): ?>
                        <div class="news-slide flex-shrink-0 w-full">
                            <div class="relative w-full h-full">
                                <?php if (!empty($berita['gambar_path'])): ?>
                                    <img src="<?= BASEURL . htmlspecialchars($berita['gambar_path']); ?>" alt="<?= htmlspecialchars($berita['judul']); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full bg-gradient-to-br from-white to-orange-100"></div>
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                    <div class="text-center text-white p-6 max-w-3xl">
                                        <h3 class="text-xl md:text-2xl font-bold mb-2 line-clamp-2"><?= htmlspecialchars($berita['judul']); ?></h3>
                                        <p class="text-sm md:text-base mb-4 line-clamp-2"><?= htmlspecialchars($berita['isi']); ?></p>
                                        <a href="<?= BASEURL; ?>berita/detail/<?= $berita['id']; ?>" class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full transition-colors duration-300">
                                            Baca Selengkapnya
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Tampilan jika tidak ada berita -->
                    <?php endif; ?>
                </div>

                <!-- Navigation arrows -->
                <button id="news-prevBtn" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-3 rounded-full transition-all duration-300 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button id="news-nextBtn" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-3 rounded-full transition-all duration-300 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                <!-- Indicators -->
                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                    <?php if (!empty($data['berita_list'])): foreach ($data['berita_list'] as $berita): ?>
                        <button class="news-indicator w-3 h-3 bg-white bg-opacity-50 rounded-full transition-all duration-300"></button>
                    <?php endforeach; endif; ?>
                </div>
            </div>

            <!-- Tombol Lihat Semua Berita -->
            <div class="text-center mt-8">
                <a href="<?= BASEURL; ?>/berita" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-3 rounded-full transition-all duration-300 font-semibold">
                    Lihat Semua Berita →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Separator -->
<div class="h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>

<!-- Peta Bencana Section -->
<section class="py-16 bg-gradient-to-r from-red-50 to-orange-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Peta Bencana Kota Bitung</h2>
            <p class="text-lg text-gray-600">Informasi geografis tentang daerah rawan bencana di Kota Bitung</p>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="relative">
                    <div class="h-64 bg-gradient-to-br from-red-100 to-orange-100 flex items-center justify-center">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Peta Interaktif</h3>
                            <p class="text-gray-600 text-sm">Eksplorasi daerah rawan bencana</p>
                        </div>
                    </div>
                    <div class="p-8 text-center">
                        <p class="text-gray-600 mb-6">
                            Akses peta interaktif untuk melihat informasi tentang daerah rawan bencana, titik evakuasi, dan data penting lainnya di Kota Bitung.
                        </p>
                        <a href="<?= BASEURL; ?>/layanan/peta" class="inline-block bg-red-500 hover:bg-red-600 text-white px-8 py-3 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg font-semibold">
                            Lihat Peta Bencana →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Separator -->
<div class="h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>

<!-- Informasi Section -->
<section class="py-16 bg-gradient-to-r from-gray-50 to-blue-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Informasi BPBD Kota Bitung</h2>
            <p class="text-lg text-gray-600">Dokumen resmi dan galeri kegiatan BPBD Kota Bitung</p>
        </div>

        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-8">
            <!-- Dokumen Carousel -->
            <div class="relative">
                <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">Dokumen BPBD</h3>
                <div id="doc-carousel" class="relative overflow-hidden rounded-2xl shadow-2xl bg-white">
                    <div class="doc-carousel-inner flex transition-transform duration-700 ease-in-out">
                        <?php if (!empty($data['dokumen_list'])): ?>
                            <?php foreach ($data['dokumen_list'] as $dokumen): ?>
                            <div class="doc-slide flex-shrink-0 w-full h-80 flex items-center justify-center p-6 bg-gradient-to-br from-blue-50 to-blue-100">
                                <div class="text-center">
                                    <div class="w-20 h-20 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                                        <i class="bi bi-file-earmark-pdf-fill text-4xl text-white"></i>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2"><?= htmlspecialchars($dokumen['judul']); ?></h4>
                                    <p class="text-gray-600 mb-4 text-sm">Diunggah pada: <?= date('d M Y', strtotime($dokumen['created_at'])); ?></p>
                                    <a href="<?= BASEURL; ?>/informasi/dokumen" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg text-sm">
                                        Lihat Semua Dokumen →
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="doc-slide flex-shrink-0 w-full h-80 flex items-center justify-center p-6 bg-slate-50">
                                <div class="text-center text-slate-500">
                                    <i class="bi bi-file-earmark-x text-5xl mb-4"></i>
                                    <h4 class="text-lg font-semibold">Belum Ada Dokumen</h4>
                                    <p class="text-sm">Dokumen akan ditampilkan di sini.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Navigation arrows -->
                    <button id="doc-prevBtn" class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-3 rounded-full transition-all duration-300 focus:outline-none shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <button id="doc-nextBtn" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-3 rounded-full transition-all duration-300 focus:outline-none shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Galeri Carousel -->
            <div class="relative">
                <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">Galeri BPBD</h3>
                <div id="gallery-carousel" class="relative overflow-hidden rounded-2xl shadow-2xl bg-white">
                    <div class="gallery-carousel-inner flex transition-transform duration-700 ease-in-out">
                        <?php if (!empty($data['galeri_list'])): ?>
                            <?php foreach ($data['galeri_list'] as $item): ?>
                            <div class="gallery-slide flex-shrink-0 w-full h-80 relative">
                                <img src="<?= BASEURL; ?><?= htmlspecialchars($item['gambar_path']); ?>" alt="<?= htmlspecialchars($item['judul']); ?>" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent flex items-end justify-center p-6">
                                    <div class="text-center text-white">
                                        <h4 class="text-lg font-bold mb-2 line-clamp-1"><?= htmlspecialchars($item['judul']); ?></h4>
                                        <p class="mb-4 text-sm max-w-xs mx-auto">Kegiatan pada: <?= date('d M Y', strtotime($item['tanggal_kegiatan'])); ?></p>
                                        <a href="<?= BASEURL; ?>/informasi/galeri" class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg text-sm">
                                            Lihat Semua Galeri →
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="gallery-slide flex-shrink-0 w-full h-80 flex items-center justify-center p-6 bg-slate-50">
                                <div class="text-center text-slate-500">
                                    <i class="bi bi-images text-5xl mb-4"></i>
                                    <h4 class="text-lg font-semibold">Galeri Masih Kosong</h4>
                                    <p class="text-sm">Gambar akan ditampilkan di sini.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Navigation arrows -->
                    <button id="gallery-prevBtn" class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-3 rounded-full transition-all duration-300 focus:outline-none shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <button id="gallery-nextBtn" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-3 rounded-full transition-all duration-300 focus:outline-none shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
</section>

<!-- SKM Popup Modal -->
<?php
    // Cek apakah link SKM valid untuk ditampilkan
    $isSkmAvailable = isset($data['link_skm']) && !empty($data['link_skm']) && $data['link_skm'] !== '#';
?>
<?php if ($isSkmAvailable): ?>
<div id="skm-popup" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-[100] p-4 transition-opacity duration-300 opacity-0 pointer-events-none">
    <div id="skm-popup-content" class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-transform duration-300 scale-95">
        <div class="p-8 text-center">
            <div class="w-20 h-20 bg-gradient-to-br from-orange-400 to-red-400 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                <i class="bi bi-card-checklist text-4xl text-white"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Bantu Kami Menjadi Lebih Baik!</h3>
            <p class="text-gray-600 mb-8">
                Partisipasi Anda dalam Survei Kepuasan Masyarakat (SKM) sangat berarti untuk peningkatan kualitas layanan kami.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="<?= BASEURL; ?>layanan/skm" class="w-full sm:w-auto inline-block bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg font-semibold">
                    Isi Survei
                </a>
                <button id="close-skm-popup" class="w-full sm:w-auto inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-3 rounded-lg transition-colors duration-300 font-semibold">
                    Nanti Saja
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Carousel functionality
// ... (JavaScript code remains the same)
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.carousel-indicator');
    let currentSlide = 0;
    let autoSlideInterval;

    // --- SKM Popup Logic ---
    const skmPopup = document.getElementById('skm-popup');
    if (skmPopup) {
        const closeBtn = document.getElementById('close-skm-popup');
        const popupContent = document.getElementById('skm-popup-content');

        const showPopup = () => {
            skmPopup.classList.remove('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                popupContent.classList.remove('scale-95');
            }, 10); // Short delay for transition
        };

        const hidePopup = () => {
            skmPopup.classList.add('opacity-0');
            skmPopup.classList.add('pointer-events-none');
            popupContent.classList.add('scale-95');
        };

        const handleClose = () => {
            hidePopup();
            // Tandai bahwa popup sudah ditutup di sesi ini
            sessionStorage.setItem('skmPopupClosed', 'true');
        };

        // Cek apakah popup sudah pernah ditutup pada sesi ini
        if (!sessionStorage.getItem('skmPopupClosed')) {
            // Jika belum, tampilkan popup setelah 2 detik
            setTimeout(showPopup, 2000); // Show after 2 seconds
        }

        closeBtn.addEventListener('click', handleClose);
    }
    // --- End of SKM Popup Logic ---

    function showSlide(index) {
        const inner = document.querySelector('.carousel-inner');
        const translateX = -index * 100;
        inner.style.transform = `translateX(${translateX}%)`;
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('bg-opacity-100', i === index);
            indicator.classList.toggle('bg-opacity-50', i !== index);
        });
        currentSlide = index;
    }

    function nextSlide() {
        const nextIndex = (currentSlide + 1) % slides.length;
        showSlide(nextIndex);
    }

    function prevSlide() {
        const prevIndex = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(prevIndex);
    }

    function startAutoSlide() {
        autoSlideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
    }

    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }

    // Event listeners
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            showSlide(index);
            stopAutoSlide();
            startAutoSlide();
        });
    });

    // Initialize
    showSlide(0);
    startAutoSlide();

    // News Carousel functionality
    const newsSlides = document.querySelectorAll('.news-slide');
    const newsIndicators = document.querySelectorAll('.news-indicator');
    const newsPrevBtn = document.getElementById('news-prevBtn');
    const newsNextBtn = document.getElementById('news-nextBtn');
    const newsCarouselInner = document.querySelector('.news-carousel-inner');
    let newsCurrentSlide = 0;
    let newsAutoSlideInterval;

    function showNewsSlide(index) {
        const translateX = -index * 100;
        newsCarouselInner.style.transform = `translateX(${translateX}%)`;
        newsIndicators.forEach((indicator, i) => {
            indicator.classList.toggle('bg-opacity-100', i === index);
            indicator.classList.toggle('bg-opacity-50', i !== index);
        });
        newsCurrentSlide = index;
    }

    function nextNewsSlide() {
        const nextIndex = (newsCurrentSlide + 1) % newsSlides.length;
        showNewsSlide(nextIndex);
    }

    function prevNewsSlide() {
        const prevIndex = (newsCurrentSlide - 1 + newsSlides.length) % newsSlides.length;
        showNewsSlide(prevIndex);
    }

    function startNewsAutoSlide() {
        newsAutoSlideInterval = setInterval(nextNewsSlide, 6000); // Change slide every 6 seconds
    }

    function stopNewsAutoSlide() {
        clearInterval(newsAutoSlideInterval);
    }

    // News Event listeners
    newsNextBtn.addEventListener('click', () => {
        nextNewsSlide();
        stopNewsAutoSlide();
        startNewsAutoSlide();
    });

    newsPrevBtn.addEventListener('click', () => {
        prevNewsSlide();
        stopNewsAutoSlide();
        startNewsAutoSlide();
    });

    newsIndicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            showNewsSlide(index);
            stopNewsAutoSlide();
            startNewsAutoSlide();
        });
    });

    // Initialize news carousel
    showNewsSlide(0);
    startNewsAutoSlide();



    // Doc Carousel functionality
    const docSlides = document.querySelectorAll('.doc-slide');
    const docPrevBtn = document.getElementById('doc-prevBtn');
    const docNextBtn = document.getElementById('doc-nextBtn');
    const docCarouselInner = document.querySelector('.doc-carousel-inner');
    let docCurrentSlide = 0;
    let docAutoSlideInterval;

    function showDocSlide(index) {
        const translateX = -index * 100;
        docCarouselInner.style.transform = `translateX(${translateX}%)`;
        docCurrentSlide = index;
    }

    function nextDocSlide() {
        const nextIndex = (docCurrentSlide + 1) % docSlides.length;
        showDocSlide(nextIndex);
    }

    function prevDocSlide() {
        const prevIndex = (docCurrentSlide - 1 + docSlides.length) % docSlides.length;
        showDocSlide(prevIndex);
    }

    function startDocAutoSlide() {
        docAutoSlideInterval = setInterval(nextDocSlide, 5000); // Change slide every 5 seconds
    }

    function stopDocAutoSlide() {
        clearInterval(docAutoSlideInterval);
    }

    // Doc Event listeners
    docNextBtn.addEventListener('click', () => {
        nextDocSlide();
        stopDocAutoSlide();
        startDocAutoSlide();
    });

    docPrevBtn.addEventListener('click', () => {
        prevDocSlide();
        stopDocAutoSlide();
        startDocAutoSlide();
    });

    // Initialize doc carousel
    showDocSlide(0);
    startDocAutoSlide();

    // Pause animations on hover
    document.getElementById('doc-carousel').addEventListener('mouseenter', () => {
        stopDocAutoSlide();
    });

    document.getElementById('doc-carousel').addEventListener('mouseleave', () => {
        startDocAutoSlide();
    });

    // Gallery Carousel functionality
    const gallerySlides = document.querySelectorAll('.gallery-slide');
    const galleryPrevBtn = document.getElementById('gallery-prevBtn');
    const galleryNextBtn = document.getElementById('gallery-nextBtn');
    const galleryCarouselInner = document.querySelector('.gallery-carousel-inner');
    let galleryCurrentSlide = 0;
    let galleryAutoSlideInterval;

    function showGallerySlide(index) {
        const translateX = -index * 100;
        galleryCarouselInner.style.transform = `translateX(${translateX}%)`;
        galleryCurrentSlide = index;
    }

    function nextGallerySlide() {
        const nextIndex = (galleryCurrentSlide + 1) % gallerySlides.length;
        showGallerySlide(nextIndex);
    }

    function prevGallerySlide() {
        const prevIndex = (galleryCurrentSlide - 1 + gallerySlides.length) % gallerySlides.length;
        showGallerySlide(prevIndex);
    }

    function startGalleryAutoSlide() {
        galleryAutoSlideInterval = setInterval(nextGallerySlide, 5000); // Change slide every 5 seconds
    }

    function stopGalleryAutoSlide() {
        clearInterval(galleryAutoSlideInterval);
    }

    // Gallery Event listeners
    galleryNextBtn.addEventListener('click', () => {
        nextGallerySlide();
        stopGalleryAutoSlide();
        startGalleryAutoSlide();
    });

    galleryPrevBtn.addEventListener('click', () => {
        prevGallerySlide();
        stopGalleryAutoSlide();
        startGalleryAutoSlide();
    });

    // Initialize gallery carousel
    showGallerySlide(0);
    startGalleryAutoSlide();

    // Pause animations on hover
    document.getElementById('gallery-carousel').addEventListener('mouseenter', () => {
        stopGalleryAutoSlide();
    });

    document.getElementById('gallery-carousel').addEventListener('mouseleave', () => {
        startGalleryAutoSlide();
    });

});
</script>
