<?php

class Berita extends controller {

    public function index()
    {
        $data['judul'] = 'Berita BPBD';
        $data['berita'] = $this->model('Berita_model')->getAllBerita();

        $this->view('templates/header', $data);
        $this->view('berita/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id)
    {
        $beritaModel = $this->model('Berita_model');
        $data['berita'] = $beritaModel->getBeritaById($id);

        if (!$data['berita']) {
            // Jika berita tidak ditemukan, arahkan kembali ke halaman daftar berita
            header('Location: ' . BASEURL . '/berita');
            exit;
        }

        $data['judul'] = $data['berita']['judul'];
        $data['berita_lainnya'] = $beritaModel->getLatestBerita(4); // Ambil 4 berita terbaru untuk sidebar

        $this->view('templates/header', $data);
        $this->view('berita/detail', $data);
        $this->view('templates/footer');
    }
}
