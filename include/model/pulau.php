<?php

class PulauModel {

    /**
     * Get All Data Pulau
     * Query 'SELECT tb_pulau.*' otomatis mengambil kolom latitude & longitude dari database
     */
    public function read_all($koneksi) {
        try {
            $sql = "SELECT tb_pulau.*, tb_kategori.type, tb_kategori.description AS kategori_description
                    FROM tb_pulau 
                    LEFT JOIN tb_kategori ON tb_pulau.catID = tb_kategori.id_kategori 
                    ORDER BY tb_pulau.id_pulau DESC";

            $stmt = $koneksi->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_pulau ($column) VALUES ($clause)";
            $stmt   = $koneksi->prepare($sql);
            $data   = $stmt->execute($values);
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }
        return $result;
    }

    public function read_by_id($koneksi, $id_pulau) {
        try {
            $sql = "SELECT * FROM tb_pulau WHERE id_pulau = :id";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_pulau]);
            $data = $stmt->fetch();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }
        return $result;
    }

    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_pulau SET $clause WHERE id_pulau = :" . $condition;
            $stmt   = $koneksi->prepare($sql);
            $data   = $stmt->execute($values);
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }
        return $result;
    }

    public function delete_data($koneksi, $id_pulau) {
        try {
            $sql  = "DELETE FROM tb_pulau WHERE id_pulau = :id";
            $stmt = $koneksi->prepare($sql);
            $data = $stmt->execute([':id' => $id_pulau]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }
        return $result;
    }
}