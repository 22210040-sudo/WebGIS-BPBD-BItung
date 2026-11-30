
<div class="container mx-auto px-4 py-6">
    
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, Admin!</h1>
        <p class="text-gray-600 mt-2">Berikut adalah ringkasan data dan statistik sistem informasi BPBD Kota Bitung.</p>
    </div>

    <h2 class="text-xl font-semibold text-gray-700 mb-4 border-l-4 border-blue-500 pl-3">Statistik Konten Website</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-white rounded-xl shadow-md p-6 flex items-center hover:shadow-lg transition-shadow duration-300 border border-gray-100">
            <div class="p-4 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="bi bi-newspaper text-3xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Berita</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= number_format($data['total_berita']); ?></h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 flex items-center hover:shadow-lg transition-shadow duration-300 border border-gray-100">
            <div class="p-4 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="bi bi-file-earmark-text text-3xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Dokumen</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= number_format($data['total_dokumen']); ?></h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 flex items-center hover:shadow-lg transition-shadow duration-300 border border-gray-100">
            <div class="p-4 rounded-full bg-purple-100 text-purple-600 mr-4">
                <i class="bi bi-images text-3xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Foto / Galeri</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= number_format($data['total_galeri']); ?></h3>
            </div>
        </div>
    </div>

    <h2 class="text-xl font-semibold text-gray-700 mb-4 border-l-4 border-orange-500 pl-3">Status Data Peta & Kebencanaan</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300 border-t-4 border-orange-500">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Visualisasi Bencana</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($data['total_bencana_aktif']); ?></h3>
                </div>
                <div class="p-2 bg-orange-100 rounded-lg text-orange-600">
                    <i class="bi bi-layers-fill text-xl"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400">Jenis bencana dengan file GeoTIFF aktif</p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300 border-t-4 border-blue-500">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Titik Evakuasi</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($data['total_titik_evakuasi']); ?></h3>
                </div>
                <div class="p-2 bg-blue-100 rounded-lg text-blue-600">
                    <i class="bi bi-geo-alt-fill text-xl"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400">Lokasi aman yang terdata</p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300 border-t-4 border-emerald-500">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Wilayah Terdata</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($data['total_kelurahan']); ?></h3>
                </div>
                <div class="p-2 bg-emerald-100 rounded-lg text-emerald-600">
                    <i class="bi bi-map-fill text-xl"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400">Jumlah Kelurahan (Data SHP)</p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300 border-t-4 border-indigo-500">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Total Penduduk</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($data['total_penduduk']); ?></h3>
                </div>
                <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600">
                    <i class="bi bi-people-fill text-xl"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400">Jiwa (Berdasarkan Data Demografi SHP)</p>
        </div>

    </div>

    <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-xl p-6 text-white shadow-lg">
            <h3 class="text-lg font-bold mb-2">Kelola Peta Bencana</h3>
            <p class="text-white/80 text-sm mb-4">Update file SHP, GeoTIFF, dan data titik evakuasi.</p>
            <a href="<?= BASEURL; ?>admin/petabencana" class="inline-block bg-white text-orange-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-gray-100 transition">
                Ke Halaman Peta <i class="bi bi-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl p-6 text-white shadow-lg">
            <h3 class="text-lg font-bold mb-2">Tulis Berita Baru</h3>
            <p class="text-white/80 text-sm mb-4">Publikasikan informasi terbaru untuk masyarakat.</p>
            <a href="<?= BASEURL; ?>admin/berita" class="inline-block bg-white text-blue-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-gray-100 transition">
                Ke Halaman Berita <i class="bi bi-arrow-right ml-1"></i>
            </a>
        </div>
    </div>

</div>