<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center"><?= $data['judul']; ?></h1>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="p-8">
                <?php if (strpos($data['profil_pimpinan']['nama'], 'Belum Tersedia') !== false): ?>
                    <div class="text-center py-12">
                        <i class="bi bi-person-x-fill text-6xl text-slate-300"></i>
                        <h3 class="mt-4 text-2xl font-semibold text-slate-600"><?= htmlspecialchars($data['profil_pimpinan']['nama']); ?></h3>
                        <p class="text-slate-400 mt-2">Silakan perbarui data melalui panel admin.</p>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col md:flex-row items-center md:items-start">
                        <!-- Gambar di sebelah kiri -->
                        <div class="flex-shrink-0 mb-6 md:mb-0 md:mr-8">
                            <div class="relative w-64 h-80 overflow-hidden rounded-lg shadow-md">
                                <?php 
                                    $foto_url = isset($data['profil_pimpinan']['foto']) && !empty($data['profil_pimpinan']['foto']) && file_exists($data['profil_pimpinan']['foto']) ? BASEURL . '/' . htmlspecialchars($data['profil_pimpinan']['foto']) : 'https://via.placeholder.com/300x400.png?text=Foto+Pimpinan';
                                ?>
                                <img src="<?= $foto_url; ?>" alt="<?= htmlspecialchars($data['profil_pimpinan']['nama']); ?>" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <!-- Nama, Jabatan, dan Deskripsi di sebelah kanan -->
                        <div class="flex-1 text-center md:text-left">
                            <h3 class="text-3xl font-semibold text-gray-800 mb-3">
                                <?= htmlspecialchars($data['profil_pimpinan']['nama']); ?>
                            </h3>
                            <p class="text-orange-600 font-medium text-xl mb-6">
                                <?= htmlspecialchars($data['profil_pimpinan']['jabatan']); ?>
                            </p>
                            <p class="text-gray-600 leading-relaxed text-lg">
                                <?= nl2br(htmlspecialchars($data['profil_pimpinan']['deskripsi'])); ?>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
