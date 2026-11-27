<?php

    class pejabatController{

        private $buildParameterKoneksi;
        private $koneksi;
        private $old_db;
        private $new_db;
        private $locker;
        private $model;
        private $model_kategori;
        private $upload_file_service;


        public function __construct() {
            $this->locker                = new lock_data();
            $this->model                 = new pejabatModel();
            $this->model_kategori        = new KategoriModel();
            $this->buildParameterKoneksi = new connectionDB();
            $this->upload_file_service   = new FileUploadService();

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
            // for option formulir publikasi 
        public function get_all_data_kategori($type = 'pejabat'){
            $data   = $this->model_kategori->read_by_type($this->new_db, 'pejabat');
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function get_all_data_pejabat(){
            $data   = $this->model->read_all($this->new_db);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function get_data_pejabat_by_id($id_pejabat){
            $data   = $this->model->read_by_id($this->new_db, $id_pejabat);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function add_new_data($data) {
            if(empty($data['content'])){
                $data['content'] = "-";
            }

            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $allowed_keys = ['catID', 'nama', 'alamat', 'telp', 'email', 'profile', 'img', 'status'];

            // 1. Ambil data file ke variabel terpisah agar mudah dibaca
            $fileData = $_FILES['img'];
            
            // 2. Persiapan parameter upload
            $path               = rootPath() . '/database/file/pejabat/';
            $filename           = str_replace(' ', '-', strtolower($data['nama'])) . '_' .date('YmdHis') . '.' . pathinfo($fileData['name'], PATHINFO_EXTENSION); 
            $max_size           = 5 * 1024 * 1024; // 5 MB
            $allowed_extensions = ['png','jpeg','jpg']; // Biasakan lowercase untuk pengecekan

            // 3. Eksekusi Upload
            $upload_result = $this->upload_file_service->execute($fileData, $path, $filename, $max_size, $allowed_extensions);
            
            // Cegah proses ke database jika upload gagal
            if (!$upload_result['success']) {
                return $upload_result; 
            }

            // 4. Persiapan Eksekusi Database
            // Timpa array file dengan string nama file (aman dilakukan di sini)
            $data['file'] = $filename;
            
            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, false);

            try {
                // 5. Eksekusi Database
                $execute = $this->model->insert_data($this->new_db, $setClause['column'], $setClause['clause'], $setClause['value']);
                
                // Jika database mengembalikan code selain 200 (error dari model)
                if($execute['code'] != 200){
                    // ROLLBACK: Panggil dari service. Ia ingat path-nya dari proses upload di langkah 3
                    $this->upload_file_service->rollback();
                    return $execute;
                }

                return ['code' => 200, 'message' => 'Berhasil! Data berhasil ditambahkan.', 'data' => $execute['data']];

            } catch (Throwable $e) {
                // ROLLBACK: Jika terjadi fatal error/exception pada query
                $this->upload_file_service->rollback();
                
                return ['code' => 500, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()];
            }
        }
        
        public function update_data($data, $id_data){
        
            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Tambahkan 'field' yang ada di dalam table tb_pejabat ke daftar allowed_keys
            $allowed_keys = [
                'id_pejabat', 'catID', 'nama', 'alamat', 'telp', 'email', 'profile', 'img', 'status'
            ];

            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, 'id_pejabat');

            $execute = $this->model->update_data($this->new_db, $setClause['clause'], $id_data, $setClause['value']);
            $result = array('code' => 200, 'message' => 'Berhasil! Data berhasil diupdate.', 'data' => $execute['data']);
            
            if($execute['code'] != 200){
                // $result = array('code' => 500, 'message' => $execute['message'], 'data' => '');
                $result = array('code' => 500, 'message' => 'Terjadi kesalahan pada proses penambahan. Silahkan cek ID log : ', 'data' => '');
            }


            return $result;
        }

        public function delete_data_pejabat($id_pejabat){
            $data_pejabat = $this->model->read_by_id($this->new_db, $id_pejabat);
            $path               = rootPath() . '/database/file/pejabat/';

            // Hapus file fisik jika ada
            if(!empty($data_pejabat['data']['file'])){
                $file_path = $path . $data_pejabat['data']['file'];
                if(file_exists($file_path)){
                    unlink($file_path);
                }
            }

            $data   = $this->model->delete_data($this->new_db, $id_pejabat);
            $result = $data;
            return $result;
        }

    }


?>