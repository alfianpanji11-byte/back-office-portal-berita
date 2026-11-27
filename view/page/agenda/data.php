<?php 
    include_once($route->model.'/pejabat.php');
    include_once($route->model.'/agenda.php');
    include_once($route->controller.'/agenda.php');

    $componnet_list    = array('add.php', 'update.php', 'table.php');
    
    $request_parameter = explode('?', $request[0] );
    $request_parameter = $request[1] ?? 'table';

    $lock_data         = new lock_data();
    $data_agenda      = new agendaController();
    
    if(!in_array($request_parameter.'.php' , $componnet_list)){
        echo 'not found';
        exit();
    } 

    $page = 'agenda';
    include_once('frame.php');
?>