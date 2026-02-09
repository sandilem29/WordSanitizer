<?php
namespace WordSanitizer\Api;

require '../vendor/autoload.php';

use WordSanitizer\Gateway\Gateway;

class Api {

    private $dbConn;
    private $sensetiveWordId;
    private $requestMethod;
    public $gateway;
    private $model;

    public function __construct($db, $requestMethod, $sensetiveWordId) {
        $this->dbConn = $db;
        $this->requestMethod = $requestMethod;
        $this->sensetiveWordId = $sensetiveWordId;

        $this->gateway = new Gateway($db);
    }

    public  function processRequest()  {

        switch ($this->requestMethod) {
            case 'GET':
                $response = isset($this->sensetiveWordId) ? $this->gateway->getSanitizedWordById($this->sensetiveWordId) : $this->gateway->getSanitizedWords();
                break;
            case 'POST':
                $response = $this->gateway->saveNewSensitiveWord();
                break;
            case 'PUT':
                $response = $this->gateway->updateSanitizedWord($this->sensetiveWordId);
                break;
            case 'DELETE':
                $response = $this->gateway->deleteSanitizedWord($this->sensetiveWordId);
                break;
            default:
                $response = $this->methodNotSupported();
                break;
        }
        
        $response = json_encode($response);
        echo $response;
    }

    public function methodNotSupported() {
        $response['status_code_header'] = 'HTTP/1.1 405 method is not supported';
        $response['body'] = null;
        return $response;
    }
}