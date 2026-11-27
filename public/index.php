<?php
require_once('../include/routers/route.php');
require_once('../include/tools/security.php');
$request = explode('/', $_GET['url']);
$route   = json_decode(buildPage($request));

$page    = $route->page;
$source  = $route;


require_once('../include/config.php');
date_default_timezone_set('Asia/Jakarta');

if(in_array('asset', $request)){
    // GET path to file CSS or JavaScript
    $filePath = __DIR__ . '/' . implode('/', $request);

    // GET extension 
    $ext_request = pathinfo($filePath, PATHINFO_EXTENSION);

    // FILTER direct access to css & js 
    limitDirectAccess($ext_request);

    // CHECK file exist
    if(file_exists($filePath)) {

        // GET extension file
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        
        // DECIDE content by extension file request
        $contentType = '';
        switch($extension) {
            case 'css':
                $contentType = 'text/css';
                break;
            case 'js':
                $contentType = 'application/javascript';
                break;
            default:
                $contentType = 'text/plain';
                break;
        }

        // CONFIG header for right content type
        header("Content-Type: $contentType");

        // READ & SENDING file request
        readfile($filePath);
        exit;

    } else {
        // Jika file tidak ditemukan, kirim respons 404
        header("HTTP/1.0 404 Not Found");
        echo "File not found.";
        exit;
    }
    
}else{
    require_once($route->page);
}

?>