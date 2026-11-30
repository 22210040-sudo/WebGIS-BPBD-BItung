<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Admin extends controller {

    public function __construct()
    {
        // Konstruktor bisa dibiarkan kosong atau digunakan untuk hal lain nanti.
        // Pengecekan login akan dipindah ke setiap method.
    }

    private function checkLoginStatus() {
        if (!$this->isLoggedIn()) {
            header('Location: ' . BASEURL . 'admin/login');
            exit;
        }
    }

    public function index()
    {
        $this->login();
    }

    public function login()
    {
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
            header('Location: ' . BASEURL . 'admin/dashboard');
            exit;
        }
        $data['judul'] = 'Login Admin';
        $this->view('admin/login', $data);
    }

    public function cekLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user_model = $this->model('User_model');
            $user = $user_model->getUserByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                // Login berhasil
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                header('Location: ' . BASEURL . 'admin/dashboard');
                exit;
            } else {
                // Login gagal
                Flasher::set('Username atau password salah.', '', 'error');
                header('Location: ' . BASEURL . 'admin/login');
                exit;
            }
        } else {
            header('Location: ' . BASEURL . 'admin/login');
            exit;
        }
    }

    public function logout()
    {
        session_destroy();
        header('Location: ' . BASEURL); 
        exit;
    }

    private function isLoggedIn()
    {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    public function dashboard()
    {
        $this->checkLoginStatus();
        $data['judul'] = 'Dashboard Admin';

        // 1. Statistik Konten
        $data['total_berita'] = $this->model('Berita_model')->countBerita();
        $informasiModel = $this->model('Informasi_model');
        $data['total_dokumen'] = $informasiModel->countDokumen();
        $data['total_galeri'] = $informasiModel->countGaleri();

        // 2. Statistik Peta & Bencana
        $data['total_bencana_aktif'] = $this->model('Bencana_model')->countActiveGeoTIFF();
        $data['total_titik_evakuasi'] = $this->model('TitikEvakuasi_model')->countTitik();

        // 3. Kalkulasi Demografi dari Shapefile Terakhir
        $shp = $this->model('Kelurahan_model')->getLatestShapefile();
        $data['total_kelurahan'] = 0;
        $data['total_penduduk'] = 0;

        if ($shp && !empty($shp['demografi_data'])) {
            $demografi = json_decode($shp['demografi_data'], true);
            if (is_array($demografi)) {
                $data['total_kelurahan'] = count($demografi);
                
                foreach ($demografi as $kel) {
                    // Menghitung total penduduk (Laki + Perempuan + Anak + Lansia + Disabilitas)
                    $total_per_kelurahan = 
                        (int)($kel['jumlah_laki_laki'] ?? 0) + 
                        (int)($kel['jumlah_perempuan'] ?? 0) + 
                        (int)($kel['jumlah_anak_anak'] ?? 0) + 
                        (int)($kel['jumlah_lansia'] ?? 0) + 
                        (int)($kel['jumlah_disabilitas'] ?? 0);
                    
                    $data['total_penduduk'] += $total_per_kelurahan;
                }
            }
        }

        $this->view('templates/admin_header', $data);
        $this->view('admin/dashboard', $data);
        $this->view('templates/admin_footer');
    }

    public function carousel() {
        $this->checkLoginStatus();
        $data['judul'] = 'Kelola Carousel';
        $data['carousel'] = $this->model('Carousel_model')->getAllCarouselImages();
        $this->view('templates/admin_header', $data);
        $this->view('admin/carousel', $data);
        $this->view('templates/admin_footer');
    }

    public function uploadCarousel()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $target_dir = "uploads/carousel/";
            $target_file = $target_dir . basename($_FILES["file-upload"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
            
            // Validate the uploaded file
            $validationResult = $this->validateImageUpload($_FILES["file-upload"], $target_file);
            if (!$validationResult['status']) {
                Flasher::set($validationResult['message'], '', 'error');
                header('Location: ' . BASEURL . 'admin/carousel');
                exit;
            }

            // if everything is ok, try to upload file
            if (move_uploaded_file($_FILES["file-upload"]["tmp_name"], $target_file)) {
                $this->model('Carousel_model')->addCarouselImage($target_file);
                Flasher::set('Gambar berhasil diunggah.', '', 'success');
            } else {
                Flasher::set('Terjadi kesalahan saat mengunggah file.', '', 'error');
            }
            header('Location: ' . BASEURL . 'admin/carousel');
            exit;
        }
    }

    public function deleteCarousel($id)
    {
        $this->checkLoginStatus();
        $carousel_model = $this->model('Carousel_model');
        $image = $carousel_model->getCarouselImageById($id); // You need to create this method

        if ($carousel_model->deleteCarouselImage($id)) {
            unlink($image['image_path']);
            Flasher::set('Gambar berhasil dihapus.', '', 'success');
            header('Location: ' . BASEURL . 'admin/carousel');
            exit;
        } else {
            Flasher::set('Gagal menghapus gambar.', '', 'error');
            header('Location: ' . BASEURL . 'admin/carousel');
            exit;
        }
    }

    public function editCarousel()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $carousel_model = $this->model('Carousel_model');

            // Cek apakah ada file baru yang diunggah
            if (isset($_FILES['new-image']) && $_FILES['new-image']['error'] == UPLOAD_ERR_OK) {
                $old_image = $carousel_model->getCarouselImageById($id);

                $target_dir = "uploads/carousel/";
                $new_image_name = basename($_FILES["new-image"]["name"]);
                $target_file = $target_dir . $new_image_name;
                $uploadOk = 1;

                // Validate the new image, but don't check for file existence
                $validationResult = $this->validateImageUpload($_FILES["new-image"], $target_file, false);
                if (!$validationResult['status']) {
                    Flasher::set($validationResult['message'], '', 'error');
                    header('Location: ' . BASEURL . 'admin/carousel');
                    exit;
                }

                // Try to move the new file
                if (move_uploaded_file($_FILES["new-image"]["tmp_name"], $target_file)) {
                    // Update the database with the new file path
                    if ($carousel_model->updateCarouselImage($id, $target_file)) {
                        // Delete the old image file if it exists and is different
                        if ($old_image && file_exists($old_image['image_path']) && $old_image['image_path'] !== $target_file) {
                            unlink($old_image['image_path']);
                        }
                        Flasher::set('Carousel berhasil diperbarui.', '', 'success');
                    } else {
                        // If database update fails, delete the newly uploaded file to prevent orphans
                        unlink($target_file);
                        Flasher::set('Gagal memperbarui database.', '', 'error');
                    }
                } else {
                    Flasher::set('Gagal mengunggah gambar baru.', '', 'error');
                }
            } else {
                // Tidak ada file baru yang diunggah, tidak ada perubahan
                Flasher::set('Tidak ada perubahan dilakukan.', '', 'info');
            }

            header('Location: ' . BASEURL . 'admin/carousel');
            exit;
        }
    }

    public function profil()
    {
        $this->checkLoginStatus();
        $data['judul'] = 'Kelola Profil';
        $profilModel = $this->model('Profil_model');

        // Ambil data "Tentang Kami"
        $tentang_kami_db = $profilModel->getTentangKami();
        $data['tentang_kami'] = $tentang_kami_db;
        // Decode misi dari JSON string ke array
        $data['tentang_kami']['misi'] = json_decode($tentang_kami_db['misi'], true) ?? [];

        // Ambil data "Struktur Organisasi"
        $data['struktur_organisasi'] = [
            'gambar' => $profilModel->getGambarStruktur(),
            'jabatan' => $profilModel->getAllJabatan()
        ];

        // Ambil data "Profil Pimpinan"
        $data['profil_pimpinan'] = $profilModel->getProfilPimpinan();

        // Jika data profil pimpinan tidak ada, berikan nilai default
        if (!$data['profil_pimpinan']) {
            $data['profil_pimpinan'] = ['nama' => '', 'jabatan' => '', 'deskripsi' => '', 'foto' => ''];
        }
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/profil', $data);
        $this->view('templates/admin_footer');
    }

    public function updateTentangKami()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Ambil data misi dari POST, pastikan itu array
            $misi_raw = $_POST['misi'] ?? [];
            
            // 1. Hapus spasi berlebih dari setiap misi
            // 2. Filter (hapus) misi yang kosong setelah di-trim
            // 3. Re-index array untuk memastikan urutan JSON benar
            $misi_clean = array_values(array_filter(array_map('trim', $misi_raw)));

            $data_to_save = [
                'deskripsi' => $_POST['deskripsi'] ?? '',
                'visi'      => $_POST['visi'] ?? '',
                'misi'      => $misi_clean
            ];

            // Simpan data ke database
            if ($this->model('Profil_model')->updateTentangKami($data_to_save) >= 0) {
                Flasher::set('Konten \'Tentang Kami\' berhasil diperbarui.', '', 'success');
            } else {
                Flasher::set('Gagal memperbarui konten \'Tentang Kami\'.', '', 'error');
            }

            header('Location: ' . BASEURL . 'admin/profil#tentang-kami');
            exit;
        } else {
            // Redirect jika bukan request POST
            header('Location: ' . BASEURL . 'admin/profil');
            exit;
        }
    }

    public function updateStrukturImage()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['struktur-image'])) {
            $profilModel = $this->model('Profil_model');
            $file = $_FILES['struktur-image'];

            // Cek apakah ada file yang diunggah
            if ($file['error'] === UPLOAD_ERR_OK) {
                $target_dir = "uploads/struktur/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $target_file = $target_dir . uniqid() . '-' . basename($file["name"]);

                $validationResult = $this->validateImageUpload($file, $target_file, false);
                if (!$validationResult['status']) {
                    Flasher::set($validationResult['message'], '', 'error');
                } elseif (move_uploaded_file($file["tmp_name"], $target_file)) {
                    // Hapus gambar lama jika ada
                    $old_image = $profilModel->getGambarStruktur();
                    if ($old_image && file_exists($old_image)) {
                        unlink($old_image);
                    }
                    // Simpan path gambar baru ke database
                    $profilModel->setGambarStruktur($target_file);
                    Flasher::set('Gambar struktur organisasi berhasil diperbarui.', '', 'success');
                } else {
                    Flasher::set('Gagal mengunggah gambar.', '', 'error');
                }
            } else {
                Flasher::set('Tidak ada file yang dipilih atau terjadi kesalahan.', '', 'info');
            }
        }
        header('Location: ' . BASEURL . 'admin/profil#struktur-organisasi');
        exit;
    }

    public function deleteStrukturImage()
    {
        $this->checkLoginStatus();
        $profilModel = $this->model('Profil_model');
        $old_image = $profilModel->getGambarStruktur();

        if ($old_image && file_exists($old_image)) {
            unlink($old_image); // Hapus file dari server
        }

        // Update database untuk menghapus path
        if ($profilModel->setGambarStruktur(null) >= 0) {
            Flasher::set('Gambar struktur organisasi berhasil dihapus.', '', 'success');
        } else {
            Flasher::set('Gagal menghapus gambar dari database.', '', 'error');
        }
        header('Location: ' . BASEURL . 'admin/profil#struktur-organisasi');
        exit;
    }

    public function addJabatan()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama' => $_POST['jabatan-nama'],
                'posisi' => $_POST['jabatan-posisi']
            ];

            if (empty($data['nama']) || empty($data['posisi'])) {
                Flasher::set('Nama dan Posisi Jabatan tidak boleh kosong.', '', 'error');
            } elseif ($this->model('Profil_model')->addJabatan($data) > 0) {
                Flasher::set('Jabatan baru berhasil ditambahkan.', '', 'success');
            } else {
                Flasher::set('Gagal menambahkan jabatan.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/profil#struktur-organisasi');
        exit;
    }

    public function deleteJabatan($id)
    {
        $this->checkLoginStatus();
        if ($this->model('Profil_model')->deleteJabatan($id) > 0) {
            Flasher::set('Jabatan berhasil dihapus.', '', 'success');
        } else {
            Flasher::set('Gagal menghapus jabatan.', '', 'error');
        }
        header('Location: ' . BASEURL . 'admin/profil#struktur-organisasi');
        exit;
    }

    public function updateJabatan()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['jabatan-id-edit'],
                'nama' => $_POST['jabatan-nama-edit'],
                'posisi' => $_POST['jabatan-posisi-edit']
            ];

            if (empty($data['nama']) || empty($data['posisi'])) {
                Flasher::set('Nama dan Posisi Jabatan tidak boleh kosong.', '', 'error');
            } elseif ($this->model('Profil_model')->updateJabatan($data) >= 0) {
                Flasher::set('Data jabatan berhasil diperbarui.', '', 'success');
            } else {
                Flasher::set('Gagal memperbarui data jabatan.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/profil#struktur-organisasi');
        exit;
    }

    public function updateProfilPimpinan()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $profilModel = $this->model('Profil_model');
            $data = [
                'nama' => $_POST['pimpinan-nama'] ?? '',
                'jabatan' => $_POST['pimpinan-jabatan'] ?? '',
                'deskripsi' => $_POST['pimpinan-deskripsi'] ?? '',
                'foto' => '' // Default kosong
            ];

            $file = $_FILES['pimpinan-foto'];
            $perubahanDilakukan = false;

            // Cek apakah ada file baru yang diunggah
            if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
                $target_dir = "uploads/pimpinan/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $target_file = $target_dir . uniqid() . '-' . basename($file["name"]);

                $validationResult = $this->validateImageUpload($file, $target_file, false);
                if (!$validationResult['status']) {
                    Flasher::set($validationResult['message'], '', 'error');
                    header('Location: ' . BASEURL . 'admin/profil#profil-pimpinan');
                    exit;
                }

                if (move_uploaded_file($file["tmp_name"], $target_file)) {
                    // Hapus foto lama jika ada
                    $pimpinan_lama = $profilModel->getProfilPimpinan();
                    if ($pimpinan_lama && !empty($pimpinan_lama['foto']) && file_exists($pimpinan_lama['foto'])) {
                        unlink($pimpinan_lama['foto']);
                    }
                    $data['foto'] = $target_file; // Set path foto baru
                } else {
                    Flasher::set('Gagal mengunggah foto pimpinan.', '', 'error');
                    header('Location: ' . BASEURL . 'admin/profil#profil-pimpinan');
                    exit;
                }
            }

            // Update data ke database
            if ($profilModel->updateProfilPimpinan($data) >= 0) {
                Flasher::set('Profil pimpinan berhasil diperbarui.', '', 'success');
            } else {
                Flasher::set('Gagal memperbarui profil pimpinan.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/profil#profil-pimpinan');
        exit;
    }
    
    private function validateImageUpload($file, $target_file, $check_exists = true)
    {
        // Check if image file is a actual image or fake image
        if (empty($file["tmp_name"]) || getimagesize($file["tmp_name"]) === false) {
            return ['status' => false, 'message' => 'File bukan gambar yang valid.'];
        }

        // Check if file already exists
        if ($check_exists && file_exists($target_file)) {
            return ['status' => false, 'message' => 'File dengan nama yang sama sudah ada.'];
        }

        // Check file size (10MB limit)
        if ($file["size"] > 10000000) {
            return ['status' => false, 'message' => 'Ukuran file terlalu besar (Maksimal 10MB).'];
        }

        // Allow certain file formats
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'png', 'jpeg'];
        if (!in_array($imageFileType, $allowed_types)) {
            return ['status' => false, 'message' => 'Hanya format JPG, JPEG, & PNG yang diperbolehkan.'];
        }

        return ['status' => true, 'message' => 'Validasi berhasil.'];
    }

    public function informasi()
    {
        $this->checkLoginStatus();
        $data['judul'] = 'Kelola Informasi';
        $informasiModel = $this->model('Informasi_model');
        $data['dokumen'] = $informasiModel->getAllDokumen();
        $data['galeri'] = $informasiModel->getAllGaleri();
        $this->view('templates/admin_header', $data);
        $this->view('admin/informasi', $data);
        $this->view('templates/admin_footer');
    }

    public function uploadDokumen()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $judul = $_POST['dokumen-judul'];
            $file = $_FILES['dokumen-file'];

            if (empty($judul) || $file['error'] === UPLOAD_ERR_NO_FILE) {
                Flasher::set('Judul dan file dokumen tidak boleh kosong.', '', 'error');
                header('Location: ' . BASEURL . 'admin/informasi#kelola-dokumen');
                exit;
            }

            $target_dir = "uploads/dokumen/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_name = uniqid() . '-' . basename($file["name"]);
            $target_file = $target_dir . $file_name;

            // Validasi file PDF
            $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            if ($fileType != "pdf") {
                Flasher::set('Hanya file format PDF yang diperbolehkan.', '', 'error');
            } elseif ($file["size"] > 10000000) { // 10MB
                Flasher::set('Ukuran file terlalu besar (Maksimal 10MB).', '', 'error');
            } elseif (move_uploaded_file($file["tmp_name"], $target_file)) {
                $data = [
                    'judul' => $judul,
                    'file_path' => $target_file
                ];
                if ($this->model('Informasi_model')->addDokumen($data) > 0) {
                    Flasher::set('Dokumen berhasil diunggah.', '', 'success');
                } else {
                    unlink($target_file); // Hapus file jika gagal simpan ke DB
                    Flasher::set('Gagal menyimpan data dokumen ke database.', '', 'error');
                }
            } else {
                Flasher::set('Terjadi kesalahan saat mengunggah file.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/informasi#kelola-dokumen');
        exit;
    }

    public function updateDokumen()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $informasiModel = $this->model('Informasi_model');
            $data = [
                'id' => $_POST['dokumen-id-edit'],
                'judul' => $_POST['dokumen-judul-edit']
            ];

            // Cek apakah ada file baru yang diunggah
            if (isset($_FILES['dokumen-file-edit']) && $_FILES['dokumen-file-edit']['error'] == UPLOAD_ERR_OK) {
                $file = $_FILES['dokumen-file-edit'];
                $target_dir = "uploads/dokumen/";
                $file_name = uniqid() . '-' . basename($file["name"]);
                $target_file = $target_dir . $file_name;

                $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                if ($fileType != "pdf") {
                    Flasher::set('Hanya file format PDF yang diperbolehkan.', '', 'error');
                } elseif ($file["size"] > 10000000) { // 10MB
                    Flasher::set('Ukuran file terlalu besar (Maksimal 10MB).', '', 'error');
                } elseif (move_uploaded_file($file["tmp_name"], $target_file)) {
                    // Hapus file lama
                    $dokumen_lama = $informasiModel->getDokumenById($data['id']);
                    if ($dokumen_lama && file_exists($dokumen_lama['file_path'])) {
                        unlink($dokumen_lama['file_path']);
                    }
                    $data['file_path'] = $target_file; // Set path file baru
                } else {
                    Flasher::set('Gagal mengunggah file dokumen baru.', '', 'error');
                    header('Location: ' . BASEURL . 'admin/informasi#kelola-dokumen');
                    exit;
                }
            }

            // Update data ke database
            if ($informasiModel->updateDokumen($data) >= 0) {
                Flasher::set('Data dokumen berhasil diperbarui.', '', 'success');
            } else {
                // Jika ada file baru yang diupload tapi DB gagal, hapus file baru
                if (isset($data['file_path'])) {
                    unlink($data['file_path']);
                }
                Flasher::set('Gagal memperbarui data dokumen.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/informasi#kelola-dokumen');
        exit;
    }

    public function deleteDokumen($id)
    {
        $this->checkLoginStatus();
        $informasiModel = $this->model('Informasi_model');
        $dokumen = $informasiModel->getDokumenById($id);

        if ($dokumen && $informasiModel->deleteDokumen($id) > 0) {
            if (file_exists($dokumen['file_path'])) {
                unlink($dokumen['file_path']);
            }
            Flasher::set('Dokumen berhasil dihapus.', '', 'success');
        } else {
            Flasher::set('Gagal menghapus dokumen.', '', 'error');
        }
        header('Location: ' . BASEURL . 'admin/informasi#kelola-dokumen');
        exit;
    }

    public function uploadGaleri()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data_to_save = [
                'judul' => $_POST['galeri-judul'],
                'tanggal_kegiatan' => $_POST['galeri-tanggal']
            ];
            $file = $_FILES['galeri-file'];

            $target_dir = "uploads/galeri/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . uniqid() . '-' . basename($file["name"]);

            $validationResult = $this->validateImageUpload($file, $target_file, false);

            if (!$validationResult['status']) {
                Flasher::set($validationResult['message'], '', 'error');
            } elseif (move_uploaded_file($file["tmp_name"], $target_file)) {
                $data_to_save['gambar_path'] = $target_file;
                if ($this->model('Informasi_model')->addGaleri($data_to_save) > 0) {
                    Flasher::set('Gambar berhasil ditambahkan ke galeri.', '', 'success');
                } else {
                    unlink($target_file);
                    Flasher::set('Gagal menyimpan data galeri ke database.', '', 'error');
                }
            } else {
                Flasher::set('Gagal mengunggah gambar.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/informasi#kelola-galeri');
        exit;
    }

    public function updateGaleri()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $informasiModel = $this->model('Informasi_model');
            $data = [
                'id' => $_POST['galeri-id-edit'],
                'judul' => $_POST['galeri-judul-edit'],
                'tanggal_kegiatan' => $_POST['galeri-tanggal-edit']
            ];

            // Cek apakah ada file baru yang diunggah
            if (isset($_FILES['galeri-file-edit']) && $_FILES['galeri-file-edit']['error'] == UPLOAD_ERR_OK) {
                $file = $_FILES['galeri-file-edit'];
                $target_dir = "uploads/galeri/";
                $target_file = $target_dir . uniqid() . '-' . basename($file["name"]);

                $validationResult = $this->validateImageUpload($file, $target_file, false);

                if (!$validationResult['status']) {
                    Flasher::set($validationResult['message'], '', 'error');
                } elseif (move_uploaded_file($file["tmp_name"], $target_file)) {
                    // Hapus gambar lama
                    $galeri_lama = $informasiModel->getGaleriById($data['id']);
                    if ($galeri_lama && file_exists($galeri_lama['gambar_path'])) {
                        unlink($galeri_lama['gambar_path']);
                    }
                    $data['gambar_path'] = $target_file; // Set path gambar baru
                } else {
                    Flasher::set('Gagal mengunggah gambar baru.', '', 'error');
                    header('Location: ' . BASEURL . 'admin/informasi#kelola-galeri');
                    exit;
                }
            }

            // Update data ke database
            if ($informasiModel->updateGaleri($data) >= 0) {
                Flasher::set('Data galeri berhasil diperbarui.', '', 'success');
            } else {
                // Jika ada file baru yang diupload tapi DB gagal, hapus file baru
                if (isset($data['gambar_path'])) {
                    unlink($data['gambar_path']);
                }
                Flasher::set('Gagal memperbarui data galeri.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/informasi#kelola-galeri');
        exit;
    }

    public function deleteGaleri($id)
    {
        $this->checkLoginStatus();
        $informasiModel = $this->model('Informasi_model');
        $galeri = $informasiModel->getGaleriById($id);

        if ($galeri && $informasiModel->deleteGaleri($id) > 0) {
            if (file_exists($galeri['gambar_path'])) {
                unlink($galeri['gambar_path']);
            }
            Flasher::set('Gambar dari galeri berhasil dihapus.', '', 'success');
        } else {
            Flasher::set('Gagal menghapus gambar dari galeri.', '', 'error');
        }
        header('Location: ' . BASEURL . 'admin/informasi#kelola-galeri');
        exit;
    }

    public function layanan() {
        $this->checkLoginStatus();
        $data['judul'] = 'Kelola Layanan';
        $data['link_skm'] = $this->model('SKM_model')->getSkmLink();
        $this->view('templates/admin_header', $data);
        $this->view('admin/layanan', $data);
        $this->view('templates/admin_footer');
    }

    public function berita() {
        $this->checkLoginStatus();
        $data['judul'] = 'Kelola Berita';
        $data['berita'] = $this->model('Berita_model')->getAllBerita();
        $this->view('templates/admin_header', $data);
        $this->view('admin/berita', $data);
        $this->view('templates/admin_footer');
    }

    public function uploadShapefile()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $target_dir = "uploads/shapefiles/kelurahan/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_name = uniqid() . '-' . basename($_FILES["shapefile"]["name"]);
            $target_file = $target_dir . $file_name;
            $uploadOk = 1;
            $fileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

            if ($fileType != "zip") {
                Flasher::set('Hanya file format .zip yang diperbolehkan.', '', 'error');
                $uploadOk = 0;
            }

            if ($uploadOk == 0) {
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            if (move_uploaded_file($_FILES["shapefile"]["tmp_name"], $target_file)) {
                $data = [
                    'nama_file' => $file_name,
                    'storage_path' => $target_file
                ];
                if ($this->model('Kelurahan_model')->addShapefile($data) > 0) {
                    Flasher::set('Shapefile berhasil diunggah.', '', 'success');
                } else {
                    unlink($target_file);
                    Flasher::set('Gagal menyimpan data shapefile ke database.', '', 'error');
                }
            } else {
                Flasher::set('Terjadi kesalahan saat mengunggah file.', '', 'error');
            }
            header('Location: ' . BASEURL . 'admin/petabencana');
            exit;
        }
    }

    public function deleteShapefile()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
            $id = $_POST['id'];
            $kelurahanModel = $this->model('Kelurahan_model');
            $shapefile = $kelurahanModel->getShapefileById($id);

            if ($shapefile) {
                // Hapus file dari server
                if (file_exists($shapefile['storage_path'])) {
                    unlink($shapefile['storage_path']);
                }

                // Hapus record dari database
                if ($kelurahanModel->deleteShapefile($id) > 0) {
                    Flasher::set('Shapefile berhasil dihapus.', '', 'success');
                } else {
                    Flasher::set('Gagal menghapus shapefile dari database.', '', 'error');
                }
            } else {
                Flasher::set('Shapefile tidak ditemukan.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/petabencana');
        exit;
    }

    public function updateShapefile()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_FILES['shapefile'])) {
            $id = $_POST['id'];
            $kelurahanModel = $this->model('Kelurahan_model');
            $oldShapefile = $kelurahanModel->getShapefileById($id);

            if (!$oldShapefile) {
                Flasher::set('Shapefile lama tidak ditemukan untuk diperbarui.', '', 'error');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            $file = $_FILES['shapefile'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $target_dir = "uploads/shapefiles/kelurahan/";
                $file_name = uniqid() . '-' . basename($file["name"]);
                $target_file = $target_dir . $file_name;

                // Validasi file (misal: tipe file zip)
                $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                if ($fileType != "zip") {
                    Flasher::set('Hanya file format .zip yang diperbolehkan.', '', 'error');
                } elseif (move_uploaded_file($file["tmp_name"], $target_file)) {
                    // Hapus file lama
                    if (file_exists($oldShapefile['storage_path'])) {
                        unlink($oldShapefile['storage_path']);
                    }

                    // Update database
                    $data = [
                        'nama_file' => $file_name,
                        'storage_path' => $target_file
                    ];
                    if ($kelurahanModel->updateShapefile($id, $data) > 0) {
                        Flasher::set('Shapefile berhasil diperbarui.', '', 'success');
                    } else {
                        // Jika DB gagal diupdate, hapus file baru yang terlanjur diupload
                        unlink($target_file);
                        Flasher::set('Gagal memperbarui database shapefile.', '', 'error');
                    }
                } else {
                    Flasher::set('Gagal mengunggah shapefile baru.', '', 'error');
                }
            } else {
                Flasher::set('Tidak ada file baru yang dipilih atau terjadi kesalahan upload.', '', 'info');
            }
        }
        header('Location: ' . BASEURL . 'admin/petabencana');
        exit;
    }

    public function downloadTemplateExcel()
    {
        $this->checkLoginStatus();

        // Inisialisasi PhpSpreadsheet untuk format .xlsx
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Demografi');

        // Header kolom
        $header = [
            'kelurahan', 
            'jumlah_kk', 
            'jumlah_laki_laki', 
            'jumlah_perempuan', 
            'jumlah_anak_anak', 
            'jumlah_lansia', 
            'jumlah_disabilitas'
        ];

        $colIndex = 1;
        foreach ($header as $h) {
                 $sheet->setCellValue([$colIndex, 1], $h);
                 $colIndex++;
        }
        // Styling Header agar rapi dan profesional
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => '2563EB'], // Biru profesional
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'D1D5DB'],
                ],
            ],
        ];
        $sheet->getStyle('A1:G1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Jika ada data kelurahan dari Shapefile yang sedang aktif, masukkan otomatis ke baris berikutnya
        $rowIndex = 2;
        if (isset($_POST['kelurahan_names'])) {
            $kelurahan_names = json_decode($_POST['kelurahan_names'], true);
            if (is_array($kelurahan_names)) {
                    foreach ($kelurahan_names as $name) {
                        $sheet->setCellValue([1, $rowIndex], $name);
                         for ($c = 2; $c <= 7; $c++) {
                            $sheet->setCellValue([$c, $rowIndex], '');
                        }
                    // Tambahkan border tipis untuk baris data
                    $sheet->getStyle("A{$rowIndex}:G{$rowIndex}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['argb' => 'E5E7EB'],
                            ],
                        ],
                    ]);
                    $rowIndex++;
                }
            }
        }

        // Auto-size lebar kolom agar teks tidak terpotong
        foreach (range('A', 'G') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Set header HTTP agar browser mendownload file sebagai .xlsx
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="template_demografi.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function uploadExcelDemografi()
    {
        $this->checkLoginStatus();

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['excel_file']) && isset($_POST['shapefile_id'])) {
            $shapefile_id = $_POST['shapefile_id'];
            $file = $_FILES['excel_file'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                Flasher::set('Gagal mengunggah file.', '', 'error');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            $file_path = $file['tmp_name'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            // PERBAIKAN: Ubah dari 'csv' menjadi 'xlsx'
            if ($file_ext !== 'xlsx') {
                Flasher::set('Pastikan file yang diunggah berformat .xlsx', '', 'error');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            $demografi_data = [];

            try {
                // Membaca file Excel .xlsx menggunakan PhpSpreadsheet
                $spreadsheet = IOFactory::load($file_path);
                $sheet = $spreadsheet->getActiveSheet();
                $rows = $sheet->toArray();

                if (count($rows) > 0) {
                    $header = array_map('strtolower', array_map('trim', $rows[0]));
                    $required_headers = ['kelurahan', 'jumlah_kk', 'jumlah_laki_laki', 'jumlah_perempuan', 'jumlah_anak_anak', 'jumlah_lansia', 'jumlah_disabilitas'];

                    if (count(array_intersect($required_headers, $header)) !== count($required_headers)) {
                        Flasher::set('Format kolom Excel tidak sesuai template.', '', 'error');
                        header('Location: ' . BASEURL . 'admin/petabencana');
                        exit;
                    }

                    for ($i = 1; $i < count($rows); $i++) {
                        if (empty(array_filter($rows[$i]))) continue;

                        $row_data = array_combine($header, $rows[$i]);
                        $kelurahan_name = trim($row_data['kelurahan']);
                        
                        if (!empty($kelurahan_name)) {
                            $demografi_data[$kelurahan_name] = [
                                'jumlah_kk'          => (int) $row_data['jumlah_kk'],
                                'jumlah_laki_laki'   => (int) $row_data['jumlah_laki_laki'],
                                'jumlah_perempuan'   => (int) $row_data['jumlah_perempuan'],
                                'jumlah_anak_anak'   => (int) $row_data['jumlah_anak_anak'],
                                'jumlah_lansia'      => (int) $row_data['jumlah_lansia'],
                                'jumlah_disabilitas' => (int) $row_data['jumlah_disabilitas']
                            ];
                        }
                    }
                }
            } catch (Exception $e) {
                Flasher::set('Sistem gagal membaca file Excel.', '', 'error');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            if (empty($demografi_data)) {
                Flasher::set('File Excel kosong atau tidak valid.', '', 'error');
            } else {
                $json_data = json_encode($demografi_data);
                
                if ($this->model('Kelurahan_model')->updateDemografiData($shapefile_id, $json_data) > 0) {
                    Flasher::set('Data demografi berhasil diimpor dan diperbarui.', '', 'success');
                } else {
                    Flasher::set('Gagal memperbarui data demografi di database.', '', 'error');
                }
            }
        } else {
            Flasher::set('Permintaan tidak valid.', '', 'error');
        }

        header('Location: ' . BASEURL . 'admin/petabencana');
        exit;
    }

    public function editDemografiKelurahan()
    {
        $this->checkLoginStatus();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $shapefile_id = $_POST['shapefile_id'];
            $kelurahan_name = $_POST['kelurahan_name'];

            // Debug logging
            error_log("editDemografiKelurahan called with: shapefile_id=" . $shapefile_id . ", kelurahan_name=" . $kelurahan_name);
            error_log("POST data: " . print_r($_POST, true));

            if ($shapefile_id === null || $shapefile_id === '' || $kelurahan_name === null || $kelurahan_name === '') {
                // Check if this is an AJAX request
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap untuk edit. Shapefile ID: ' . $shapefile_id . ', Kelurahan: ' . $kelurahan_name]);
                    exit;
                } else {
                    Flasher::set('Data tidak lengkap untuk edit.', '', 'error');
                    header('Location: ' . BASEURL . 'admin/petabencana');
                    exit;
                }
            }

            $kelurahanModel = $this->model('Kelurahan_model');
            $shapefile = $kelurahanModel->getShapefileById($shapefile_id);

            $demografi_data = json_decode($shapefile['demografi_data'] ?? '{}', true);

            // Update data untuk kelurahan yang spesifik
            $demografi_data[$kelurahan_name] = [
                'jumlah_kk' => (int) $_POST['jumlah_kk'],
                'jumlah_laki_laki' => (int) $_POST['jumlah_laki_laki'],
                'jumlah_perempuan' => (int) $_POST['jumlah_perempuan'],
                'jumlah_anak_anak' => (int) $_POST['jumlah_anak_anak'],
                'jumlah_lansia' => (int) $_POST['jumlah_lansia'],
                'jumlah_disabilitas' => (int) $_POST['jumlah_disabilitas']
            ];

            $json_data = json_encode($demografi_data);

            if ($kelurahanModel->updateDemografiData($shapefile_id, $json_data) >= 0) {
                // Check if this is an AJAX request
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'message' => 'Data demografi berhasil diperbarui.']);
                    exit;
                } else {
                    Flasher::set('Data demografi untuk ' . htmlspecialchars($kelurahan_name) . ' berhasil diperbarui.', '', 'success');
                    header('Location: ' . BASEURL . 'admin/petabencana');
                    exit;
                }
            } else {
                // Check if this is an AJAX request
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data demografi di database.']);
                    exit;
                } else {
                    Flasher::set('Gagal memperbarui data demografi di database.', '', 'error');
                    header('Location: ' . BASEURL . 'admin/petabencana');
                    exit;
                }
            }
        }

        // If not POST request, redirect
        header('Location: ' . BASEURL . 'admin/petabencana');
        exit;
    }

    public function deleteDemografiKelurahan()
    {
        $this->checkLoginStatus();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $shapefile_id = $_POST['shapefile_id'];
            $kelurahan_name = $_POST['kelurahan_name'];

            if (empty($shapefile_id) || empty($kelurahan_name)) {
                Flasher::set('Data tidak lengkap untuk menghapus.', '', 'error');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            $kelurahanModel = $this->model('Kelurahan_model');
            $shapefile = $kelurahanModel->getShapefileById($shapefile_id);
            
            $demografi_data = json_decode($shapefile['demografi_data'] ?? '{}', true);

            // Hapus data untuk kelurahan yang spesifik
            if (isset($demografi_data[$kelurahan_name])) {
                unset($demografi_data[$kelurahan_name]);
            }

            $json_data = json_encode($demografi_data);

            if ($kelurahanModel->updateDemografiData($shapefile_id, $json_data) >= 0) {
                Flasher::set('Data demografi untuk ' . htmlspecialchars($kelurahan_name) . ' berhasil dihapus.', '', 'success');
            } else {
                Flasher::set('Gagal memperbarui data demografi di database.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/petabencana');
        exit;
    }


    public function getBeritaByIdJson($id)
    {
        $this->checkLoginStatus();
        $data = $this->model('Berita_model')->getBeritaById($id);
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function updateBerita()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $beritaModel = $this->model('Berita_model');
            $id = $_POST['id'];
            $beritaLama = $beritaModel->getBeritaById($id);

            $data = [
                'id' => $id,
                'judul' => $_POST['judul'],
                'isi' => $_POST['isi'],
                'link' => $_POST['link']
            ];

            // Handle upload gambar baru (jika ada)
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
                $target_dir = "uploads/berita/img/";
                $target_file = $target_dir . uniqid() . '-' . basename($_FILES["gambar"]["name"]);
                $validationResult = $this->validateImageUpload($_FILES["gambar"], $target_file, false);

                if ($validationResult['status'] && move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    // Hapus gambar lama jika ada
                    if ($beritaLama['gambar_path'] && file_exists($beritaLama['gambar_path'])) {
                        unlink($beritaLama['gambar_path']);
                    }
                    $data['gambar_path'] = $target_file;
                } else {
                    Flasher::set('Gagal mengunggah gambar baru: ' . $validationResult['message'], '', 'error');
                    header('Location: ' . BASEURL . 'admin/berita');
                    exit;
                }
            }

            // Handle upload dokumen baru (jika ada)
            if (isset($_FILES['dokumen']) && $_FILES['dokumen']['error'] == UPLOAD_ERR_OK) {
                $target_dir = "uploads/berita/doc/";
                $target_file = $target_dir . uniqid() . '-' . basename($_FILES["dokumen"]["name"]);
                if (move_uploaded_file($_FILES["dokumen"]["tmp_name"], $target_file)) {
                    if ($beritaLama['dokumen_path'] && file_exists($beritaLama['dokumen_path'])) {
                        unlink($beritaLama['dokumen_path']);
                    }
                    $data['dokumen_path'] = $target_file;
                }
            }

            if ($beritaModel->updateBerita($data) >= 0) {
                Flasher::set('Berita berhasil diperbarui.', '', 'success');
            } else {
                Flasher::set('Gagal memperbarui berita.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/berita');
        exit;
    }

    public function addBerita()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'judul' => $_POST['judul'],
                'isi' => $_POST['isi'],
                'link' => $_POST['link'],
                'gambar_path' => null,
                'dokumen_path' => null
            ];

            // Handle upload gambar (jika ada)
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
                $target_dir = "uploads/berita/img/";
                if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
                $target_file = $target_dir . uniqid() . '-' . basename($_FILES["gambar"]["name"]);
                
                // Gunakan validateImageUpload yang sudah ada
                $validationResult = $this->validateImageUpload($_FILES["gambar"], $target_file, false);
                if ($validationResult['status'] && move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $data['gambar_path'] = $target_file;
                } else {
                    Flasher::set('Gagal mengunggah gambar: ' . $validationResult['message'], '', 'error');
                    header('Location: ' . BASEURL . 'admin/berita');
                    exit;
                }
            }

            // Handle upload dokumen (jika ada)
            if (isset($_FILES['dokumen']) && $_FILES['dokumen']['error'] == UPLOAD_ERR_OK) {
                $target_dir = "uploads/berita/doc/";
                if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
                $target_file = $target_dir . uniqid() . '-' . basename($_FILES["dokumen"]["name"]);
                
                // Validasi sederhana untuk dokumen
                $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                $allowed_types = ['pdf', 'doc', 'docx'];
                if (in_array($fileType, $allowed_types) && $_FILES["dokumen"]["size"] <= 10000000) {
                    if (move_uploaded_file($_FILES["dokumen"]["tmp_name"], $target_file)) {
                        $data['dokumen_path'] = $target_file;
                    }
                } else {
                    Flasher::set('Gagal mengunggah dokumen. Pastikan format (PDF, DOC, DOCX) dan ukuran (Maks 10MB) sesuai.', '', 'error');
                    header('Location: ' . BASEURL . 'admin/berita');
                    exit;
                }
            }

            if ($this->model('Berita_model')->addBerita($data) > 0) {
                Flasher::set('Berita berhasil ditambahkan.', '', 'success');
            } else {
                Flasher::set('Gagal menambahkan berita.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/berita');
        exit;
    }

    public function deleteBerita($id)
    {
        $this->checkLoginStatus();
        $beritaModel = $this->model('Berita_model');
        $berita = $beritaModel->getBeritaById($id);

        if ($berita && $beritaModel->deleteBerita($id) > 0) {
            // Hapus file terkait jika ada
            if ($berita['gambar_path'] && file_exists($berita['gambar_path'])) {
                unlink($berita['gambar_path']);
            }
            if ($berita['dokumen_path'] && file_exists($berita['dokumen_path'])) {
                unlink($berita['dokumen_path']);
            }
            Flasher::set('Berita berhasil dihapus.', '', 'success');
        } else {
            Flasher::set('Gagal menghapus berita.', '', 'error');
        }
        header('Location: ' . BASEURL . 'admin/berita');
        exit;
    }

    public function updateSkmLink()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $link = $_POST['link_form'] ?? '';

            if (filter_var($link, FILTER_VALIDATE_URL)) {
                if ($this->model('SKM_model')->updateSkmLink($link) > 0) {
                    Flasher::set('Link SKM berhasil diperbarui.', '', 'success');
                } else {
                    Flasher::set('Gagal memperbarui link SKM.', '', 'error');
                }
            } else {
                Flasher::set('URL yang dimasukkan tidak valid.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/layanan');
        exit;
    }
    
// ... method sebelumnya ...

    public function petabencana()
    {
        $this->checkLoginStatus();
        $data['judul'] = 'Peta Bencana';
        
        // Ambil data SHP Kelurahan
        $data['shapefile'] = $this->model('Kelurahan_model')->getLatestShapefile();
        
        // Ambil data Bencana untuk dropdown
        $data['daftar_bencana'] = $this->model('Bencana_model')->getAllBencana();

        // Ambil semua data titik evakuasi untuk tabel
        $data['titik_evakuasi'] = $this->model('TitikEvakuasi_model')->getAllTitik();

        $this->view('templates/admin_header', $data);
        $this->view('admin/peta_bencana', $data);
        $this->view('templates/admin_footer');
    }

    public function addJenisBencana()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $jenis = trim($_POST['jenis_bencana_baru']);

            if (empty($jenis)) {
                Flasher::set('Nama jenis bencana tidak boleh kosong.', '', 'error');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            // Cek apakah sudah ada
            $existing = $this->model('Bencana_model')->getBencanaByJenis($jenis);
            if ($existing) {
                Flasher::set('Jenis bencana tersebut sudah ada.', '', 'warning');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            if ($this->model('Bencana_model')->addJenisBencana($jenis) > 0) {
                Flasher::set('Jenis bencana berhasil ditambahkan.', '', 'success');
            } else {
                Flasher::set('Gagal menambahkan jenis bencana.', '', 'error');
            }
            header('Location: ' . BASEURL . 'admin/petabencana');
            exit;
        }
    }

    public function uploadGeotiff()
    {
        $this->checkLoginStatus();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $jenis_bencana = $_POST['jenis_bencana'];
            
            // Validasi: Jenis bencana harus ada di database
            $existing = $this->model('Bencana_model')->getBencanaByJenis($jenis_bencana);
            if (!$existing) {
                Flasher::set('Jenis bencana tidak valid.', '', 'error');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            $target_dir = "uploads/shapefiles/geotiff/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $file = $_FILES['bencanaGeotiff'];
            $file_name = uniqid() . '-' . basename($file["name"]);
            $target_file = $target_dir . $file_name;
            
            $uploadOk = 1;
            $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $allowed_types = ['tif', 'tiff'];
            if (!in_array($fileType, $allowed_types)) {
                Flasher::set('Hanya file format .tiff atau .tif yang diperbolehkan.', '', 'error');
                $uploadOk = 0;
            }

            if ($uploadOk == 0) {
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            if (move_uploaded_file($file["tmp_name"], $target_file)) {
                // Hapus file lama jika ada (opsional, untuk menjaga storage bersih)
                if (!empty($existing['storage_path']) && file_exists($existing['storage_path'])) {
                    unlink($existing['storage_path']);
                }

                $data = [
                    'jenis_bencana' => $jenis_bencana,
                    'nama_file' => $file_name,
                    'storage_path' => $target_file
                ];

                // Panggil method updateGeotiff
                if ($this->model('Bencana_model')->updateGeotiff($data) > 0) {
                    Flasher::set('File GeoTIFF berhasil disimpan untuk ' . $jenis_bencana . '.', '', 'success');
                } else {
                    // Fallback jika DB tidak berubah (misal nama file sama persis), tetap anggap sukses upload
                    Flasher::set('File GeoTIFF berhasil diunggah.', '', 'success');
                }
            } else {
                Flasher::set('Terjadi kesalahan saat mengunggah file.', '', 'error');
            }
            header('Location: ' . BASEURL . 'admin/petabencana');
            exit;
        }
    }
public function updateJenisBencana()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $nama_baru = trim($_POST['jenis_bencana']);
            
            // Siapkan data update dasar
            $data = [
                'id' => $id,
                'jenis_bencana' => $nama_baru
            ];

            // Cek jika ada file baru diupload
            if (isset($_FILES['file_geotiff']) && $_FILES['file_geotiff']['error'] == UPLOAD_ERR_OK) {
                $target_dir = "uploads/shapefiles/geotiff/";
                if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
                
                $file_name = uniqid() . '-' . basename($_FILES["file_geotiff"]["name"]);
                $target_file = $target_dir . $file_name;
                $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                if (in_array($fileType, ['tif', 'tiff'])) {
                    if (move_uploaded_file($_FILES["file_geotiff"]["tmp_name"], $target_file)) {
                        // Hapus file lama jika ada
                        $oldData = $this->model('Bencana_model')->getBencanaById($id);
                        if ($oldData && !empty($oldData['storage_path']) && file_exists($oldData['storage_path'])) {
                            unlink($oldData['storage_path']);
                        }
                        
                        $data['nama_file'] = $file_name;
                        $data['storage_path'] = $target_file;
                    }
                } else {
                    Flasher::set('Format file harus .tif atau .tiff', '', 'error');
                    header('Location: ' . BASEURL . 'admin/petabencana');
                    exit;
                }
            }

            if ($this->model('Bencana_model')->updateBencana($data) >= 0) {
                Flasher::set('Data bencana berhasil diperbarui.', '', 'success');
            } else {
                Flasher::set('Gagal memperbarui data.', '', 'error');
            }
            header('Location: ' . BASEURL . 'admin/petabencana');
            exit;
        }
    }

    public function deleteJenisBencana()
    {
        $this->checkLoginStatus();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $bencana = $this->model('Bencana_model')->getBencanaById($id);

            if ($bencana) {
                // Hapus file fisik jika ada
                if (!empty($bencana['storage_path']) && file_exists($bencana['storage_path'])) {
                    unlink($bencana['storage_path']);
                }

                if ($this->model('Bencana_model')->deleteBencana($id) > 0) {
                    Flasher::set('Data bencana berhasil dihapus.', '', 'success');
                } else {
                    Flasher::set('Gagal menghapus data dari database.', '', 'error');
                }
            } else {
                Flasher::set('Data tidak ditemukan.', '', 'error');
            }
            header('Location: ' . BASEURL . 'admin/petabencana');
            exit;
        }
    }

    public function addTitikEvakuasi()
    {
        $this->checkLoginStatus();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Ambil data dari form
            $bencana_id = $_POST['bencana_id_form'];
            $koordinat = trim($_POST['koordinat']);
            $nama_lokasi = trim($_POST['nama_lokasi']);
            $kapasitas = $_POST['kapasitas'];
            $keterangan = $_POST['keterangan'];

            // Validasi Input Dasar
            if (empty($bencana_id) || empty($koordinat) || empty($nama_lokasi) || empty($kapasitas)) {
                Flasher::set('Semua kolom wajib diisi (Koordinat, Nama Lokasi, Kapasitas).', '', 'error');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            // Validasi Format Koordinat Sederhana (Harus mengandung koma)
            if (strpos($koordinat, ',') === false) {
                Flasher::set('Format koordinat salah. Gunakan format: Latitude, Longitude', '', 'error');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            // Load Model
            $titikModel = $this->model('TitikEvakuasi_model');

            // Cek Duplikasi (Req: "jika sudah ada titik yang sama... maka tidak bisa menambah")
            if ($titikModel->cekDuplikatTitik($bencana_id, $koordinat)) {
                Flasher::set('Gagal! Titik evakuasi dengan koordinat tersebut sudah ada untuk bencana ini.', '', 'warning');
                header('Location: ' . BASEURL . 'admin/petabencana');
                exit;
            }

            // Siapkan data array
            $data = [
                'bencana_id' => $bencana_id,
                'koordinat' => $koordinat,
                'nama_lokasi' => $nama_lokasi,
                'kapasitas' => $kapasitas,
                'keterangan' => $keterangan
            ];

            // Simpan ke Database
            if ($titikModel->addTitik($data) > 0) {
                Flasher::set('Titik evakuasi berhasil ditambahkan.', '', 'success');
            } else {
                Flasher::set('Gagal menambahkan titik evakuasi.', '', 'error');
            }
        }

        header('Location: ' . BASEURL . 'admin/petabencana');
        exit;
    }

    // [BARU] Method untuk Update Titik Evakuasi
    public function updateTitikEvakuasi()
    {
        $this->checkLoginStatus();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['edit_titik_id'],
                'bencana_id' => $_POST['edit_jenis_bencana'],
                'koordinat' => trim($_POST['edit_koordinat']),
                'nama_lokasi' => trim($_POST['edit_nama_lokasi']),
                'kapasitas' => $_POST['edit_kapasitas'],
                'keterangan' => $_POST['edit_keterangan']
            ];

            if (empty($data['bencana_id']) || empty($data['koordinat']) || empty($data['nama_lokasi'])) {
                Flasher::set('Data tidak lengkap.', '', 'error');
            } elseif ($this->model('TitikEvakuasi_model')->updateTitik($data) >= 0) {
                Flasher::set('Titik evakuasi berhasil diperbarui.', '', 'success');
            } else {
                Flasher::set('Gagal memperbarui titik evakuasi.', '', 'error');
            }
        }
        header('Location: ' . BASEURL . 'admin/petabencana');
        exit;
    }

    // [BARU] Method untuk Hapus Titik Evakuasi
    public function deleteTitikEvakuasi($id)
    {
        $this->checkLoginStatus();
        if ($this->model('TitikEvakuasi_model')->deleteTitik($id) > 0) {
            Flasher::set('Titik evakuasi berhasil dihapus.', '', 'success');
        } else {
            Flasher::set('Gagal menghapus titik evakuasi.', '', 'error');
        }
        header('Location: ' . BASEURL . 'admin/petabencana');
        exit;
    }

    // [BARU] Method AJAX untuk mengambil data edit
    public function getTitikEvakuasiByIdJson($id)
    {
        $this->checkLoginStatus();
        $data = $this->model('TitikEvakuasi_model')->getTitikById($id);
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    

}