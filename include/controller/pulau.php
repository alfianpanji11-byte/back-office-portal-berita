<?php

    class pulauController{

        private $buildParameterKoneksi;
        private $koneksi;
        private $old_db;
        private $new_db;
        private $locker;
        private $model;
        private $model_kategori;    


        public function __construct() {
            $this->locker                = new lock_data();
            $this->model                 = new pulauModel();
            $this->model_kategori        = new KategoriModel();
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
            // for option formulir pulau
        public function get_all_data_kategori(){
            $data   = $this->model_kategori->read_all($this->new_db);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function get_all_data_pulau(){
            $data   = $this->model->read_all($this->new_db);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function get_data_pulau_by_id($id_pulau){
            $data   = $this->model->read_by_id($this->new_db, $id_pulau);
            $result = $data;
            return $result;
        }

        public function get_data_kategori_by_type($type, $content = null){
            $data   = $this->model_kategori->read_by_type($this->new_db, $type, $content);
            $result = $data;
            return $result;
        }

        public function add_new_data($data){
            if(empty($data['content'])){
                $data['content'] = "-";
            }

            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Tambahkan 'field' yang ada di dalam table tb_pulau ke daftar allowed_keys
            $allowed_keys = [
                'id_pulau', 'catID', 'caption', 'sejarah', 'latitude', 'longitude'
            ];

            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, false);

            $execute = $this->model->insert_data($this->new_db, $setClause['column'], $setClause['clause'], $setClause['value']);
            $result = array('code' => 200, 'message' => 'Berhasil! Data berhasil ditambahkan.', 'data' => $execute['data']);
            
            if($execute['code'] != 200){
                // $result = array('code' => 500, 'message' => 'Terjadi kesalahan pada proses penambahan. Silahkan cek ID log : ', 'data' => '');
                $result = $execute;
            }


            return $result;
        }
        
        public function update_data($data, $id_data){
        
            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Tambahkan 'field' yang ada di dalam table tb_pulau ke daftar allowed_keys
            $allowed_keys = [
                'id_pulau', 'catID', 'caption', 'sejarah', 'latitude', 'longitude'
            ];

            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, 'id_pulau');

            $execute = $this->model->update_data($this->new_db, $setClause['clause'], $id_data, $setClause['value']);
            $result = array('code' => 200, 'message' => 'Berhasil! Data berhasil diupdate.', 'data' => $execute['data']);
            
            if($execute['code'] != 200){
                // $result = array('code' => 500, 'message' => $execute['message'], 'data' => '');
                $result = array('code' => 500, 'message' => 'Terjadi kesalahan pada proses penambahan. Silahkan cek ID log : ', 'data' => '');
            }


            return $result;
        }

        public function delete_data_pulau($id_pulau){
            $data   = $this->model->delete_data($this->new_db, $id_pulau);
            $result = $data;
            return $result;
        }

    }


?>