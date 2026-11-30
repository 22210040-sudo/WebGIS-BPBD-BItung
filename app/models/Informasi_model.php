<?php

class Informasi_model {
    private $db;
    private $table_dokumen = 'dokumen';
    private $table_galeri = 'galeri';

    public function __construct()
    {
        $this->db = new Database;
    }

    // ==================================================
    // Metode untuk Dokumen
    // ==================================================

    public function getAllDokumen()
    {
        $this->db->query('SELECT * FROM ' . $this->table_dokumen . ' ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function getDokumenById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table_dokumen . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function addDokumen($data)
    {
        $query = "INSERT INTO " . $this->table_dokumen . " (judul, file_path) VALUES (:judul, :file_path)";
        $this->db->query($query);
        $this->db->bind('judul', $data['judul']);
        $this->db->bind('file_path', $data['file_path']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateDokumen($data)
    {
        // Cek apakah ada file baru yang diunggah
        if (isset($data['file_path']) && !empty($data['file_path'])) {
            $query = "UPDATE " . $this->table_dokumen . " SET judul = :judul, file_path = :file_path WHERE id = :id";
            $this->db->query($query);
            $this->db->bind('file_path', $data['file_path']);
        } else {
            $query = "UPDATE " . $this->table_dokumen . " SET judul = :judul WHERE id = :id";
            $this->db->query($query);
        }

        $this->db->bind('id', $data['id']);
        $this->db->bind('judul', $data['judul']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteDokumen($id)
    {
        $this->db->query('DELETE FROM ' . $this->table_dokumen . ' WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function cariDokumen($keyword)
    {
        $query = 'SELECT * FROM ' . $this->table_dokumen . ' WHERE judul LIKE :keyword';
        $this->db->query($query);
        $this->db->bind('keyword', "%$keyword%");
        return $this->db->resultSet();
    }

    // ==================================================
    // Metode untuk Galeri
    // ==================================================

    public function getAllGaleri()
    {
        $this->db->query('SELECT * FROM ' . $this->table_galeri . ' ORDER BY tanggal_kegiatan DESC');
        return $this->db->resultSet();
    }

    public function getGaleriById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table_galeri . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function addGaleri($data)
    {
        $query = "INSERT INTO " . $this->table_galeri . " (judul, tanggal_kegiatan, gambar_path) VALUES (:judul, :tanggal_kegiatan, :gambar_path)";
        $this->db->query($query);
        $this->db->bind('judul', $data['judul']);
        $this->db->bind('tanggal_kegiatan', $data['tanggal_kegiatan']);
        $this->db->bind('gambar_path', $data['gambar_path']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateGaleri($data)
    {
        if (isset($data['gambar_path']) && !empty($data['gambar_path'])) {
            $query = "UPDATE " . $this->table_galeri . " SET judul = :judul, tanggal_kegiatan = :tanggal_kegiatan, gambar_path = :gambar_path WHERE id = :id";
            $this->db->query($query);
            $this->db->bind('gambar_path', $data['gambar_path']);
        } else {
            $query = "UPDATE " . $this->table_galeri . " SET judul = :judul, tanggal_kegiatan = :tanggal_kegiatan WHERE id = :id";
            $this->db->query($query);
        }

        $this->db->bind('id', $data['id']);
        $this->db->bind('judul', $data['judul']);
        $this->db->bind('tanggal_kegiatan', $data['tanggal_kegiatan']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteGaleri($id)
    {
        $this->db->query('DELETE FROM ' . $this->table_galeri . ' WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function countDokumen()
    {
        $this->db->query('SELECT COUNT(*) as total FROM ' . $this->table_dokumen);
        $result = $this->db->single();
        return $result['total'];
    }

    public function countGaleri()
    {
        $this->db->query('SELECT COUNT(*) as total FROM ' . $this->table_galeri);
        $result = $this->db->single();
        return $result['total'];
    }
}