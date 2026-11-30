<?php

class Berita_model {
    private $table = 'berita';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllBerita()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function getBeritaById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function addBerita($data)
    {
        $query = "INSERT INTO berita (judul, isi, gambar_path, dokumen_path, link) 
                  VALUES (:judul, :isi, :gambar_path, :dokumen_path, :link)";

        $this->db->query($query);
        $this->db->bind('judul', $data['judul']);
        $this->db->bind('isi', $data['isi']);
        $this->db->bind('gambar_path', $data['gambar_path']);
        $this->db->bind('dokumen_path', $data['dokumen_path']);
        $this->db->bind('link', $data['link']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateBerita($data)
    {
        $query = "UPDATE berita SET 
                    judul = :judul, 
                    isi = :isi, 
                    link = :link";

        // Hanya tambahkan pembaruan path jika ada file baru yang diunggah
        if (isset($data['gambar_path'])) {
            $query .= ", gambar_path = :gambar_path";
        }
        if (isset($data['dokumen_path'])) {
            $query .= ", dokumen_path = :dokumen_path";
        }

        $query .= " WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('judul', $data['judul']);
        $this->db->bind('isi', $data['isi']);
        $this->db->bind('link', $data['link']);
        if (isset($data['gambar_path'])) $this->db->bind('gambar_path', $data['gambar_path']);
        if (isset($data['dokumen_path'])) $this->db->bind('dokumen_path', $data['dokumen_path']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteBerita($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getLatestBerita($limit = 3)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY created_at DESC LIMIT :limit');
        $this->db->bind('limit', $limit);
        return $this->db->resultSet();
    }

    public function cariBerita($keyword)
    {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE judul LIKE :keyword';
        $this->db->query($query);
        $this->db->bind('keyword', "%$keyword%");
        return $this->db->resultSet();
    }

    public function countBerita()
    {
        $this->db->query('SELECT COUNT(*) as total FROM ' . $this->table);
        $result = $this->db->single();
        return $result['total'];
    }
}