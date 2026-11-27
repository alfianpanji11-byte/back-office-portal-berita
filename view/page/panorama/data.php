<?php 
    include_once($route->model.'/pulau.php');
    include_once($route->model.'/panorama.php');
    include_once($route->controller.'/panorama.php');

    $componnet_list    = array('add.php', 'update.php', 'table.php');
    
    $request_parameter = explode('?', $request[0] );
    $request_parameter = $request[1] ?? 'table';

    $lock_data         = new lock_data();
    $data_panorama   = new panoramaController();
    
    if(!in_array($request_parameter.'.php' , $componnet_list)){
        echo 'not found';
        exit();
    } 

    $page = 'panorama';
    include_once('frame.php');
?>