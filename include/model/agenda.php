<?php

class agendaModel {
    
    /**
     * Insert Data Agenda
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_agenda ($column) VALUES ($clause)";
            $stmt   = $koneksi->prepare($sql);
            $data   = $stmt->execute($values);

            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Read All Agenda + JOIN dengan Table Pejabat
     */
    public function read_all($koneksi) {
        try {
            // Menggunakan LEFT JOIN agar data pejabat ikut terambil
            $sql = "SELECT tb_agenda.*, tb_pejabat.nama AS nama_pejabat 
                    FROM tb_agenda 
                    LEFT JOIN tb_pejabat ON tb_agenda.pelaksanaID = tb_pejabat.id_pejabat 
                    ORDER BY tb_agenda.id_agenda DESC";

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
     * Read Agenda By ID + JOIN dengan Table Pejabat
     */
    public function read_by_id($koneksi, $id_agenda) {
        try {
            $sql = "SELECT tb_agenda.*, 
                           tb_pejabat.nama AS nama_pejabat
                    FROM tb_agenda 
                    LEFT JOIN tb_pejabat ON tb_agenda.pelaksanaID = tb_pejabat.id_pejabat 
                    WHERE tb_agenda.id_agenda = :id";

            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_agenda]);
            $data = $stmt->fetch();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Read Agenda By Type
     */
    public function read_by_type($koneksi, $type) {
        try {
            $sql = "SELECT tb_agenda.*, 
                           tb_pejabat.nama AS nama_pejabat 
                    FROM tb_agenda 
                    LEFT JOIN tb_pejabat ON tb_agenda.id_pejabat = tb_pejabat.id_pejabat 
                    WHERE tb_agenda.type = :type";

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
     * Update Data Agenda
     */
    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_agenda SET $clause WHERE id_agenda = :" . $condition;
            $stmt   = $koneksi->prepare($sql);
            $data   = $stmt->execute($values);

            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Delete Data Agenda
     */
    public function delete_data($koneksi, $id_agenda) {
        try {
            $sql   = "DELETE FROM tb_agenda WHERE id_agenda = :id";
            $stmt  = $koneksi->prepare($sql);
            $data  = $stmt->execute([':id' => $id_agenda]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }
}