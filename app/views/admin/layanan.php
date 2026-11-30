<div class="container-fluid">

    <!-- Flash Message -->
    <div class="max-w-4xl">
        <?php Flasher::flash(); ?>
    </div>

    <!-- Section: Kelola SKM -->
    <div id="kelola-skm" class="mt-6">
        <div class="bg-white rounded-lg shadow-md p-6 max-w-4xl">
            <div class="border-b border-gray-200 pb-4 mb-6">
                <h3 class="text-xl font-semibold text-gray-800">Kelola Link Survei Kepuasan Masyarakat (SKM)</h3>
                <p class="text-sm text-gray-500 mt-1">Perbarui tautan Google Form untuk survei kepuasan masyarakat.</p>
            </div>

            <div class="mb-6">
                <p class="text-sm font-medium text-gray-700">Link Saat Ini:</p>
                <?php if (!empty($data['link_skm']) && $data['link_skm'] !== '#') : ?>
                    <a href="<?= htmlspecialchars($data['link_skm']); ?>" target="_blank" class="text-orange-600 hover:text-orange-800 hover:underline break-all">
                        <?= htmlspecialchars($data['link_skm']); ?>
                    </a>
                <?php else : ?>
                    <p class="text-gray-500 italic">Belum ada link yang diatur.</p>
                <?php endif; ?>
            </div>

            <form action="<?= BASEURL; ?>admin/updateSkmLink" method="post">
                <div>
                    <label for="link_form" class="block text-sm font-medium text-gray-700 mb-1">Link Google Form Baru</label>
                    <input type="url" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-150 ease-in-out" id="link_form" name="link_form" placeholder="https://docs.google.com/forms/..." required>
                </div>
                <button type="submit" class="mt-4 inline-flex items-center px-4 py-2 bg-orange-500 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors duration-200">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
            </div>
        </div>
    </div>
</div>