<?php

    class aksiController{

        private $buildParameterKoneksi;
        private $koneksi;
        private $old_db;
        private $new_db;
        private $locker;
        private $model;


        public function __construct() {
            $this->locker                = new lock_data();
            $this->model                 = new aksiModel();
            $this->buildParameterKoneksi = new connectionDB();

            $params = $this->buildParameterKoneksi->buildParameter();
            $hostname = $params['hostname'];
            $username = $params['username'];
            $password = $params['password'];
            $database = $params['database'];
            
            // production. (Please check file config in directory include before run on production)
            // $this->koneksi = authDatabase(
            //      //server
            //      $this->locker->useDecrypt($hostname), 
                
            //      // username
            //      $this->locker->useDecrypt($username),
                
            //      // password 
            //      $this->locker->useDecrypt($password),
    
            //      // database
            //      $this->locker->useDecrypt($database)
            // );

            // development
            $this->old_db = authDatabase('','','','');
            if (!$this->old_db) {
                throw new Exception('Failed to connect to database'); // Or handle the error differently
            }
            
            $this->new_db = authDatabase('','','','');
            if (!$this->new_db) {
                throw new Exception('Failed to connect to database'); // Or handle the error differently
            }
        }
        

        // perlu return $result log
        public function get_all_data_aksi(){
            $data   = $this->model->read_all($this->new_db);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        // perlu return $result & log
        public function get_data_aksi_by_id($id_aksi){
            $data   = $this->model->read_by_id($this->new_db, $id_aksi);
            $result = $data;
            return $result;
        }

        public function get_data_aksi_by_all_column($data){
            $data   = $this->model->check_data($this->new_db, $data);
            $result = $data;
            return $result;
        }

        public function add_new_data($data) {
            // 1. Validasi input wajib terlebih dahulu
            if (empty($data['konten'])) {
                return array('code' => 400, 'message' => 'Galat! Value konten kamu kosong.', 'data' => '');
            }

            // 2. Cek keberadaan data di database
            $check_data = $this->model->check_data($this->new_db, $data);

            // Jika data ditemukan (code == 200), tolak insert
            if ($check_data['code'] == 200) {
                return array('code' => 400, 'message' => 'Galat! Data sudah ada di database.', 'data' => '');
            }

            // Jika terjadi error pada query/server (misal code == 500)
            if ($check_data['code'] == 500) {
                return array('code' => 500, 'message' => 'Terjadi kesalahan sistem saat mengecek data.', 'data' => '');
            }

            // 3. Eksekusi Insert jika data benar-benar BELUM ADA (code == 404)
            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $allowed_keys = ['privilegeID', 'konten', 'lihat', 'tambah', 'edit', 'hapus'];

            foreach ($allowed_keys as $key) {
                if (empty($data[$key])) {
                    $data[$key] = 'N'; // Nilai default
                }
            }

            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, false);

            $execute = $this->model->insert_data($this->new_db, $setClause['column'], $setClause['clause'], $setClause['value']);

            if ($execute['code'] != 200) {
                return array('code' => 500, 'message' => 'Terjadi kesalahan pada proses penambahan.', 'data' => '');
            }

            return array('code' => 200, 'message' => 'Berhasil! Data berhasil ditambahkan.', 'data' => $execute['data']);
        }
        
        public function update_data($data, $id_data){
        
            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Tambahkan 'field' yang ada di dalam table tb_aksi ke daftar allowed_keys
            $allowed_keys = [
                'privilegeID', 'konten', 'lihat', 'tambah', 'edit', 'hapus'
            ];

            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, 'id_aksi');

            $execute = $this->model->update_data($this->new_db, $setClause['clause'], $id_data, $setClause['value']);
            $result = array('code' => 200, 'message' => 'Berhasil! Data berhasil diupdate.', 'data' => $execute['data']);
            
            if($execute['code'] != 200){
                // $result = array('code' => 500, 'message' => $execute['message'], 'data' => '');
                $result = array('code' => 500, 'message' => 'Terjadi kesalahan pada proses pembaruan. Silahkan cek ID log : ', 'data' => '');
            }


            return $result;
        }

        public function delete_data_aksi($id_aksi){
            $id_aksi = $this->locker->useDecrypt($id_aksi);
            $data    = $this->model->delete_data($this->new_db, $id_aksi);
            $result  = $data;
            return $result;
        }

    }


?>