<?php

class Search extends Controller {
    public function index()
    {
        $data['judul'] = 'Hasil Pencarian';

        if (isset($_POST['keyword']) && !empty($_POST['keyword'])) {
            $keyword = $_POST['keyword'];
            $data['keyword'] = $keyword;
            $data['berita'] = $this->model('Berita_model')->cariBerita($keyword);
            $data['dokumen'] = $this->model('Informasi_model')->cariDokumen($keyword);
        } else {
            // Redirect to home or show a message if keyword is empty
            header('Location: ' . BASEURL);
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('search/index', $data);
        $this->view('templates/footer');
    }
}