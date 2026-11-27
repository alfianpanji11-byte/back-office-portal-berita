<?php

class beritaModel {
    
    /**
     * Insert Data Kategori
     */
    public function insert_data($koneksi, $column, $clause, $values) {
        try {
            $sql    = "INSERT INTO tb_berita ($column) VALUES ($clause)";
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
     * Get All Data Berita
     */
   public function read_all($koneksi) {
        try {
            // Menggabungkan LEFT JOIN kategori serta user untuk penulis dan redaktur sekaligus
            $sql = "SELECT 
                        tb_berita.*, 
                        tb_kategori.description AS kategori, 
                        p.username AS nama_penulis, 
                        r.username AS nama_redaktur 
                    FROM 
                        tb_berita 
                    LEFT JOIN 
                        tb_kategori ON tb_berita.catID = tb_kategori.id_kategori
                    LEFT JOIN 
                        tb_user p ON tb_berita.penulisID = p.id_user
                    LEFT JOIN 
                        tb_user r ON tb_berita.redakturID = r.id_user
                    ORDER BY tb_berita.id_berita DESC";

            $stmt = $koneksi->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_ALL', $e->getMessage());
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }

    /**
     * Get Data Berita By ID
     */
    public function read_by_id($koneksi, $id_berita) {
        try {
            $sql = "SELECT * FROM tb_berita WHERE id_berita = :id";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([':id' => $id_berita]);
            $data = $stmt->fetch();
            $result = array('code' => 200, 'message' => '', 'data' => $data);
        } catch (PDOException $e) {
            // $this->write_log('READ_BY_ID', $e->getMessage());
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
        }

        return $result;
    }

   /**
     * Update Data Berita   
     */
    public function update_data($koneksi, $data, $id_berita) {
        try {
            $fields = [];
            $values = [];

            foreach ($data as $key => $val) {
                // Abaikan id_berita atau token jika ikut terbawa
                if ($key === 'id_berita' || $key === 'token') continue;
                
                // Masukkan kolom dengan backtick agar aman dari keyword SQL
                $fields[] = "`$key` = ?";
                $values[] = $val;
            }

            // Validasi jika data yang akan di-update kosong
            if (empty($fields)) {
                return array('code' => 500, 'message' => 'Tidak ada data valid yang dikirim untuk diupdate.');
            }

            // Masukkan ID berita di elemen terakhir array values untuk kondisi WHERE
            $values[] = $id_berita;
            $set_string = implode(', ', $fields);

            $sql  = "UPDATE tb_berita SET $set_string WHERE id_berita = ?";
            $stmt = $koneksi->prepare($sql);
            $exec = $stmt->execute($values);

            $result = array('code' => 200, 'message' => '', 'data' => $exec);
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' => $e->getMessage(), 'data' => '');
        }

        return $result;
    }   
    /**
     * Delete Data Berita
     */
    public function delete_data($koneksi, $id_berita) {
        try {
            $sql  = "DELETE FROM tb_berita WHERE id_berita = :id";
            $stmt = $koneksi->prepare($sql);
            $data = $stmt->execute([':id' => $id_berita]);
            $result = array('code' => 200, 'message' => 'Berhasil! Data telah berhasil dihapus.');
        } catch (PDOException $e) {
            $result = array('code' => 500, 'message' =>  $e->getMessage(), 'data' => '');
            // return false;
        }

        return $result;
    }
}