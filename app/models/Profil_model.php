<?php

class Profil_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }
    
    // ==================================================
    // Metode untuk "Tentang Kami"
    // ==================================================
    public function getTentangKami()
    {
        $this->db->query('SELECT * FROM tentang_kami WHERE id = 1');
        return $this->db->single();
    }

    public function updateTentangKami($data)
    {
        // Misi akan disimpan sebagai JSON string
        $misi_json = json_encode($data['misi'], JSON_UNESCAPED_SLASHES);

        $query = "UPDATE tentang_kami SET 
                    deskripsi = :deskripsi, 
                    visi = :visi, 
                    misi = :misi 
                  WHERE id = 1";

        $this->db->query($query);
        $this->db->bind('deskripsi', $data['deskripsi']);
        $this->db->bind('visi', $data['visi']);
        $this->db->bind('misi', $misi_json);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // ==================================================
    // Metode untuk "Struktur Organisasi"
    // ==================================================
    public function getGambarStruktur()
    {
        $this->db->query('SELECT path_gambar FROM gambar_struktur WHERE id = 1');
        $result = $this->db->single();
        return $result ? $result['path_gambar'] : null;
    }

    public function setGambarStruktur($path)
    {
        $query = "UPDATE gambar_struktur SET path_gambar = :path WHERE id = 1";
        $this->db->query($query);
        $this->db->bind('path', $path);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getAllJabatan()
    {
        $this->db->query('SELECT * FROM struktur_jabatan ORDER BY id ASC');
        return $this->db->resultSet();
    }

    public function addJabatan($data)
    {
        $query = "INSERT INTO struktur_jabatan (nama, posisi) VALUES (:nama, :posisi)";
        $this->db->query($query);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('posisi', $data['posisi']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteJabatan($id)
    {
        $query = "DELETE FROM struktur_jabatan WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getJabatanById($id)
    {
        $this->db->query('SELECT * FROM struktur_jabatan WHERE id = :id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function updateJabatan($data)
    {
        $query = "UPDATE struktur_jabatan SET 
                    nama = :nama, 
                    posisi = :posisi 
                  WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('posisi', $data['posisi']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // ==================================================
    // Metode untuk "Profil Pimpinan"
    // ==================================================
    public function getProfilPimpinan()
    {
        $this->db->query('SELECT * FROM profil_pimpinan WHERE id = 1');
        return $this->db->single();
    }

    public function updateProfilPimpinan($data)
    {
        // Cek apakah ada file foto baru atau tidak
        if (isset($data['foto']) && !empty($data['foto'])) {
            $query = "UPDATE profil_pimpinan SET 
                        nama = :nama, 
                        jabatan = :jabatan, 
                        deskripsi = :deskripsi, 
                        foto = :foto 
                      WHERE id = 1";
            $this->db->query($query);
            $this->db->bind('foto', $data['foto']); // Bind foto hanya jika ada foto baru
        } else {
            $query = "UPDATE profil_pimpinan SET 
                        nama = :nama, 
                        jabatan = :jabatan, 
                        deskripsi = :deskripsi 
                      WHERE id = 1";
            $this->db->query($query);
        }

        // Bind parameter yang selalu ada
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('jabatan', $data['jabatan']);
        $this->db->bind('deskripsi', $data['deskripsi']);

        $this->db->execute();
        return $this->db->rowCount();
    }
}