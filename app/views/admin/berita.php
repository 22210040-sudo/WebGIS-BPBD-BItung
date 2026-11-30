<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Kelola Halaman Berita</h1>
        <p class="text-slate-500 mt-1">Tambah, edit, atau hapus berita yang ditampilkan di website.</p>
    </div>

    <?php Flasher::flash(); ?>

    <!-- Form Tambah/Edit Berita -->
    <div id="form-berita" class="bg-white shadow-sm rounded-xl overflow-hidden mb-12">
        <div class="p-6 sm:p-8">
            <h3 id="form-title" class="text-xl font-semibold text-slate-800 mb-6 border-b pb-3">Tambah Berita Baru</h3>

            <form id="berita-form" action="<?= BASEURL; ?>admin/addBerita" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="berita-id">
                <div class="space-y-6">
                    <!-- Judul Berita -->
                    <div>
                        <label for="berita-judul" class="block mb-2 text-sm font-medium text-slate-700">Judul Berita</label>
                        <input type="text" id="berita-judul" name="judul" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Masukkan judul berita..." required>
                    </div>

                    <!-- Deskripsi/Isi Berita -->
                    <div>
                        <label for="berita-deskripsi" class="block mb-2 text-sm font-medium text-slate-700">Isi Berita</label>
                        <textarea id="berita-deskripsi" name="isi" rows="8" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="Tulis isi berita di sini..." required></textarea>
                    </div>

                    <!-- Unggahan Opsional -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pt-4 border-t">
                        <!-- Unggah Foto -->
                        <div>
                            <label for="berita-foto" class="block mb-2 text-sm font-medium text-slate-700">Unggah Foto (Opsional)</label>
                            <input type="file" id="berita-foto" name="gambar" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" accept="image/*">
                            <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG. Maks: 10MB.</p>
                            <div id="foto-preview-container" class="mt-2 border-2 border-dashed border-slate-300 rounded-lg p-2 h-32 flex items-center justify-center bg-slate-50 hidden">
                                <img id="foto-preview" src="#" alt="Preview Foto" class="max-h-full max-w-full object-contain">
                                <span id="foto-preview-placeholder" class="text-slate-400 text-sm">Preview Gambar</span>
                            </div>
                        </div>

                        <!-- Unggah Dokumen -->
                        <div>
                            <label for="berita-dokumen" class="block mb-2 text-sm font-medium text-slate-700">Unggah Dokumen (Opsional)</label>
                            <input type="file" id="berita-dokumen" name="dokumen" class="block w-full text-sm text-slate-500 file:mr-4-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" accept=".pdf,.doc,.docx">
                            <p class="text-xs text-slate-500 mt-1">Format: PDF, DOC, DOCX. Maks: 10MB.</p>
                            <div id="dokumen-preview-container" class="mt-2 border-2 border-dashed border-slate-300 rounded-lg p-2 h-32 flex items-center justify-center bg-slate-50 hidden">
                                <i class="bi bi-file-earmark-text text-4xl text-slate-400"></i>
                                <span id="dokumen-preview-filename" class="ml-2 text-slate-600 text-sm"></span>
                            </div>
                        </div>

                        <!-- Input Link -->
                        <div>
                            <label for="berita-link" class="block mb-2 text-sm font-medium text-slate-700">Sematkan Link (Opsional)</label>
                            <input type="url" id="berita-link" name="link" class="w-full p-3 text-slate-800 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400" placeholder="https://contoh-link.com" value="">
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Form -->
                <div class="mt-8 flex justify-end space-x-4">
                    <button type="button" id="cancel-btn" class="bg-slate-200 text-slate-800 py-2 px-5 rounded-lg hover:bg-slate-300">Batal</button>
                    <button type="submit" id="submit-btn" class="bg-green-500 text-white py-2 px-5 rounded-lg hover:bg-green-600">
                        <span id="submit-btn-text">
                            <i class="bi bi-save mr-1"></i> Simpan Berita
                        </span>
                        <span id="submit-btn-text-edit" class="hidden">
                            <i class="bi bi-save mr-1"></i> Update Berita
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Berita -->
    <div id="daftar-berita" class="bg-white shadow-sm rounded-xl overflow-hidden">
        <div class="p-6 sm:p-8">
            <h3 class="text-xl font-semibold text-slate-800 mb-6">Daftar Berita</h3>

            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left text-slate-500">
                    <thead class="text-xs text-slate-700 uppercase bg-slate-100">
                        <tr>
                            <th scope="col" class="px-6 py-3">Tanggal</th>
                            <th scope="col" class="px-6 py-3">Judul</th>
                            <th scope="col" class="px-6 py-3">Deskripsi</th>
                            <th scope="col" class="px-6 py-3 text-center">Lampiran</th>
                            <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['berita'])): ?>
                            <tr>
                                <td colspan="5" class="text-center py-10 text-slate-500">
                                    <i class="bi bi-newspaper text-4xl"></i>
                                    <p class="mt-2">Belum ada berita yang dipublikasikan.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data['berita'] as $item): ?>
                            <tr class="bg-white border-b hover:bg-slate-50">
                                <td class="px-6 py-4"><?= date('d M Y', strtotime($item['created_at'])); ?></td>
                                <th scope="row" class="px-6 py-4 font-medium text-slate-900"><?= htmlspecialchars($item['judul']); ?></th>
                                <td class="px-6 py-4">
                                    <p class="line-clamp-2 max-w-xs"><?= htmlspecialchars($item['isi']); ?></p>
                                </td>
                                <td class="px-6 py-4 text-center space-x-3">
                                    <?php if (!empty($item['gambar_path'])): ?>
                                        <i class="bi bi-image text-green-500 text-lg" title="Ada Foto"></i>
                                    <?php endif; ?>
                                    <?php if (!empty($item['dokumen_path'])): ?>
                                        <i class="bi bi-file-earmark-text text-blue-500 text-lg" title="Ada Dokumen"></i>
                                    <?php endif; ?>
                                    <?php if (!empty($item['link'])): ?>
                                        <i class="bi bi-link-45deg text-orange-500 text-lg" title="Ada Link"></i>
                                    <?php endif; ?>
                                    <?php if (empty($item['gambar_path']) && empty($item['dokumen_path']) && empty($item['link'])): ?>
                                        <span class="text-slate-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center space-x-2">
                                    <button class="font-medium text-blue-600 hover:text-blue-800 p-2 edit-btn" title="Edit" data-id="<?= $item['id']; ?>"><i class="bi bi-pencil-square text-lg"></i></button>
                                    <a href="<?= BASEURL; ?>admin/deleteBerita/<?= $item['id']; ?>" class="font-medium text-red-600 hover:text-red-800 p-2 delete-btn" title="Hapus"><i class="bi bi-trash-fill text-lg"></i></a>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Logic untuk Hapus Berita ---
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            const itemName = this.closest('tr').querySelector('th').textContent;

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: `Berita "${itemName}" akan dihapus secara permanen!`,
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

    // --- Logic untuk Edit Berita ---
    const form = document.getElementById('berita-form');
    const formTitle = document.getElementById('form-title');
    const beritaIdInput = document.getElementById('berita-id');
    const judulInput = document.getElementById('berita-judul');
    const isiInput = document.getElementById('berita-deskripsi');
    const linkInput = document.getElementById('berita-link');
    const submitBtn = document.getElementById('submit-btn');
    const submitBtnText = document.getElementById('submit-btn-text');
    const submitBtnTextEdit = document.getElementById('submit-btn-text-edit');
    const cancelBtn = document.getElementById('cancel-btn');

    const editButtons = document.querySelectorAll('.edit-btn');

    // --- Preview Elements ---
    const fotoInput = document.getElementById('berita-foto');
    const fotoPreviewContainer = document.getElementById('foto-preview-container');
    const fotoPreview = document.getElementById('foto-preview');
    const fotoPreviewPlaceholder = document.getElementById('foto-preview-placeholder');
    const dokumenInput = document.getElementById('berita-dokumen');
    const dokumenPreviewContainer = document.getElementById('dokumen-preview-container');
    const dokumenPreviewFilename = document.getElementById('dokumen-preview-filename');


    function resetForm() {
        form.action = '<?= BASEURL; ?>admin/addBerita';
        form.reset();
        beritaIdInput.value = '';
        formTitle.textContent = 'Tambah Berita Baru';
        
        submitBtn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
        submitBtn.classList.add('bg-green-500', 'hover:bg-green-600');
        submitBtnText.classList.remove('hidden');
        submitBtnTextEdit.classList.add('hidden');
        
        cancelBtn.textContent = 'Batal';

        fotoPreviewContainer.classList.add('hidden');
        dokumenPreviewContainer.classList.add('hidden');
        fotoPreview.src = '#';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    editButtons.forEach(button => {
        button.addEventListener('click', async function() {
            const id = this.dataset.id;
            
            try {
                const response = await fetch(`<?= BASEURL; ?>admin/getBeritaByIdJson/${id}`);
                const data = await response.json();

                form.action = '<?= BASEURL; ?>admin/updateBerita';
                beritaIdInput.value = data.id;
                judulInput.value = data.judul;
                isiInput.value = data.isi;
                linkInput.value = data.link || '';

                // Reset semua preview sebelum menampilkan yang baru
                fotoPreviewContainer.classList.add('hidden');
                dokumenPreviewContainer.classList.add('hidden');
                fotoPreview.src = '#';

                // Tampilkan file yang sudah ada
                if (data.gambar_path) {
                    fotoPreview.src = `<?= BASEURL; ?>${data.gambar_path}`;
                    fotoPreviewPlaceholder.classList.add('hidden');
                    fotoPreviewContainer.classList.remove('hidden');
                }
                if (data.dokumen_path) {
                    dokumenPreviewFilename.textContent = data.dokumen_path.split('/').pop();
                    dokumenPreviewContainer.classList.remove('hidden');
                }

                formTitle.textContent = 'Edit Berita: ' + data.judul;
                submitBtn.classList.remove('bg-green-500', 'hover:bg-green-600');
                submitBtn.classList.add('bg-blue-500', 'hover:bg-blue-600');
                submitBtnText.classList.add('hidden');
                submitBtnTextEdit.classList.remove('hidden');
                cancelBtn.textContent = 'Batal Edit';

                document.getElementById('form-berita').scrollIntoView({ behavior: 'smooth' });
            } catch (error) {
                console.error('Gagal mengambil data berita:', error);
                Swal.fire('Error', 'Gagal memuat data untuk diedit.', 'error');
            }
        });
    });

    cancelBtn.addEventListener('click', resetForm);

    // --- Logic untuk Preview File ---
    fotoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                fotoPreview.src = event.target.result;
                fotoPreviewPlaceholder.classList.add('hidden');
                fotoPreviewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            fotoPreviewContainer.classList.add('hidden');
            fotoPreviewPlaceholder.classList.remove('hidden');
        }
    });

    dokumenInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            dokumenPreviewFilename.textContent = file.name;
            dokumenPreviewContainer.classList.remove('hidden');
        } else {
            dokumenPreviewContainer.classList.add('hidden');
        }
    });
});
</script>