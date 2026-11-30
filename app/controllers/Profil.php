<?php

class Profil extends controller {

    public function index()
    {
        // Default action for Profil controller, redirect to tentangkami
        $this->tentangkami();
    }

    public function tentangkami()
    {
        $data['judul'] = 'Tentang Kami';
        $profilModel = $this->model('Profil_model');
        $tentang_kami_db = $profilModel->getTentangKami();
        
        if ($tentang_kami_db) {
            $data['tentang_kami'] = $tentang_kami_db;
            $data['tentang_kami']['misi'] = json_decode($tentang_kami_db['misi'], true) ?? [];
        } else {
            $data['tentang_kami'] = ['deskripsi' => 'Data belum tersedia.', 'visi' => '', 'misi' => []];
        }

        $this->view('templates/header', $data);
        $this->view('profil/tentangkami', $data);
        $this->view('templates/footer');
    }

    public function visimisi()
    {
        // Redirect to tentangkami
        $this->tentangkami();
    }

    public function struktur()
    {
        $data['judul'] = 'Struktur Organisasi';
        $profilModel = $this->model('Profil_model');

        // Ambil data dari database
        $data['struktur_organisasi'] = [
            'gambar' => $profilModel->getGambarStruktur(),
            'jabatan' => $profilModel->getAllJabatan()
        ];
        
        $this->view('templates/header', $data);
        $this->view('profil/struktur', $data);
        $this->view('templates/footer');
    }



    public function pejabat()
    {
        $data['judul'] = 'Profil Pimpinan';
        $data['profil_pimpinan'] = $this->model('Profil_model')->getProfilPimpinan();

        if (!$data['profil_pimpinan']) {
             $data['profil_pimpinan'] = ['nama' => 'Data Pimpinan Belum Tersedia', 'jabatan' => 'Jabatan Belum Diisi', 'deskripsi' => 'Deskripsi pimpinan belum tersedia.', 'foto' => ''];
        } elseif (empty(trim($data['profil_pimpinan']['nama'])) && empty(trim($data['profil_pimpinan']['jabatan']))) {
            // Kasus jika data di DB ada tapi field nama dan jabatan kosong
            $data['profil_pimpinan']['nama'] = 'Data Pimpinan Belum Tersedia';
            $data['profil_pimpinan']['jabatan'] = 'Jabatan Belum Diisi';
            $data['profil_pimpinan']['deskripsi'] = $data['profil_pimpinan']['deskripsi'] ?: 'Deskripsi pimpinan belum tersedia.';
        }

        
        $this->view('templates/header', $data);
        $this->view('profil/pejabat', $data);
        $this->view('templates/footer');
    }
}
