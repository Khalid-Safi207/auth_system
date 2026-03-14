<?php

class Database{
    protected $hostName = 'localhost';
    protected $dbName = 'auth_sys_db';
    protected $username = 'root';
    protected $password = '';

    
    public function connectDB(){
        try{
            $dsn = "mysql:host=".$this->hostName.";dbname=".$this->dbName;
             $db = new PDO($dsn,$this->username,$this->password);
            $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            return $db;
        }catch(PDOException $e){
            echo "ERROR IN DATABASE CONNECTION : ".$e;
        }
    } 
}

?>