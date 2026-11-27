<?php

class KategoriModel {
    
    /**
     * Insert Data Kategori
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_kategori ($column) VALUES ($clause)";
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
            $sql = "SELECT * FROM tb_kategori ORDER BY id_kategori DESC";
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
     * Get Data Kategori By ID
     */
    public function read_by_id($koneksi, $id_kategori) {
        try {
            $sql = "SELECT * FROM tb_kategori WHERE id_kategori = :id";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_kategori]);
            $data = $stmt->fetch();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_BY_ID', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }

     public function read_by_type($koneksi, $type, $content = null) {
        try {

            if($content !== null) {
                $sql = "SELECT * FROM tb_kategori WHERE type = :type AND content = :content";
                $stmt = $koneksi->prepare($sql);
                $stmt->execute([':type' => $type, ':content' => $content]);
            } else {
                $sql = "SELECT * FROM tb_kategori WHERE type = :type";
                $stmt = $koneksi->prepare($sql);
                $stmt->execute([':type' => $type]);
            }

            $data = $stmt->fetchAll();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_BY_ID', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Update Data Kategori
     */
    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_kategori SET $clause WHERE id_kategori = :" . $condition;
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
     * Delete Data Kategori
     */
    public function delete_data($koneksi, $id_kategori) {
        try {
            $sql  = "DELETE FROM tb_kategori WHERE id_kategori = :id";
            $stmt = $koneksi->prepare($sql);
            $data = $stmt->execute([':id' => $id_kategori]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // return false;
        }

        return $result;
    }
}