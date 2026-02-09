<?php
    require '../vendor/autoload.php';
    use Dotenv\Dotenv;
    
    use WordSanitizer\Config\DbConfig;

    $env =  Dotenv::createImmutable(__DIR__);
    $env->load();

    $connection = (new DbConfig())->getConnection();
?>
