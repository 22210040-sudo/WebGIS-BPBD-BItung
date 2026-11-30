<?php

class Informasi extends controller {

    public function index()
    {
        // Default action for Informasi controller, redirect to dokumen
        $this->dokumen();
    }

    public function dokumen()
    {
        $data['judul'] = 'Dokumen';
        $data['dokumen'] = $this->model('Informasi_model')->getAllDokumen();

        $this->view('templates/header', $data);
        $this->view('informasi/dokumen', $data);
        $this->view('templates/footer');
    }

    public function galeri()
    {
        $data['judul'] = 'Galeri';
        $data['galeri'] = $this->model('Informasi_model')->getAllGaleri();

        $this->view('templates/header', $data);
        $this->view('informasi/galeri', $data);
        $this->view('templates/footer');
    }
}
