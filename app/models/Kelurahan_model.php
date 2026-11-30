<?php

class Kelurahan_model
{
    private $table = 'kelurahan';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function addShapefile($data)
    {
        $query = "INSERT INTO " . $this->table . " (nama_file, storage_path) VALUES (:nama_file, :storage_path)";
        $this->db->query($query);
        $this->db->bind('nama_file', $data['nama_file']);
        $this->db->bind('storage_path', $data['storage_path']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function getLatestShapefile()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY upload_timestamp DESC LIMIT 1');
        return $this->db->single();
    }

    public function getShapefileById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function deleteShapefile($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateShapefile($id, $data)
    {
        $query = "UPDATE " . $this->table . " SET nama_file = :nama_file, storage_path = :storage_path WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->bind('nama_file', $data['nama_file']);
        $this->db->bind('storage_path', $data['storage_path']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateDemografiData($id, $json_data)
    {
        $query = "UPDATE " . $this->table . " SET demografi_data = :demografi_data WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->bind('demografi_data', $json_data);
        $this->db->execute();
        return $this->db->rowCount();
    }
}