</main> 

<footer class="bg-slate-900 text-slate-300 mt-auto pt-12 pb-6">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <img src="<?= BASEURL; ?>/img/bpbd.jpg" alt="Logo BPBD" class="w-12 h-12 rounded-full border-2 border-slate-600">
                    <div>
                        <h4 class="text-white text-lg font-bold tracking-wide">BPBD KOTA BITUNG</h4>
                        <p class="text-xs text-slate-400">Badan Penanggulangan Bencana Daerah</p>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-400">
                    Tanggap, Tangkas, Tangguh. Siaga melayani masyarakat Kota Bitung dalam menghadapi kebencanaan.
                </p>
            </div>

            <div>
                <h4 class="text-white text-lg font-bold mb-4 border-b border-slate-700 pb-2 inline-block">Menu Cepat</h4>
                <div class="grid grid-cols-2 gap-y-2 gap-x-4 text-sm">
                    <a href="<?= BASEURL; ?>" class="hover:text-orange-500 transition-colors flex items-center"><i class="bi bi-chevron-right text-[10px] mr-2"></i> Beranda</a>
                    <a href="<?= BASEURL; ?>/profil/tentangkami" class="hover:text-orange-500 transition-colors flex items-center"><i class="bi bi-chevron-right text-[10px] mr-2"></i> Tentang Kami</a>
                    <a href="<?= BASEURL; ?>/profil/struktur" class="hover:text-orange-500 transition-colors flex items-center"><i class="bi bi-chevron-right text-[10px] mr-2"></i> Struktur</a>
                    <a href="<?= BASEURL; ?>/profil/pejabat" class="hover:text-orange-500 transition-colors flex items-center"><i class="bi bi-chevron-right text-[10px] mr-2"></i> Pimpinan</a>
                    <a href="<?= BASEURL; ?>/informasi/dokumen" class="hover:text-orange-500 transition-colors flex items-center"><i class="bi bi-chevron-right text-[10px] mr-2"></i> Dokumen</a>
                    <a href="<?= BASEURL; ?>/informasi/galeri" class="hover:text-orange-500 transition-colors flex items-center"><i class="bi bi-chevron-right text-[10px] mr-2"></i> Galeri</a>
                    <a href="<?= BASEURL; ?>/layanan/peta" class="hover:text-orange-500 transition-colors flex items-center"><i class="bi bi-chevron-right text-[10px] mr-2"></i> Peta Bencana</a>
                    <a href="<?= BASEURL; ?>/layanan/skm" class="hover:text-orange-500 transition-colors flex items-center"><i class="bi bi-chevron-right text-[10px] mr-2"></i> Layanan SKM</a>
                </div>
            </div>

            <div>
                <h4 class="text-white text-lg font-bold mb-4 border-b border-slate-700 pb-2 inline-block">Berita Terbaru</h4>
                <div class="space-y-4">
                    <?php 
                        // Mengambil 2 berita terbaru langsung dari Model
                        // Ini memastikan footer selalu menampilkan berita update di halaman apapun
                        $footer_berita = $this->model('Berita_model')->getLatestBerita(2);
                    ?>

                    <?php if (!empty($footer_berita)): ?>
                        <?php foreach($footer_berita as $item): ?>
                            <a href="<?= BASEURL; ?>/berita/detail/<?= $item['id']; ?>" class="group flex items-start space-x-3">
                                <div class="flex-shrink-0 w-16 h-16 rounded-md overflow-hidden bg-slate-800 border border-slate-700">
                                    <?php if (!empty($item['gambar_path'])): ?>
                                        <img src="<?= BASEURL . $item['gambar_path']; ?>" alt="Thumb" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center text-slate-600">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1">
                                    <h5 class="text-sm font-semibold text-slate-300 group-hover:text-orange-500 transition-colors line-clamp-2 leading-snug">
                                        <?= htmlspecialchars($item['judul']); ?>
                                    </h5>
                                    <p class="text-xs text-slate-500 mt-1">
                                        <i class="bi bi-calendar3 mr-1"></i> <?= date('d M Y', strtotime($item['created_at'])); ?>
                                    </p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-sm text-slate-500 italic">Belum ada berita terbaru.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-800 pt-6 text-center">
            <span class="text-slate-600 text-sm">
                &copy; <?= date('Y'); ?> 
                <a href="<?= BASEURL; ?>admin/login" class="text-slate-600 hover:text-slate-600 cursor-default no-underline transition-none" tabindex="-1">
                    BPBD Kota Bitung
                </a>. 
                All Rights Reserved.
            </span>
        </div>
    </div>
</footer>

<div id="lightbox" class="fixed inset-0 bg-black bg-opacity-90 z-[150] flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="relative max-w-4xl max-h-[90vh] w-full flex flex-col items-center">
        <img id="lightbox-img" src="" alt="Gambar Galeri Diperbesar" class="w-auto h-auto max-h-[85vh] max-w-full object-contain rounded shadow-2xl">
        <div id="lightbox-caption" class="text-center text-white mt-4 text-lg font-medium drop-shadow-md"></div>
    </div>
    <button id="lightbox-close" class="absolute top-5 right-5 text-white text-4xl hover:text-orange-500 transition-colors z-[160]">
        <i class="bi bi-x-lg"></i>
    </button>
</div>

<div id="pdf-viewer-modal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-[160] p-4">
    <div class="bg-white rounded-lg shadow-2xl w-full max-w-5xl h-[90vh] flex flex-col overflow-hidden">
        <div class="flex justify-between items-center p-4 border-b bg-gray-50">
            <h3 id="pdf-modal-title" class="text-lg font-semibold text-gray-800 line-clamp-1 pr-4">Document Viewer</h3>
            <button id="close-pdf-modal" class="text-gray-500 hover:text-red-500 text-2xl transition-colors">&times;</button>
        </div>
        <div class="flex-grow bg-gray-100 relative">
            <iframe id="pdf-iframe" src="" class="w-full h-full" frameborder="0"></iframe>
        </div>
    </div>
</div>


<script src="<?= BASEURL; ?>/js/script.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Global Lightbox Logic ---
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxCaption = document.getElementById('lightbox-caption');
        const lightboxClose = document.getElementById('lightbox-close');

        const openLightbox = (e) => {
            const link = e.target.closest('.open-lightbox');
            if (!link) return;

            e.preventDefault(); 
            const imgSrc = link.getAttribute('href');
            const imgTitle = link.dataset.title;

            lightboxImg.setAttribute('src', imgSrc);
            lightboxCaption.textContent = imgTitle;
            lightbox.classList.remove('opacity-0', 'pointer-events-none');
        };

        const closeLightbox = () => {
            lightbox.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                 lightboxImg.setAttribute('src', ''); 
            }, 300);
        };

        // Gunakan event delegation
        document.body.addEventListener('click', function(e) {
            if (e.target.closest('.open-lightbox')) {
                openLightbox(e);
            }
        });

        lightboxClose.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => { 
            if (e.target === lightbox) closeLightbox(); 
        });
        
        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !lightbox.classList.contains('opacity-0')) {
                closeLightbox();
            }
        });
    }

    // --- Global PDF Viewer Logic ---
    const pdfModal = document.getElementById('pdf-viewer-modal');
    if (pdfModal) {
        const closePdfModalBtn = document.getElementById('close-pdf-modal');
        const pdfIframe = document.getElementById('pdf-iframe');
        const pdfModalTitle = document.getElementById('pdf-modal-title');

        const openPdfModal = (e) => {
            const button = e.target.closest('.view-pdf-btn');
            if (!button) return;

            e.preventDefault();
            const pdfSrc = button.dataset.src;
            const pdfTitle = button.dataset.judul;

            pdfModalTitle.textContent = pdfTitle;
            pdfIframe.src = pdfSrc;
            pdfModal.classList.remove('hidden');
            pdfModal.classList.add('flex');
        };

        const closePdfModal = () => {
            pdfModal.classList.add('hidden');
            pdfModal.classList.remove('flex');
            pdfIframe.src = ''; 
        };

        document.body.addEventListener('click', openPdfModal);
        closePdfModalBtn.addEventListener('click', closePdfModal);
        pdfModal.addEventListener('click', (e) => { if (e.target === pdfModal) closePdfModal(); });
        
        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !pdfModal.classList.contains('hidden')) {
                closePdfModal();
            }
        });
    }
});
</script>

</body>
</html>