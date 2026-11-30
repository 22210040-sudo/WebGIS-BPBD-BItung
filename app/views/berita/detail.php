<div class="bg-slate-50">
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">

            <!-- Main Content -->
            <div class="lg:col-span-2 bg-white p-6 sm:p-8 rounded-xl shadow-lg">
                <article>
                    <!-- Judul dan Meta -->
                    <header class="mb-6 border-b pb-4">
                        <h1 class="text-3xl md:text-4xl font-bold text-slate-800 leading-tight mb-3"><?= htmlspecialchars($data['berita']['judul']); ?></h1>
                        <p class="text-sm text-slate-500">
                            <i class="bi bi-calendar3 mr-1"></i> Dipublikasikan pada <?= date('d F Y', strtotime($data['berita']['created_at'])); ?>
                        </p>
                    </header>

                    <!-- Gambar Utama -->
                    <?php if (!empty($data['berita']['gambar_path'])): ?>
                        <figure class="mb-6">
                            <img src="<?= BASEURL; ?><?= htmlspecialchars($data['berita']['gambar_path']); ?>" alt="<?= htmlspecialchars($data['berita']['judul']); ?>" class="w-full h-auto max-h-[500px] object-cover rounded-lg shadow-md">
                        </figure>
                    <?php endif; ?>

                    <!-- Isi Berita -->
                    <div class="prose max-w-none text-slate-700 leading-relaxed">
                        <?= nl2br(htmlspecialchars($data['berita']['isi'])); ?>
                    </div>

                    <!-- Lampiran -->
                    <footer class="mt-8 pt-6 border-t">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Lampiran Terkait</h3>
                        <div class="flex flex-wrap gap-3">
                            <?php if (!empty($data['berita']['dokumen_path'])): ?>
                                <button data-src="<?= BASEURL; ?><?= htmlspecialchars($data['berita']['dokumen_path']); ?>" data-judul="<?= htmlspecialchars($data['berita']['judul']); ?>" class="view-pdf-btn inline-flex items-center bg-blue-100 text-blue-700 hover:bg-blue-200 py-2 px-4 rounded-full text-sm font-medium transition-colors">
                                    <i class="bi bi-eye-fill mr-2"></i> Lihat Dokumen
                                </button>
                                <a href="<?= BASEURL; ?><?= htmlspecialchars($data['berita']['dokumen_path']); ?>" download class="inline-flex items-center bg-green-100 text-green-700 hover:bg-green-200 py-2 px-4 rounded-full text-sm font-medium transition-colors">
                                    <i class="bi bi-download mr-2"></i> Unduh Dokumen
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($data['berita']['link'])): ?>
                                <a href="<?= htmlspecialchars($data['berita']['link']); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center bg-orange-100 text-orange-700 hover:bg-orange-200 py-2 px-4 rounded-full text-sm font-medium transition-colors">
                                    <i class="bi bi-link-45deg mr-2"></i> Kunjungi Tautan
                                </a>
                            <?php endif; ?>
                            <?php if (empty($data['berita']['dokumen_path']) && empty($data['berita']['link'])): ?>
                                <p class="text-sm text-slate-500">Tidak ada lampiran untuk berita ini.</p>
                            <?php endif; ?>
                        </div>
                    </footer>
                </article>
            </div>

            <!-- Sidebar: Berita Lainnya -->
            <aside class="lg:col-span-1">
                <div class="sticky top-24">
                    <h3 class="text-xl font-bold text-slate-800 mb-4">Berita Lainnya</h3>
                    <div class="space-y-4">
                        <?php foreach($data['berita_lainnya'] as $item): ?>
                            <?php if($item['id'] != $data['berita']['id']): // Jangan tampilkan berita yang sedang dibaca ?>
                            <a href="<?= BASEURL; ?>berita/detail/<?= $item['id']; ?>" class="block bg-white p-4 rounded-lg shadow-md hover:shadow-lg hover:scale-[1.02] transition-all duration-300">
                                <h4 class="font-semibold text-slate-700 hover:text-orange-600 line-clamp-2 mb-1"><?= htmlspecialchars($item['judul']); ?></h4>
                                <p class="text-xs text-slate-400"><?= date('d M Y', strtotime($item['created_at'])); ?></p>
                            </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</div>

<style>
    .prose p { margin-bottom: 1em; }
    .prose ul, .prose ol { margin-left: 1.5em; margin-bottom: 1em; }
</style>