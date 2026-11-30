<?php

class Home extends controller {
    
    public function index()
    {
        // Data untuk dikirim ke view (termasuk judul untuk tag <title>)
        $data['judul'] = 'Beranda';

        // Ambil data gambar carousel dari model
        $data['carousel'] = $this->model('Carousel_model')->getAllCarouselImages();

        // Ambil data dokumen dan galeri untuk carousel di beranda
        $informasiModel = $this->model('Informasi_model');
        $data['dokumen_list'] = $informasiModel->getAllDokumen();
        $data['galeri_list'] = $informasiModel->getAllGaleri();

        // Ambil data berita terbaru untuk carousel
        $data['berita_list'] = $this->model('Berita_model')->getLatestBerita(5);

        // Ambil link SKM untuk popup
        $data['link_skm'] = $this->model('SKM_model')->getSkmLink();

        // Memuat template header
        $this->view('templates/header', $data);

        // Memuat isi halaman beranda
        $this->view('home/index', $data);

        // Memuat template footer
        $this->view('templates/footer');
    }
}