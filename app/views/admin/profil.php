<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Kelola Halaman Profil</h1>
        <p class="text-slate-500 mt-1">Ubah konten yang ditampilkan pada halaman profil website.</p>
    </div>

    <?php Flasher::flash(); ?>

    <div class="space-y-10">
        <!-- Section: Tentang Kami -->
        <form id="tentang-kami" action="<?= BASEURL; ?>admin/updateTentangKami" method="POST" class="bg-white shadow-sm rounded-xl overflow-hidden">
            <div class="p-6 sm:p-8">
                <h3 class="text-xl font-semibold text-slate-800 mb-6">Konten Tentang Kami</h3>
                
                <!-- Deskripsi Section -->
                <div class="mb-6">
                    <label for="deskripsi" class="block mb-2 text-sm font-medium text-slate-700">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="6" class="w-full p-3 text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-colors" placeholder="Tuliskan deskripsi singkat tentang BPBD Kota Bitung..."><?= isset($data['tentang_kami']['deskripsi']) ? htmlspecialchars($data['tentang_kami']['deskripsi']) : ''; ?></textarea>
                </div>

                <!-- Visi Section -->
                <div class="mb-6">
                    <label for="visi" class="block mb-2 text-sm font-medium text-slate-700">Visi</label>
                    <textarea id="visi" name="visi" rows="3" class="w-full p-3 text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-colors" placeholder="Tuliskan visi BPBD..."><?= isset($data['tentang_kami']['visi']) ? htmlspecialchars($data['tentang_kami']['visi']) : ''; ?></textarea>
                </div>

                <!-- Misi Section -->
                <div class="mb-6">
                    <label class="block mb-2 text-sm font-medium text-slate-700">Misi</label>
                    <div id="misi-container" class="space-y-3">
                        <?php 
                        $misi_list = isset($data['tentang_kami']['misi']) && is_array($data['tentang_kami']['misi']) ? $data['tentang_kami']['misi'] : [];
                        if (!empty($misi_list)): ?>
                            <?php foreach ($misi_list as $misi_item): ?>
                                <div class="flex items-center space-x-3">
                                    <input type="text" name="misi[]" class="w-full p-3 text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-colors" value="<?= htmlspecialchars($misi_item); ?>" placeholder="Poin misi...">
                                    <button type="button" class="remove-misi-btn text-slate-400 hover:text-red-500 p-2 transition-colors">
                                        <i class="bi bi-trash-fill text-lg"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="flex items-center space-x-3">
                                <input type="text" name="misi[]" class="w-full p-3 text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-colors" placeholder="Poin misi...">
                                <button type="button" class="remove-misi-btn text-slate-400 hover:text-red-500 p-2 transition-colors">
                                    <i class="bi bi-trash-fill text-lg"></i>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" id="add-misi-btn" class="mt-3 text-sm text-orange-600 hover:text-orange-700 font-semibold flex items-center">
                        <i class="bi bi-plus-circle-fill mr-2"></i>
                        Tambah Misi
                    </button>
                </div>
            </div>

            <!-- Form Footer -->
            <div class="bg-slate-50 px-6 py-4 flex justify-end">
                <button type="submit" class="text-white bg-orange-500 hover:bg-orange-600 focus:ring-4 focus:outline-none focus:ring-orange-300 font-medium rounded-lg text-sm px-6 py-2.5 text-center transition-colors duration-300">
                    Simpan Perubahan
                </button>
            </div>
        </form>

        <!-- Section: Struktur Organisasi -->
        <div id="struktur-organisasi" class="bg-white shadow-sm rounded-xl overflow-hidden">
            <div class="p-6 sm:p-8">
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Kelola Struktur Organisasi</h3>
                <p class="text-sm text-slate-500 mb-8">Kelola gambar bagan dan daftar jabatan struktural.</p>

                <!-- Part 1: Bagan Struktur Organisasi -->
                <form action="<?= BASEURL; ?>admin/updateStrukturImage" method="POST" enctype="multipart/form-data">
                    <h4 class="text-lg font-semibold text-slate-700 mb-4 border-b pb-2">Bagan Struktur Organisasi</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Upload Form -->
                        <div class="space-y-4">
                            <div>
                                <label for="struktur-image-upload" class="block mb-2 text-sm font-medium text-slate-700">File Gambar Struktur</label>
                                <label for="struktur-image-upload" class="cursor-pointer bg-white border border-slate-300 text-slate-700 py-2 px-4 rounded-lg hover:bg-slate-50 transition-colors duration-300 inline-flex items-center">
                                    <i class="bi bi-upload mr-2"></i>Pilih Gambar
                                </label>
                                <input id="struktur-image-upload" name="struktur-image" type="file" class="hidden" accept="image/png, image/jpeg">
                                <p class="text-xs text-slate-500 mt-2">Syarat: Format PNG atau JPG. Ukuran maksimal 10MB.</p>
                            </div>

                            <div class="flex justify-start pt-2">
                                <button type="submit" class="text-white bg-orange-500 hover:bg-orange-600 focus:ring-4 focus:outline-none focus:ring-orange-300 font-medium rounded-lg text-sm px-6 py-2.5 text-center transition-colors duration-300">
                                    Simpan Gambar Struktur
                                </button>
                            </div>
                        </div>
                        <!-- Image Preview -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-slate-700">Preview Gambar</label>
                            <div class="relative group mt-1 border border-slate-300 rounded-lg h-64 bg-slate-50 overflow-hidden">
                                <div id="struktur-preview-container" class="w-full h-full flex items-center justify-center p-2">
                                    <?php if (isset($data['struktur_organisasi']['gambar']) && !empty($data['struktur_organisasi']['gambar'])): ?>
                                        <img src="<?= BASEURL; ?>/<?= htmlspecialchars($data['struktur_organisasi']['gambar']); ?>" alt="Preview Struktur Organisasi" class="max-h-full max-w-full object-contain">
                                    <?php else: ?>
                                        <span class="text-slate-400 text-sm">Preview akan tampil di sini</span>
                                    <?php endif; ?>
                                </div>
                                <?php if (isset($data['struktur_organisasi']['gambar']) && !empty($data['struktur_organisasi']['gambar'])): ?>
                                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <a href="<?= BASEURL; ?>admin/deleteStrukturImage" class="delete-struktur-image text-white hover:text-red-500 transition-colors duration-200" title="Hapus Gambar">
                                            <i class="bi bi-trash-fill text-3xl"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Part 2: Jabatan Struktural -->
                <div class="mt-12">
                    <h4 class="text-lg font-semibold text-slate-700 mb-4 border-b pb-2">Jabatan Struktural</h4>
                    <form action="<?= BASEURL; ?>admin/addJabatan" method="POST" class="mb-8 p-4 bg-slate-50 rounded-lg border">
                        <h5 class="text-md font-semibold text-slate-800 mb-4">Tambah Jabatan Baru</h5>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end">
                            <div>
                                <label for="jabatan-nama" class="block mb-2 text-sm font-medium text-slate-700">Nama Pejabat</label>
                                <input type="text" id="jabatan-nama" name="jabatan-nama" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Contoh: Dr. Ahmad Surya, M.Si">
                            </div>
                            <div>
                                <label for="jabatan-posisi" class="block mb-2 text-sm font-medium text-slate-700">Posisi Jabatan</label>
                                <input type="text" id="jabatan-posisi" name="jabatan-posisi" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Contoh: Kepala BPBD">
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="text-white bg-green-500 hover:bg-green-600 font-medium rounded-lg text-sm px-5 py-2.5 text-center"><i class="bi bi-plus-lg mr-1"></i> Tambah Jabatan</button>
                        </div>
                    </form>

                    <h5 class="text-md font-semibold text-slate-800 mb-4">Daftar Jabatan Saat Ini</h5>
                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-slate-500">
                            <thead class="text-xs text-slate-700 uppercase bg-slate-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Nama</th>
                                    <th scope="col" class="px-6 py-3">Jabatan</th>
                                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($data['struktur_organisasi']['jabatan']) && !empty($data['struktur_organisasi']['jabatan'])): ?>
                                    <?php foreach ($data['struktur_organisasi']['jabatan'] as $jabatan): ?>
                                        <tr class="bg-white border-b hover:bg-slate-50">
                                            <th scope="row" class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap"><?= htmlspecialchars($jabatan['nama']); ?></th>
                                            <td class="px-6 py-4"><?= htmlspecialchars($jabatan['posisi']); ?></td>
                                            <td class="px-6 py-4 text-center">
                                                <button
                                                   class="font-medium text-blue-600 hover:text-blue-800 p-2 edit-jabatan-btn" 
                                                   title="Edit"
                                                   data-id="<?= $jabatan['id']; ?>"
                                                   data-nama="<?= htmlspecialchars($jabatan['nama']); ?>"
                                                   data-posisi="<?= htmlspecialchars($jabatan['posisi']); ?>">
                                                    <i class="bi bi-pencil-square text-lg"></i>
                                                </button>
                                                <a href="<?= BASEURL; ?>admin/deleteJabatan/<?= $jabatan['id']; ?>" class="font-medium text-red-600 hover:text-red-800 p-2 delete-jabatan" title="Hapus"><i class="bi bi-trash-fill text-lg"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr class="bg-white border-b"><td colspan="3" class="px-6 py-4 text-center text-slate-500">Belum ada data jabatan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Profil Pimpinan -->
        <div id="profil-pimpinan" class="bg-white shadow-sm rounded-xl overflow-hidden">
             <div class="p-6 sm:p-8">
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Kelola Profil Pimpinan</h3>
                <p class="text-sm text-slate-500 mb-8">Kelola profil pimpinan yang akan ditampilkan di halaman depan.</p>

                <form action="<?= BASEURL; ?>admin/updateProfilPimpinan" method="POST" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                        <!-- Kolom Kiri: Form Edit -->
                        <div class="p-4 bg-slate-50 rounded-lg border space-y-6">
                            <h5 class="text-md font-semibold text-slate-800">Edit Data Pimpinan</h5>
                            <div>
                                <label for="pimpinan-nama" class="block mb-2 text-sm font-medium text-slate-700">Nama Pimpinan</label> 
                                <input type="text" id="pimpinan-nama" name="pimpinan-nama" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Contoh: Dr. Ahmad Surya, M.Si" value="<?= isset($data['profil_pimpinan']['nama']) ? htmlspecialchars($data['profil_pimpinan']['nama']) : ''; ?>">
                            </div>
                            <div>
                                <label for="pimpinan-jabatan" class="block mb-2 text-sm font-medium text-slate-700">Jabatan</label>
                                <input type="text" id="pimpinan-jabatan" name="pimpinan-jabatan" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Contoh: Kepala BPBD Kota Bitung" value="<?= isset($data['profil_pimpinan']['jabatan']) ? htmlspecialchars($data['profil_pimpinan']['jabatan']) : ''; ?>">
                            </div>
                            <div>
                                <label for="pimpinan-deskripsi" class="block mb-2 text-sm font-medium text-slate-700">Deskripsi</label>
                                <textarea id="pimpinan-deskripsi" name="pimpinan-deskripsi" rows="4" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Tuliskan deskripsi singkat pimpinan..."><?= isset($data['profil_pimpinan']['deskripsi']) ? htmlspecialchars($data['profil_pimpinan']['deskripsi']) : ''; ?></textarea>
                            </div>
                            <div>
                                <label for="pimpinan-foto" class="block mb-2 text-sm font-medium text-slate-700">Ubah Foto</label>
                                <input type="file" id="pimpinan-foto" name="pimpinan-foto" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" accept="image/png, image/jpeg">
                            </div>
                            <div class="flex justify-end pt-2">
                                <button type="submit" class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                    <i class="bi bi-save mr-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Preview Card -->
                        <div>
                            <h5 class="text-md font-semibold text-slate-800 mb-4">Preview Profil Pimpinan</h5>
                            <div class="bg-white rounded-lg shadow-lg overflow-hidden max-w-sm mx-auto hover:shadow-xl transition-shadow duration-300">
                                <div class="relative w-full h-80 overflow-hidden">
                                    <?php 
                                        $pimpinan_foto = isset($data['profil_pimpinan']['foto']) && !empty($data['profil_pimpinan']['foto']) 
                                            ? BASEURL . '/' . htmlspecialchars($data['profil_pimpinan']['foto']) 
                                            : 'https://via.placeholder.com/300x400';
                                    ?>
                                    <img id="pimpinan-preview-img" class="w-full h-full object-cover" src="<?= $pimpinan_foto; ?>" alt="Foto Pimpinan">
                                </div>
                                <div class="p-6 text-center">
                                    <h3 id="pimpinan-preview-nama" class="text-2xl font-semibold text-slate-800 mb-1">
                                        <?= isset($data['profil_pimpinan']['nama']) ? htmlspecialchars($data['profil_pimpinan']['nama']) : 'Nama Pimpinan'; ?>
                                    </h3>
                                    <p id="pimpinan-preview-jabatan" class="text-orange-600 font-medium text-lg mb-4">
                                        <?= isset($data['profil_pimpinan']['jabatan']) ? htmlspecialchars($data['profil_pimpinan']['jabatan']) : 'Jabatan'; ?>
                                    </p>
                                    <p id="pimpinan-preview-deskripsi" class="text-slate-600 leading-relaxed text-sm">
                                        <?= isset($data['profil_pimpinan']['deskripsi']) ? htmlspecialchars($data['profil_pimpinan']['deskripsi']) : 'Deskripsi singkat pimpinan...'; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- Modal Edit Jabatan -->
<div id="editJabatanModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-lg transform transition-all -translate-y-12">
        <div class="flex justify-between items-center mb-6 border-b pb-3">
            <h3 class="text-xl font-bold text-slate-800">Edit Jabatan Struktural</h3>
            <button id="closeEditJabatanModal" class="text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
        </div>
        <form id="formEditJabatan" action="<?= BASEURL; ?>admin/updateJabatan" method="post">
            <input type="hidden" name="jabatan-id-edit" id="jabatan-id-edit">
            
            <div class="space-y-4">
                <div>
                    <label for="jabatan-nama-edit" class="block mb-2 text-sm font-medium text-slate-700">Nama Pejabat</label>
                    <input type="text" id="jabatan-nama-edit" name="jabatan-nama-edit" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Contoh: Dr. Ahmad Surya, M.Si">
                </div>
                <div>
                    <label for="jabatan-posisi-edit" class="block mb-2 text-sm font-medium text-slate-700">Posisi Jabatan</label>
                    <input type="text" id="jabatan-posisi-edit" name="jabatan-posisi-edit" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Contoh: Kepala BPBD">
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <button type="button" id="cancelEditJabatanModal" class="bg-slate-200 text-slate-800 py-2 px-5 rounded-lg hover:bg-slate-300 transition-colors">Batal</button>
                <button type="submit" class="bg-blue-500 text-white py-2 px-5 rounded-lg hover:bg-blue-600 transition-colors">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Script untuk Preview Gambar Struktur Organisasi ---
    const strukturImageUpload = document.getElementById('struktur-image-upload');
    const strukturPreviewContainer = document.getElementById('struktur-preview-container');

    if (strukturImageUpload) {
        strukturImageUpload.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    strukturPreviewContainer.innerHTML = `<img src="${e.target.result}" alt="Preview Struktur Organisasi" class="max-h-full max-w-full object-contain">`;
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // --- Script untuk Preview Profil Pimpinan ---
    const pimpinanNamaInput = document.getElementById('pimpinan-nama');
    const pimpinanJabatanInput = document.getElementById('pimpinan-jabatan');
    const pimpinanDeskripsiInput = document.getElementById('pimpinan-deskripsi');
    const pimpinanFotoInput = document.getElementById('pimpinan-foto');

    const pimpinanPreviewNama = document.getElementById('pimpinan-preview-nama');
    const pimpinanPreviewJabatan = document.getElementById('pimpinan-preview-jabatan');
    const pimpinanPreviewImg = document.getElementById('pimpinan-preview-img');
    const pimpinanPreviewDeskripsi = document.getElementById('pimpinan-preview-deskripsi');

    if (pimpinanNamaInput && pimpinanJabatanInput && pimpinanFotoInput) {
        pimpinanNamaInput.addEventListener('input', function() {
            pimpinanPreviewNama.textContent = this.value || 'Nama Pimpinan';
        });

        pimpinanJabatanInput.addEventListener('input', function() {
            pimpinanPreviewJabatan.textContent = this.value || 'Jabatan';
        });

        pimpinanDeskripsiInput.addEventListener('input', function() {
            pimpinanPreviewDeskripsi.textContent = this.value || 'Deskripsi singkat pimpinan...';
        });

        pimpinanFotoInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                pimpinanPreviewImg.src = URL.createObjectURL(file);
            }
        });
    }

    // --- Script untuk konfirmasi hapus gambar struktur ---
    const deleteStrukturImageBtn = document.querySelector('.delete-struktur-image');
    if (deleteStrukturImageBtn) {
        deleteStrukturImageBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Gambar struktur organisasi akan dihapus!",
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
    }

    // --- Script untuk konfirmasi hapus jabatan ---
    const deleteJabatanButtons = document.querySelectorAll('.delete-jabatan');
    deleteJabatanButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const href = this.getAttribute('href');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Jabatan ini akan dihapus secara permanen!",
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
            })
        });
    });

    // --- Script untuk Modal Edit Jabatan ---
    const editJabatanModal = document.getElementById('editJabatanModal');
    const modalContainer = editJabatanModal.querySelector('.transform');
    const closeEditJabatanModalBtn = document.getElementById('closeEditJabatanModal');
    const cancelEditJabatanModalBtn = document.getElementById('cancelEditJabatanModal');
    const editJabatanButtons = document.querySelectorAll('.edit-jabatan-btn');

    const jabatanIdInput = document.getElementById('jabatan-id-edit');
    const jabatanNamaInput = document.getElementById('jabatan-nama-edit');
    const jabatanPosisiInput = document.getElementById('jabatan-posisi-edit');

    // Fungsi untuk membuka modal
    const openModal = () => {
        editJabatanModal.classList.remove('hidden');
        editJabatanModal.classList.add('flex');
        setTimeout(() => {
            modalContainer.classList.remove('-translate-y-12');
        }, 50);
    };

    // Fungsi untuk menutup modal
    const closeModal = () => {
        modalContainer.classList.add('-translate-y-12');
        setTimeout(() => {
            editJabatanModal.classList.add('hidden');
            editJabatanModal.classList.remove('flex');
        }, 300);
    };

    // Event listener untuk tombol edit di setiap baris tabel
    editJabatanButtons.forEach(button => {
        button.addEventListener('click', function() {
            
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            const posisi = this.dataset.posisi;

            jabatanIdInput.value = id;
            jabatanNamaInput.value = nama;
            jabatanPosisiInput.value = posisi;

            openModal();
        });
    });

    // Event listener untuk tombol close dan cancel
    closeEditJabatanModalBtn.addEventListener('click', closeModal);
    cancelEditJabatanModalBtn.addEventListener('click', closeModal);
    editJabatanModal.addEventListener('click', (e) => {
        if (e.target === editJabatanModal) closeModal();
    });
});
</script>