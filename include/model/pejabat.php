<?php

class pejabatModel {
    
    /**
     * Insert Data Kategori
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_pejabat ($column) VALUES ($clause)";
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
     * Get All Data Pejabat
     */
    public function read_all($koneksi) {
        try {
           $sql = "SELECT tb_pejabat.*, tb_kategori.type, tb_kategori.description 
                    FROM tb_pejabat 
                    LEFT JOIN tb_kategori ON tb_pejabat.catID = tb_kategori.id_kategori 
                    ORDER BY tb_pejabat.id_pejabat DESC";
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
     * Get Data Publikasi By ID
     */
    public function read_by_id($koneksi, $id_pejabat) {
        try {
            $sql = "SELECT * FROM tb_pejabat WHERE id_pejabat = :id";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_pejabat]);
            $data = $stmt->fetch();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_BY_ID', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Update Data Publikasi
     */
    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_pejabat SET $clause WHERE id_pejabat = :" . $condition;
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
     * Delete Data Publikasi
     */
    public function delete_data($koneksi, $id_pejabat) {
        try {
            $sql  = "DELETE FROM tb_pejabat WHERE id_pejabat = :id";
            $stmt = $koneksi->prepare($sql);
            $data = $stmt->execute([':id' => $id_pejabat]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // return false;
        }

        return $result;
    }
}