<?php

namespace WordSanitizer\Config;

class DbConfig {

    /*
        #Define MSSQL Docker container SQL Server credentials no need for .env container setup fixed credentials
    */
    private $serverName = "localhost"; 
    private $port       = "1433";           
    private $username   = "sa";
    private $password   = "YourStrongPassword123!";
    
    private $dbConnection = null;

    public function __construct()
    {
    
            try {
                // prepare Data Source Name for Database        
                $dsn = "sqlsrv:Server=$this->serverName,$this->port;";
        
                $this->dbConnection = new \PDO($dsn, $this->username, $this->password);
            
                $this->dbConnection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                
            } catch (\PDOException $e) {
                    echo "Connection Error " . $e->getMessage();
                    exit();
            }
    }

    public function getConnection()
    {
        return $this->dbConnection;
    }
}
