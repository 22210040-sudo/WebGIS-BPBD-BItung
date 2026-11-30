<?php

class Carousel_model {
    private $table = 'carousel';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllCarouselImages()
    {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getCarouselImageById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function addCarouselImage($image_path)
    {
        $this->db->query('INSERT INTO ' . $this->table . ' (image_path) VALUES (:image_path)');
        $this->db->bind('image_path', $image_path);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteCarouselImage($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateCarouselImage($id, $new_image_path)
    {
        $this->db->query('UPDATE ' . $this->table . ' SET image_path = :image_path WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->bind('image_path', $new_image_path);
        $this->db->execute();
        return $this->db->rowCount();
    }
}