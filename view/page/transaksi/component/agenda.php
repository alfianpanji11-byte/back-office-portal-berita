<?php 
    include_once($route->model.'/agenda.php');
    include_once($route->model.'/pejabat.php');
    include_once($route->controller.'/agenda.php');

    $controller_agenda   = new agendaController();
    $lock_data           = new lock_data();

    $token_transaksi     = $_POST['token'];
    $reverse_token       = $lock_data->reverseTokenTransaction($token_transaksi);
    $code                = '';
    $message             = '';

    // FILTER Request yang ada di dalam token formulir
    if($reverse_token['feature'] != 'agenda'){
        $code     = 301;
        $message  = 'Galat! Transaksi terdeteksi tidak sah';
    }

    // FILTER waktu submit dikirim hingga diproses, jika lebih dari 1 menit maka di tolak
    date_default_timezone_set('Asia/Jakarta');
    $time_submit = $reverse_token['time'];
    $timestamp   = date("Hi") + 1;
    if($time_submit > $timestamp){
        $code     = 301;
        $message  = 'Galat! Transaksi expired';
    }

    // FILTER final untuk eksekusi proses
    if($code != 301){
        switch($reverse_token['action']){
            case 'insert':
                $action      = $controller_agenda->add_new_data($_POST);
                $path_result = '../../agenda?req='.$action['code']. '&msg=' .base64_encode($action['message']);
                $result      = $action;
                header("location:" .$path_result);
                exit();
            break;

            case 'update':
                $action = $controller_agenda->update_data($_POST, 'id_agenda');
                $path_result = '../../agenda?req='.$action['code']. '&msg=' .base64_encode($action['message']);
                $result = $action;
                header("location:" .$path_result);
                exit();
            break;

            case 'delete':
                $action = $controller_agenda->delete_data_agenda($_POST['id_agenda']);
                if($action['code'] == 200){
                    http_response_code(200);
                }else{
                    http_response_code(404);
                }
                $result = json_encode($action);
                echo $result;
                exit();
            break;
        }
    }

   echo json_encode(array('code' => $code, 'message' => $message));


    

?>