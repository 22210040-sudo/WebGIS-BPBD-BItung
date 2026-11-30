<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .card-animated {
        animation: fadeInUp 0.5s ease-out forwards;
        opacity: 0; /* Start with opacity 0 to prevent flash of unstyled content */
    }
</style>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">
            Hasil Pencarian untuk: "<?= htmlspecialchars($data['keyword']); ?>"
        </h1>

        <?php if (empty($data['berita']) && empty($data['dokumen'])) : ?>
            <div class="text-center py-16 bg-slate-50 rounded-lg card-animated">
                <i class="bi bi-search text-7xl text-slate-300"></i>
                <h3 class="mt-6 text-2xl font-semibold text-slate-600">Hasil Tidak Ditemukan</h3>
                <p class="text-slate-500 mt-2">Tidak ada berita atau dokumen yang cocok dengan kata kunci pencarian Anda.</p>
            </div>
        <?php else : ?>

            <!-- Hasil Berita -->
            <?php if (!empty($data['berita'])) : ?>
                <h2 class="text-2xl font-bold text-gray-700 mb-4">Berita</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($data['berita'] as $index => $berita) : ?>
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col hover:shadow-xl transition-all duration-300 card-animated" style="animation-delay: <?= $index * 100 ?>ms;">
                            <a href="<?= BASEURL; ?>/berita/detail/<?= $berita['id']; ?>" class="block">
                                <?php if (!empty($berita['gambar_path'])) : ?>
                                    <img class="h-48 w-full object-cover" src="<?= BASEURL . htmlspecialchars($berita['gambar_path']); ?>" alt="<?= htmlspecialchars($berita['judul']); ?>">
                                <?php else : ?>
                                    <div class="h-48 w-full bg-slate-100 flex items-center justify-center">
                                        <img src="<?= BASEURL; ?>/img/bpbd.jpg" alt="Logo BPBD" class="w-20 h-20 object-contain opacity-50">
                                    </div>
                                <?php endif; ?>
                            </a>
                            <div class="p-5 flex flex-col flex-grow">
                                <h3 class="text-lg font-semibold text-gray-800 mb-2 hover:text-orange-600 transition-colors duration-200 flex-grow">
                                    <a href="<?= BASEURL; ?>/berita/detail/<?= $berita['id']; ?>" class="line-clamp-2">
                                        <?= htmlspecialchars($berita['judul']); ?>
                                    </a>
                                </h3>
                                <p class="text-gray-600 mb-4 line-clamp-3 text-sm"><?= htmlspecialchars(substr($berita['isi'], 0, 100)) . '...'; ?></p>
                                <div class="mt-auto flex items-center justify-between">
                                    <span class="text-xs text-gray-500"><i class="bi bi-calendar3 mr-1"></i> <?= date('d M Y', strtotime($berita['created_at'])); ?></span>
                                    <a href="<?= BASEURL; ?>/berita/detail/<?= $berita['id']; ?>" class="text-sm text-orange-600 hover:text-orange-800 font-medium transition-colors duration-200">Selengkapnya →</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Hasil Dokumen -->
            <?php if (!empty($data['dokumen'])) : ?>
                <h2 class="text-2xl font-bold text-gray-700 mt-12 mb-4">Dokumen</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($data['dokumen'] as $index => $dokumen) : ?>
                        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300 flex flex-col h-full card-animated" style="animation-delay: <?= (count($data['berita']) + $index) * 100 ?>ms;">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                    <i class="bi bi-file-earmark-pdf-fill text-2xl text-white"></i>
                                </div>
                                <div class="flex-grow">
                                    <h3 class="text-lg font-semibold text-gray-800 line-clamp-2">
                                        <?= htmlspecialchars($dokumen['judul']); ?>
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        <?= date('d F Y', strtotime($dokumen['created_at'])); ?>
                                    </p>
                                </div>
                            </div>
                            <div class="flex space-x-3 mt-auto pt-4 border-t border-gray-100">
                                <button data-src="<?= BASEURL; ?><?= htmlspecialchars($dokumen['file_path']); ?>" data-judul="<?= htmlspecialchars($dokumen['judul']); ?>" class="view-pdf-btn inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-200 flex-1 justify-center">
                                    <i class="bi bi-eye-fill mr-2"></i>
                                    Lihat
                                </button>
                                <a href="<?= BASEURL; ?><?= htmlspecialchars($dokumen['file_path']); ?>" download class="inline-flex items-center px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors duration-200 flex-1 justify-center">
                                    <i class="bi bi-download mr-2"></i>
                                    Download
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

<!-- PDF Viewer Modal (Sama seperti sebelumnya) -->
<div id="pdf-viewer-modal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-[100] p-4">
    <div class="bg-white rounded-lg shadow-2xl w-full max-w-4xl h-[90vh] flex flex-col">
        <div class="flex justify-between items-center p-4 border-b">
            <h3 id="pdf-modal-title" class="text-lg font-semibold text-gray-800"></h3>
            <button id="close-pdf-modal" class="text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
        </div>
        <div class="flex-grow p-2">
            <iframe id="pdf-iframe" src="" class="w-full h-full" frameborder="0"></iframe>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('pdf-viewer-modal');
    const closeModalBtn = document.getElementById('close-pdf-modal');
    const pdfIframe = document.getElementById('pdf-iframe');
    const modalTitle = document.getElementById('pdf-modal-title');
    
    document.body.addEventListener('click', function(e) {
        if (e.target && e.target.closest('.view-pdf-btn')) {
            e.preventDefault();
            const button = e.target.closest('.view-pdf-btn');
            const pdfSrc = button.dataset.src;
            const pdfTitle = button.dataset.judul;
            
            modalTitle.textContent = pdfTitle;
            pdfIframe.src = pdfSrc;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    });

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        pdfIframe.src = '';
    };

    closeModalBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
});
</script>