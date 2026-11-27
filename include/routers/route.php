<?php

function rootPath(){
    // complete
    $path      = dirname(__DIR__, 2);
    // Replace backslashes with forward slashes
    $path = str_replace('\\', '/', $path);
    return $path;

}

function pathAsset(){
    // complete
    $protocol   = get_client_protocol();
    $domain     = get_client_domain();
    // example: http://domain.com OR http://domain.com/param
    $path       = 'asset'; 
    $result     = $protocol.$domain.'/'.$path;
    return $result;
    
}

function pathSpasial(){
    // complete
    $path   = rootPath().'/view/spasial';
    return $path;
}

function pathNavigasi($url){
    // complete
   
    // example: http://domain.com OR http://domain.com/param
    $path          = '.'; 
    $count_request = count($url);
    if($count_request > 1 || $count_request == 2){
        // example: http://domain.com/param/param
        $path = '..';
    }

    if($count_request > 2 || $count_request == 3){
            // example: http://domain.com/param/param/param
        $path = '../..';
    }
    return $path;
}

function checkPage($url){
    // complete
    $rootPath    = rootPath();
    $requestPage = $rootPath.'/view/page/'.$url[0];
    
    if($url[0] == 'index.php'){

        $result = 'default';

    }else{

        if(!is_dir($requestPage)){
            $result = 404;
        }else{
            $result = 200; 
        }

    }

    return $result;
}

function pathModel($url){
    // complete
    $rootPath       = rootPath();
    $model          = $url[0];
    if($url[0] == '_login'){
        $model      = 'auth';
    }
    $path           = $rootPath.'/include/model';
    return $path;
}

function pathController($url){
    $rootPath       = rootPath();
    $model          = $url[0];
    if($url[0] == '_login'){
        $model      = 'auth';
    }
    $path           = $rootPath.'/include/controller';
    return $path;
}

function pathPage($url){
    // complete
    $page_available = checkPage($url);
    $rootPath       = rootPath();

    switch($page_available){
        case '200':
            $dir = $rootPath.'/view/page/'.$url[0].'/data.php';
        break;

        case '404':
            if(in_array('_login', $url)){
                $dir = $rootPath.'/view/page/auth/data.php';
            }else{
                $dir = $rootPath.'/view/page/404/data.php';
            }
        break;

        default:
            $dir = $rootPath.'/view/page/default/data.php';
        break;
    }

       
    return $dir;
}

function buildPage($request){
    $model      = pathModel($request);
    $controller = pathController($request);
    $page       = pathPage($request);
    $navigasi   = pathNavigasi($request);
    $asset      = pathAsset($request); 
    $spasial    = pathSpasial($request);

    $result = array(
        'asset'      => $asset,
        'model'      => $model,
        'controller' => $controller,
        'page'       => $page,
        'navigasi'   => $navigasi, 
        'spasial'    => $spasial, 
    );
   
    return json_encode($result);
}


?>