<?php 
    include_once($route->model.'/kategori.php');
    include_once($route->controller.'/kategori.php');

    $componnet_list    = array('add.php', 'update.php', 'table.php');
    
    $request_parameter = explode('?', $request[0] );
    $request_parameter = $request[1] ?? 'table';

    $lock_data         = new lock_data();
    $data_kategori     = new kategoriController();
    
    if(!in_array($request_parameter.'.php' , $componnet_list)){
        echo 'not found';
        exit();
    } 

    $page = 'kategori';
    include_once('frame.php');
?>