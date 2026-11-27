<?php 
    global $route;
    include_once($route->model.'/aksi.php');
    include_once($route->model.'/privilege.php');
    include_once($route->controller.'/privilege.php');

    $componnet_list    = array('add.php', 'update.php', 'table.php', 'preview.php');
    
    $request_parameter = explode('?', $request[0] );
    $request_parameter = $request[1] ?? 'table';

    $lock_data          = new lock_data();
    $data_privilege     = new privilegeController();
    
    if(!in_array($request_parameter.'.php' , $componnet_list)){
        echo 'not found';
        exit();
    } 

    $page = 'privilege';
    include_once('frame.php');
?>