<?php

    class userController{

        private $buildParameterKoneksi;
        private $koneksi;
        private $old_db;
        private $new_db;
        private $locker;
        private $model;
        private $model_privilege;


        public function __construct() {
            $this->locker                = new lock_data();
            $this->model                 = new userModel();
            $this->model_privilege       = new privilegeModel();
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
            // for option formulir USER
        public function get_all_data_privilege(){
            $data   = $this->model_privilege->read_all($this->new_db);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function get_all_data_user(){
            $data   = $this->model->read_all($this->new_db);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function get_data_user_by_id($id_user){
            $data   = $this->model->read_by_id($this->new_db, $id_user);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function add_new_data($data) {
            if(empty($data['content'])){
                $data['content'] = "-";
            }

            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $allowed_keys = ['username', 'password', 'lastlog', 'privilegeID', 'iplog'];
          
            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, false);

            try {
                // 5. Eksekusi Database
                $execute = $this->model->insert_data($this->new_db, $setClause['column'], $setClause['clause'], $setClause['value']);
                
                // Jika database mengembalikan code selain 200 (error dari model)
                if($execute['code'] != 200){

                }

                return ['code' => 200, 'message' => 'Berhasil! Data berhasil ditambahkan.', 'data' => $execute['data']];
            } catch (Throwable $e) {   
                return ['code' => 500, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()];
            }
        }
        
        public function update_data($data, $id_data){
        
            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Tambahkan 'field' yang ada di dalam table tb_user ke daftar allowed_keys
            $allowed_keys = [
                'id_user', 'username', 'password', 'lastlog', 'privilegeID', 'iplog'
            ];

            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, 'id_user');

            $execute = $this->model->update_data($this->new_db, $setClause['clause'], $id_data, $setClause['value']);
            $result = array('code' => 200, 'message' => 'Berhasil! Data berhasil diupdate.', 'data' => $execute['data']);
            
            if($execute['code'] != 200){
                // $result = array('code' => 500, 'message' => $execute['message'], 'data' => '');
                $result = array('code' => 500, 'message' => 'Terjadi kesalahan pada proses penambahan. Silahkan cek ID log : ', 'data' => '');
            }


            return $result;
        }

        public function delete_data_user($id_user){
            $data_user = $this->model->read_by_id($this->new_db, $id_user);
            $path               = rootPath() . '/database/file/user/';

            $data   = $this->model->delete_data($this->new_db, $id_user);
            $result = $data;
            return $result;
        }

    }


?>