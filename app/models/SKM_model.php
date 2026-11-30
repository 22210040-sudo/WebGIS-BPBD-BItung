<?php

class SKM_model {
    private $table = 'skm';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getSkmLink()
    {
        $this->db->query('SELECT link_form FROM ' . $this->table . ' WHERE id = 1');
        $result = $this->db->single();
        return $result ? $result['link_form'] : null;
    }

    public function updateSkmLink($link)
    {
        // Kita selalu update baris dengan id = 1
        $query = "UPDATE " . $this->table . " SET link_form = :link_form WHERE id = 1";
        $this->db->query($query);
        $this->db->bind('link_form', $link);
        $this->db->execute();
        return $this->db->rowCount();
    }
}