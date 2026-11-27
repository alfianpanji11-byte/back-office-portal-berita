<?php

    class fotoController{

        private $buildParameterKoneksi;
        private $koneksi;
        private $old_db;
        private $new_db;
        private $locker;
        private $model;
        private $upload_file_service;


        public function __construct() {
            $this->locker                = new lock_data();
            $this->model                 = new fotoModel();
            $this->buildParameterKoneksi = new connectionDB();
            $this->upload_file_service   = new FileUploadService();

            $params = $this->buildParameterKoneksi->buildParameter();
            $hostname = $params['hostname'];
            $username = $params['username'];
            $password = $params['password'];
            $database = $params['database'];
            
            // development
            $this->old_db = authDatabase('','','','');
            if (!$this->old_db) {
                throw new Exception('Failed to connect to database');
            }
            
            $this->new_db = authDatabase('','','','');
            if (!$this->new_db) {
                throw new Exception('Failed to connect to database');
            }
        }
        
        public function get_all_data_foto(){
            $data   = $this->model->read_all($this->new_db);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function get_data_foto_by_album($id_album){
            $data   = $this->model->read_by_albumID($this->new_db, $id_album);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function get_data_foto_by_id($id_foto){
            $data   = $this->model->read_by_id($this->new_db, $id_foto);
            $result = array('code' => 200, 'data' => $data['data']);
            return $result;
        }

        public function add_new_data($data) {
            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $allowed_keys = ['fotoID', 'img', 'caption'];

            // 1. Ambil data file ke variabel terpisah agar mudah dibaca
            $fileData = $_FILES['img'];
            
            // 2. Persiapan parameter upload
            $path               = rootPath() . '/database/file/foto/';
            $caption_safe       = isset($data['caption']) ? $data['caption'] : 'foto';
            $filename           = str_replace(' ', '-', strtolower($caption_safe)) . '_' . date('YmdHis') . '.' . pathinfo($fileData['name'], PATHINFO_EXTENSION); 
            
            // PERBAIKAN: Penulisan max_size yang benar (5 MB)
            $max_size           = 5 * 1024 * 1024; 
            $allowed_extensions = ['png', 'jpeg', 'jpg'];

            // 3. Eksekusi Upload
            $upload_result = $this->upload_file_service->execute($fileData, $path, $filename, $max_size, $allowed_extensions);
            
            if (!$upload_result['success']) {
                return $upload_result; 
            }

            // 4. Persiapan Eksekusi Database
            $data['img'] = $filename;
            
            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, false);

            try {
                // 5. Eksekusi Database
                $execute = $this->model->insert_data($this->new_db, $setClause['column'], $setClause['clause'], $setClause['value']);
                
                if($execute['code'] != 200){
                    $this->upload_file_service->rollback();
                    return $execute;
                }

                return ['code' => 200, 'message' => 'Berhasil! Data berhasil ditambahkan.', 'data' => $execute['data']];

            } catch (Throwable $e) {
                $this->upload_file_service->rollback();
                return ['code' => 500, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()];
            }
        }
        
        public function update_data($data, $id_data){
        
            $this->new_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $allowed_keys = ['id_foto', 'fotoID', 'img', 'caption'];

            if(isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
                $find_data = $this->model->read_by_id($this->new_db, $id_data);
                $path      = rootPath() . '/database/file/foto/';

                if(!empty($find_data['data']['img'])){  
                    $old_file_path = $path . $find_data['data']['img'];
                    if(file_exists($old_file_path)){
                        unlink($old_file_path);
                    }
                }
            
                $fileData = $_FILES['img'];
                $caption_safe = isset($data['caption']) ? $data['caption'] : 'foto';
                $filename     = str_replace(' ', '-', strtolower($caption_safe)) . '_' . date('YmdHis') . '.' . pathinfo($fileData['name'], PATHINFO_EXTENSION); 
                
                // PERBAIKAN: Penulisan max_size yang benar (5 MB)
                $max_size           = 5 * 1024 * 1024; 
                $allowed_extensions = ['png', 'jpeg', 'jpg'];

                $upload_result = $this->upload_file_service->execute($fileData, $path, $filename, $max_size, $allowed_extensions);
                
                if (!$upload_result['success']) {
                    return $upload_result; 
                }

                $data['img'] = $filename;    
            }

            $filteredData = array_intersect_key($data, array_flip($allowed_keys));
            $setClause    = buildClausa($filteredData, 'id_foto');

            $execute = $this->model->update_data($this->new_db, $setClause['clause'], $id_data, $setClause['value']);
            $result = array('code' => 200, 'message' => 'Berhasil! Data berhasil diupdate.', 'data' => $execute['data']);
            
            if($execute['code'] != 200){
                $result = array('code' => 500, 'message' => '[1]'.' '.$execute['message'], 'data' => '');
            }

            return $result;
        }

       public function delete_data_foto($id_foto){
            // Jika ID dari AJAX di-decrypt menggunakan locker, lakukan decrypt terlebih dahulu
            // $decrypted_id = $this->locker->useDecrypt($id_foto); 
            // (Gunakan $id_foto langsung jika ID tidak di-encrypt di frontend)

            $id_target = $this->locker->useDecrypt($id_foto); // Sesuaikan jika ID di-encrypt

            // 1. Ambil data foto untuk menghapus file fisiknya terlebih dahulu
            $data_foto = $this->model->read_by_id($this->new_db, $id_target);
            $path = rootPath() . '/database/file/foto/';

            if(!empty($data_foto['data']['img'])){
                $file_path = $path . $data_foto['data']['img'];
                if(file_exists($file_path)){
                    unlink($file_path);
                }
            }

            // 2. Eksekusi hapus data dari database
            $data = $this->model->delete_data($this->new_db, $id_target);
            
            return $data; // Pastikan model mengembalikan array ['code' => 200, ...]
        }
    
    }
