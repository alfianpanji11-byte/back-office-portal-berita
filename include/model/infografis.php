<?php

class infografisModel {
    
    /**
     * Insert Data Kategori
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_infografis ($column) VALUES ($clause)";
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
     * Get All Data Kategori
     */
    public function read_all($koneksi) {
        try {
           $sql = "SELECT tb_infografis.*, tb_kategori.type, tb_kategori.description 
                    FROM tb_infografis 
                    LEFT JOIN tb_kategori ON tb_infografis.catID = tb_kategori.id_kategori 
                    ORDER BY tb_infografis.id_infografis DESC";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_ALL', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Get Data Infografis By ID
     */
    public function read_by_id($koneksi, $id_infografis) {
        try {
            $sql = "SELECT * FROM tb_infografis WHERE id_infografis = :id";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_infografis]);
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
            $sql = "SELECT * FROM tb_infografis WHERE type = :type";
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
     * Update Data Infografis
     */
    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_infografis SET $clause WHERE id_infografis = :" . $condition;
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
     * Delete Data Infografis
     */
    public function delete_data($koneksi, $id_infografis) {
        try {
            $sql  = "DELETE FROM tb_infografis WHERE id_infografis = :id";
            $stmt = $koneksi->prepare($sql);
            $data = $stmt->execute([':id' => $id_infografis]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // return false;
        }

        return $result;
    }
}