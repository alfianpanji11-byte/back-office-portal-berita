<?php

class albumModel {
    
    /**
     * Insert Data Album
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_album ($column) VALUES ($clause)";
            $stmt   = $koneksi->prepare($sql);
            $data   =  $stmt->execute($values);

            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // $this->write_log('INSERT', $e->getMessage());
        }

        return $result;
    }


  public function read_all($koneksi) {
    try {
        // Menggabungkan LEFT JOIN kategori dan user sekaligus dalam satu query
        $sql = "SELECT tb_album.*, 
                       tb_kategori.description AS kategori, 
                       tb_user.username AS user 
                FROM tb_album
                LEFT JOIN tb_kategori ON tb_album.catID = tb_kategori.id_kategori
                LEFT JOIN tb_user ON tb_album.adminID = tb_user.id_user
                ORDER BY tb_album.id_album DESC";

        $stmt = $koneksi->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll();
        $result = array('code' => 200, 'message' => '', 'data' => $data);
    } catch (PDOException $e) {
        $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
    }

    return $result;
}
    /**
     * Get All Data album
     */
    /**
     * Get Data Kategori By ID
     */
    public function read_by_id($koneksi, $id_album) {
        try {
            $sql = "SELECT * FROM tb_album WHERE id_album = :id";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_album]);
            $data = $stmt->fetch();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_BY_ID', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    public function read_by_type($koneksi, $type) {
        try {
            $sql = "SELECT * FROM tb_album WHERE type = :type";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':type' => $type]);
            $data = $stmt->fetchAll();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_BY_ID', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Update Data Album
     */
    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_album SET $clause WHERE id_album = :" . $condition;
            $stmt   = $koneksi->prepare($sql);
            $data   =  $stmt->execute($values);

            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // $this->write_log('INSERT', $e->getMessage());
        }

        return $result;

    }

    /**
     * Delete Data Album
     */
    public function delete_data($koneksi, $id_album) {
        try {
            $sql  = "DELETE FROM tb_album WHERE id_album = :id";
            $stmt = $koneksi->prepare($sql);
            $data = $stmt->execute([':id' => $id_album]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // return false;
        }

        return $result;
    }
}