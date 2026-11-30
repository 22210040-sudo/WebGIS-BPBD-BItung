<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Galeri Kegiatan BPBD Kota Bitung</h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($data['galeri'])): ?>
                <div class="md:col-span-2 lg:col-span-3 text-center py-12 bg-slate-50 rounded-lg">
                    <i class="bi bi-images text-6xl text-slate-300"></i>
                    <h3 class="mt-4 text-xl font-semibold text-slate-500">Galeri Masih Kosong</h3>
                    <p class="text-slate-400 mt-2">Saat ini belum ada gambar yang dipublikasikan.</p>
                </div>
            <?php else: ?>
                <?php foreach ($data['galeri'] as $item): ?>
                <div class="relative group rounded-lg shadow-lg overflow-hidden">
                    <a href="<?= BASEURL; ?><?= htmlspecialchars($item['gambar_path']); ?>" class="open-lightbox" data-title="<?= htmlspecialchars($item['judul']); ?>">
                        <img src="<?= BASEURL; ?><?= htmlspecialchars($item['gambar_path']); ?>" alt="<?= htmlspecialchars($item['judul']); ?>" class="w-full h-56 object-cover transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <i class="bi bi-arrows-fullscreen text-white text-4xl"></i>
                            <p class="text-white text-sm mt-2">Lihat Gambar</p>
                        </div>
                    </a>
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 pointer-events-none">
                        <h3 class="text-white text-md font-semibold line-clamp-1">
                            <?= htmlspecialchars($item['judul']); ?>
                        </h3>
                        <p class="text-white text-xs opacity-90">
                            <?= date('d F Y', strtotime($item['tanggal_kegiatan'])); ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
