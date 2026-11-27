<?php

require_once('enkripsi.php');
require_once('support_transaction.php');
require_once('filter-access.php');


function justString($data){
    $forbidden  = '/[0-9!\"#$%&*()+,-.\/:;<=>|@[\\]^_`{|}~]/';
    $result     = preg_replace($forbidden, '', $data);
    $result     = str_replace(' ','-',$result);
    return $result;
}

function justInteger($data){
    $result = preg_replace('/[^0-9]/', '', $data);
    return $result;
}

function justDate($data){
    $result = date('Y-m-d', strtotime($data));
    return $result;
}

function justTime($data){
    $result = date('h:i:s', strtotime($data));
    return $result;
}

function filter_sql_injection($string) {
    // List of characters that are not allowed in SQL queries
    $sql_chars = array("'", "\"", "/", "\\", ";", "=", "<", ">", "+", "*", "%", "&", "^", "$", "#", "@", "!", "?", ",", ".", ":", "|", "`", "~");

    // foreach($sql_chars as $char) {
        // Replace each forbidden character with an empty string
        $new_string = str_replace($sql_chars, "", $string);
    // }

    // Use mysqli_real_escape_string to escape special characters
    // $result = mysqli_real_escape_string($new_string);
    return $new_string;
}

// route
function cleanString($url) {
    return 
    ## strtolower(
            preg_replace(
            array('#[\\s-]+#', '#[^A-Za-z0-9. -]+#'),
            array('-', ''),
        ##     cleanString(
                urldecode($url)
        ##     )
        )
    ## )
    ;
}
function cleanInteger($url) {
    return 
    ## strtolower(
        preg_replace(
            array('#[a-z]+#','#[\\s-]+#', '#[^A-Za-z0-9. -]+#'),
            array('-', ''), $url
        );
            
    ## )
    ;
}

?>