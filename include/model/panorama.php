<?php

class panoramaModel {
    
    /**
     * Insert Data Panorama
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_panorama ($column) VALUES ($clause)";
            $stmt   = $koneksi->prepare($sql);
            $data   = $stmt->execute($values);

            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Read All pulau + JOIN dengan Table Pulau
     */
    public function read_all($koneksi) {
        try {
            // Menggunakan LEFT JOIN agar data pulau ikut terambil
            $sql = "SELECT tb_panorama.*, tb_pulau.caption AS caption 
                    FROM tb_panorama 
                    LEFT JOIN tb_pulau ON tb_panorama.pulauID = tb_pulau.id_pulau 
                    ORDER BY tb_panorama.id_panorama DESC";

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
     * Read Panorama By ID + JOIN dengan Table Pulau
     */
    public function read_by_id($koneksi, $id_panorama) {
        try {
            $sql = "SELECT tb_panorama.*, 
                           tb_pulau.caption AS caption
                    FROM tb_panorama
                    LEFT JOIN tb_pulau ON tb_panorama.pulauID = tb_pulau.id_pulau 
                    WHERE tb_panorama.id_panorama = :id";

            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_panorama]);
            $data = $stmt->fetch();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Read Pnorama By Type
     */
    public function read_by_type($koneksi, $type) {
        try {
            $sql = "SELECT tb_panorama.*, 
                           tb_pulau.caption AS caption 
                    FROM tb_panorama 
                    LEFT JOIN tb_pulau ON tb_panorama.id_pulau = tb_pulau.id_pulau 
                    WHERE tb_panorama.type = :type";

            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':type' => $type]);
            $data = $stmt->fetchAll();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Update Data Panorama
     */
    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_panorama SET $clause WHERE id_panorama= :" . $condition;
            $stmt   = $koneksi->prepare($sql);
            $data   = $stmt->execute($values);

            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Delete Data panorama
     */
    public function delete_data($koneksi, $id_panorama) {
        try {
            $sql   = "DELETE FROM tb_panorama WHERE id_panorama = :id";
            $stmt  = $koneksi->prepare($sql);
            $data  = $stmt->execute([':id' => $id_panorama]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }
}