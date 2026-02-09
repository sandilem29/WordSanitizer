<?php
# custom replica DB seed functionality prepares database and table for the import
require 'bootstrap.php';
try {
 
    $newDBname = "Testdb";
    $tableName = "sensitivewords";
    $filePath  = "sql_sensitive_list.txt";
    $fieldTerminator = ",";

   
    $drop_table_sql = "DROP DATABASE $newDBname";
    $connection->exec($drop_table_sql);

    echo "Successfully deleted the Database" . PHP_EOL;

    $sql = "CREATE DATABASE $newDBname";
    $connection->exec($sql);

    echo "Database '$newDBname' created successfully " .PHP_EOL;

    $connection->exec("USE $newDBname");

    echo "Switched to database '$newDBname'" . PHP_EOL;


    $sql = "IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='$tableName' AND xtype='U')
            CREATE TABLE $tableName (
                ID INT PRIMARY KEY IDENTITY(1,1),
                Word TEXT NOT NULL,
            )";

    $connection->exec($sql);

    echo "Table '$tableName' created successfully " . PHP_EOL;

    echo "Preparing for the bulk upload ....." . PHP_EOL;

    $handle = fopen("sql_sensitive_list.txt", "r");
    $insert_sql = "INSERT INTO $tableName (Word) VALUES (?)";
    $stmt = $connection->prepare($insert_sql);

        if ($handle) {
            while (($word = fgets($handle)) !== false) {
                // Process the line here clean its a bit
                $sensitive_word = str_replace([",",'"','\t','\n','\r'],"",$word);
                $stmt->execute([$sensitive_word]);

                echo "Successfully Added the record for $sensitive_word ". PHP_EOL;
            }

            if (!feof($handle)) {
                echo "Error: unexpected fgets() fail\n";
            }

            fclose($handle);
        } else {
            
            die("Couldn't open the file");
        }


} catch (\PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
?>
