<?php

class prestasiModel {
    
    /**
     * Insert Data Kategori
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_prestasi ($column) VALUES ($clause)";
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
           $sql = "SELECT tb_prestasi.*, tb_kategori.type, tb_kategori.description 
                    FROM tb_prestasi 
                    LEFT JOIN tb_kategori ON tb_prestasi.catID = tb_kategori.id_kategori 
                    ORDER BY tb_prestasi.id_prestasi DESC";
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
     * Get Data Prestasi By ID
     */
    public function read_by_id($koneksi, $id_prestasi) {
        try {
            $sql = "SELECT * FROM tb_prestasi WHERE id_prestasi= :id";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_prestasi]);
            $data = $stmt->fetch();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_BY_ID', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Update Data Prestasi
     */
    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_prestasi SET $clause WHERE id_prestasi = :" . $condition;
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
     * Delete Data Prestasi
     */
    public function delete_data($koneksi, $id_prestasi) {
        try {
            $sql  = "DELETE FROM tb_prestasi WHERE id_prestasi = :id";
            $stmt = $koneksi->prepare($sql);
            $data = $stmt->execute([':id' => $id_prestasi]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // return false;
        }

        return $result;
    }
}