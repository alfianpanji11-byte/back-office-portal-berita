<?php

class aksiModel {

    
    /**
     * Insert Data Aksi
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_aksi ($column) VALUES ($clause)";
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
     * Get Data Aksi By ID
     */
    public function read_by_id($koneksi, $id_aksi) {
        try {
            $sql = "SELECT * FROM tb_aksi WHERE id_aksi = :id";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_aksi]);
            $data = $stmt->fetch();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_BY_ID', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }


    /**
     * Insert filter data before insert to database
     */
    public function check_data($koneksi, $data) {
        if (empty($data['konten'])) {
            $data['konten'] = "-";
        }

        $allowed_keys = ['privilegeID', 'konten'];
        $filteredData = array_intersect_key($data, array_flip($allowed_keys));
        $setClause    = buildClausa($filteredData, $filteredData);

        try {
            $clauses = 'privilegeID = :privilegeID AND konten = :konten';
            $sql     = "SELECT * FROM tb_aksi WHERE $clauses";
            $stmt    = $koneksi->prepare($sql);
            $stmt->execute($setClause['value']);
            $fetchedData = $stmt->fetch();

            if (!empty($fetchedData)) {
                $result = array('code' => 200, 'message' => 'Data ditemukan.', 'data' => $fetchedData);
            } else {
                $result = array('code' => 404, 'message' => 'Data tidak ditemukan.', 'data' => '');
            }

        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        // Perbaikan: gunakan $result (bukan $$result)
        return $result; 
    }

    /**
     * Get All Data Aksi
     */
    public function read_all($koneksi) {
        try {
            $sql = "SELECT * FROM tb_aksi ORDER BY id_aksi DESC";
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

  
    public function read_by_privilegeID($koneksi, $privilegeID) {
        try {
            $sql = "SELECT * FROM tb_aksi WHERE privilegeID = :privilegeID  ORDER BY konten ASC";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':privilegeID' => $privilegeID]);
            $data = $stmt->fetchAll();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_BY_ID', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    public function read_by_type($koneksi, $type) {
        try {
            $sql = "SELECT * FROM tb_aksi WHERE type = :type";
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
     * Update Data Aksi
     */
    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_aksi SET $clause WHERE id_aksi = :" . $condition;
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
     * Delete Data Aksi
     */
    public function delete_data($koneksi, $id_aksi) {
        try {
            $sql  = "DELETE FROM tb_aksi WHERE id_aksi = :id";
            $stmt = $koneksi->prepare($sql);
            $data = $stmt->execute([':id' => $id_aksi]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // return false;
        }

        return $result;
    }
}