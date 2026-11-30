<div class="min-h-screen bg-gradient-to-br from-gray-50 to-white py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 tracking-tight font-sans">
                Tentang Kami
            </h1>
            <div class="w-24 h-1 bg-gradient-to-r from-orange-500 to-red-500 mx-auto rounded-full"></div>
        </div>

        <?php if (isset($data['tentang_kami']['message'])): ?>
            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 mb-12">
                <p class="text-gray-700 text-xl leading-relaxed text-center max-w-4xl mx-auto">
                    <?= $data['tentang_kami']['message']; ?>
                </p>
            </div>
        <?php else: ?>
            <!-- Deskripsi BPBD -->
            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 mb-12 transform hover:scale-105 transition-transform duration-300">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-orange-400 to-red-400 rounded-full flex items-center justify-center shadow-lg">
                        <i class="bi bi-building text-2xl text-white"></i>
                    </div>
                </div>
                <p class="text-gray-700 text-xl leading-relaxed text-center max-w-4xl mx-auto">
                    <?= !empty($data['tentang_kami']['deskripsi']) ? htmlspecialchars($data['tentang_kami']['deskripsi']) : 'Data belum ada'; ?>
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Visi -->
                <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10 transform hover:scale-105 transition-transform duration-300 hover:shadow-2xl">
                    <h2 class="text-3xl font-bold text-orange-600 mb-6 font-sans">Visi</h2>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        <?= !empty($data['tentang_kami']['visi']) ? htmlspecialchars($data['tentang_kami']['visi']) : 'Data belum ada'; ?>
                    </p>
                </div>

                <!-- Misi -->
                <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10 transform hover:scale-105 transition-transform duration-300 hover:shadow-2xl">
                    <h2 class="text-3xl font-bold text-blue-600 mb-6 font-sans">Misi</h2>
                    <ul class="space-y-4">
                        <?php if (isset($data['tentang_kami']['misi']) && is_array($data['tentang_kami']['misi']) && !empty($data['tentang_kami']['misi'][0])): ?>
                            <?php foreach ($data['tentang_kami']['misi'] as $index => $misi): ?>
                                <li class="flex items-start group">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-gradient-to-r from-blue-500 to-indigo-500 text-white text-sm font-bold rounded-full mr-4 mt-1 shadow-md group-hover:scale-110 transition-transform">
                                        <?= $index + 1; ?>
                                    </span>
                                    <span class="text-gray-600 text-lg leading-relaxed flex-1 group-hover:text-gray-800 transition-colors">
                                        <?= htmlspecialchars($misi); ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-gray-600 text-lg leading-relaxed">Data belum ada</p>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>