<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Kelola Halaman Informasi</h1>
        <p class="text-slate-500 mt-1">Kelola dokumen dan galeri yang ditampilkan di website.</p>
    </div>

    <?php Flasher::flash(); ?>

    <div class="space-y-12">
        <!-- Section: Kelola Dokumen -->
        <div id="kelola-dokumen" class="bg-white shadow-sm rounded-xl overflow-hidden">
            <div class="p-6 sm:p-8">
                <h3 class="text-xl font-semibold text-slate-800 mb-6 border-b pb-3">Kelola Dokumen</h3>

                <!-- Form Tambah Dokumen -->
                <form action="<?= BASEURL; ?>admin/uploadDokumen" method="POST" enctype="multipart/form-data" class="mb-10 p-4 bg-slate-50 rounded-lg border">
                    <h4 class="text-md font-semibold text-slate-800 mb-4">Tambah Dokumen Baru</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                        <div>
                            <label for="dokumen-judul" class="block mb-2 text-sm font-medium text-slate-700">Judul Dokumen</label>
                            <input type="text" id="dokumen-judul" name="dokumen-judul" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Contoh: Laporan Tahunan 2024" required>
                        </div>
                        <div>
                            <label for="dokumen-file" class="block mb-2 text-sm font-medium text-slate-700">File Dokumen (PDF)</label>
                            <input type="file" id="dokumen-file" name="dokumen-file" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" accept=".pdf" required>
                            <p class="text-xs text-slate-500 mt-2">Syarat: Format PDF. Ukuran maksimal 10MB.</p>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="text-white bg-green-500 hover:bg-green-600 font-medium rounded-lg text-sm px-5 py-2.5 text-center"><i class="bi bi-plus-lg mr-1"></i> Tambah Dokumen</button>
                    </div>
                </form>

                <!-- Daftar Dokumen -->
                <h4 class="text-md font-semibold text-slate-800 mb-4">Daftar Dokumen Saat Ini</h4>
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left text-slate-500">
                        <thead class="text-xs text-slate-700 uppercase bg-slate-100">
                            <tr>
                                <th scope="col" class="px-6 py-3">Nama Dokumen</th>
                                <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['dokumen'])): ?>
                                <tr><td colspan="2" class="text-center py-4 text-slate-500">Belum ada dokumen yang diunggah.</td></tr>
                            <?php else: ?>
                                <?php foreach ($data['dokumen'] as $dok): ?>
                                <tr class="bg-white border-b hover:bg-slate-50">
                                    <th scope="row" class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap"><?= htmlspecialchars($dok['judul']); ?></th>
                                    <td class="px-6 py-4 text-center space-x-2">
                                        <button class="font-medium text-blue-600 hover:text-blue-800 p-2 edit-dokumen-btn" title="Edit"
                                            data-id="<?= $dok['id']; ?>"
                                            data-judul="<?= htmlspecialchars($dok['judul']); ?>">
                                            <i class="bi bi-pencil-square text-lg"></i>
                                        </button>
                                        <a href="<?= BASEURL; ?>admin/deleteDokumen/<?= $dok['id']; ?>" class="font-medium text-red-600 hover:text-red-800 p-2 delete-btn" title="Hapus"><i class="bi bi-trash-fill text-lg"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section: Kelola Galeri -->
        <div id="kelola-galeri" class="bg-white shadow-sm rounded-xl overflow-hidden">
            <div class="p-6 sm:p-8">
                <h3 class="text-xl font-semibold text-slate-800 mb-6 border-b pb-3">Kelola Galeri</h3>

                <!-- Form Tambah Galeri -->
                <form action="<?= BASEURL; ?>admin/uploadGaleri" method="POST" enctype="multipart/form-data" class="mb-10 p-4 bg-slate-50 rounded-lg border">
                    <h4 class="text-md font-semibold text-slate-800 mb-4">Tambah Gambar Baru ke Galeri</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Kolom Kiri: Input -->
                        <div class="space-y-4">
                            <div>
                                <label for="galeri-judul" class="block mb-2 text-sm font-medium text-slate-700">Judul Gambar</label>
                                <input type="text" id="galeri-judul" name="galeri-judul" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Contoh: Simulasi Evakuasi Bencana" required>
                            </div>
                            <div>
                                <label for="galeri-tanggal" class="block mb-2 text-sm font-medium text-slate-700">Tanggal Kegiatan</label>
                                <input type="date" id="galeri-tanggal" name="galeri-tanggal" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" required>
                            </div>
                            <div>
                                <label for="galeri-file" class="block text-sm font-medium text-gray-700 mb-2">File Gambar</label>
                                <label for="galeri-file" class="cursor-pointer bg-orange-500 text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition-all duration-300 inline-flex items-center">
                                    <i class="bi bi-upload mr-2"></i>Pilih Gambar
                                </label>
                                <input id="galeri-file" name="galeri-file" type="file" class="hidden" onchange="previewGaleriImage(event)" accept="image/png, image/jpeg, image/gif" required>
                                <p class="text-xs text-gray-500 mt-2">Syarat: Format PNG, JPG, atau GIF. Ukuran maks 10MB.</p>
                            </div>
                        </div>
                        <!-- Kolom Kanan: Preview -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Preview Gambar</label>
                            <div id="galeri-preview" class="mt-1 p-2 border-2 border-gray-300 border-dashed rounded-md h-48 flex items-center justify-center bg-white">
                                <span class="text-gray-500">Preview akan tampil di sini</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="text-white bg-green-500 hover:bg-green-600 font-medium rounded-lg text-sm px-5 py-2.5 text-center"><i class="bi bi-plus-lg mr-1"></i> Tambah ke Galeri</button>
                    </div>
                </form>

                <!-- Daftar Gambar Galeri -->
                <h4 class="text-md font-semibold text-slate-800 mb-4">Daftar Gambar di Galeri</h4>
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left text-slate-500">
                        <thead class="text-xs text-slate-700 uppercase bg-slate-100">
                            <tr>
                                <th scope="col" class="px-6 py-3">Judul Gambar</th>
                                <th scope="col" class="px-6 py-3">Tanggal</th>
                                <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['galeri'])): ?>
                                <tr><td colspan="3" class="text-center py-4 text-slate-500">Belum ada gambar di galeri.</td></tr>
                            <?php else: ?>
                                <?php foreach ($data['galeri'] as $item): ?>
                                <tr class="bg-white border-b hover:bg-slate-50">
                                    <th scope="row" class="px-6 py-4 font-medium text-slate-900"><?= htmlspecialchars($item['judul']); ?></th>
                                    <td class="px-6 py-4"><?= date('d F Y', strtotime($item['tanggal_kegiatan'])); ?></td>
                                    <td class="px-6 py-4 text-center space-x-2">
                                        <button class="font-medium text-blue-600 hover:text-blue-800 p-2 edit-galeri-btn" title="Edit"
                                            data-id="<?= $item['id']; ?>"
                                            data-judul="<?= htmlspecialchars($item['judul']); ?>"
                                            data-tanggal="<?= $item['tanggal_kegiatan']; ?>">
                                            <i class="bi bi-pencil-square text-lg"></i>
                                        </button>
                                        <a href="<?= BASEURL; ?>admin/deleteGaleri/<?= $item['id']; ?>" class="font-medium text-red-600 hover:text-red-800 p-2 delete-btn" title="Hapus"><i class="bi bi-trash-fill text-lg"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Dokumen -->
<div id="editDokumenModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-lg">
        <div class="flex justify-between items-center mb-6 border-b pb-3">
            <h3 class="text-xl font-bold text-slate-800">Edit Dokumen</h3>
            <button class="close-modal-btn text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
        </div>
        <form id="formEditDokumen" action="<?= BASEURL; ?>admin/updateDokumen" method="post" enctype="multipart/form-data">
            <input type="hidden" name="dokumen-id-edit" id="dokumen-id-edit">
            <div class="space-y-4">
                <div>
                    <label for="dokumen-judul-edit" class="block mb-2 text-sm font-medium text-slate-700">Judul Dokumen</label>
                    <input type="text" id="dokumen-judul-edit" name="dokumen-judul-edit" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" required>
                </div>
                <div>
                    <label for="dokumen-file-edit" class="block mb-2 text-sm font-medium text-slate-700">Ganti File (Opsional)</label>
                    <input type="file" id="dokumen-file-edit" name="dokumen-file-edit" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" accept=".pdf">
                </div>
            </div>
            <div class="flex justify-end space-x-4 mt-8">
                <button type="button" class="cancel-modal-btn bg-slate-200 text-slate-800 py-2 px-5 rounded-lg hover:bg-slate-300">Batal</button>
                <button type="submit" class="bg-blue-500 text-white py-2 px-5 rounded-lg hover:bg-blue-600">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Galeri -->
<div id="editGaleriModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-lg">
        <div class="flex justify-between items-center mb-6 border-b pb-3">
            <h3 class="text-xl font-bold text-slate-800">Edit Gambar Galeri</h3>
            <button class="close-modal-btn text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
        </div>
        <form id="formEditGaleri" action="<?= BASEURL; ?>admin/updateGaleri" method="post" enctype="multipart/form-data">
            <input type="hidden" name="galeri-id-edit" id="galeri-id-edit">
            <div class="space-y-4">
                <div>
                    <label for="galeri-judul-edit" class="block mb-2 text-sm font-medium text-slate-700">Judul Gambar</label>
                    <input type="text" id="galeri-judul-edit" name="galeri-judul-edit" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" required>
                </div>
                <div>
                    <label for="galeri-tanggal-edit" class="block mb-2 text-sm font-medium text-slate-700">Tanggal Kegiatan</label>
                    <input type="date" id="galeri-tanggal-edit" name="galeri-tanggal-edit" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" required>
                </div>
                <div>
                    <label for="galeri-file-edit" class="block mb-2 text-sm font-medium text-slate-700">Ganti Gambar (Opsional)</label>
                    <input type="file" id="galeri-file-edit" name="galeri-file-edit" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" accept="image/png, image/jpeg, image/gif">
                </div>
            </div>
            <div class="flex justify-end space-x-4 mt-8">
                <button type="button" class="cancel-modal-btn bg-slate-200 text-slate-800 py-2 px-5 rounded-lg hover:bg-slate-300">Batal</button>
                <button type="submit" class="bg-blue-500 text-white py-2 px-5 rounded-lg hover:bg-blue-600">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function previewGaleriImage(event) {
    const reader = new FileReader();
    const preview = document.getElementById('galeri-preview');

    reader.onload = function(){
        const img = document.createElement('img');
        img.src = reader.result;
        img.classList.add('w-full', 'h-full', 'object-contain');
        preview.innerHTML = '';
        preview.appendChild(img);
    }

    if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    } else {
        preview.innerHTML = '<span class="text-gray-500">Preview akan tampil di sini</span>';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // --- Generic Modal Logic ---
    function setupModal(modalId, openButtonsClass, formId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        const openButtons = document.querySelectorAll(openButtonsClass);
        const closeButton = modal.querySelector('.close-modal-btn');
        const cancelButton = modal.querySelector('.cancel-modal-btn');
        const form = document.getElementById(formId);

        const openModal = () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (form) form.reset();
        };

        openButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Populate form fields based on data attributes
                if (modalId === 'editDokumenModal') {
                    document.getElementById('dokumen-id-edit').value = this.dataset.id;
                    document.getElementById('dokumen-judul-edit').value = this.dataset.judul;
                } else if (modalId === 'editGaleriModal') {
                    document.getElementById('galeri-id-edit').value = this.dataset.id;
                    document.getElementById('galeri-judul-edit').value = this.dataset.judul;
                    document.getElementById('galeri-tanggal-edit').value = this.dataset.tanggal;
                }
                openModal();
            });
        });

        if (closeButton) closeButton.addEventListener('click', closeModal);
        if (cancelButton) cancelButton.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }

    // Setup Modals
    setupModal('editDokumenModal', '.edit-dokumen-btn', 'formEditDokumen');
    setupModal('editGaleriModal', '.edit-galeri-btn', 'formEditGaleri');

    // --- SweetAlert for Delete Confirmation ---
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            const itemName = this.closest('tr').querySelector('th').textContent;

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: `Data "${itemName}" akan dihapus secara permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
});
</script>