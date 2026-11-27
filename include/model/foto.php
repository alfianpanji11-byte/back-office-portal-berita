<?php

class fotoModel {

    
    /**
     * Insert Data Aksi
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_foto ($column) VALUES ($clause)";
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
     * Get Data Foto By ID
     */
    public function read_by_id($koneksi, $id_foto) {
        try {
            $sql = "SELECT * FROM tb_foto WHERE id_foto = :id";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_foto]);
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

        $allowed_keys = ['fotoID', 'konten'];
        $filteredData = array_intersect_key($data, array_flip($allowed_keys));
        $setClause    = buildClausa($filteredData, $filteredData);

        try {
            $clauses = 'fotoID = :fotoID AND konten = :konten';
            $sql     = "SELECT * FROM tb_foto WHERE $clauses";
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
     * Get All Data Foto
     */
    public function read_all($koneksi) {
        try {
            $sql = "SELECT * FROM tb_foto ORDER BY id_foto DESC";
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

  
    // Tambahkan atau sesuaikan di fotoModel:
    public function read_by_albumID($koneksi, $id_album) {
        try {
            // Sesuaikan nama kolom foreign key di tabel tb_foto (apakah albumID, id_album, atau fotoID)
            $sql = "SELECT * FROM tb_foto WHERE fotoID = :id_album ORDER BY id_foto DESC";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id_album' => $id_album]);
            $data = $stmt->fetchAll();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }
        return $result;
    }

    public function read_by_type($koneksi, $type) {
        try {
            $sql = "SELECT * FROM tb_foto WHERE type = :type";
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
     * Update Data Foto
     */
    public function update_data($koneksi, $clause, $condition, $values) {
        try {
            $sql    = "UPDATE tb_foto SET $clause WHERE id_foto = :" . $condition;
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
     * Delete Data Foto
     */
    public function delete_data($koneksi, $id_foto) {
        try {
            $sql  = "DELETE FROM tb_foto WHERE id_foto = :id";
            $stmt = $koneksi->prepare($sql);
            $data = $stmt->execute([':id' => $id_foto]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // return false;
        }

        return $result;
    }
}