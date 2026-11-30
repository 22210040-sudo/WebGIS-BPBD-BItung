<?php

class Bencana_model {
    private $table = 'bencana';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllBencana()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY jenis_bencana ASC');
        return $this->db->resultSet();
    }

    public function getBencanaByJenis($jenis)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE jenis_bencana = :jenis');
        $this->db->bind('jenis', $jenis);
        return $this->db->single();
    }

    public function addJenisBencana($jenis)
    {
        $query = "INSERT INTO " . $this->table . " (jenis_bencana) VALUES (:jenis)";
        $this->db->query($query);
        $this->db->bind('jenis', $jenis);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateGeotiff($data)
    {
        // Kita menggunakan UPDATE karena jenis bencana sudah ada, kita hanya mengisi filenya
        $query = "UPDATE " . $this->table . " 
                  SET nama_file = :nama_file, 
                      storage_path = :storage_path 
                  WHERE jenis_bencana = :jenis_bencana";

        $this->db->query($query);
        $this->db->bind('nama_file', $data['nama_file']);
        $this->db->bind('storage_path', $data['storage_path']);
        $this->db->bind('jenis_bencana', $data['jenis_bencana']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    // Tambahkan method ini di dalam class Bencana_model

    public function getBencanaById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function updateBencana($data)
    {
        // Cek apakah ada update file atau hanya nama
        if (isset($data['nama_file'])) {
            $query = "UPDATE " . $this->table . " SET jenis_bencana = :jenis, nama_file = :file, storage_path = :path WHERE id = :id";
            $this->db->query($query);
            $this->db->bind('file', $data['nama_file']);
            $this->db->bind('path', $data['storage_path']);
        } else {
            $query = "UPDATE " . $this->table . " SET jenis_bencana = :jenis WHERE id = :id";
            $this->db->query($query);
        }

        $this->db->bind('jenis', $data['jenis_bencana']);
        $this->db->bind('id', $data['id']);
        
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteBencana($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function countActiveGeoTIFF()
    {
        $this->db->query('SELECT COUNT(*) as total FROM ' . $this->table . ' WHERE storage_path IS NOT NULL AND storage_path != ""');
        $result = $this->db->single();
        return $result['total'];
    }
}