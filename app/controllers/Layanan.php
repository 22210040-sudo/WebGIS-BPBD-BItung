<?php

class Layanan extends Controller {

    public function index()
    {
        $this->skm();
    }

    public function skm()
    {
        // ... (kode skm tetap sama) ...
        $data['judul'] = 'Survei Kepuasan Masyarakat';
        $data['link_skm'] = $this->model('SKM_model')->getSkmLink();
        $data['deskripsi'] = 'Untuk meningkatkan kualitas pelayanan publik...';

        $this->view('templates/header', $data);
        $this->view('layanan/skm', $data);
        $this->view('templates/footer');
    }

    public function peta()
    {
        $data['judul'] = 'Peta Bencana';
        
        // 1. Ambil Shapefile Kelurahan
        $data['shapefile'] = $this->model('Kelurahan_model')->getLatestShapefile();
        
        // 2. Ambil Daftar Bencana (untuk dropdown/radio button layer)
        $data['daftar_bencana'] = $this->model('Bencana_model')->getAllBencana();

        // 3. [BARU] Ambil Data Titik Evakuasi
        $data['titik_evakuasi'] = $this->model('TitikEvakuasi_model')->getAllTitik();

        $this->view('templates/header', $data);
        $this->view('layanan/peta', $data);
        $this->view('templates/footer');
    }
}