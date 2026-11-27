<?php 
    include_once($route->model.'/privilege.php');
    include_once($route->model.'/user.php');
    include_once($route->controller.'/user.php');

    $componnet_list    = array('add.php', 'update.php', 'table.php');
    
    $request_parameter = explode('?', $request[0] );
    $request_parameter = $request[1] ?? 'table';

    $lock_data         = new lock_data();
    $data_user         = new userController();
    
    if(!in_array($request_parameter.'.php' , $componnet_list)){
        echo 'not found';
        exit();
    } 

    $page = 'user';
    include_once('frame.php');
?>