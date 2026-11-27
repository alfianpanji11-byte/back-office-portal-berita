<?php

    class modelBeranda{


        public function agendaAktif($koneksi){
            $query      = $koneksi->prepare("SELECT * FROM tb_agenda WHERE aktif = :publish ORDER BY jam ASC ");
            try{    
                $query->execute(array('publish' => 'Y'));
                $execute    = $query->fetchAll();
                $result     = $execute;
                $response   = array('code' => 200, 'message' => '', 'data' => $result);

            }catch (PDOException $e) {
                $response   = array('code' => 500, 'message' => 'Error', 'data' => null);
                // echo "Connection failed: " . $e->getMessage();
            }

            return $response;
        }

        public function beritaPublish($koneksi){
            $query      = $koneksi->prepare("SELECT * FROM tb_berita WHERE publish = :publish ORDER BY id DESC ");
            try{    
                $query->execute(array('publish' => 'Y'));
                $execute    = $query->fetchAll();
                $result     = $execute;
                $response   = array('code' => 200, 'message' => '', 'data' => $result);

            }catch (PDOException $e) {
                $response   = array('code' => 500, 'message' => 'Error', 'data' => null);
                // echo "Connection failed: " . $e->getMessage();
            }

            return $response;
        }

        public function albumPublish($koneksi){
            $query      = $koneksi->prepare("SELECT * FROM tb_album WHERE publish = :publish ORDER BY id DESC ");
            try{    
                $query->execute(array('publish' => 'Y'));
                $execute    = $query->fetchAll();
                $result     = $execute;
                $response   = array('code' => 200, 'message' => '', 'data' => $result);

            }catch (PDOException $e) {
                $response   = array('code' => 500, 'message' => 'Error', 'data' => null);
                // echo "Connection failed: " . $e->getMessage();
            }

            return $response;
        }

        public function videoPublish($koneksi){
            $query      = $koneksi->prepare("SELECT * FROM tb_video WHERE publish = :publish ORDER BY id DESC ");
            try{    
                $query->execute(array('publish' => 'Y'));
                $execute    = $query->fetchAll();
                $result     = $execute;
                $response   = array('code' => 200, 'message' => '', 'data' => $result);

            }catch (PDOException $e) {
                $response   = array('code' => 500, 'message' => 'Error', 'data' => null);
                // echo "Connection failed: " . $e->getMessage();
            }

            return $response;
        }

        public function infoGrafisPublish($koneksi, $category){
            $query      = $koneksi->prepare("SELECT * FROM tb_popup WHERE publish = :publish ORDER BY id DESC ");
            try{    
                $query->execute(array('publish' => 'Y'));
                $execute    = $query->fetchAll();
                $result     = $execute;
                $response   = array('code' => 200, 'message' => '', 'data' => $result);

            }catch (PDOException $e) {
                $response   = array('code' => 500, 'message' => 'Error', 'data' => null);
                // echo "Connection failed: " . $e->getMessage();
            }

            return $response;
        }

    }


?>