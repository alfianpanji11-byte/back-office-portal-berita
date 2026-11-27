<?php

    class berandaController{

        private $buildParameterKoneksi;
        private $koneksi;
        private $locker;
        private $model;


        public function __construct() {
            $this->locker                = new lock_data();
            $this->model                 = new modelBeranda();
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
            $this->koneksi = authDatabase('','','','');
            if (!$this->koneksi) {
                throw new Exception('Failed to connect to database'); // Or handle the error differently
            }
        }


        

    }


?>