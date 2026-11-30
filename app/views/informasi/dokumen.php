<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Dokumen BPBD Kota Bitung</h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($data['dokumen'])): ?>
                <div class="md:col-span-2 lg:col-span-3 text-center py-12 bg-slate-50 rounded-lg">
                    <i class="bi bi-file-earmark-x text-6xl text-slate-300"></i>
                    <h3 class="mt-4 text-xl font-semibold text-slate-500">Belum Ada Dokumen</h3>
                    <p class="text-slate-400 mt-2">Saat ini belum ada dokumen yang dipublikasikan.</p>
                </div>
            <?php else: ?>
                <?php foreach ($data['dokumen'] as $dokumen): ?>
                <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300 flex flex-col h-full">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center mr-3">
                            <i class="bi bi-file-earmark-pdf-fill text-2xl text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                <?= htmlspecialchars($dokumen['judul']); ?>
                            </h3>
                            <p class="text-sm text-gray-500">
                                Diunggah pada: <?= date('d F Y', strtotime($dokumen['created_at'])); ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex space-x-3 mt-auto">
                        <button data-src="<?= BASEURL; ?><?= htmlspecialchars($dokumen['file_path']); ?>" data-judul="<?= htmlspecialchars($dokumen['judul']); ?>" class="view-pdf-btn inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-200 flex-1 justify-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                            </svg>
                            Lihat
                        </button>
                        <a href="<?= BASEURL; ?><?= htmlspecialchars($dokumen['file_path']); ?>" download class="inline-flex items-center px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors duration-200 flex-1 justify-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586 11.293 8.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                            Download
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- PDF Viewer Modal -->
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
    const viewButtons = document.querySelectorAll('.view-pdf-btn');

    const openModal = (pdfSrc, pdfTitle) => {
        modalTitle.textContent = pdfTitle;
        pdfIframe.src = pdfSrc;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        pdfIframe.src = ''; // Hentikan loading PDF saat modal ditutup
    };

    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const pdfSrc = this.dataset.src;
            const pdfTitle = this.dataset.judul;
            openModal(pdfSrc, pdfTitle);
        });
    });

    closeModalBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
});
</script>
