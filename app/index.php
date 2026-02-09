<?php
    require "bootstrap.php";
    
    use WordSanitizer\Api\Api;

    header("Access-Control-Allow-Origin: *");
    //header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Methods: GET,POST,PUT,DELETE");
    header("Access-Control-Max-Age: 3600");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $url = explode( '/', $url );
 
    // home page
    
    if ($url[1] === "") { 
        //load the form for the user
        include('Pages/home.html');
    }

    // define custom end point that the app will accept localhost:8000/sensitiveword/{$id}

    if ($url[1] !== "sensitiveword") {
        header("HTTP/1.1 404 Not Found");
        exit();
    }
 
    // the ID needs to be passed also for edit functionality
    $sensitiveWordId = isset($url[2]) ? (int) $url[2] : null;
    
    $requestMethod = $_SERVER["REQUEST_METHOD"];


    $Apicontroller = new Api($connection, $requestMethod, $sensitiveWordId);
    $Apicontroller->processRequest();
?>