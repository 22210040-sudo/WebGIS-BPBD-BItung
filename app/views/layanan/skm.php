<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <?php
            // Menyiapkan variabel untuk link dan status tombol
            $link_skm = (!empty($data['link_skm']) && $data['link_skm'] !== '#') ? $data['link_skm'] : '#';
            $is_disabled = ($link_skm === '#');
            $button_class = $is_disabled ? 'bg-gray-400 cursor-not-allowed' : 'bg-orange-500 hover:bg-orange-600';
            $button_text = $is_disabled ? 'Survei Belum Tersedia' : 'Isi Survei Google Form';
        ?>
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Survei Kepuasan Masyarakat</h1>

        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <p class="text-gray-700 leading-relaxed mb-6">
                <?= $data['deskripsi']; ?>
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 md:p-8">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4 text-center">Formulir Survei</h2>
            <?php if ($is_disabled): ?>
                <div class="text-center py-12 bg-slate-50 rounded-lg">
                    <i class="bi bi-card-checklist text-6xl text-slate-300"></i>
                    <h3 class="mt-4 text-xl font-semibold text-slate-500">Survei Belum Tersedia</h3>
                    <p class="text-slate-400 mt-2">Silakan kembali lagi nanti.</p>
                </div>
            <?php else: ?>
                <p class="text-gray-600 mb-6 text-center">
                    Silakan isi survei kepuasan masyarakat BPBD Kota Bitung langsung di bawah ini.
                </p>
                <div class="w-full h-[80vh] min-h-[600px] border border-gray-200 rounded-lg overflow-hidden">
                    <iframe
                        src="<?= htmlspecialchars($link_skm); ?>"
                        class="w-full h-full"
                        frameborder="0"
                        marginheight="0"
                        marginwidth="0">Memuat…</iframe>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
