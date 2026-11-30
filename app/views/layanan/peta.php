<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://cdn.tailwindcss.com"></script>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://unpkg.com/shpjs@latest/dist/shp.js"></script>
<script src="https://unpkg.com/proj4"></script>
<script src="https://unpkg.com/georaster"></script>
<script src="https://unpkg.com/georaster-layer-for-leaflet/dist/georaster-layer-for-leaflet.min.js"></script>

<style>
    /* Hapus Footer agar Peta Full Screen */
    footer, .footer, #footer, .footer-area { display: none !important; }

    #map-wrapper { position: relative; height: 100%; width: 100%; border-radius: 1rem; overflow: hidden; z-index: 0; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); background-color: #f1f5f9; border: 1px solid #e2e8f0; }
    #map { height: 100%; width: 100%; z-index: 1; }
    #map-layer-control { position: absolute; top: 24px; left: 24px; z-index: 400; max-width: 280px; max-height: 80vh; overflow-y: auto; transition: opacity 0.2s; }
    #map-analysis-control { position: absolute; top: 24px; right: 24px; z-index: 400; }
    #map-side-panel { position: absolute; top: 1rem; bottom: 1rem; right: 1rem; width: 350px; max-width: 90%; background-color: rgba(255, 255, 255, 0.98); backdrop-filter: blur(12px); border-radius: 1rem; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: -5px 0 25px rgba(0, 0, 0, 0.1); z-index: 500; transform: translateX(120%); transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; }
    #map-side-panel.open { transform: translateX(0); }
    #analysis-result-panel { position: absolute; top: 1rem; bottom: 1rem; right: 1rem; width: 350px; max-width: 90%; background-color: rgba(255, 255, 255, 0.98); backdrop-filter: blur(12px); border-radius: 1rem; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15); z-index: 510; transform: translateX(120%); transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; overflow: hidden; }
    #analysis-result-panel.active { transform: translateX(0); }
    
    #map-layer-control::-webkit-scrollbar, #panel-content::-webkit-scrollbar, #analysis-content::-webkit-scrollbar { width: 6px; }
    #map-layer-control::-webkit-scrollbar-track, #panel-content::-webkit-scrollbar-track, #analysis-content::-webkit-scrollbar-track { background: transparent; }
    #map-layer-control::-webkit-scrollbar-thumb, #panel-content::-webkit-scrollbar-thumb, #analysis-content::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
    
    .loading-pulse { animation: pulse-opacity 1.5s infinite; }
    @keyframes pulse-opacity { 0% { opacity: 0.6; } 50% { opacity: 1; } 100% { opacity: 0.6; } }

    #map-toast-loader { position: absolute; top: 20px; left: 50%; transform: translateX(-50%) translateY(-20px); z-index: 2000; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(8px); padding: 10px 24px; border-radius: 50px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); border: 1px solid rgba(249, 115, 22, 0.3); display: flex; align-items: center; gap: 12px; opacity: 0; pointer-events: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    #map-toast-loader.show { opacity: 1; transform: translateX(-50%) translateY(0); pointer-events: auto; }
</style>

<div style="height: calc(100vh - 80px); min-height: 700px;">
    <?php if (isset($data['shapefile']) && $data['shapefile']): ?>
        <div id="map-wrapper">
            
            <div class="absolute top-4 left-1/2 transform -translate-x-1/2 z-[400] pointer-events-none hidden md:block">
                <div class="bg-white/90 backdrop-blur-md px-6 py-2.5 rounded-full shadow-lg border border-slate-200/50 flex items-center gap-3 pointer-events-auto transition-transform hover:scale-105">
                    <span class="relative flex h-3 w-3"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span></span>
                    <span class="text-sm font-extrabold text-slate-700 tracking-wide uppercase">Peta Bencana Kota Bitung</span>
                </div>
            </div>

            <div id="map-toast-loader">
                <div class="animate-spin rounded-full h-5 w-5 border-t-2 border-b-2 border-orange-500"></div>
                <span id="toast-msg" class="font-bold text-sm text-orange-600 tracking-wide">Memuat Data Spasial...</span>
            </div>

            <div id="map-analysis-control">
                <button type="button" onclick="openAnalysisModal()" class="bg-white hover:bg-blue-50 text-blue-600 hover:text-blue-700 font-bold py-2.5 px-5 rounded-full shadow-lg border border-blue-100 flex items-center transition-all transform hover:scale-105 hover:shadow-xl">
                    <i class="bi bi-geo-alt-fill mr-2 text-xl"></i><span class="hidden md:inline">Analisa Lokasi Saya</span>
                </button>
            </div>

            <div id="layer-open-btn" class="absolute top-6 left-6 z-[400] hidden">
                <button type="button" onclick="openLayerControl()" class="bg-white hover:bg-orange-50 text-gray-700 hover:text-orange-500 w-10 h-10 rounded-full shadow-lg border border-gray-200 flex items-center justify-center transition-all transform hover:scale-110" title="Buka Layer"><i class="bi bi-stack text-xl"></i></button>
            </div>

            <div id="map-layer-control" class="bg-white/95 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-white/50 w-72 transition-all duration-300 hover:shadow-orange-500/10 group font-sans">
                <button type="button" onclick="closeLayerControl()" class="absolute top-2 right-2 text-slate-400 hover:text-red-500 w-6 h-6 flex items-center justify-center rounded-full hover:bg-red-50 transition-colors z-10"><i class="bi bi-x-lg text-sm"></i></button>

                <div class="mb-5 mt-1"> 
                    <div class="flex items-center justify-between mb-3 border-b border-gray-100 pb-2"><h4 class="font-bold text-gray-700 text-xs uppercase tracking-wider flex items-center"><i class="bi bi-stack text-orange-500 mr-2"></i> Tampilan Dasar</h4></div>
                    <div class="space-y-2">
                        <label class="cursor-pointer flex items-center justify-between p-2.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-orange-50 transition-all">
                            <div class="flex items-center"><div class="w-8 h-8 rounded-md bg-blue-100 text-blue-600 flex items-center justify-center mr-3 shadow-sm"><i class="bi bi-map-fill"></i></div><span class="text-sm font-bold text-gray-700">Peta Jalan</span></div>
                            <div class="relative"><input type="radio" name="baseLayer" value="osm" class="peer sr-only" checked><div class="w-11 h-6 bg-gray-300 rounded-full peer-focus:ring-2 peer-focus:ring-orange-300 peer-checked:bg-orange-500 transition-colors duration-300"></div><div class="absolute top-0.5 left-0.5 bg-white border border-gray-300 rounded-full h-5 w-5 transition-transform duration-300 transform peer-checked:translate-x-full peer-checked:border-white shadow-sm"></div></div>
                        </label>
                        <label class="cursor-pointer flex items-center justify-between p-2.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-orange-50 transition-all">
                            <div class="flex items-center"><div class="w-8 h-8 rounded-md bg-green-100 text-green-600 flex items-center justify-center mr-3 shadow-sm"><i class="bi bi-globe-americas"></i></div><span class="text-sm font-bold text-gray-700">Satelit</span></div>
                            <div class="relative"><input type="radio" name="baseLayer" value="satellite" class="peer sr-only"><div class="w-11 h-6 bg-gray-300 rounded-full peer-focus:ring-2 peer-focus:ring-orange-300 peer-checked:bg-orange-500 transition-colors duration-300"></div><div class="absolute top-0.5 left-0.5 bg-white border border-gray-300 rounded-full h-5 w-5 transition-transform duration-300 transform peer-checked:translate-x-full peer-checked:border-white shadow-sm"></div></div>
                        </label>
                    </div>
                </div>

                <div class="mb-5 border-b border-gray-100 pb-5">
                     <div class="flex items-center justify-between mb-3"><h4 class="font-bold text-gray-700 text-xs uppercase tracking-wider flex items-center"><i class="bi bi-grid-3x3-gap-fill text-blue-500 mr-2"></i> Batas Admin</h4></div>
                    <label class="cursor-pointer flex items-center justify-between p-2.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-blue-50 transition-all">
                        <div class="flex items-center"><div class="w-8 h-8 rounded-md bg-blue-100 text-blue-600 flex items-center justify-center mr-3 shadow-sm"><i class="bi bi-houses-fill"></i></div><span class="text-sm font-bold text-gray-700">Kelurahan</span></div>
                        <div class="relative"><input type="checkbox" id="kelurahanToggle" class="peer sr-only" checked onchange="toggleKelurahanLayer(this)"><div class="w-11 h-6 bg-gray-300 rounded-full peer peer-focus:ring-2 peer-focus:ring-blue-300 peer-checked:bg-blue-600 transition-colors duration-300"></div><div class="absolute top-0.5 left-0.5 bg-white border border-gray-300 rounded-full h-5 w-5 transition-transform duration-300 transform peer-checked:translate-x-full peer-checked:border-white shadow-sm"></div></div>
                    </label>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-3 border-b border-gray-100 pb-2"><h4 class="font-bold text-gray-700 text-xs uppercase tracking-wider flex items-center"><i class="bi bi-exclamation-triangle-fill text-red-500 mr-2"></i> Layer Bencana</h4></div>
                    
                    <div class="space-y-2 max-h-[300px] overflow-y-auto pr-1 custom-scrollbar">
                        <label class="cursor-pointer flex items-center justify-between p-2.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-slate-100 transition-all">
                            <div class="flex items-center"><div class="w-8 h-8 rounded-md bg-slate-200 text-slate-600 flex items-center justify-center mr-3 shadow-sm"><i class="bi bi-slash-circle"></i></div><span class="text-sm font-bold text-gray-700">Non-Aktif</span></div>
                            <div class="relative">
                                <input type="radio" name="disasterLayer" id="radio-none" value="none" class="peer sr-only" checked onchange="loadDisasterLayer(this)">
                                <div class="w-11 h-6 bg-gray-300 rounded-full peer-focus:ring-2 peer-focus:ring-slate-300 peer-checked:bg-slate-600 transition-colors duration-300"></div><div class="absolute top-0.5 left-0.5 bg-white border border-gray-300 rounded-full h-5 w-5 transition-transform duration-300 transform peer-checked:translate-x-full peer-checked:border-white shadow-sm"></div>
                            </div>
                        </label>

                        <?php if(!empty($data['daftar_bencana'])): ?>
                            <?php foreach($data['daftar_bencana'] as $bencana): ?>
                                <?php if(!empty($bencana['nama_file'])): ?>
                                    <label class="cursor-pointer flex items-center justify-between p-2.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-red-50 transition-all">
                                        <div class="flex items-center"><div class="w-8 h-8 rounded-md bg-red-100 text-red-600 flex items-center justify-center mr-3 shadow-sm"><i class="bi bi-layers-fill"></i></div><span class="text-sm font-bold text-gray-700"><?= htmlspecialchars($bencana['jenis_bencana']); ?></span></div>
                                        <div class="relative">
                                            <input type="radio" name="disasterLayer" 
                                                   id="radio-<?= htmlspecialchars($bencana['jenis_bencana']); ?>"
                                                   value="<?= htmlspecialchars($bencana['jenis_bencana']); ?>" 
                                                   data-url="<?= BASEURL . '/' . $bencana['storage_path']; ?>"
                                                   class="peer sr-only" 
                                                   onchange="loadDisasterLayer(this)">
                                            
                                            <div class="w-11 h-6 bg-gray-300 rounded-full peer-focus:ring-2 peer-focus:ring-red-300 peer-checked:bg-red-600 transition-colors duration-300"></div><div class="absolute top-0.5 left-0.5 bg-white border border-gray-300 rounded-full h-5 w-5 transition-transform duration-300 transform peer-checked:translate-x-full peer-checked:border-white shadow-sm"></div>
                                        </div>
                                    </label>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="flex flex-col items-center justify-center p-4 text-gray-400 italic bg-gray-50 rounded-lg border border-dashed border-gray-300"><i class="bi bi-folder-x text-2xl mb-1"></i><span class="text-xs">Tidak ada data bencana.</span></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div id="map-side-panel">
                <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-white/50 rounded-t-2xl"><h3 id="panel-title" class="font-bold text-slate-800 text-lg flex items-center"><i class="bi bi-info-circle-fill text-orange-500 mr-2"></i> Info Wilayah</h3><button type="button" onclick="closeSidePanel()" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 hover:bg-red-100 text-slate-500 hover:text-red-500 transition-colors"><i class="bi bi-x-lg"></i></button></div>
                <div id="panel-content" class="p-0 overflow-y-auto flex-grow text-sm text-slate-700"><div class="p-5 flex flex-col items-center justify-center h-48 text-center text-slate-400"><i class="bi bi-cursor-fill text-3xl mb-3 opacity-30"></i><p>Klik wilayah kelurahan pada peta untuk melihat detail.</p></div></div>
            </div>

            <div id="analysis-result-panel">
                <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-blue-50/50"><div class="flex items-center text-blue-700"><i class="bi bi-bar-chart-line-fill mr-2 text-xl"></i><h3 class="font-bold text-lg">Hasil Analisa Lokasi</h3></div><button type="button" onclick="closeAnalysisResult()" class="text-slate-400 hover:text-red-500 transition"><i class="bi bi-x-circle-fill text-2xl"></i></button></div>
                <div id="analysis-content" class="p-6 overflow-y-auto flex-grow"></div>
            </div>

            <div id="map"></div>
        </div>
    <?php else: ?>
        <div class="flex flex-col items-center justify-center h-full bg-slate-100 rounded-xl border-2 border-dashed border-slate-300"><i class="bi bi-map-fill text-6xl text-slate-300 mb-4"></i><p class="text-slate-500 font-medium">Data peta belum tersedia.</p></div>
    <?php endif; ?>
</div>

<div id="location-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[3000] hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all scale-100">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center"><h3 class="text-xl font-bold text-gray-800">Cek Lokasi Saya</h3><button type="button" onclick="closeAnalysisModal()" class="text-gray-400 hover:text-red-500 text-2xl">&times;</button></div>
        <div class="p-6 space-y-6">
            <div class="text-center"><button type="button" onclick="getLocationGPS()" class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-md transition-all flex items-center justify-center group"><i class="bi bi-crosshair mr-2 text-xl group-hover:rotate-45 transition-transform"></i>Gunakan Lokasi Saat Ini (GPS)</button><p class="text-xs text-gray-500 mt-2">Pastikan izin lokasi browser aktif.</p></div>
            <div class="relative flex py-2 items-center"><div class="flex-grow border-t border-gray-200"></div><span class="flex-shrink-0 mx-4 text-gray-400 text-sm">ATAU MANUAL</span><div class="flex-grow border-t border-gray-200"></div></div>
            <div>
                <div class="flex justify-between items-end mb-2"><label class="block text-sm font-medium text-gray-700">Input Koordinat (Lat, Long)</label><span id="coord-error-msg" class="hidden text-[11px] font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded border border-red-200 animate-pulse shadow-sm transition-all"><i class="bi bi-exclamation-circle-fill mr-1"></i> <span id="coord-error-text">Wajib Diisi!</span></span></div>
                <div><input type="text" id="input-coord" placeholder="Contoh: 1.4404, 125.1217" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all text-sm"></div>
                <button type="button" onclick="getLocationManual()" class="mt-3 w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 px-4 rounded-xl transition-all">Cek Koordinat</button>
            </div>
        </div>
    </div>
</div>

<script>
    function closeLayerControl() { document.getElementById('map-layer-control').classList.add('hidden'); document.getElementById('layer-open-btn').classList.remove('hidden'); }
    function openLayerControl() { document.getElementById('map-layer-control').classList.remove('hidden'); document.getElementById('layer-open-btn').classList.add('hidden'); }
    const openBtn = document.getElementById('layer-open-btn'); if (openBtn) L.DomEvent.disableClickPropagation(openBtn);
    
    // --- INISIALISASI PETA & Z-INDEX ---
    var map = L.map('map', { preferCanvas: true }).setView([1.4404, 125.1217], 12);
    
    // Trik Agar Poligon Bisa Diklik Walau Layer Raster Aktif
    map.createPane('disasterPane'); map.getPane('disasterPane').style.zIndex = 400; 
    map.createPane('shpPane'); map.getPane('shpPane').style.zIndex = 450;

    const customControls = ['map-layer-control', 'map-side-panel', 'analysis-result-panel', 'map-analysis-control'];
    customControls.forEach(id => { const el = document.getElementById(id); if (el) { L.DomEvent.disableClickPropagation(el); L.DomEvent.disableScrollPropagation(el); } });

    var osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' });
    var satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { attribution: '&copy; Esri' });
    osmLayer.addTo(map);

    document.querySelectorAll('input[name="baseLayer"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            if (this.value === 'osm') { map.addLayer(osmLayer); map.removeLayer(satelliteLayer); } else { map.addLayer(satelliteLayer); map.removeLayer(osmLayer); }
        });
    });

    var geojsonLayer = null; var activeDisasterName = null; var selectedLayer = null;
    var myLocationMarker = null; var routePolyline = null; var straightLinePolyline = null;
    var userLat = null; var userLng = null;
    var activeGeorasterData = null; 
    var activeDisasterLayer = null;

    var evacuationLayerGroup = L.layerGroup().addTo(map); 
    var titikEvakuasiData = <?= json_encode($data['titik_evakuasi'] ?? []); ?>; 
    var daftarBencanaData = <?= json_encode($data['daftar_bencana'] ?? []); ?>;
    
    var evacuationIcon = L.divIcon({ className: 'custom-evac-icon', html: `<div style="background-color: #10b981; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center; animation: pulse-green 2s infinite;"><i class="bi bi-person-arms-up text-white" style="font-size: 12px;"></i></div>`, iconSize: [24, 24], iconAnchor: [12, 12], popupAnchor: [0, -14] });
    var userIcon = L.divIcon({ className: 'user-icon', html: `<div style="background-color: #3b82f6; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 4px rgba(59,130,246,0.3); display: flex; align-items: center; justify-content: center;"><i class="bi bi-geo-alt-fill text-white" style="font-size: 12px;"></i></div>`, iconSize: [24, 24], iconAnchor: [12, 12], popupAnchor: [0, -14] });

    const styleSheet = document.createElement("style"); styleSheet.innerText = `@keyframes pulse-green { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); } 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } }`; document.head.appendChild(styleSheet);

    function openSidePanel() { closeAnalysisResult(); document.getElementById('map-side-panel').classList.add('open'); }
    function closeSidePanel() { document.getElementById('map-side-panel').classList.remove('open'); }

    function getHazardLevelFromRGB(r, g, b) {
        if ((r === 0 && g === 0 && b === 0) || (r === 255 && g === 255 && b === 255)) return null; 
        let rNorm = r / 255.0, gNorm = g / 255.0, bNorm = b / 255.0;
        let cMax = Math.max(rNorm, gNorm, bNorm), cMin = Math.min(rNorm, gNorm, bNorm); let delta = cMax - cMin;
        let h = 0;
        if (delta !== 0) {
            if (cMax === rNorm) h = 60 * (((gNorm - bNorm) / delta) % 6);
            else if (cMax === gNorm) h = 60 * (((bNorm - rNorm) / delta) + 2);
            else h = 60 * (((rNorm - gNorm) / delta) + 4);
        }
        if (h < 0) h += 360;
        let s = cMax === 0 ? 0 : delta / cMax; let v = cMax;
        if (v < 0.1 || s < 0.2) return null; 
        if (h >= 330 || h <= 30) return { label: 'Tinggi', textClass: 'text-red-700', bgClass: 'bg-red-200', borderClass: 'border-l-red-600', iconColor: 'text-red-600' };
        else if (h > 30 && h <= 70) return { label: 'Sedang', textClass: 'text-yellow-700', bgClass: 'bg-yellow-200', borderClass: 'border-l-yellow-500', iconColor: 'text-yellow-500' };
        else if (h > 70 && h <= 160) return { label: 'Rendah', textClass: 'text-green-700', bgClass: 'bg-green-200', borderClass: 'border-l-green-500', iconColor: 'text-green-500' };
        else if (h > 160 && h <= 260) return { label: 'Rendah (Aman)', textClass: 'text-blue-700', bgClass: 'bg-blue-200', borderClass: 'border-l-blue-500', iconColor: 'text-blue-500' };
        return null;
    }

    function getHazardLevelSingleBand(value, minVal, maxVal) {
        if(minVal === maxVal) return { label: 'Terdampak', textClass: 'text-red-700', bgClass: 'bg-red-100', borderClass: 'border-l-red-500', iconColor: 'text-red-600' };
        let range = maxVal - minVal; let third = range / 3;
        if (value >= minVal + 2 * third) return { label: 'Tinggi', textClass: 'text-red-700', bgClass: 'bg-red-200', borderClass: 'border-l-red-600', iconColor: 'text-red-600' };
        else if (value >= minVal + third) return { label: 'Sedang', textClass: 'text-yellow-700', bgClass: 'bg-yellow-200', borderClass: 'border-l-yellow-500', iconColor: 'text-yellow-500' };
        else return { label: 'Rendah', textClass: 'text-green-700', bgClass: 'bg-green-200', borderClass: 'border-l-green-500', iconColor: 'text-green-500' };
    }

    // =========================================================================
    // LAYER LOADING SYSTEM DENGAN BACKGROUND FETCH
    // =========================================================================
    
    let currentRenderToken = 0;           
    const georasterDataCache = {};        

    document.addEventListener("DOMContentLoaded", function() {
        const kelToggle = document.getElementById('kelurahanToggle');
        if (kelToggle) {
            const savedState = sessionStorage.getItem('kel_layer_on');
            if (savedState === 'false') {
                kelToggle.checked = false;
            } else {
                kelToggle.checked = true; 
                sessionStorage.setItem('kel_layer_on', 'true');
            }
        }

        const radios = document.querySelectorAll('input[name="disasterLayer"][data-url]');
        radios.forEach(radio => {
            const url = radio.getAttribute('data-url');
            const name = radio.value;
            fetch(url).then(res => res.arrayBuffer()).then(buffer => parseGeoraster(buffer)).then(georaster => {
                georasterDataCache[name] = georaster; 
            }).catch(e => console.error("Gagal pre-load:", e));
        });
    });

    function toggleKelurahanLayer(checkbox) {
        sessionStorage.setItem('kel_layer_on', checkbox.checked);
        if (!geojsonLayer) return;
        if (checkbox.checked) { 
            geojsonLayer.addTo(map); 
            geojsonLayer.bringToBack(); 
        } else { 
            map.removeLayer(geojsonLayer); 
        }
    }

    async function loadDisasterLayer(radioInput) {
        currentRenderToken++;
        const myToken = currentRenderToken;

        const url = radioInput.getAttribute('data-url');
        const name = radioInput.value;
        const loader = document.getElementById('map-toast-loader');

        if (name !== 'none') {
            loader.classList.add('show');
            document.getElementById('toast-msg').innerText = 'Memuat Data Spasial...';
        }

        map.eachLayer(function(layer) {
            if (layer.options && layer.options.pane === 'disasterPane') {
                map.removeLayer(layer);
            }
        });
        
        const dPane = map.getPane('disasterPane');
        if (dPane) dPane.innerHTML = '';

        activeDisasterName = null;
        activeDisasterLayer = null;
        activeGeorasterData = null;

        evacuationLayerGroup.clearLayers();
        if (routePolyline) map.removeLayer(routePolyline); 
        if (straightLinePolyline) map.removeLayer(straightLinePolyline);

        if (name === 'none') {
            loader.classList.remove('show');
            return;
        }

        try {
            let georaster;

            if (georasterDataCache[name]) {
                georaster = georasterDataCache[name];
            } else {
                document.getElementById('toast-msg').innerText = 'Mengunduh Data...';
                const response = await fetch(url);
                if (!response.ok) throw new Error("Gagal mengunduh file GeoTIFF.");
                const arrayBuffer = await response.arrayBuffer();

                if (myToken !== currentRenderToken) return; 

                document.getElementById('toast-msg').innerText = 'Menganalisa Pixel...';
                georaster = await parseGeoraster(arrayBuffer);

                if (myToken !== currentRenderToken) return; 
                georasterDataCache[name] = georaster; 
            }

            if (myToken !== currentRenderToken) return; 

            document.getElementById('toast-msg').innerText = 'Merender Peta...';

            const layer = new GeoRasterLayer({
                georaster: georaster,
                opacity: 0.8, 
                resolution: 64, 
                pane: 'disasterPane', 
                interactive: false, 
                pixelValuesToColorFn: function(values) {
                     if (values[0] === 0 || isNaN(values[0])) return null;
                     if (values.length >= 3) return `rgba(${values[0]}, ${values[1]}, ${values[2]}, 0.8)`;
                     if (values.length === 1) return `rgba(220, 38, 38, 0.7)`; 
                     return null; 
                }
            });

            if (myToken !== currentRenderToken) return;

            layer.addTo(map);
            activeDisasterLayer = layer;
            activeGeorasterData = georaster;
            activeDisasterName = name;

            updateEvacuationMarkers(name);

            setTimeout(() => {
                if (myToken === currentRenderToken) {
                    map.panBy([1, 0], {animate: false});
                    map.panBy([-1, 0], {animate: false});
                }
            }, 50);

        } catch (error) {
            console.error(error);
        } finally {
            if (myToken === currentRenderToken) {
                loader.classList.remove('show');
            }
        }
    }

    // =========================================================================

    function updateEvacuationMarkers(disasterType) {
        evacuationLayerGroup.clearLayers();
        if (!disasterType || disasterType === 'none') return;

        titikEvakuasiData.forEach(titik => {
            if (titik.jenis_bencana === disasterType) {
                var parts = titik.koordinat.split(',');
                if (parts.length === 2) {
                    var lat = parseFloat(parts[0].trim());
                    var lng = parseFloat(parts[1].trim());

                    if (!isNaN(lat) && !isNaN(lng)) {
                        var marker = L.marker([lat, lng], { icon: evacuationIcon })
                            .bindPopup(`
                                <div class="text-sm">
                                    <h4 class="font-bold text-green-700 mb-1"><i class="bi bi-safe-fill mr-1"></i>Titik Evakuasi</h4>
                                    <p class="font-semibold text-gray-800">${titik.nama_lokasi}</p>
                                    <p class="text-gray-600 text-xs mt-1">Kapasitas: ${titik.kapasitas} Jiwa</p>
                                    <p class="text-gray-600 text-[11px] font-mono mt-0.5"><i class="bi bi-geo-alt mr-1"></i>Koordinat: ${lat.toFixed(5)}, ${lng.toFixed(5)}</p>
                                    <p class="text-gray-500 text-xs italic mt-1">${titik.keterangan || ''}</p>
                                    <button type="button" onclick="selectPointFromMap('${lat}', '${lng}', '${titik.nama_lokasi.replace(/'/g, "\\'")}', '${titik.jenis_bencana.replace(/'/g, "\\'")}')" class="mt-2 w-full bg-blue-500 text-white text-xs py-1 rounded hover:bg-blue-600">Rute ke Sini</button>
                                </div>
                            `);
                        evacuationLayerGroup.addLayer(marker);
                    }
                }
            }
        });
    }

    function openAnalysisModal() { document.getElementById('location-modal').classList.remove('hidden'); document.getElementById('location-modal').classList.add('flex'); }
    function closeAnalysisModal() { document.getElementById('location-modal').classList.add('hidden'); document.getElementById('location-modal').classList.remove('flex'); }
    function closeAnalysisResult() { document.getElementById('analysis-result-panel').classList.remove('active'); }

    function getLocationGPS() {
        if (navigator.geolocation) {
            closeAnalysisModal();
            const loader = document.getElementById('map-toast-loader');
            document.getElementById('toast-msg').innerText = 'Mencari Lokasi GPS...';
            loader.classList.add('show');
            
            navigator.geolocation.getCurrentPosition(
                (position) => { 
                    loader.classList.remove('show');
                    analyzePosition(position.coords.latitude, position.coords.longitude); 
                },
                (error) => { 
                    loader.classList.remove('show');
                    console.warn("Gagal membaca lokasi GPS. Kode error: " + error.code);
                }
            );
        } else {
            console.warn("Geolocation tidak didukung oleh browser Anda.");
        }
    }

    function getLocationManual() {
        const inputEl = document.getElementById('input-coord');
        const errorContainer = document.getElementById('coord-error-msg');
        const errorText = document.getElementById('coord-error-text');
        const inputVal = inputEl.value;

        const showCustomError = (message) => {
            errorText.innerText = message;
            errorContainer.classList.remove('hidden');
            inputEl.classList.remove('border-gray-300', 'focus:ring-blue-500');
            inputEl.classList.add('border-red-500', 'ring-2', 'ring-red-200', 'bg-red-50/20');
            
            inputEl.addEventListener('input', function() {
                errorContainer.classList.add('hidden');
                inputEl.classList.remove('border-red-500', 'ring-2', 'ring-red-200', 'bg-red-50/20');
                inputEl.classList.add('border-gray-300', 'focus:ring-blue-500');
            }, { once: true });
        };
        
        if (!inputVal || inputVal.trim() === '') { showCustomError("Wajib Diisi!"); return; }
        const parts = inputVal.split(',');
        if (parts.length !== 2) { showCustomError("Format Salah! (Lat, Long)"); return; }
        
        const lat = parseFloat(parts[0].trim());
        const lng = parseFloat(parts[1].trim());
        
        if (isNaN(lat) || isNaN(lng)) { showCustomError("Koordinat tidak valid!"); return; }
        
        errorContainer.classList.add('hidden');
        inputEl.classList.remove('border-red-500', 'ring-2', 'ring-red-200', 'bg-red-50/20');
        inputEl.classList.add('border-gray-300', 'focus:ring-blue-500');
        
        closeAnalysisModal();
        analyzePosition(lat, lng);
    }

    function analyzePosition(lat, lng) {
        userLat = lat; userLng = lng;

        if (myLocationMarker) map.removeLayer(myLocationMarker);
        if (routePolyline) map.removeLayer(routePolyline);
        if (straightLinePolyline) map.removeLayer(straightLinePolyline);

        myLocationMarker = L.marker([lat, lng], { icon: userIcon }).addTo(map);
        map.setView([lat, lng], 15);
        
        myLocationMarker.on('click', function() { closeSidePanel(); document.getElementById('analysis-result-panel').classList.add('active'); });
        myLocationMarker.bindTooltip("Lokasi Saya", { permanent: false, direction: 'top' });

        let foundKelurahan = null; let foundKecamatan = null;

        if (geojsonLayer) {
            geojsonLayer.eachLayer(function(layer) {
                const geometry = layer.feature.geometry;
                let polygons = [];
                if (geometry.type === 'Polygon') polygons.push(geometry.coordinates[0]);
                else if (geometry.type === 'MultiPolygon') geometry.coordinates.forEach(p => polygons.push(p[0]));

                for (let i = 0; i < polygons.length; i++) {
                    if (isPointInPolygon([lng, lat], polygons[i])) { 
                        foundKelurahan = getProperty(layer.feature.properties, ['NAMOBJ', 'kelurahan', 'nm_kel']);
                        foundKecamatan = getProperty(layer.feature.properties, ['WADMKC', 'kecamatan', 'nm_kec']);
                        break;
                    }
                }
            });
        }

        const resultPanel = document.getElementById('analysis-result-panel');
        const resultContent = document.getElementById('analysis-content');

        closeSidePanel();
        
        if (!foundKelurahan) {
            resultContent.innerHTML = `<div class="text-center py-4"><i class="bi bi-exclamation-octagon-fill text-red-500 text-4xl mb-3"></i><h4 class="font-bold text-gray-800">Luar Wilayah Jangkauan</h4><p class="text-gray-600 mt-2 text-sm">Lokasi Anda terdeteksi di luar wilayah administratif Kota Bitung.</p></div>`;
        } else {
            resultContent.innerHTML = `
                <div class="space-y-4">
                    <div class="flex items-start space-x-3 bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <i class="bi bi-check-circle-fill text-blue-600 text-xl mt-1"></i>
                        <div><h4 class="font-bold text-gray-800">Lokasi Teridentifikasi</h4><p class="text-sm text-gray-700">Kelurahan <strong>${foundKelurahan}</strong>, Kec. ${foundKecamatan}</p><p class="text-xs text-gray-500 mt-1 font-mono">${lat.toFixed(5)}, ${lng.toFixed(5)}</p></div>
                    </div>
                    <div>
                        <h5 class="text-sm font-bold text-gray-800 mb-2">Analisa Bahaya Bencana:</h5>
                        <div id="disaster-impact-list" class="mt-2"><div class="flex items-center text-gray-500 text-sm loading-pulse"><i class="bi bi-hourglass-split mr-2"></i> Memindai data bencana...</div></div>
                    </div>
                </div>
            `;
            checkAllDisasters(lat, lng);
        }
        resultPanel.classList.add('active');
    }

    async function checkAllDisasters(lat, lng) {
        const listContainer = document.getElementById('disaster-impact-list');
        listContainer.innerHTML = '<div class="flex items-center justify-center p-4"><div class="animate-spin rounded-full h-6 w-6 border-b-2 border-orange-500 mr-3"></div><span class="text-sm text-gray-600 font-medium">Menganalisa semua ancaman...</span></div>'; 

        const activeDisasters = daftarBencanaData.filter(d => d.nama_file && d.storage_path);
        if (activeDisasters.length === 0) { 
            listContainer.innerHTML = '<p class="text-xs text-gray-500 italic p-3 bg-gray-50 rounded-lg border border-gray-200">Tidak ada data peta bencana aktif.</p>'; 
            return; 
        }

        const promises = activeDisasters.map(bencana => checkSingleDisasterImpact(bencana, lat, lng));
        const results = await Promise.all(promises);

        // Ambil data layer bencana yang sedang aktif/dinyalakan
        const activeRadio = document.querySelector('input[name="disasterLayer"]:checked');
        const activeType = activeRadio ? activeRadio.value : 'none';

        // Sorting: Prioritaskan layer yang sedang aktif di posisi teratas, lalu urutkan berdasarkan index bahaya
        results.sort((a, b) => {
            if (a.name === activeType) return -1;
            if (b.name === activeType) return 1;
            return b.score - a.score;
        });
        
        listContainer.innerHTML = results.map(r => r.html).join('');

        // =====================================================================
        // AUTO-TRIGGER RUTE JIKA LAYER SEDANG AKTIF DAN BUKAN STATUS AMAN
        // =====================================================================
        if (activeType !== 'none') {
            const activeResult = results.find(r => r.name === activeType);
            // Cek apabila nilai score > 0 (artinya Bahaya Tinggi/Sedang/Rendah, bukan Aman)
            if (activeResult && activeResult.score > 0) {
                const idSafe = activeType.replace(/[^a-zA-Z0-9]/g, '_');
                const containerId = 'route-' + idSafe;
                
                if (document.getElementById(containerId)) {
                    document.querySelectorAll('.route-detail-container').forEach(el => { 
                        if (el.id !== containerId) el.classList.add('hidden'); 
                    });
                    findNearestEvacuation(activeType, containerId);
                }
            }
        }
    }

    async function checkSingleDisasterImpact(bencana, lat, lng) {
        try {
            const url = '<?= BASEURL; ?>/' + bencana.storage_path;
            let georaster;

            if (georasterDataCache[bencana.jenis_bencana]) {
                georaster = georasterDataCache[bencana.jenis_bencana];
            } else {
                const response = await fetch(url);
                if (!response.ok) throw new Error("File not found");
                const arrayBuffer = await response.arrayBuffer();
                georaster = await parseGeoraster(arrayBuffer);
                georasterDataCache[bencana.jenis_bencana] = georaster; 
            }

            if (lat < georaster.ymin || lat > georaster.ymax || lng < georaster.xmin || lng > georaster.xmax) {
                return buildSafeItem(bencana.jenis_bencana);
            }

            const x = Math.floor((lng - georaster.xmin) / georaster.pixelWidth);
            const y = Math.floor((georaster.ymax - lat) / georaster.pixelHeight);

            if (georaster.values) {
                let hazardLevelObj = null;
                // Anti JS Crash
                if (georaster.values.length >= 3) {
                    const r = georaster.values[0]?.[y]?.[x]; const g = georaster.values[1]?.[y]?.[x]; const b = georaster.values[2]?.[y]?.[x];
                    if (r !== undefined && g !== undefined && b !== undefined) {
                        hazardLevelObj = getHazardLevelFromRGB(r, g, b);
                    }
                } 
                else if (georaster.values.length === 1) {
                    const value = georaster.values[0]?.[y]?.[x]; const noData = georaster.noDataValue;
                    if (value !== undefined && value !== noData && value > 0 && !isNaN(value)) {
                        const minVal = georaster.mins[0]; const maxVal = georaster.maxs[0];
                        hazardLevelObj = getHazardLevelSingleBand(value, minVal, maxVal);
                    }
                }
                if (hazardLevelObj) {
                    return buildDangerItem(bencana.jenis_bencana, hazardLevelObj);
                }
            }
            return buildSafeItem(bencana.jenis_bencana);
        } catch (e) { 
            console.error(e); 
            return {
                name: bencana.jenis_bencana,
                score: -1, 
                html: `<div class="p-3 bg-gray-50 border border-gray-200 rounded-xl mb-3 text-xs text-gray-500 flex items-center shadow-sm"><i class="bi bi-exclamation-circle text-gray-400 mr-2"></i> Gagal memuat data ${bencana.jenis_bencana}</div>`
            }; 
        }
    }

    function buildSafeItem(name) {
        const safeName = name.replace(/'/g, "\\'"); const idSafe = name.replace(/[^a-zA-Z0-9]/g, '_');
        
        // Return Object: Score 0 (Aman). Tombol Evakuasi Pencegahan dikembalikan.
        return {
            name: name,
            score: 0,
            html: `
            <div class="flex flex-col bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-3">
                <div class="flex items-center justify-between p-3 border-l-4 border-green-500 bg-green-50/40">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3 shadow-inner"><i class="bi bi-shield-check text-lg"></i></div>
                        <span class="text-sm font-bold text-gray-800">${name}</span>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="text-[8px] text-gray-500 font-bold uppercase tracking-wider mb-0.5">Status Bahaya</span>
                        <span class="text-[10px] font-extrabold text-green-700 bg-green-100 border border-green-300 px-2.5 py-1 rounded-full uppercase tracking-wider shadow-sm">Aman</span>
                    </div>
                </div>
                <div class="p-2 bg-gray-50/80 border-t border-gray-100">
                   <button type="button" onclick="activateAndEvacuate('${safeName}', 'route-${idSafe}')" class="w-full bg-white hover:bg-green-50 text-green-700 border border-green-200 text-xs font-bold py-2 px-3 rounded-lg shadow-sm flex items-center justify-center transition-all duration-200">
                       <i class="bi bi-sign-turn-right-fill mr-2"></i> Rute Evakuasi Pencegahan
                   </button>
                   <div id="route-${idSafe}" class="route-detail-container hidden mt-2 pt-2 border-t border-gray-200 text-sm"></div>
                </div>
            </div>`
        };
    }

    function buildDangerItem(name, hazardLevel) {
        const safeName = name.replace(/'/g, "\\'"); const idSafe = name.replace(/[^a-zA-Z0-9]/g, '_');
        
        // Tentukan Score berdasarkan tingkat bahaya
        let score = 1;
        if (hazardLevel.label === 'Tinggi') score = 3;
        else if (hazardLevel.label === 'Sedang') score = 2;
        else if (hazardLevel.label === 'Rendah') score = 1;

        const borderClass = hazardLevel.borderClass.replace('border-l-', 'border-');

        // Return Object: Score 1-3
        return {
            name: name,
            score: score,
            html: `
            <div class="flex flex-col bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-3">
                <div class="flex items-center justify-between p-3 border-l-4 ${hazardLevel.borderClass} ${hazardLevel.bgClass.replace('200','50/50')}">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full ${hazardLevel.bgClass} ${hazardLevel.iconColor} flex items-center justify-center mr-3 shadow-inner"><i class="bi bi-exclamation-triangle-fill text-lg"></i></div>
                        <span class="text-sm font-bold text-gray-800">${name}</span>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="text-[8px] text-gray-500 font-bold uppercase tracking-wider mb-0.5">Indeks Bahaya</span>
                        <span class="text-[10px] font-extrabold ${hazardLevel.textClass} ${hazardLevel.bgClass} border ${borderClass.replace('600','300')} px-2.5 py-1 rounded-full uppercase tracking-wider animate-pulse shadow-sm">${hazardLevel.label}</span>
                    </div>
                </div>
                <div class="p-2 bg-gray-50/80 border-t border-gray-100">
                   <button type="button" onclick="activateAndEvacuate('${safeName}', 'route-${idSafe}')" class="w-full bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-3 rounded-lg shadow-md flex items-center justify-center transition-all duration-200">
                       <i class="bi bi-sign-turn-right-fill mr-2"></i> Evakuasi Sekarang
                   </button>
                   <div id="route-${idSafe}" class="route-detail-container hidden mt-2 pt-2 border-t border-gray-200 text-sm"></div>
                </div>
            </div>`
        };
    }

    // =========================================================================

    function activateAndEvacuate(disasterType, containerId, targetLocName = null) {
        document.querySelectorAll('.route-detail-container').forEach(el => { if (el.id !== containerId) el.classList.add('hidden'); });
        
        const radios = document.getElementsByName('disasterLayer');
        for (let r of radios) {
            if (r.value === disasterType) {
                if (!r.checked) { 
                    r.checked = true; 
                    loadDisasterLayer(r);
                }
                break;
            }
        }
        document.getElementById('map').scrollIntoView({ behavior: 'smooth' });
        findNearestEvacuation(disasterType, containerId, targetLocName);
    }

    function findNearestEvacuation(disasterType, containerId, targetLocName = null) {
        if (!userLat || !userLng) return;
        const targetDiv = document.getElementById(containerId);
        targetDiv.classList.remove('hidden');
        targetDiv.innerHTML = '<p class="loading-pulse flex items-center text-xs text-gray-500"><i class="bi bi-arrow-repeat mr-2"></i> Menganalisa rute evakuasi...</p>';

        let points = [];
        titikEvakuasiData.forEach(titik => {
            if (titik.jenis_bencana === disasterType) {
                const parts = titik.koordinat.split(',');
                if (parts.length === 2) {
                    const tLat = parseFloat(parts[0]); const tLng = parseFloat(parts[1]);
                    points.push({ 
                        ...titik, 
                        lat: tLat, 
                        lng: tLng, 
                        distance: map.distance([userLat, userLng], [tLat, tLng]) 
                    });
                }
            }
        });

        points.sort((a, b) => a.distance - b.distance);

        if (points.length > 0) {
            let html = `<div class="space-y-2 mt-1">`;
            points.forEach((pt, index) => {
                const uniqueId = containerId + '-pt-' + index;
                const isNearest = index === 0;
                const badge = isNearest ? `<span class="ml-2 bg-green-100 text-green-700 text-[10px] px-1.5 rounded font-bold uppercase">Terdekat</span>` : '';
                
                html += `
                    <div class="border border-gray-200 rounded overflow-hidden">
                        <button type="button" onclick="selectRouteItem(${pt.lat}, ${pt.lng}, '${uniqueId}', '${pt.nama_lokasi}', '${disasterType}')" class="w-full text-left p-2 bg-gray-50 hover:bg-blue-50 flex justify-between items-center transition-colors">
                            <div><p class="text-xs font-bold text-gray-700">${pt.nama_lokasi} ${badge}</p><p class="text-[10px] text-gray-500">Jarak lurus: ${(pt.distance/1000).toFixed(2)} km</p></div>
                            <i class="bi bi-chevron-down text-gray-400 text-xs"></i>
                        </button>
                        <div id="detail-${uniqueId}" class="route-item-content hidden bg-white p-2 border-t border-gray-100"></div>
                    </div>
                `;
            });
            html += `</div>`;
            targetDiv.innerHTML = html;

            let selectedIndex = 0; 
            if (targetLocName) {
                const foundIndex = points.findIndex(p => p.nama_lokasi === targetLocName);
                if (foundIndex !== -1) selectedIndex = foundIndex;
            }
            const selectedPoint = points[selectedIndex];
            selectRouteItem(selectedPoint.lat, selectedPoint.lng, containerId + '-pt-' + selectedIndex, selectedPoint.nama_lokasi, disasterType);

        } else {
            targetDiv.innerHTML = `<p class="text-red-500 font-bold text-xs"><i class="bi bi-x-circle"></i> Tidak ditemukan titik evakuasi.</p>`;
        }
    }

    function selectRouteItem(lat, lng, detailId, locName, disasterType) {
        const parentContainer = document.getElementById('detail-' + detailId).closest('.space-y-2');
        if(parentContainer) {
            parentContainer.querySelectorAll('.route-item-content').forEach(el => el.classList.add('hidden'));
            parentContainer.querySelectorAll('button').forEach(btn => {
                btn.classList.remove('bg-blue-100', 'border-l-4', 'border-blue-500'); btn.classList.add('bg-gray-50');
            });
        }
        const detailDiv = document.getElementById('detail-' + detailId);
        detailDiv.classList.remove('hidden');
        const activeBtn = detailDiv.previousElementSibling;
        activeBtn.classList.remove('bg-gray-50');
        activeBtn.classList.add('bg-blue-100', 'border-l-4', 'border-blue-500');

        calculateRouteTo(lat, lng, detailId);
    }

    function selectPointFromMap(lat, lng, locName, disasterType) {
        if (!userLat || !userLng) { openAnalysisModal(); return; }
        document.getElementById('analysis-result-panel').classList.add('active');
        const idSafe = disasterType.replace(/[^a-zA-Z0-9]/g, '_');
        activateAndEvacuate(disasterType, 'route-' + idSafe, locName);
    }

    async function calculateRouteTo(destLat, destLng, detailId) {
        if (!userLat || !userLng) return;
        const detailBox = document.getElementById(`detail-${detailId}`);
        if(detailBox) detailBox.innerHTML = '<p class="text-xs text-blue-500 loading-pulse flex items-center"><i class="bi bi-arrow-repeat mr-1"></i> Menghitung rute...</p>';

        if (routePolyline) map.removeLayer(routePolyline);
        if (straightLinePolyline) map.removeLayer(straightLinePolyline);

        const straightDist = map.distance([userLat, userLng], [destLat, destLng]);
        
        const straightDistKm = (straightDist / 1000).toFixed(2);

        straightLinePolyline = L.polyline([[userLat, userLng], [destLat, destLng]], { color: '#ef4444', weight: 2, dashArray: '4, 4', opacity: 0.5 }).addTo(map);

        const url = `https://router.project-osrm.org/route/v1/walking/${userLng},${userLat};${destLng},${destLat}?overview=full&geometries=geojson`;

        try {
            const response = await fetch(url);
            const data = await response.json();

            if (data.code === 'Ok' && data.routes.length > 0) {
                const route = data.routes[0];
                const coordinates = route.geometry.coordinates.map(coord => [coord[1], coord[0]]); 
                const routeDistKm = (route.distance / 1000).toFixed(2);

                routePolyline = L.polyline(coordinates, { color: '#0ea5e9', weight: 5, opacity: 0.8, lineCap: 'round' }).addTo(map);
                const group = new L.featureGroup([routePolyline, straightLinePolyline]);
                map.fitBounds(group.getBounds(), { padding: [50, 50] });

                const isDetour = route.distance > (straightDist * 1.5);
                const detourWarning = isDetour ? `<div class="mt-2 text-[10px] text-orange-700 bg-orange-50 p-2 rounded border border-orange-200 flex items-start"><i class="bi bi-info-circle-fill mr-1.5 mt-0.5"></i> <span>Rute memutar (${routeDistKm} km). Patokan arah lurus bisa jadi jalan alternatif.</span></div>` : '';

                const errorDistanceKm = Math.abs(routeDistKm - straightDistKm).toFixed(2);

                if(detailBox) {
                    detailBox.innerHTML = `
                        <div class="animate-[fadeIn_0.5s] space-y-2 mt-1">
                            <div class="flex justify-between items-center text-blue-700 bg-blue-50 p-2 rounded border border-blue-100">
                                <span class="text-[10px] uppercase font-bold"><i class="bi bi-person-walking mr-1"></i> Rute OSRM</span>
                                <span class="font-bold text-sm">${routeDistKm} km</span>
                            </div>
                            <div class="flex justify-between items-center text-red-600 bg-white p-2 rounded border border-red-100 shadow-sm">
                                <span class="text-[10px] uppercase font-bold"><i class="bi bi-cursor mr-1"></i> Haversine Lurus</span>
                                <span class="font-bold text-sm">${straightDistKm} km</span>
                            </div>
                            <div class="flex justify-between items-center text-orange-600 bg-orange-50 p-1.5 rounded border border-orange-100 shadow-sm">
                                <span class="text-[9px] uppercase font-bold"><i class="bi bi-calculator mr-1"></i> Selisih (Error Dist)</span>
                                <span class="font-bold text-xs">${errorDistanceKm} km</span>
                            </div>
                            ${detourWarning}
                        </div>
                    `;
                }
            } else { fallbackToStraightLine(detailBox, straightDistKm); }
        } catch (error) { fallbackToStraightLine(detailBox, straightDistKm); }
    }

    function fallbackToStraightLine(detailBox, distKm) {
        if(straightLinePolyline) map.fitBounds(straightLinePolyline.getBounds(), { padding: [50, 50] });
        
        if(detailBox) {
            detailBox.innerHTML = `
                <div class="text-red-600 text-xs bg-red-50 p-2 rounded border border-red-100">
                    <div class="font-bold flex items-center"><i class="bi bi-cursor-fill mr-2"></i> Mode Garis Lurus</div>
                    <div class="mt-1">Jarak: <b>${distKm} km</b></div>
                    <div class="text-[10px] mt-1 text-gray-500 italic">(Jalan tidak ditemukan di peta)</div>
                </div>
            `;
        }
    }

    function isPointInPolygon(point, vs) {
        var x = point[0], y = point[1]; var inside = false;
        for (var i = 0, j = vs.length - 1; i < vs.length; j = i++) {
            var xi = vs[i][0], yi = vs[i][1], xj = vs[j][0], yj = vs[j][1];
            var intersect = ((yi > y) != (yj > y)) && (x < (xj - xi) * (y - yi) / (yj - yi) + xi);
            if (intersect) inside = !inside;
        }
        return inside;
    }

    function checkDisasterImpactInPolygon(polygonLayer, georaster) {
        if (!georaster) return { isAffected: false };
        const polyBounds = polygonLayer.getBounds();
        const rasterBounds = L.latLngBounds([georaster.ymin, georaster.xmin], [georaster.ymax, georaster.xmax]);
        if (!polyBounds.intersects(rasterBounds)) return { isAffected: false };

        const latMin = Math.max(polyBounds.getSouth(), georaster.ymin);
        const latMax = Math.min(polyBounds.getNorth(), georaster.ymax);
        const lngMin = Math.max(polyBounds.getWest(), georaster.xmin);
        const lngMax = Math.min(polyBounds.getEast(), georaster.xmax);

        const xMinIdx = Math.floor((lngMin - georaster.xmin) / georaster.pixelWidth);
        const xMaxIdx = Math.ceil((lngMax - georaster.xmin) / georaster.pixelWidth);
        const yMinIdx = Math.floor((georaster.ymax - latMax) / georaster.pixelHeight);
        const yMaxIdx = Math.ceil((georaster.ymax - latMin) / georaster.pixelHeight);

        const xStart = Math.max(0, xMinIdx); const xEnd = Math.min(georaster.width - 1, xMaxIdx);
        const yStart = Math.max(0, yMinIdx); const yEnd = Math.min(georaster.height - 1, yMaxIdx);

        const geometry = polygonLayer.feature.geometry;
        let polygons = [];
        if (geometry.type === 'Polygon') polygons.push(geometry.coordinates[0]);
        else if (geometry.type === 'MultiPolygon') geometry.coordinates.forEach(p => polygons.push(p[0]));

        const step = 2; 

        for (let y = yStart; y <= yEnd; y += step) {
            for (let x = xStart; x <= xEnd; x += step) {
                let hasRisk = false;

                if (georaster.values.length >= 3) {
                    const r = georaster.values[0]?.[y]?.[x]; const g = georaster.values[1]?.[y]?.[x]; const b = georaster.values[2]?.[y]?.[x];
                    if (r !== undefined && g !== undefined && b !== undefined) {
                        if (getHazardLevelFromRGB(r, g, b) !== null) hasRisk = true;
                    }
                } else if (georaster.values.length === 1) {
                    const value = georaster.values[0]?.[y]?.[x]; const noData = georaster.noDataValue || 0;
                    if (value !== undefined && value !== noData && value > 0 && !isNaN(value)) hasRisk = true;
                }

                if (hasRisk) {
                    const pLat = georaster.ymax - y * georaster.pixelHeight;
                    const pLng = georaster.xmin + x * georaster.pixelWidth;
                    for (let i = 0; i < polygons.length; i++) {
                        if (isPointInPolygon([pLng, pLat], polygons[i])) return { isAffected: true }; 
                    }
                }
            }
        }
        return { isAffected: false };
    }

    <?php if (isset($data['shapefile']) && $data['shapefile']): ?>
    var shapefileUrl = '<?= BASEURL . '/' . $data['shapefile']['storage_path'] ?>';
    var demografiData = {};
    try { demografiData = JSON.parse(<?= json_encode($data['shapefile']['demografi_data'] ?? '{}') ?>) || {}; } catch (e) { console.error(e); }

    shp(shapefileUrl).then(function(geojson){
        geojsonLayer = L.geoJSON(geojson, {
            pane: 'shpPane',
            style: function(feature) { return { fillColor: '#3b82f6', weight: 1, opacity: 1, color: 'white', dashArray: '3', fillOpacity: 0.4 }; },
            onEachFeature: function (feature, layer) {
                layer.on({
                    mouseover: function(e) { if (e.target !== selectedLayer) e.target.setStyle({ weight: 3, color: '#fcd34d', fillOpacity: 0.6 }); },
                    mouseout: function(e) { if (e.target !== selectedLayer) geojsonLayer.resetStyle(e.target); },
                    click: function(e) {
                        if (selectedLayer) geojsonLayer.resetStyle(selectedLayer);
                        selectedLayer = e.target;
                        selectedLayer.setStyle({ fillColor: '#f97316', fillOpacity: 0.7, weight: 3, color: '#fff', dashArray: '' });

                        var properties = feature.properties;
                        const kelurahanName = getProperty(properties, ['NAMOBJ', 'kelurahan', 'nm_kel']);
                        const kecamatanName = getProperty(properties, ['WADMKC', 'kecamatan', 'nm_kec']);
                        const data = demografiData[kelurahanName] || {};

                        let alertHtml = '';
                        if (activeDisasterLayer && activeDisasterName && activeGeorasterData) {
                             try {
                                 const impactResult = checkDisasterImpactInPolygon(layer, activeGeorasterData);
                                 if (impactResult.isAffected) {
                                    alertHtml = `<div class="mb-3 p-3 bg-red-50 border border-red-200 rounded-lg flex items-start shadow-sm"><div class="flex-shrink-0 text-red-500 mr-2 mt-0.5"><i class="bi bi-exclamation-triangle-fill"></i></div><div class="w-full"><p class="text-xs font-bold text-red-700 uppercase">Peringatan Dini</p><p class="text-xs text-red-600 mt-0.5">Wilayah ini berpotensi terkena dampak bencana <strong>${activeDisasterName}</strong>.</p></div></div>`;
                                 } else {
                                    alertHtml = `<div class="mb-3 p-3 bg-green-50 border border-green-200 rounded-lg flex items-center shadow-sm"><div class="flex-shrink-0 text-green-500 mr-2"><i class="bi bi-shield-check"></i></div><p class="text-xs font-bold text-green-700">Wilayah ini aman dari ancaman ${activeDisasterName}.</p></div>`;
                                 }
                             } catch (err) {
                                 console.error("Gagal membaca indeks dalam poligon: ", err);
                                 alertHtml = `<div class="mb-3 p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500">Tidak dapat menganalisa indeks wilayah ini.</div>`;
                             }
                        }

                        const totalPenduduk = (parseInt(data.jumlah_laki_laki)||0) + (parseInt(data.jumlah_perempuan)||0) + (parseInt(data.jumlah_anak_anak)||0) + (parseInt(data.jumlah_lansia)||0) + (parseInt(data.jumlah_disabilitas)||0);
                        
                        var content = `
                            <div class="font-sans">
                                <div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white p-4 rounded-t-xl shadow-sm">
                                    <h4 class="text-[10px] font-bold uppercase tracking-widest opacity-80 mb-1">DATA WILAYAH</h4>
                                    <h2 class="text-xl font-bold leading-tight">${kelurahanName}</h2>
                                    <p class="text-xs opacity-90 mt-1"><i class="bi bi-geo-alt-fill mr-1"></i> Kec. ${kecamatanName}</p>
                                </div>
                                <div class="p-4 bg-white border-x border-b border-slate-200 rounded-b-xl shadow-inner">
                                    ${alertHtml}
                                    <div class="grid grid-cols-2 gap-3 mb-4">
                                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 text-center hover:bg-blue-50 transition-colors"><span class="block text-xl font-bold text-slate-700">${totalPenduduk}</span><span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Total Jiwa</span></div>
                                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 text-center hover:bg-blue-50 transition-colors"><span class="block text-xl font-bold text-slate-700">${data.jumlah_kk || 0}</span><span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Kepala Keluarga</span></div>
                                    </div>
                                    <h5 class="text-xs font-bold text-slate-500 uppercase mb-2 border-b pb-1">Rincian Demografi</h5>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded"><span class="text-slate-600"><i class="bi bi-gender-male text-blue-500 mr-2"></i>Laki-laki</span><span class="font-bold text-slate-700">${data.jumlah_laki_laki || 0}</span></div>
                                        <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded"><span class="text-slate-600"><i class="bi bi-gender-female text-pink-500 mr-2"></i>Perempuan</span><span class="font-bold text-slate-700">${data.jumlah_perempuan || 0}</span></div>
                                        <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded"><span class="text-slate-600"><i class="bi bi-emoji-smile text-yellow-500 mr-2"></i>Anak-anak</span><span class="font-bold text-slate-700">${data.jumlah_anak_anak || 0}</span></div>
                                        <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded"><span class="text-slate-600"><i class="bi bi-hourglass-bottom text-gray-500 mr-2"></i>Lansia</span><span class="font-bold text-slate-700">${data.jumlah_lansia || 0}</span></div>
                                        <div class="flex justify-between items-center bg-slate-50/50 p-2 rounded"><span class="text-slate-600"><i class="bi bi-person-wheelchair text-purple-500 mr-2"></i>Disabilitas</span><span class="font-bold text-slate-700">${data.jumlah_disabilitas || 0}</span></div>
                                    </div>
                                </div>
                            </div>
                        `;

                        document.getElementById('panel-content').innerHTML = content;
                        openSidePanel();
                        L.DomEvent.stopPropagation(e);
                    }
                });
            }
        });

        const kelToggle = document.getElementById('kelurahanToggle');
        if (kelToggle && kelToggle.checked) {
            geojsonLayer.addTo(map);
        }
        map.fitBounds(geojsonLayer.getBounds());

    }).catch(function(error) { console.error('Error loading shapefile:', error); });
    <?php endif; ?>

    function getProperty(properties, keys) {
        const lowerProps = Object.keys(properties).reduce((acc, k) => { acc[k.toLowerCase()] = properties[k]; return acc; }, {});
        for (const k of keys) { if (lowerProps[k.toLowerCase()] !== undefined) return lowerProps[k.toLowerCase()]; }
        return 'N/A';
    }
</script>