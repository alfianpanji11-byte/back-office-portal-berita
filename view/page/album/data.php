<?php 
    include_once($route->model.'/user.php');
    include_once($route->model.'/foto.php');
    include_once($route->model.'/kategori.php');
    include_once($route->model.'/album.php');
    include_once($route->controller.'/album.php');

    $componnet_list    = array('add.php', 'update.php', 'table.php', 'preview.php');
    
    $request_parameter = explode('?', $request[0] );
    $request_parameter = $request[1] ?? 'table';

    $lock_data         = new lock_data();
    $data_album        = new albumController();
    
    if(!in_array($request_parameter.'.php' , $componnet_list)){
        echo 'not found';
        exit();
    } 

    $page = 'album';
    include_once('frame.php');
?>