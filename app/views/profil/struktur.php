<div class="container mx-auto px-4 py-12">
    <div class="max-w-6xl mx-auto">
        <!-- Judul Halaman -->
       <div class="text-center mb-2">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-2">Struktur Organisasi</h1>
            <p class="text-lg text-gray-600">Bagan dan Jabatan Struktural BPBD Kota Bitung</p>
        </div>
        <!-- Bagan Struktur Organisasi -->
        <div class="bg-white rounded-xl shadow-lg px-6 py-4 sm:px-8 sm:py-6 mb-5">
            <h2 class="text-2xl font-semibold text-slate-800 mb-6 border-b pb-3">Bagan Struktur</h2>
            <?php if (isset($data['struktur_organisasi']['gambar']) && !empty($data['struktur_organisasi']['gambar']) && file_exists($data['struktur_organisasi']['gambar'])): ?>
                <div class="flex justify-center">
                    <img src="<?= BASEURL; ?>/<?= htmlspecialchars($data['struktur_organisasi']['gambar']); ?>" alt="Bagan Struktur Organisasi BPBD Kota Bitung" class="max-w-4xl h-auto rounded-lg shadow-md">
                </div>
            <?php else: ?>
                <div class="text-center py-12 bg-slate-50 rounded-lg">
                    <i class="bi bi-image-alt text-6xl text-slate-300"></i>
                    <h3 class="mt-4 text-xl font-semibold text-slate-500">Gambar Bagan Belum Tersedia</h3>
                    <p class="text-slate-400 mt-2">Silakan unggah gambar melalui panel admin.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Daftar Jabatan Struktural -->
        <div class="bg-white rounded-xl shadow-lg p-6 sm:p-8">
            <h2 class="text-2xl font-semibold text-slate-800 mb-6 border-b pb-3">Daftar Jabatan Struktural</h2>
            <div class="flex justify-center">
                <div class="w-full max-w-2xl space-y-4">
                    <?php if (isset($data['struktur_organisasi']['jabatan']) && !empty($data['struktur_organisasi']['jabatan'])): ?>
                        <?php foreach ($data['struktur_organisasi']['jabatan'] as $jabatan): ?>
                            <div class="flex items-center p-4 bg-slate-50 rounded-lg border border-slate-200 hover:bg-slate-100 hover:shadow-sm transition-all duration-300">
                                <div class="flex-shrink-0 w-12 h-12 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                                    <i class="bi bi-person-fill text-2xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-slate-800">
                                        <?= htmlspecialchars($jabatan['posisi']); ?>
                                    </h3>
                                    <p class="text-slate-600">
                                        <?= htmlspecialchars($jabatan['nama']); ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-10 bg-slate-50 rounded-lg">
                            <i class="bi bi-person-badge text-5xl text-slate-300"></i>
                            <p class="mt-4 text-slate-500">Belum ada data jabatan yang ditambahkan.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
