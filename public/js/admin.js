document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('editCarouselModal');
    // Guard Clause: Pastikan modal ada di halaman ini sebelum menjalankan sisa skrip
    if (!modal) {
        return;
    }

    const closeModalBtn = document.getElementById('closeModal');
    const cancelModalBtn = document.getElementById('cancelModal');
    const editButtons = document.querySelectorAll('.tampilModalUbah');

    const carouselIdInput = document.getElementById('carouselId');
    const currentImage = document.getElementById('current-image');
    const editFileUpload = document.getElementById('edit-file-upload');
    const editFileName = document.getElementById('edit-file-name');
    const editImagePreview = document.getElementById('edit-image-preview');

    // Tampilkan modal saat tombol edit diklik
    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const path = this.dataset.path;

            carouselIdInput.value = id;
            currentImage.src = path;
            
            // Reset form
            editFileUpload.value = '';
            editFileName.textContent = 'Tidak ada file baru yang dipilih.';
            
            // Pastikan preview gambar lama yang ditampilkan, bukan sisa preview baru
            const existingImg = editImagePreview.querySelector('img');
            if (existingImg) {
                existingImg.src = path;
            } else {
                 editImagePreview.innerHTML = `<img id="current-image" src="${path}" alt="Preview" class="w-full h-full object-contain">`;
            }


            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    // Fungsi untuk menutup modal
    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    closeModalBtn.addEventListener('click', closeModal);
    cancelModalBtn.addEventListener('click', closeModal);
    
    // Tutup modal jika klik di luar area modal
    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Preview gambar baru saat dipilih
    editFileUpload.addEventListener('change', function(event) {
        const reader = new FileReader();
        
        reader.onload = function(){
            currentImage.src = reader.result;
        }

        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
            editFileName.textContent = event.target.files[0].name;
        } else {
            // Jika pemilihan file dibatalkan, jangan lakukan apa-apa, tetap tampilkan gambar lama
            editFileName.textContent = 'Tidak ada file baru yang dipilih.';
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const misiContainer = document.getElementById('misi-container');
    const addMisiBtn = document.getElementById('add-misi-btn');
    const tentangKamiForm = document.getElementById('tentang-kami');

    // Guard Clause: Pastikan elemen-elemen ini ada sebelum melanjutkan
    if (!misiContainer || !addMisiBtn || !tentangKamiForm) {
        return;
    }

    // Fungsi untuk menambah field misi baru
    addMisiBtn.addEventListener('click', function() {
        const newMisiField = document.createElement('div');
        newMisiField.className = 'flex items-center space-x-3';
        newMisiField.innerHTML = `
            <input type="text" name="misi[]" class="w-full p-3 text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-colors" placeholder="Poin misi baru...">
            <button type="button" class="remove-misi-btn text-slate-400 hover:text-red-500 p-2 transition-colors">
                <i class="bi bi-trash-fill text-lg"></i>
            </button>
        `;
        misiContainer.appendChild(newMisiField);
    });

    // Event delegation untuk menghapus field misi
    misiContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-misi-btn')) {
            e.target.closest('.flex.items-center.space-x-3').remove();
        }
    });

    // SweetAlert konfirmasi sebelum submit form
    tentangKamiForm.addEventListener('submit', function(event) {
        event.preventDefault();
        Swal.fire({
            title: 'Simpan perubahan?',
            text: "Pastikan semua data sudah benar sebelum menyimpan.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                tentangKamiForm.submit();
            }
        });
    });
});