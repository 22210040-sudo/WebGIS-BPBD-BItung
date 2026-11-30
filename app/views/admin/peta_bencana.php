<!DOCTYPE html>
<html>
<head>
    <title>SHP File Viewer</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    
    <script src="https://unpkg.com/shpjs@latest/dist/shp.js"></script>
    <script src="https://unpkg.com/proj4"></script>
    <script src="https://unpkg.com/georaster"></script>
    <script src="https://unpkg.com/georaster-layer-for-leaflet/dist/georaster-layer-for-leaflet.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; overflow-x: hidden; }
        
        #map-wrapper {
            position: relative;
            height: 600px;
            width: 100%;
            border-radius: 0.5rem;
            border: 1px solid #d1d5db;
            overflow: hidden; 
        }

        #map { 
            height: 100%; 
            width: 100%; 
            z-index: 1; 
        }

        #map-side-panel {
            position: absolute;
            top: 0;
            right: 0;
            width: 320px; 
            height: 100%;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(4px);
            z-index: 1000; 
            transform: translateX(100%); 
            transition: transform 0.3s ease-in-out;
            box-shadow: -2px 0 5px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }

        #map-side-panel.open {
            transform: translateX(0); 
        }

        #panel-content::-webkit-scrollbar {
            width: 6px;
        }
        #panel-content::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 3px;
        }

        /* Table styling */
        .kelurahan-table {
            table-layout: fixed;
            width: 100%;
        }

        .kelurahan-table th,
        .kelurahan-table td {
            width: calc(100% / 11);
            text-align: center;
            vertical-align: middle;
            height: 48px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .kelurahan-table th:nth-child(1), .kelurahan-table td:nth-child(1) { width: 5%; }
        .kelurahan-table th:nth-child(2), .kelurahan-table td:nth-child(2) { width: 15%; }
        .kelurahan-table th:nth-child(3), .kelurahan-table td:nth-child(3) { width: 15%; }
        .kelurahan-table th:nth-child(11), .kelurahan-table td:nth-child(11) { width: 8%; }
        
        
        .kelurahan-table input[type="number"] {
            height: 32px;
            text-align: center;
            width: 100%;
            padding: 0 2px; 
            font-size: 13px; 
            -moz-appearance: textfield; 
        }

        
        .kelurahan-table input[type="number"]::-webkit-outer-spin-button,
        .kelurahan-table input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* [NEW] Custom Pulse Animation for Evacuation Icons */
        @keyframes pulse-green {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
        .custom-evac-icon div {
            animation: pulse-green 2s infinite;
        }
    </style>
</head>
<body class="p-6">

    <div class="max-w-7xl mx-auto bg-white p-6 min-h-screen shadow-md rounded-lg">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">SHP Kelurahan</h2>
        
        <div class="mb-6 p-6 bg-blue-50 border border-blue-200 rounded-lg">
            <?php if (isset($data['shapefile']) && $data['shapefile']): ?>
                <div id="active-file-info" class="bg-white p-4 rounded-lg shadow-sm border border-blue-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-blue-100 p-2 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Shapefile Saat Ini</p>
                            <p id="active-filename" class="font-medium text-gray-800 text-lg truncate max-w-xs"><?= htmlspecialchars($data['shapefile']['nama_file']); ?></p>
                        </div>
                    </div>
                    
                    <div class="flex gap-2 w-full sm:w-auto">
                        <form action="<?= BASEURL ?>/admin/updateShapefile" method="post" enctype="multipart/form-data" id="edit-form">
                            <input type="hidden" name="id" value="<?= $data['shapefile']['id']; ?>">
                            <label for="edit-file-input" class="flex-1 sm:flex-none cursor-pointer px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition text-sm font-semibold flex items-center justify-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                                Edit
                            </label>
                            <input type="file" name="shapefile" id="edit-file-input" class="hidden" accept=".zip" onchange="document.getElementById('edit-form').submit()">
                        </form>
                        <form id="delete-shp-form" action="<?= BASEURL ?>/admin/deleteShapefile" method="post">
                            <input type="hidden" name="id" value="<?= $data['shapefile']['id']; ?>">
                            <button type="submit" class="flex-1 sm:flex-none px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition text-sm font-semibold flex items-center justify-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <form action="<?= BASEURL; ?>/admin/uploadShapefile" method="post" enctype="multipart/form-data">
                    <label class="block mb-2 font-bold text-lg text-gray-700">Upload Shapefile (.zip)</label>
                    <p class="text-sm text-gray-600 mb-4">Pilih file .zip yang berisi komponen shapefile (.shp, .shx, .dbf).</p>
                    <div class="flex items-center gap-4">
                        <input type="file" name="shapefile" id="fileInput" accept=".zip" class="block text-sm text-blue-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-1 file:border-blue-500
                            file:text-sm file:font-semibold
                            file:bg-transparent file:text-blue-600
                            hover:file:bg-blue-100
                            cursor-pointer
                        "/>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex-shrink-0">Upload</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <div class="my-6 relative">
            <div id="map-wrapper">
                <div id="map"></div>
                <div id="map-side-panel">
                    <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <h3 id="panel-title" class="font-bold text-gray-800 text-lg">Detail Wilayah</h3>
                        <button onclick="closeSidePanel()" class="hover:bg-red-100 text-gray-400 hover:text-red-500 rounded p-1 transition" title="Tutup">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <div id="panel-content" class="p-0 overflow-y-auto flex-grow text-sm text-gray-700 space-y-3">
                        <p class="text-gray-500 italic text-center mt-10">Klik area pada peta untuk melihat detail properti.</p>
                    </div>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-2">* Klik pada wilayah di peta untuk melihat detail atribut.</p>
        </div>

            <div class="mt-10">
                <h3 class="text-xl font-bold mb-4 text-gray-800">Data Demografi Kelurahan</h3>
                
                <div class="mb-6 p-6 bg-green-50 border border-green-200 rounded-lg">
                    <label class="block mb-2 font-bold text-lg text-gray-700">Upload Data Excel</label>
                        <p class="text-sm text-gray-600 mb-4">Upload file Excel (.xlsx) untuk memperbarui data demografi semua kelurahan sekaligus.</p>
                    <div class="flex items-center gap-4">
                        <form action="<?= BASEURL; ?>admin/uploadExcelDemografi" method="post" enctype="multipart/form-data" class="flex items-center gap-4 flex-grow">
                        <?php if (isset($data['shapefile']) && $data['shapefile']): ?>
                            <input type="hidden" name="shapefile_id" value="<?= $data['shapefile']['id']; ?>">
                            <?php endif; ?>
                            <input type="file" name="excel_file" id="excelInput" accept=".xlsx" class="block text-sm text-green-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-1 file:border-green-500
                    file:text-sm file:font-semibold
                    file:bg-transparent file:text-green-600
                    hover:file:bg-green-100
                    cursor-pointer
                    "/>
                         <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex-shrink-0">Upload Excel</button>
                    </form>
                    <button onclick="downloadEnhancedTemplate()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 flex-shrink-0 text-sm font-semibold">Download Template</button>
                 </div>
            </div>

            <div class="mb-4 flex items-center gap-4">
                <label for="kecamatan-filter" class="text-sm font-medium text-gray-700">Filter Kecamatan:</label>
                <select id="kecamatan-filter" class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua Kecamatan</option>
                </select>
            </div>

            <div class="overflow-x-auto bg-white rounded-lg shadow">
                <table class="min-w-full leading-normal kelurahan-table">
                    <thead>
                        <tr class="border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <th class="px-5 py-3">No</th>
                            <th class="px-5 py-3">Kelurahan</th>
                            <th class="px-5 py-3">Kecamatan</th>
                            <th class="px-5 py-3">Jml KK</th>
                            <th class="px-5 py-3">Jml Laki-laki</th>
                            <th class="px-5 py-3">Jml Perempuan</th>
                            <th class="px-5 py-3">Jml Anak-anak</th>
                            <th class="px-5 py-3">Jml Lansia</th>
                            <th class="px-5 py-3">Jml Disabilitas</th>
                            <th class="px-5 py-3">Total Penduduk</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="kelurahan-table-body">
                        <tr>
                            <td colspan="11" class="text-center py-10 text-gray-500">
                                <?php if (isset($data['shapefile']) && $data['shapefile']): ?>
                                    Memuat data kelurahan dari shapefile...
                                <?php else: ?>
                                    Shapefile belum di-upload atau tidak mengandung data kelurahan.
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="px-5 py-3 bg-white border-t border-gray-200 flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan <span id="showing-start">0</span> sampai <span id="showing-end">0</span> dari <span id="total-entries">0</span> entri
                    </div>
                    <div class="flex items-center gap-2">
                        <button id="prev-btn" class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>Sebelumnya</button>
                        <span class="text-sm text-gray-700">Halaman <span id="current-page">1</span> dari <span id="total-pages">1</span></span>
                        <button id="next-btn" class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>Selanjutnya</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto bg-white p-6 mt-8 shadow-md rounded-lg">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Manajemen SHP Bencana</h2>
        
        <div class="space-y-6">
            
            <div class="p-6 bg-gray-50 border border-gray-200 rounded-lg">
                <form action="<?= BASEURL; ?>/admin/addJenisBencana" method="POST">
                    <label class="block text-base font-medium text-gray-700 mb-2">Tambah Jenis Bencana Baru</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" name="jenis_bencana_baru" class="flex-grow px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="Masukkan nama bencana (Contoh: Banjir, Tanah Longsor...)" required>
                        <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 font-semibold shadow-sm flex items-center justify-center gap-2 transition">
                            <i class="bi bi-plus-lg"></i>
                            Tambah
                        </button>
                    </div>
                </form>
            </div>

            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Daftar Jenis Bencana & File SHP</h3>
                    <span class="text-sm text-gray-500 italic">*Gunakan tombol Edit untuk mengupload atau mengganti file GeoTIFF.</span>
                </div>
                
                <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow-sm">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left font-semibold">Jenis Bencana</th>
                                <th class="py-3 px-6 text-center font-semibold">Status File</th>
                                <th class="py-3 px-6 text-center font-semibold">Nama File</th>
                                <th class="py-3 px-6 text-center font-semibold" width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-medium">
                            <?php if(!empty($data['daftar_bencana'])): ?>
                                <?php foreach($data['daftar_bencana'] as $bencana): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                    <td class="py-3 px-6 text-left whitespace-nowrap">
                                        <span class="font-medium text-gray-800 text-base"><?= htmlspecialchars($bencana['jenis_bencana']); ?></span>
                                    </td>
                                    <td class="py-3 px-6 text-center">
                                        <?php if(!empty($bencana['nama_file'])): ?>
                                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold uppercase tracking-wide">Available</span>
                                        <?php else: ?>
                                            <span class="bg-gray-100 text-gray-500 py-1 px-3 rounded-full text-xs font-bold uppercase tracking-wide">Kosong</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-6 text-center text-xs text-gray-500">
                                        <?= !empty($bencana['nama_file']) ? htmlspecialchars($bencana['nama_file']) : '-'; ?>
                                    </td>
                                    <td class="py-3 px-6 text-center">
                                        <div class="flex item-center justify-center gap-2">
                                            <button onclick="openEditModal(<?= $bencana['id']; ?>, '<?= htmlspecialchars($bencana['jenis_bencana']); ?>')" 
                                                    class="p-2 rounded-md bg-yellow-100 text-yellow-600 hover:bg-yellow-200 hover:text-yellow-700 transition" 
                                                    title="Edit Nama / Upload File">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button onclick="confirmDeleteBencana(<?= $bencana['id']; ?>, '<?= htmlspecialchars($bencana['jenis_bencana']); ?>')" 
                                                    class="p-2 rounded-md bg-red-100 text-red-600 hover:bg-red-200 hover:text-red-700 transition" 
                                                    title="Hapus Data">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500 bg-gray-50">Belum ada data jenis bencana.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <hr class="border-gray-300 my-6">

            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Visualisasi Peta Bencana</h3>
                
               <div id="map-bencana-wrapper" class="w-full mt-4 border border-gray-300 rounded-lg overflow-hidden shadow-sm relative group">
                    <div id="map-bencana" style="height: 500px; min-height: 500px; width: 100%; background-color: #eee; z-index: 0;"></div>        
                    <div id="map-loader" class="absolute inset-0 z-[500] bg-white/80 hidden flex flex-col items-center justify-center backdrop-blur-sm transition-all duration-300">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-600 mb-3"></div>
                         <p class="text-orange-600 font-semibold text-sm animate-pulse">Sedang Memuat Data GeoTIFF...</p>
                        </div>

                </div>

                <div class="mt-6">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Pilih Layer Bencana:</p>
                    <div class="flex flex-wrap gap-3" id="bencana-controls">
                        <?php if(!empty($data['daftar_bencana'])): ?>
                            <?php foreach($data['daftar_bencana'] as $bencana): ?>
                                <?php if(!empty($bencana['nama_file'])): ?>
                                    <button 
                                        type="button"
                                        data-name="<?= htmlspecialchars($bencana['jenis_bencana']); ?>"
                                        onclick="toggleBencanaLayer(this, '<?= BASEURL . '/' . $bencana['storage_path']; ?>')"
                                        class="px-5 py-2 rounded-full font-semibold text-sm transition-all duration-300 border-2 border-orange-500 bg-orange-500 text-white hover:bg-orange-600 hover:border-orange-600 shadow-sm btn-bencana"
                                        data-active="false">
                                        <?= htmlspecialchars($bencana['jenis_bencana']); ?>
                                    </button>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-sm text-gray-500 italic">Belum ada data bencana dengan file GeoTIFF.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
    </div>

    <div class="max-w-7xl mx-auto bg-white p-6 mt-8 shadow-md rounded-lg mb-10">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Manajemen Titik Evakuasi</h2>
        
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Tambah Titik Baru</h3>
            
            <div class="mb-4">
                <label for="jenis_bencana_evakuasi" class="block text-sm font-medium text-gray-700 mb-2">Pilih Jenis Bencana</label>
                <select id="jenis_bencana_evakuasi" class="block w-full px-4 py-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-200">
                    <option value="">-- Pilih Jenis Bencana untuk Input --</option>
                    <?php if(!empty($data['daftar_bencana'])): ?>
                        <?php foreach($data['daftar_bencana'] as $bencana): ?>
                            <option value="<?= $bencana['id']; ?>"><?= htmlspecialchars($bencana['jenis_bencana']); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div id="placeholder-evakuasi" class="min-h-[150px] flex flex-col items-center justify-center bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-6 transition-all duration-300">
                <div class="bg-gray-100 p-3 rounded-full mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>

            <div id="form-evakuasi-container" class="hidden bg-blue-50 border border-blue-100 rounded-xl p-6 shadow-sm transition-all duration-500">
                <form action="<?= BASEURL; ?>/admin/addTitikEvakuasi" method="POST"> 
                    <input type="hidden" name="bencana_id_form" id="bencana_id_form">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Koordinat Lokasi</label>
                            <input type="text" name="koordinat" class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2.5 px-3" placeholder="-1.4404, 125.1217" required>
                            <p class="mt-1 text-xs text-gray-500">Format: Latitude, Longitude (Pisahkan dengan koma)</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi / Gedung</label>
                            <input type="text" name="nama_lokasi" class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas (Jiwa)</label>
                            <input type="number" name="kapasitas" min="0" class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Fasilitas</label>
                            <textarea name="keterangan" rows="2" class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md p-2"></textarea>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="bi bi-plus-lg mr-2"></i> Tambah
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <hr class="border-gray-200 my-8">

        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Daftar Titik Evakuasi Terdaftar</h3>
                <input type="text" id="search-evakuasi" placeholder="Cari lokasi..." class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200" id="table-evakuasi">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Bencana</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lokasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Koordinat</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Kapasitas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 text-sm">
                        <?php if(!empty($data['titik_evakuasi'])): ?>
                            <?php foreach($data['titik_evakuasi'] as $titik): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                        <?= htmlspecialchars($titik['jenis_bencana']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700"><?= htmlspecialchars($titik['nama_lokasi']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500 font-mono text-xs"><?= htmlspecialchars($titik['koordinat']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-gray-700"><?= htmlspecialchars($titik['kapasitas']); ?></td>
                                <td class="px-6 py-4 text-gray-500 max-w-xs truncate" title="<?= htmlspecialchars($titik['keterangan']); ?>">
                                    <?= htmlspecialchars($titik['keterangan']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <button onclick="editTitik(<?= $titik['id']; ?>)" class="text-blue-600 hover:text-blue-900 mr-3" title="Edit">
                                        <i class="bi bi-pencil-square text-lg"></i>
                                    </button>
                                    <button onclick="hapusTitik(<?= $titik['id']; ?>)" class="text-red-600 hover:text-red-900" title="Hapus">
                                        <i class="bi bi-trash text-lg"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500 italic">Belum ada data titik evakuasi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-12">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Peta Sebaran Titik Evakuasi</h3>
            
            <div id="map-evakuasi-wrapper" class="w-full border border-gray-300 rounded-lg overflow-hidden shadow-sm">
                <div id="map-evakuasi" style="height: 500px; min-height: 500px; width: 100%; background-color: #eee; z-index: 0;"></div>
            </div>

            <div class="mt-6">
                <p class="text-sm font-semibold text-gray-700 mb-2">Filter Berdasarkan Bencana:</p>
                <div class="flex flex-wrap gap-3" id="evakuasi-filters">
                    <button 
                        type="button" 
                        onclick="filterEvakuasi('all', this)"
                        class="px-5 py-2 rounded-full font-semibold text-sm transition-all duration-300 border-2 border-orange-500 bg-orange-500 text-white hover:bg-orange-600 hover:border-orange-600 shadow-sm btn-filter-evakuasi active-filter"
                    >
                        Tampilkan Semua
                    </button>

                    <?php 
                        // Ambil jenis bencana unik dari data titik evakuasi
                        $jenis_bencana_unik = [];
                        if(!empty($data['titik_evakuasi'])) {
                            $jenis_bencana_unik = array_unique(array_column($data['titik_evakuasi'], 'jenis_bencana'));
                        }
                        
                        foreach($jenis_bencana_unik as $jenis): 
                    ?>
                        <button 
                            type="button" 
                            onclick="filterEvakuasi('<?= htmlspecialchars($jenis); ?>', this)"
                            class="px-5 py-2 rounded-full font-semibold text-sm transition-all duration-300 border-2 border-orange-500 bg-transparent text-orange-500 hover:bg-orange-50 hover:border-orange-600 shadow-sm btn-filter-evakuasi"
                        >
                            <?= htmlspecialchars($jenis); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div id="editTitikModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeEditTitikModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="<?= BASEURL; ?>/admin/updateTitikEvakuasi" method="POST">
                    <input type="hidden" name="edit_titik_id" id="edit_titik_id">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">Edit Titik Evakuasi</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis Bencana</label>
                                <select name="edit_jenis_bencana" id="edit_jenis_bencana" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <?php if(!empty($data['daftar_bencana'])): ?>
                                        <?php foreach($data['daftar_bencana'] as $bencana): ?>
                                            <option value="<?= $bencana['id']; ?>"><?= htmlspecialchars($bencana['jenis_bencana']); ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lokasi</label>
                                <input type="text" name="edit_nama_lokasi" id="edit_nama_lokasi" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Koordinat</label>
                                <input type="text" name="edit_koordinat" id="edit_koordinat" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kapasitas</label>
                                <input type="number" name="edit_kapasitas" id="edit_kapasitas" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                                <textarea name="edit_keterangan" id="edit_keterangan" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Simpan Perubahan</button>
                        <button type="button" onclick="closeEditTitikModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div id="editBencanaModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeEditModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="<?= BASEURL; ?>/admin/updateJenisBencana" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Edit Jenis Bencana & File</h3>
                        <div class="mt-4 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Jenis Bencana</label>
                                <input type="text" name="jenis_bencana" id="edit_nama" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Upload/Ganti File GeoTIFF (Opsional)</label>
                                <input type="file" name="file_geotiff" accept=".tif,.tiff" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah file.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                        <button type="button" onclick="closeEditModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    

    </div>
</div>

    <script>
        // SweetAlert for SHP file deletion
        const deleteShpForm = document.getElementById('delete-shp-form');
        if (deleteShpForm) {
            deleteShpForm.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Shapefile ini akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        }

        var map = L.map('map').setView([-1.5, 118], 5);
        var selectedLayer = null;
        var geojsonLayer;
        var parsedFeatures = []; 
        var allKelurahanData = []; 
        var currentPage = 1;
        var itemsPerPage = 5;
        var currentFilter = '';
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        function openSidePanel() {
            document.getElementById('map-side-panel').classList.add('open');
        }

        function closeSidePanel() {
            document.getElementById('map-side-panel').classList.remove('open');
        }

        map.on('click', function() {
            closeSidePanel();
            if (selectedLayer) {
                geojsonLayer.resetStyle(selectedLayer);
                selectedLayer = null;
            }
        });

        <?php if (isset($data['shapefile']) && $data['shapefile']): ?>
        var shapefileUrl = '<?= BASEURL . '/' . $data['shapefile']['storage_path'] ?>';
        var shapefileId = '<?= $data['shapefile']['id'] ?? '' ?>';
        var demografiData = {};
        try {
            demografiData = JSON.parse(<?= json_encode($data['shapefile']['demografi_data'] ?? '{}') ?>) || {};
        } catch (e) {
            console.error("Could not parse demografi_data JSON:", e);
        }

        shp(shapefileUrl).then(function(geojson){
            parsedFeatures = geojson.features; 
            geojsonLayer = L.geoJSON(geojson, {
                style: function(feature) {
                    return {
                        fillColor: '#3388ff', // Default Blue
                        weight: 2,
                        opacity: 1,
                        color: 'white',
                        dashArray: '3',
                        fillOpacity: 0.5
                    };
                },
                onEachFeature: function (feature, layer) {
                    layer.on({
                        mouseover: function(e) {
                            if (e.target !== selectedLayer) {
                                var highlightedLayer = e.target;
                                highlightedLayer.setStyle({
                                    weight: 3,
                                    color: '#fcd34d', // Kuning Outline
                                    fillColor: '#f97316', // Orange (Sama seperti Public)
                                    fillOpacity: 0.7
                                });
                                if (!L.Browser.ie && !L.Browser.opera && !L.Browser.edge) {
                                    highlightedLayer.bringToFront();
                                }
                            }
                        },
                        mouseout: function(e) {
                            if (e.target !== selectedLayer) {
                                geojsonLayer.resetStyle(e.target);
                            }
                        },
                        click: function(e) {
                            if (selectedLayer) {
                                geojsonLayer.resetStyle(selectedLayer);
                            }
                            
                            var clickedLayer = e.target;
                            clickedLayer.setStyle({
                                fillColor: '#f97316', // Orange (Sama seperti Public)
                                fillOpacity: 0.7,
                                weight: 3,
                                color: '#fff',
                                dashArray: ''
                            });
                            selectedLayer = clickedLayer;
                            
                            var properties = feature.properties;
                            const kelurahanKeys = ['NAMOBJ', 'kelurahan', 'WADMKD', 'KDPPUM', 'NAME_4', 'nm_kel'];
                            const kecamatanKeys = ['WADMKC', 'kecamatan', 'KECAMATAN', 'NAME_3', 'nm_kec'];

                            const kelurahanName = getProperty(properties, kelurahanKeys);
                            const kecamatanName = getProperty(properties, kecamatanKeys);
                            const data = demografiData[kelurahanName] || {};
                            const totalPenduduk = ((data.jumlah_laki_laki || 0) + (data.jumlah_perempuan || 0) + (data.jumlah_anak_anak || 0) + (data.jumlah_lansia || 0) + (data.jumlah_disabilitas || 0));

                            // [UPDATE] Desain Kartu Popup (Sama seperti Public)
                            var content = `
                                <div class="font-sans">
                                    <div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white p-4 rounded-t-xl shadow-sm">
                                        <h4 class="text-[10px] font-bold uppercase tracking-widest opacity-80 mb-1">DATA WILAYAH</h4>
                                        <h2 class="text-xl font-bold leading-tight">${kelurahanName}</h2>
                                        <p class="text-xs opacity-90 mt-1"><i class="bi bi-geo-alt-fill mr-1"></i> Kec. ${kecamatanName}</p>
                                    </div>

                                    <div class="p-4 bg-white border-x border-b border-slate-200 rounded-b-xl shadow-inner">
                                        <div class="grid grid-cols-2 gap-3 mb-4">
                                            <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 text-center">
                                                <span class="block text-xl font-bold text-slate-700">${totalPenduduk}</span>
                                                <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Total Jiwa</span>
                                            </div>
                                            <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 text-center">
                                                <span class="block text-xl font-bold text-slate-700">${data.jumlah_kk || 0}</span>
                                                <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">KK</span>
                                            </div>
                                        </div>
                                        
                                        <h5 class="text-xs font-bold text-slate-500 uppercase mb-2 border-b pb-1">Rincian Demografi</h5>
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded">
                                                <span class="text-slate-600">Laki-laki</span> <span class="font-bold text-slate-700">${data.jumlah_laki_laki || 0}</span>
                                            </div>
                                            <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded">
                                                <span class="text-slate-600">Perempuan</span> <span class="font-bold text-slate-700">${data.jumlah_perempuan || 0}</span>
                                            </div>
                                            <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded">
                                                <span class="text-slate-600">Anak-anak</span> <span class="font-bold text-slate-700">${data.jumlah_anak_anak || 0}</span>
                                            </div>
                                            <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded">
                                                <span class="text-slate-600">Lansia</span> <span class="font-bold text-slate-700">${data.jumlah_lansia || 0}</span>
                                            </div>
                                            <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded">
                                                <span class="text-slate-600">Disabilitas</span> <span class="font-bold text-slate-700">${data.jumlah_disabilitas || 0}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;

                            document.getElementById('panel-title').innerText = 'Info Wilayah';
                            document.getElementById('panel-content').innerHTML = content;
                            openSidePanel();
                            
                            L.DomEvent.stopPropagation(e);
                        }
                    });
                }
            }).addTo(map);
            map.fitBounds(geojsonLayer.getBounds());

            populateTable(parsedFeatures, demografiData);
            initializeFilters();
            renderTable();
        }).catch(function(error) {
            console.error('Error loading shapefile:', error);
        });
        <?php endif; ?>

        function getProperty(properties, possibleKeys) {
            const lowerCaseProps = Object.keys(properties).reduce((acc, key) => {
                acc[key.toLowerCase()] = properties[key];
                return acc;
            }, {});

            for (const key of possibleKeys) {
                const lowerKey = key.toLowerCase();
                if (lowerCaseProps[lowerKey] !== undefined) {
                    return lowerCaseProps[lowerKey];
                }
            }
            return 'N/A';
        }

        function populateTable(features, demografi) {
            if (!features || features.length === 0) {
                allKelurahanData = [];
                return;
            }

            const kelurahanKeys = ['NAMOBJ', 'kelurahan', 'WADMKD', 'KDPPUM', 'NAME_4', 'nm_kel'];
            const kecamatanKeys = ['WADMKC', 'kecamatan', 'KECAMATAN', 'NAME_3', 'nm_kec'];

            allKelurahanData = features.map(feature => {
                const kelurahanName = getProperty(feature.properties, kelurahanKeys);
                const kecamatanName = getProperty(feature.properties, kecamatanKeys);

                const data = demografi[kelurahanName] || {};
                const jumlah_kk = data.jumlah_kk || 0;
                const jumlah_laki_laki = data.jumlah_laki_laki || 0;
                const jumlah_perempuan = data.jumlah_perempuan || 0;
                const jumlah_anak_anak = data.jumlah_anak_anak || 0;
                const jumlah_lansia = data.jumlah_lansia || 0;
                const jumlah_disabilitas = data.jumlah_disabilitas || 0;

                return {
                    kelurahanName,
                    kecamatanName,
                    jumlah_kk,
                    jumlah_laki_laki,
                    jumlah_perempuan,
                    jumlah_anak_anak,
                    jumlah_lansia,
                    jumlah_disabilitas,
                    total_penduduk: jumlah_laki_laki + jumlah_perempuan + jumlah_anak_anak + jumlah_lansia + jumlah_disabilitas
                };
            });
        }

        function initializeFilters() {
            const kecamatanFilter = document.getElementById('kecamatan-filter');
            const uniqueKecamatans = [...new Set(allKelurahanData.map(item => item.kecamatanName))].sort();

            uniqueKecamatans.forEach(kecamatan => {
                const option = document.createElement('option');
                option.value = kecamatan;
                option.textContent = kecamatan;
                kecamatanFilter.appendChild(option);
            });

            kecamatanFilter.addEventListener('change', function() {
                currentFilter = this.value;
                currentPage = 1;
                renderTable();
            });
        }

        function renderTable() {
            const tableBody = document.getElementById('kelurahan-table-body');
            const filteredData = currentFilter ? allKelurahanData.filter(item => item.kecamatanName === currentFilter) : allKelurahanData;

            if (filteredData.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="11" class="text-center py-10 text-gray-500">Tidak ada data.</td></tr>';
                updatePagination(0);
                return;
            }

            const totalItems = filteredData.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const currentData = filteredData.slice(startIndex, endIndex);

            tableBody.innerHTML = '';

            currentData.forEach((item, index) => {
                const rowId = `row-${item.kelurahanName.replace(/\s+/g, '-').toLowerCase()}`;
                const rowNumber = startIndex + index + 1;

                const row = `
                    <tr id="${rowId}" class="border-b border-gray-200">
                        <td class="px-5 py-4 text-sm text-center">${rowNumber}</td>
                        <td class="px-5 py-4 text-sm kelurahan-name">${item.kelurahanName}</td>
                        <td class="px-5 py-4 text-sm">${item.kecamatanName}</td>
                        <td class="px-5 py-4 text-sm jumlah-kk">${item.jumlah_kk}</td>
                        <td class="px-5 py-4 text-sm jumlah-laki-laki">${item.jumlah_laki_laki}</td>
                        <td class="px-5 py-4 text-sm jumlah-perempuan">${item.jumlah_perempuan}</td>
                        <td class="px-5 py-4 text-sm jumlah-anak-anak">${item.jumlah_anak_anak}</td>
                        <td class="px-5 py-4 text-sm jumlah-lansia">${item.jumlah_lansia}</td>
                        <td class="px-5 py-4 text-sm jumlah-disabilitas">${item.jumlah_disabilitas}</td>
                        <td class="px-5 py-4 text-sm font-semibold total-penduduk">${item.total_penduduk}</td>
                        <td class="px-5 py-4 text-sm">
                            <button type="button" onclick="toggleEditMode('${rowId}', '${item.kelurahanName}', ${item.jumlah_kk}, ${item.jumlah_laki_laki}, ${item.jumlah_perempuan}, ${item.jumlah_anak_anak}, ${item.jumlah_lansia}, ${item.jumlah_disabilitas})" class="text-blue-600 hover:text-blue-900 edit-btn">
                            <i class="bi bi-pencil-square text-lg"></i>
                        </button>
                        </td>
                    </tr>
                `;
                tableBody.innerHTML += row;
            });

            updatePagination(totalItems);
        }

        function updatePagination(totalItems) {
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startItem = totalItems > 0 ? (currentPage - 1) * itemsPerPage + 1 : 0;
            const endItem = Math.min(currentPage * itemsPerPage, totalItems);

            document.getElementById('showing-start').textContent = startItem;
            document.getElementById('showing-end').textContent = endItem;
            document.getElementById('total-entries').textContent = totalItems;
            document.getElementById('current-page').textContent = currentPage;
            document.getElementById('total-pages').textContent = totalPages;

            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');

            prevBtn.disabled = currentPage <= 1;
            nextBtn.disabled = currentPage >= totalPages;
        }

        // Pagination event listeners
        document.getElementById('prev-btn').addEventListener('click', function() {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
            }
        });

        document.getElementById('next-btn').addEventListener('click', function() {
            const filteredData = currentFilter ? allKelurahanData.filter(item => item.kecamatanName === currentFilter) : allKelurahanData;
            const totalPages = Math.ceil(filteredData.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
            }
        });



        function toggleEditMode(rowId, kelurahanName, jumlah_kk, jumlah_laki_laki, jumlah_perempuan, jumlah_anak_anak, jumlah_lansia, jumlah_disabilitas) {
            const row = document.getElementById(rowId);
            const editBtn = row.querySelector('.edit-btn');

            if (editBtn.innerHTML.includes('bi-pencil-square')) { // Check if it's the edit icon
                enableInlineEdit(row, kelurahanName, jumlah_kk, jumlah_laki_laki, jumlah_perempuan, jumlah_anak_anak, jumlah_lansia, jumlah_disabilitas);
                editBtn.innerHTML = 'Save';
                editBtn.className = 'text-green-600 hover:text-green-900 edit-btn font-bold text-sm';
            } else {
                saveInlineEdit(row, kelurahanName);
                editBtn.innerHTML = `<i class="bi bi-pencil-square text-lg"></i>`;
                editBtn.className = 'text-blue-600 hover:text-blue-900 edit-btn';
            }
        }

        function enableInlineEdit(row, kelurahanName, jumlah_kk, jumlah_laki_laki, jumlah_perempuan, jumlah_anak_anak, jumlah_lansia, jumlah_disabilitas) {
            const cells = row.querySelectorAll('td');
            cells[3].innerHTML = `<input type="number" class="w-full px-2 py-1 border rounded jumlah-kk-input" value="${jumlah_kk}">`;
            cells[4].innerHTML = `<input type="number" class="w-full px-2 py-1 border rounded jumlah-laki-laki-input" value="${jumlah_laki_laki}">`;
            cells[5].innerHTML = `<input type="number" class="w-full px-2 py-1 border rounded jumlah-perempuan-input" value="${jumlah_perempuan}">`;
            cells[6].innerHTML = `<input type="number" class="w-full px-2 py-1 border rounded jumlah-anak-anak-input" value="${jumlah_anak_anak}">`;
            cells[7].innerHTML = `<input type="number" class="w-full px-2 py-1 border rounded jumlah-lansia-input" value="${jumlah_lansia}">`;
            cells[8].innerHTML = `<input type="number" class="w-full px-2 py-1 border rounded jumlah-disabilitas-input" value="${jumlah_disabilitas}">`;

            const inputs = row.querySelectorAll('input[type="number"]');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    updateTotal(row);
                });
            });
        }

        function updateTotal(row) {
            const jumlah_laki_laki = parseInt(row.querySelector('.jumlah-laki-laki-input').value) || 0;
            const jumlah_perempuan = parseInt(row.querySelector('.jumlah-perempuan-input').value) || 0;
            const jumlah_anak_anak = parseInt(row.querySelector('.jumlah-anak-anak-input').value) || 0;
            const jumlah_lansia = parseInt(row.querySelector('.jumlah-lansia-input').value) || 0;
            const jumlah_disabilitas = parseInt(row.querySelector('.jumlah-disabilitas-input').value) || 0;
            const total = jumlah_laki_laki + jumlah_perempuan + jumlah_anak_anak + jumlah_lansia + jumlah_disabilitas;
            row.querySelector('.total-penduduk').textContent = total;
        }

        function saveInlineEdit(row, kelurahanName) {
            const jumlah_kk = parseInt(row.querySelector('.jumlah-kk-input').value) || 0;
            const jumlah_laki_laki = parseInt(row.querySelector('.jumlah-laki-laki-input').value) || 0;
            const jumlah_perempuan = parseInt(row.querySelector('.jumlah-perempuan-input').value) || 0;
            const jumlah_anak_anak = parseInt(row.querySelector('.jumlah-anak-anak-input').value) || 0;
            const jumlah_lansia = parseInt(row.querySelector('.jumlah-lansia-input').value) || 0;
            const jumlah_disabilitas = parseInt(row.querySelector('.jumlah-disabilitas-input').value) || 0;

            if (!shapefileId || !kelurahanName) {
                Swal.fire({
                    icon: 'error',
                    title: 'Data Tidak Lengkap',
                    text: 'Shapefile ID atau nama kelurahan tidak tersedia.'
                });
                return;
            }

            const formData = new FormData();
            formData.append('shapefile_id', shapefileId);
            formData.append('kelurahan_name', kelurahanName);
            formData.append('jumlah_kk', jumlah_kk);
            formData.append('jumlah_laki_laki', jumlah_laki_laki);
            formData.append('jumlah_perempuan', jumlah_perempuan);
            formData.append('jumlah_anak_anak', jumlah_anak_anak);
            formData.append('jumlah_lansia', jumlah_lansia);
            formData.append('jumlah_disabilitas', jumlah_disabilitas);

            fetch('<?= BASEURL; ?>/admin/editDemografiKelurahan', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data demografi berhasil diperbarui.',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // Update local data stores
                    const kelurahanIndex = allKelurahanData.findIndex(item => item.kelurahanName === kelurahanName);
                    if (kelurahanIndex > -1) {
                        const updatedItem = {
                            ...allKelurahanData[kelurahanIndex],
                            jumlah_kk, jumlah_laki_laki, jumlah_perempuan, jumlah_anak_anak, jumlah_lansia, jumlah_disabilitas,
                            total_penduduk: jumlah_laki_laki + jumlah_perempuan + jumlah_anak_anak + jumlah_lansia + jumlah_disabilitas
                        };
                        allKelurahanData[kelurahanIndex] = updatedItem;
                    }
                    if (!demografiData[kelurahanName]) demografiData[kelurahanName] = {};
                    demografiData[kelurahanName] = {
                        jumlah_kk, jumlah_laki_laki, jumlah_perempuan, jumlah_anak_anak, jumlah_lansia, jumlah_disabilitas
                    };

                    // Update UI
                    row.cells[3].textContent = jumlah_kk;
                    row.cells[4].textContent = jumlah_laki_laki;
                    row.cells[5].textContent = jumlah_perempuan;
                    row.cells[6].textContent = jumlah_anak_anak;
                    row.cells[7].textContent = jumlah_lansia;
                    row.cells[8].textContent = jumlah_disabilitas;
                    row.cells[9].innerHTML = `<span class="font-semibold total-penduduk">${jumlah_laki_laki + jumlah_perempuan + jumlah_anak_anak + jumlah_lansia + jumlah_disabilitas}</span>`;
                } else {
                    throw new Error(data.message || 'Gagal menyimpan data');
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Terjadi kesalahan saat menyimpan data: ' + error.message
                });
            });
        }

        function downloadEnhancedTemplate() {
            if (!parsedFeatures || parsedFeatures.length === 0) {
                Swal.fire('Data Peta Belum Dimuat', 'Template kosong akan diunduh.', 'info');
                window.location.href = '<?= BASEURL; ?>admin/downloadTemplateExcel';
                return;
            }
            const kelurahanKeys = ['NAMOBJ', 'kelurahan', 'WADMKD', 'KDPPUM', 'NAME_4', 'nm_kel'];
            const kelurahanNames = parsedFeatures.map(feature => getProperty(feature.properties, kelurahanKeys));
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= BASEURL; ?>admin/downloadTemplateExcel';
            const hiddenField = document.createElement('input');
            hiddenField.type = 'hidden';
            hiddenField.name = 'kelurahan_names';
            hiddenField.value = JSON.stringify(kelurahanNames);
            form.appendChild(hiddenField);
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
        // Membuka Modal
    function openEditModal(id, nama) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('editBencanaModal').classList.remove('hidden');
    }

    // Menutup Modal
    function closeEditModal() {
        document.getElementById('editBencanaModal').classList.add('hidden');
    }

    // Konfirmasi Hapus
    function confirmDeleteBencana(id, nama) {
        Swal.fire({
            title: 'Hapus Data?',
            text: `Anda yakin ingin menghapus "${nama}"? File GeoTIFF terkait juga akan dihapus.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= BASEURL; ?>/admin/deleteJenisBencana';
                
                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = 'id';
                inputId.value = id;

                form.appendChild(inputId);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

 // ==========================================
    // LOGIKA PETA VISUALISASI BENCANA (MAP KE-2)
    // ==========================================

    var mapBencana = null;
    var currentGeotiffLayer = null;
    var lastRequestId = 0; 

    function initMapBencana() {
        var container = document.getElementById('map-bencana');
        if (!container) return;

        if (mapBencana !== null) {
            mapBencana.off();
            mapBencana.remove();
        }

        mapBencana = L.map('map-bencana', {
            center: [1.4404, 125.1217],
            zoom: 12,
            scrollWheelZoom: true 
        });

       var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { 
            attribution: 'OSM' 
        });
        var satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { 
            attribution: 'Esri' 
        });

        osm.addTo(mapBencana); 

        var baseMaps = {
            "Peta Jalan": osm,
            "Satelit": satelit
        };

        L.control.layers(baseMaps, null, { position: 'topright' }).addTo(mapBencana);

        setTimeout(function() {
            mapBencana.invalidateSize();
        }, 1000);
    }

    // Fungsi Utama Toggle Layer
    async function toggleBencanaLayer(btn, url) {
        if (!mapBencana) {
            console.error("Peta belum siap.");
            return;
        }

        lastRequestId++;
        const myRequestId = lastRequestId;

        const disasterName = btn.getAttribute('data-name');
        const isAlreadyActive = btn.getAttribute('data-active') === 'true';

        // 2. BERSIHKAN TOTAL (RESET UI & MAP)
        document.querySelectorAll('.btn-bencana').forEach(b => {
            b.setAttribute('data-active', 'false');
            b.classList.remove('bg-transparent', 'text-orange-500', 'border-orange-600');
            b.classList.add('bg-orange-500', 'text-white', 'border-orange-500');
            
            const originalName = b.getAttribute('data-name');
            if(originalName) b.innerText = originalName;
        });

        if (currentGeotiffLayer) {
            mapBencana.removeLayer(currentGeotiffLayer);
            currentGeotiffLayer = null;
        }

        if (isAlreadyActive) {
            return; 
        }

        // 4. AKTIFKAN VISUAL TOMBOL LOADING
        btn.setAttribute('data-active', 'true');
        btn.classList.remove('bg-orange-500', 'text-white', 'border-orange-500');
        btn.classList.add('bg-transparent', 'text-orange-500', 'border-orange-600');
        btn.innerText = "Memuat...";

        // 5. PROSES FETCH DATA (ASYNC)
        try {
            const response = await fetch(url);
            
            if (myRequestId !== lastRequestId) {
                console.log("Permintaan dibatalkan: User menekan tombol lain.");
                return;
            }

            if (!response.ok) throw new Error("File tidak ditemukan.");
            
            const arrayBuffer = await response.arrayBuffer();
            const georaster = await parseGeoraster(arrayBuffer);
            
            if (myRequestId !== lastRequestId) return;

            // 6. BUAT LAYER BARU [UPDATE WARNA GEO TIFF]
            const layer = new GeoRasterLayer({
                georaster: georaster,
                opacity: 0.7, 
                resolution: 96,
                pixelValuesToColorFn: function(values) {
                     // Jika data kosong/nodata
                     if (values[0] === 0 || isNaN(values[0])) return null;
                     
                     // Jika Anda ingin memastikan format RGB (Jika TIF multi-band)
                     if (values.length >= 3) {
                         return `rgba(${values[0]}, ${values[1]}, ${values[2]}, 0.8)`;
                     }
                     
                     // [FIX] Jangan memaksa merah, biarkan default library atau gunakan logic sederhana
                     return null; 
                }
            });
           
            if (myRequestId !== lastRequestId) return;

            // 7. TAMPILKAN KE PETA
            currentGeotiffLayer = layer;
            currentGeotiffLayer.addTo(mapBencana);
            
            try { 
                mapBencana.fitBounds(layer.getBounds()); 
            } catch(e) { 
                console.log("Bounds error ignored"); 
            }
            
            btn.innerText = disasterName;

        } catch (error) {
            console.error("Error GeoTIFF:", error);
            
            if (myRequestId === lastRequestId) {
                Swal.fire('Gagal', 'Gagal memuat file GeoTIFF.', 'error');
                
                btn.classList.remove('bg-transparent', 'text-orange-500', 'border-orange-600');
                btn.classList.add('bg-orange-500', 'text-white', 'border-orange-500');
                btn.setAttribute('data-active', 'false');
                btn.innerText = disasterName;
            }
        }
    }
    
    // Jalankan Init saat halaman siap
    document.addEventListener("DOMContentLoaded", function() {
        initMapBencana();
        initMapEvakuasi(); 

        // --- Logika Dropdown Titik Evakuasi ---
        const dropdownBencana = document.getElementById('jenis_bencana_evakuasi');
        const placeholderEvakuasi = document.getElementById('placeholder-evakuasi');
        const formEvakuasi = document.getElementById('form-evakuasi-container');
        const hiddenInputId = document.getElementById('bencana_id_form');

        if(dropdownBencana) {
            dropdownBencana.addEventListener('change', function() {
                const selectedValue = this.value;
                
                if (selectedValue) {
                    placeholderEvakuasi.classList.add('hidden');
                    formEvakuasi.classList.remove('hidden');
                    if(hiddenInputId) hiddenInputId.value = selectedValue;
                } else {
                    placeholderEvakuasi.classList.remove('hidden');
                    formEvakuasi.classList.add('hidden');
                    if(hiddenInputId) hiddenInputId.value = '';
                }
            });
        }
    });

    // Jalankan lagi saat semua aset (gambar/css) selesai dimuat untuk memastikan layout fix
    window.addEventListener("load", function() {
        if(mapBencana) {
            setTimeout(() => mapBencana.invalidateSize(), 500);
        }
        if(mapEvakuasi) {
            setTimeout(() => mapEvakuasi.invalidateSize(), 500);
        }
    });

    // Fungsi Buka Modal Edit
    function editTitik(id) {
        // Fetch data via AJAX
        fetch('<?= BASEURL; ?>/admin/getTitikEvakuasiByIdJson/' + id)
            .then(response => response.json())
            .then(data => {
                if(data) {
                    document.getElementById('edit_titik_id').value = data.id;
                    document.getElementById('edit_jenis_bencana').value = data.bencana_id;
                    document.getElementById('edit_nama_lokasi').value = data.nama_lokasi;
                    document.getElementById('edit_koordinat').value = data.koordinat;
                    document.getElementById('edit_kapasitas').value = data.kapasitas;
                    document.getElementById('edit_keterangan').value = data.keterangan;
                    
                    document.getElementById('editTitikModal').classList.remove('hidden');
                }
            })
            .catch(error => console.error('Error:', error));
    }

    // Fungsi Tutup Modal Edit
    function closeEditTitikModal() {
        document.getElementById('editTitikModal').classList.add('hidden');
    }

    // Fungsi Hapus Titik
    function hapusTitik(id) {
        Swal.fire({
            title: 'Hapus Titik Evakuasi?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= BASEURL; ?>/admin/deleteTitikEvakuasi/' + id;
            }
        });
    }

    // ==========================================
    // LOGIKA PETA TITIK EVAKUASI (MAP KE-3)
    // ==========================================
    
    var mapEvakuasi = null;
    var markersGroup = null;
    var titikEvakuasiData = <?php echo json_encode($data['titik_evakuasi']); ?>;

    // [BARU] Custom Icon Evakuasi (Sama seperti Public)
    var evacuationIcon = L.divIcon({
        className: 'custom-evac-icon',
        html: `<div style="background-color: #10b981; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center;">
            <i class="bi bi-person-arms-up text-white" style="font-size: 12px;"></i>
        </div>`,
        iconSize: [24, 24], iconAnchor: [12, 12], popupAnchor: [0, -14]
    });

    function initMapEvakuasi() {
        var container = document.getElementById('map-evakuasi');
        if (!container) return;

        mapEvakuasi = L.map('map-evakuasi').setView([-1.4404, 125.1217], 12); 

        // 1. [BARU] Base Layers
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: 'OSM' });
        var satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { attribution: 'Esri' });
        
        osm.addTo(mapEvakuasi);

        // 2. [BARU] Layer Control
        L.control.layers({
            "Peta Jalan": osm,
            "Satelit": satelit
        }, null, { position: 'topright' }).addTo(mapEvakuasi);

        markersGroup = L.layerGroup().addTo(mapEvakuasi);

        // Render awal (Tampilkan semua)
        renderMarkers('all');
    }

    function renderMarkers(filterType) {
        if (!mapEvakuasi || !markersGroup) return;

        markersGroup.clearLayers(); 
        var bounds = L.latLngBounds();
        var hasMarkers = false;

        titikEvakuasiData.forEach(titik => {
            if (filterType === 'all' || titik.jenis_bencana === filterType) {
                var parts = titik.koordinat.split(',');
                if(parts.length === 2) {
                    var lat = parseFloat(parts[0].trim());
                    var lng = parseFloat(parts[1].trim());

                    if (!isNaN(lat) && !isNaN(lng)) {
                        // [UPDATE] Gunakan custom icon dan style popup baru
                        var marker = L.marker([lat, lng], { icon: evacuationIcon })
                            .bindPopup(`
                                <div class="text-sm font-sans">
                                    <h4 class="font-bold text-green-700 mb-1 flex items-center">
                                        <i class="bi bi-safe-fill mr-1"></i> Titik Evakuasi
                                    </h4>
                                    <p class="font-bold text-gray-800 text-base border-b pb-1 mb-1">${titik.nama_lokasi}</p>
                                    <p class="text-gray-600 text-xs"><span class="font-semibold">Bencana:</span> ${titik.jenis_bencana}</p>
                                    <p class="text-gray-600 text-xs"><span class="font-semibold">Kapasitas:</span> ${titik.kapasitas} Jiwa</p>
                                    <p class="text-gray-500 text-xs italic mt-2 bg-gray-50 p-1 rounded border border-gray-100">${titik.keterangan || '-'}</p>
                                    
                                    <div class="mt-3 flex gap-2 justify-center border-t pt-2">
                                        <button onclick="editTitik(${titik.id})" class="text-blue-600 hover:text-blue-800 text-xs font-bold"><i class="bi bi-pencil"></i> Edit</button>
                                        <button onclick="hapusTitik(${titik.id})" class="text-red-600 hover:text-red-800 text-xs font-bold"><i class="bi bi-trash"></i> Hapus</button>
                                    </div>
                                </div>
                            `);
                        markersGroup.addLayer(marker);
                        bounds.extend([lat, lng]);
                        hasMarkers = true;
                    }
                }
            }
        });

        if (hasMarkers) {
            mapEvakuasi.fitBounds(bounds, { padding: [50, 50] });
        }
    }

    // Fungsi Filter Button Click
    function filterEvakuasi(type, btnElement) {
        document.querySelectorAll('.btn-filter-evakuasi').forEach(btn => {
            btn.classList.remove('bg-transparent', 'text-orange-500', 'active-filter');
            btn.classList.add('bg-orange-500', 'text-white');
        });

        btnElement.classList.remove('bg-orange-500', 'text-white');
        btnElement.classList.add('bg-transparent', 'text-orange-500', 'active-filter');

        renderMarkers(type);
    }

    </script>
</body>
</html>