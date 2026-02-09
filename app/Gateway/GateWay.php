<?php
namespace WordSanitizer\Gateway;

require '../vendor/autoload.php';

use WordSanitizer\Services\BloopService;

class Gateway {

    private $conn;

    public function __construct ($db) {
            $this->conn = $db;
    }

    public function getSanitizedWords() : array {
        try {

            $sql      = "SELECT Word FROM TestDb.dbo.sensitivewords";
            $statement  = $this->conn->prepare($sql);
            $statement->execute();
            $results    = $statement->fetchAll(\PDO::FETCH_ASSOC);
             
        } catch(\PDOException $e) {
            echo "Database error " . $e->getMessage();
            exit();
        }
        
        return $results;
    }

    public function getSanitizedWordById(int $id) : array {
        // check if the word exists
        $checkWord = $this->checkIfWordExist($id) ? $this->getSingleWord($id) : $this->notFound();
        return $checkWord;
    }

    public function updateSanitizedWord(int $oldSensitiveWordId) : array {
        // clean user input for extra security but we are also running prepared statements on the database end
        $newName = filter_var($_REQUEST['name'],FILTER_SANITIZE_STRING);
        $checkWord = $this->checkIfWordExist($oldSensitiveWordId);
        
        if ($checkWord) {
             try {

                $sql      = "UPDATE TestDb.dbo.sensitivewords SET WORD =:newword WHERE ID =:oldId";
                $statement  = $this->conn->prepare($sql);
                
                // bind and execute
                $statement->execute([
                    ':newword' => $newName,
                    ':oldId' => $oldSensitiveWordId
                ]);

                return $this->successResponse('You have successfully updated the record');
             
            } catch(\PDOException $e) {
                echo "Database error " . $e->getMessage();
                exit();
            }
        
        } else {
                return $this->notFound();
        }
        
    }

    private function notFound() : array {

        return ['Error' => "Word you trying to get does not exist"];
    }

    private function successResponse (string $message) :array {
        return ['Success' => $message];
    }

    public function deleteSanitizedWord(int $id) : array {
        // delete record by ID
        $checkWordToDelete = $this->checkIfWordExist($id);

        if ($checkWordToDelete) {
            try {
                $sql = "DELETE  FROM TestDb.dbo.sensitivewords WHERE ID=:deleteID";
                $statement = $this->conn->prepare($sql);
                $statement->bindParam(":deleteID", $id, \PDO::PARAM_INT);
                $statement->execute();
            } catch (\PDOException $e) {
                echo "An error occured " . $e->getMessage();
            }
            
            return $this->successResponse('A Record was successfully Deleted');

        } else {
            return $this->notFound();
        }
       

    }

    private function getSingleWord(int $id):  array {
        try {

            $sql      = "SELECT * FROM TestDb.dbo.sensitivewords WHERE ID =:wordId";
            $statement  = $this->conn->prepare($sql);
            $statement->bindParam(':wordId', $id, \PDO::PARAM_INT);
            $statement->execute();
            $word    = $statement->fetchAll(\PDO::FETCH_ASSOC);
             
        } catch(\PDOException $e) {
            echo "Database error " . $e->getMessage();
            exit();
        }
        return $word;
    }

    private function checkIfWordExist(int $id) : bool {
        // default the flag to false eliminates if else

        $recordFound = false;
        try {

            $sql      = "SELECT * FROM TestDb.dbo.sensitivewords WHERE ID =:wordId";
            $statement  = $this->conn->prepare($sql);
            $statement->bindParam(':wordId', $id, \PDO::PARAM_INT);
            $statement->execute();
            $results    = $statement->fetchAll(\PDO::FETCH_ASSOC);

             if ($results) {
                $recordFound = true;
            }
             
        } catch(\PDOException $e) {
            echo "Database error " . $e->getMessage();
            exit();
        }
       return $recordFound;
    }

    public function saveNewSensitiveWord ()   {

        $sensitiveName = $_REQUEST['name'];
        // need to know when an insert is done oh the user is sanitizing the string

        if (!preg_match('/\s/', $sensitiveName)) {
            if (!empty($sensitiveName)) {
                        try {
                        $sql = "
                            IF NOT EXISTS (SELECT 1 FROM TestDb.dbo.sensitivewords WHERE Word = :newname)
                            BEGIN
                                INSERT INTO TestDb.dbo.sensitivewords (Word) VALUES (:newname);
                            END
                        ";

                    $statement = $this->conn->prepare($sql);
                    $statement->bindParam(':newname', $sensitiveName);
                    $statement->execute();

                    $rowsAffected = $statement->rowCount();

                    } catch (\PDOException $e) {
                            echo "Error Occured ". $e->getMessage();
                            die();
                    }

                    if ($rowsAffected > 0) {
                        return $this->successResponse('A Sensitive word was added Successfully');
                    } else {
                        return $this->notFound();
                    }
                } 
        } else {
                $sanitizeChat = $this->SanitizeString($sensitiveName);
                return $sanitizeChat;
        }
    }

    public function SanitizeString(string $message) : string {
        if (isset($message) && $message !== null) {
            $sanitizedWord = BloopService::Sanitize($this->getSanitizedWords(), $message);
        }

        return $sanitizedWord;
    }
}
