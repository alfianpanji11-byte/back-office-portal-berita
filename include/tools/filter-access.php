<?php
    function get_client_ip(){
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if(getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if(getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if(getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if(getenv('HTTP_FORWARDED'))
        $ipaddress = getenv('HTTP_FORWARDED');
        else if(getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }

    function get_client_protocol(){
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        return $protocol;
    }

    function get_client_domain(){
        $domain_use = $_SERVER['SERVER_NAME'];

        return $domain_use;
    }

    function listDomain(){
        $domain = array(
            'pulauseribu.jakarta.go.id', 
            'dashboard.pulo1000.id',
            'dashboard.test',
            'tool.test'
        );

        return $domain;
    }

    function listLocalAddress(){
        $private = array(
            '192.168.23', 
            '127.0.0'
        );

        return $private;
    }

    function limitDomain(){
        $listDomain = listDomain();
        $domain     = get_client_domain();

        // if ip client user using domain other else domain allowed then 500;
        $result    = 500 ;
        if( in_array($domain, $listDomain) ){
            $result = 200;
        }

        return $result;
    }

    function limitIP(){
        $listIP    = listLocalAddress();
        $ip_client = get_client_ip();
        $ip_client = explode('.', $ip_client);
        $ip_client = array_slice($ip_client,0,3);
        $ip_client = implode('.', $ip_client);

        $result    = array('location' => 'public', 'ip_address' => $ip_client ) ;
        if( in_array($ip_client, $listIP) ){
            $result = array('location' => 'private', 'ip_address' => $ip_client );
        }

        return $result;
    }

    function buildRuleFilter(){
        $list_rule = array(
            'domain' => limitDomain(), //if 500 then forbidden
            'address' => limitIP(),
        );

        return $list_rule;

    }

    // ==================================================================

    function limitAccessAsset($code_error, $extension, $message){
        $try = 'file '. $extension;
        if(empty($extension)){
            $try = ' directory';
        }
        $text       = "<h1>FORBIDDEN !</h1>".
        $text       = "<small>Error Code: ". $code_error .", Limit Access</small>".
        $text       = "<hr>".
        $text       = "<small>Date : ". date('l, d F Y H:i:s')  ."</small>".
        $text       = "<br>".    
        $text       = "<small>Message : ". $message ."</small>";
        $response   = $text;
        echo $response;
    }

    function botBlock($code_error){
        $text       = "<h1>FORBIDDEN !</h1>".
        $text       = "<small>Error Code: ". $code_error .", Supicious Act</small>".
        $text       = "<hr>".
        $text       = "<small>Date : ". date('l, d F Y H:i:s')  ."</small>".
        $text       = "<br>".    
        $text       = "<small>Message : We Look you using some bot to try act supicious. Stop it or we will block you</small>";
        $response   = $text;
        echo $response;
    }
    
    function movePermanent($code_error, $message){
        $text       = "<h1>INFORMATION !</h1>".
        $text       = "<small>Error Code: ". $code_error .", Move Permanently</small>".
        $text       = "<hr>".
        $text       = "<small>Date : ". date('l, d F Y H:i:s')  ."</small>".
        $text       = "<br>".    
        $text       = "<small>Message : We so sorry, url currently has been change, you can try search on our archive</small>";
        $response   = $text;
        echo $response;
    }
    
    function forbiddenACT($code_error, $extension, $message){
        switch($code_error){
            case '403':
                limitAccessAsset($code_error, $extension, $message);
            break;
    
            case '406':
                botBlock($code_error);
            break;
    
            case '301':
                movePermanent($code_error, $message);
            break;
        }
        
    }

    function limitDirectAccess($extension){
        // for direct file css & js 
        $message = "You can't access direct file " . $extension;
        if($extension != 'jpg' OR $extension != 'png' OR $extension != 'jpeg' ){
            if (!isset($_SERVER['HTTP_REFERER']) || strpos($_SERVER['HTTP_REFERER'], 'tool-clone.test') === false) {
                header('HTTP/1.0 403 Forbidden');
                exit(forbiddenACT(403, '', $message));
            }
        }
        
    }

    // =================================================================

    function limit_time_session($timestamp){
        $timestamp = date('H:i', strtotime($timestamp));
        $max_session_minutes = 5;
        
        // Waktu saat ini dalam timestamp Unix
        $current_time = time();

        $result = array('code' => 200, 'message' => '');
        
        // Pastikan $timestamp adalah format yang valid
        if (!is_numeric($timestamp)) {
            // Jika format waktu bukan timestamp, coba konversi
            $timestamp = strtotime($timestamp);
            if ($timestamp === false) {
                $result = array('code' => 500, 'message' => 'timestamp tidak valid') ; // Format waktu tidak valid
            }
        }
        
        // Hitung selisih waktu dalam detik
        $time_diff = $current_time - $timestamp;
        
        // Konversi menit ke detik untuk perbandingan
        $max_session_seconds = $max_session_minutes * 60;
        
        // Periksa apakah sesi telah kadaluarsa
        if ($time_diff > $max_session_seconds) {
            $url_login = get_client_domain().'/_login';
            $result = array('code' => 500, 'message' => 'Session sudah kadaluarsa, silahkan klik <a href="'. $url_login .'">Disini</a> untuk melakukan login kembali '); // Sesi kadaluarsa
        }
        
        return $result; // Sesi masih valid
    }

    function filter_auth($data_session){
        $status_auth = isset($data_session['code']) ? $data_session['code'] : 500 ;
        switch($status_auth){
            case '200':
                $result = limit_time_session($data_session['timestamp']);
            break;

            default:
                $result = array('code' => 403, 'message' => 'Anda perlu melalui autentikasi untuk bisa akses halaman ini!') ; // Format waktu tidak valid
            break;
        }

        return $result;
    }

?>