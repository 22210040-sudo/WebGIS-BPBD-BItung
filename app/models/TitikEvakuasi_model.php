<?php

class TitikEvakuasi_model {
    private $table = 'titik_evakuasi';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Ambil semua titik dengan nama jenis bencana (JOIN)
    public function getAllTitik()
    {
        $this->db->query('SELECT t.*, b.jenis_bencana 
                          FROM ' . $this->table . ' t 
                          JOIN bencana b ON t.bencana_id = b.id 
                          ORDER BY b.jenis_bencana ASC, t.nama_lokasi ASC');
        return $this->db->resultSet();
    }

    public function getTitikById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getTitikByBencana($bencana_id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE bencana_id = :bencana_id');
        $this->db->bind('bencana_id', $bencana_id);
        return $this->db->resultSet();
    }

    public function cekDuplikatTitik($bencana_id, $koordinat)
    {
        $clean_koordinat = str_replace(' ', '', $koordinat);
        $this->db->query('SELECT id FROM ' . $this->table . ' WHERE bencana_id = :bencana_id AND REPLACE(koordinat, " ", "") = :koordinat');
        $this->db->bind('bencana_id', $bencana_id);
        $this->db->bind('koordinat', $clean_koordinat);
        $this->db->execute();
        return $this->db->rowCount() > 0;
    }

    public function addTitik($data)
    {
        $query = "INSERT INTO " . $this->table . " (bencana_id, koordinat, nama_lokasi, kapasitas, keterangan) 
                  VALUES (:bencana_id, :koordinat, :nama_lokasi, :kapasitas, :keterangan)";

        $this->db->query($query);
        $this->db->bind('bencana_id', $data['bencana_id']);
        $this->db->bind('koordinat', $data['koordinat']);
        $this->db->bind('nama_lokasi', $data['nama_lokasi']);
        $this->db->bind('kapasitas', $data['kapasitas']);
        $this->db->bind('keterangan', $data['keterangan']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // Update Data Titik Evakuasi
    public function updateTitik($data)
    {
        $query = "UPDATE " . $this->table . " SET 
                    bencana_id = :bencana_id, 
                    koordinat = :koordinat, 
                    nama_lokasi = :nama_lokasi, 
                    kapasitas = :kapasitas, 
                    keterangan = :keterangan 
                  WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('bencana_id', $data['bencana_id']);
        $this->db->bind('koordinat', $data['koordinat']);
        $this->db->bind('nama_lokasi', $data['nama_lokasi']);
        $this->db->bind('kapasitas', $data['kapasitas']);
        $this->db->bind('keterangan', $data['keterangan']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // Hapus Titik
    public function deleteTitik($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function countTitik()
    {
        $this->db->query('SELECT COUNT(*) as total FROM ' . $this->table);
        $result = $this->db->single();
        return $result['total'];
    }
}