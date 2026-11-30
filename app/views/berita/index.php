<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Berita BPBD Kota Bitung</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($data['berita'])): ?>
                <div class="md:col-span-2 lg:col-span-3 text-center py-12 bg-slate-50 rounded-lg">
                    <i class="bi bi-newspaper text-6xl text-slate-300"></i>
                    <h3 class="mt-4 text-xl font-semibold text-slate-500">Belum Ada Berita</h3>
                    <p class="text-slate-400 mt-2">Saat ini belum ada berita yang dipublikasikan.</p>
                </div>
            <?php else: ?>
                <?php foreach ($data['berita'] as $berita): ?>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col hover:shadow-xl transition-all duration-300">
                        <a href="<?= BASEURL; ?>berita/detail/<?= $berita['id']; ?>" class="block">
                            <?php if (!empty($berita['gambar_path'])): ?>
                                <img class="h-48 w-full object-cover" src="<?= BASEURL . htmlspecialchars($berita['gambar_path']); ?>" alt="<?= htmlspecialchars($berita['judul']); ?>">
                            <?php else: ?>
                                <div class="h-48 w-full bg-slate-100 flex items-center justify-center">
                                    <img src="<?= BASEURL; ?>/img/bpbd.jpg" alt="Logo BPBD" class="w-20 h-20 object-contain opacity-50">
                                </div>
                            <?php endif; ?>
                        </a>
                        <div class="p-5 flex flex-col flex-grow">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2 hover:text-orange-600 transition-colors duration-200 flex-grow">
                                <a href="<?= BASEURL; ?>berita/detail/<?= $berita['id']; ?>" class="line-clamp-2">
                                    <?= htmlspecialchars($berita['judul']); ?>
                                </a>
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-3 text-sm"><?= htmlspecialchars($berita['isi']); ?></p>
                            <div class="mt-auto flex items-center justify-between">
                                <span class="text-xs text-gray-500"><i class="bi bi-calendar3 mr-1"></i> <?= date('d M Y', strtotime($berita['created_at'])); ?></span>
                                <a href="<?= BASEURL; ?>berita/detail/<?= $berita['id']; ?>" class="text-sm text-orange-600 hover:text-orange-800 font-medium transition-colors duration-200">Selengkapnya →</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
