<?php 
class connectionDB{
    private function server(){
        $response = ''; // create encrypt before production. Form create in directory labs
        return $response;
    }
    private function username(){
        $response = ''; // create encrypt before production. Form create in directory labs
        return $response;
    }
    private function password(){
        $response = ''; // create encrypt before production. Form create in directory labs
        return $response;
    }
    private function database(){
        $response = ''; // create encrypt before production. Form create in directory labs
        return $response;
    }
    public function buildParameter(){
        $hostname = $this->server();
        $username = $this->username();
        $password = $this->password();
        $database = $this->database();

        $response = array('hostname' => $hostname, 'username' => $username, 'password' => $password, 'database' => $database);
        return $response;
    }

}

    function authDatabase($hostname,$username,$password,$database){
        try {
            $koneksi = new PDO("mysql:host=$hostname;dbname=$database", $username, $password);
            $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Set the PDO error mode to exception
            return $koneksi;
        } catch (PDOException $e) {
            // echo "Connection failed: " . $e->getMessage();
            return null;
        }
    }

     // section log
    function lastIDLog($koneksi){
        $query = $koneksi->prepare("SELECT id_log FROM tb_log_user ORDER BY id_log DESC LIMIT 1");
        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);

        return $result['id_log'];
    }

    function logAdd($koneksi, $activity, $data, $userID){
        $query    = $koneksi->prepare("INSERT INTO tb_log_user SET userID = :user, activity = :act, data = :data");
        $query->execute(array('user' => $userID, 'act' => $activity, 'data' => $data));
    }

?>