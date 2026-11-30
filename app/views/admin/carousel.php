<div class="bg-white p-8 rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold mb-6">Kelola Carousel</h2>

    <?php Flasher::flash(); ?>

    <!-- Form untuk menambah atau mengubah gambar carousel -->
    <form action="<?= BASEURL; ?>admin/uploadCarousel" method="POST" enctype="multipart/form-data" class="mb-8">
        <div class="flex items-center space-x-6">
            <!-- Kolom untuk input file dan deskripsi -->
            <div class="flex-1">
                <label for="file-upload" class="block text-sm font-medium text-gray-700 mb-2">File Gambar</label>
                <div class="flex items-center space-x-4">
                    <label for="file-upload" class="cursor-pointer bg-orange-500 text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition-all duration-300">
                        <i class="bi bi-upload mr-2"></i>Pilih Gambar
                    </label>
                    <input id="file-upload" name="file-upload" type="file" class="hidden" onchange="previewImage(event)">
                    <p id="file-name" class="text-sm text-gray-500">Tidak ada file yang dipilih.</p>
                </div>
                <p class="text-xs text-gray-500 mt-2">Syarat: Format PNG, JPG, atau GIF. Ukuran maksimal 10MB.</p>
            </div>

            <!-- Kolom untuk preview gambar -->
            <div class="w-1/3">
                <label class="block text-sm font-medium text-gray-700 mb-2">Preview</label>
                <div id="image-preview" class="mt-1 p-2 border-2 border-gray-300 border-dashed rounded-md h-48 flex items-center justify-center">
                    <span class="text-gray-500">Tidak ada gambar</span>
                </div>
            </div>
        </div>

        <div class="mt-6 text-right">
            <button type="submit" class="bg-green-500 text-white py-2 px-6 rounded-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-300">
                <i class="bi bi-save mr-2"></i>Simpan ke Carousel
            </button>
        </div>
    </form>

    <!-- Daftar gambar carousel yang sudah ada -->
    <h3 class="text-xl font-bold mb-4">Gambar Carousel Saat Ini</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($data['carousel'] as $image) : ?>
            <div class="relative group rounded-lg overflow-hidden shadow-md">
                <img src="<?= BASEURL . $image['image_path']; ?>" alt="Carousel Image" class="w-full h-48 object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="flex space-x-4">
                        <button data-id="<?= $image['id']; ?>" data-path="<?= BASEURL . $image['image_path']; ?>" class="tampilModalUbah text-white hover:text-blue-500 transition-colors duration-200"><i class="bi bi-pencil-square text-2xl"></i></button>
                        <a href="<?= BASEURL; ?>admin/deleteCarousel/<?= $image['id']; ?>" class="delete-carousel text-white hover:text-red-500 transition-colors duration-200"><i class="bi bi-trash-fill text-2xl"></i></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal Edit Carousel -->
<div id="editCarouselModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-md">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold">Edit Gambar Carousel</h3>
            <button id="closeModal" class="text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
        </div>
        <form id="formUbahCarousel" action="<?= BASEURL; ?>admin/editCarousel" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" id="carouselId">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Preview Gambar Saat Ini</label>
                <div id="edit-image-preview" class="mt-1 p-2 border-2 border-gray-300 border-dashed rounded-md h-48 flex items-center justify-center">
                    <img id="current-image" src="" alt="Preview" class="w-full h-full object-contain">
                </div>
            </div>

            <div class="mb-6">
                <label for="edit-file-upload" class="block text-sm font-medium text-gray-700 mb-2">Unggah Gambar Baru (Opsional)</label>
                <label for="edit-file-upload" class="cursor-pointer bg-orange-500 text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition-all duration-300">
                    <i class="bi bi-upload mr-2"></i>Pilih Gambar Baru
                </label>
                <input id="edit-file-upload" name="new-image" type="file" class="hidden">
                <p id="edit-file-name" class="text-sm text-gray-500 mt-2">Tidak ada file baru yang dipilih.</p>
            </div>

            <div class="flex justify-end space-x-4">
                <button type="button" id="cancelModal" class="bg-gray-300 text-gray-800 py-2 px-6 rounded-lg hover:bg-gray-400">Batal</button>
                <button type="submit" class="bg-blue-500 text-white py-2 px-6 rounded-lg hover:bg-blue-600">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function previewImage(event) {
    const reader = new FileReader();
    const preview = document.getElementById('image-preview');
    const fileName = document.getElementById('file-name');

    reader.onload = function(){
        const img = document.createElement('img');
        img.src = reader.result;
        img.classList.add('w-full', 'h-full', 'object-contain');
        preview.innerHTML = '';
        preview.appendChild(img);
    }

    if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
        fileName.textContent = event.target.files[0].name;
    } else {
        preview.innerHTML = '<span class="text-gray-500">Tidak ada gambar</span>';
        fileName.textContent = 'Tidak ada file yang dipilih.';
    }
}

const deleteButtons = document.querySelectorAll('.delete-carousel');
deleteButtons.forEach(button => {
    button.addEventListener('click', function (e) {
        e.preventDefault();
        const href = this.getAttribute('href');

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Gambar carousel akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        })
    });
});
</script>