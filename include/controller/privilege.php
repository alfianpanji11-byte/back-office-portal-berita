<?php

    class privilegeController{

        private $buildParameterKoneksi;
        private $koneksi;
        private $old_db;
        private $new_db;
        private $locker;
        private $model;
        private $model_aksi;


        public function __construct() {
            $this->locker                = new lock_data();
            $this->model                 = new privilegeModel();
            $this->model_aksi            = new aksiModel();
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
        public function get_all_data_privilege(){
            $data   = $this->model->read_all($this->new_db);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        // perlu return $result & log
        public function get_data_privilege_by_id($id_privilege){
            $data   = $this->model->read_by_id($this->new_db, $id_privilege);
            $result = $data;
            return $result;
        }

        public function get_data_aksi_by_privilege($id_privilege){
            $data   = $this->model_aksi->read_by_privilegeID($this->new_db, $id_privilege);
            $result = $data;
            return $result;
        }

        public function add_new_data($data){
                if(empty($data['content'])){
                    $data['content'] = "-";
                }

                $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Tambahkan 'field' yang ada di dalam table tb_privilege ke daftar allowed_keys
                $allowed_keys = [
                    'nama'
                ];

                $filteredData = array_intersect_key($data, array_flip($allowed_keys));
                $setClause    = buildClausa($filteredData, false);

                $execute = $this->model->insert_data($this->new_db, $setClause['column'], $setClause['clause'], $setClause['value']);
                $result = array('code' => 200, 'message' => 'Berhasil! Data berhasil ditambahkan.', 'data' => $execute['data']);
                
                if($execute['code'] != 200){
                    // $result = array('code' => 500, 'message' => $execute['message'], 'data' => '');
                    $result = array('code' => 500, 'message' => 'Terjadi kesalahan pada proses penambahan. Silahkan cek ID log : ', 'data' => '');
                }


                return $result;
        }
        
        public function update_data($data, $id_data){
        
            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Tambahkan 'field' yang ada di dalam table tb_privilege ke daftar allowed_keys
            $allowed_keys = [
                'id_privilege', 'nama'
            ];

            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, 'id_privilege');

            $execute = $this->model->update_data($this->new_db, $setClause['clause'], $id_data, $setClause['value']);
            $result = array('code' => 200, 'message' => 'Berhasil! Data berhasil diupdate.', 'data' => $execute['data']);
            
            if($execute['code'] != 200){
                // $result = array('code' => 500, 'message' => $execute['message'], 'data' => '');
                $result = array('code' => 500, 'message' => 'Terjadi kesalahan pada proses pembaruan. Silahkan cek ID log : ', 'data' => '');
            }


            return $result;
        }

        public function delete_data_privilege($id_privilege){
            $data   = $this->model->delete_data($this->new_db, $id_privilege);
            $result = $data;
            return $result;
        }

        // public function delete_data_aksi($id_aksi){
        //     $data   = $this->model_aksi->delete_data($this->new_db, $id_aksi);
        //     $result = $data;
        //     return $result;
        // }

        public function icon_checklist_transaction_action($data){
            if($data == 'Y'){
                return '<i class="fa-solid fa-check-circle fa-lg text-success"></i>';
            }else{
                return '<i class="fa-solid fa-xmark fa-lg text-danger"></i>';
            }
        }

    }


?>