<?php


namespace utils;

require_once __DIR__ . '../../autoload.php';

use PDO;

final class DB
{
    private static ?DB $instance = null;

    private PDO $pdo;


    private function __clone(){}

    private function __construct()
    {
        $hostname = 'mysql';
        $dbName = 'petshelter';
        $user = 'admin';
        $password = 'admin';
        $port = "3306";
        $dsn = 'mysql:host=' . $hostname .';port='. $port .';dbname='.$dbName;
        $this->pdo = PDO::connect($dsn ,$user,$password);
    }


    /*
        Creates a new object DB if the instance is null or returns it if it's not null

        @return DB
    */
    public static function getInstance(): DB
    {
        if(self::$instance == null)
            self::$instance = new DB();
        return self::$instance;
    }

    /*
        Returns the connection of the DB

        @return PDO
    */
    public function getConection(): PDO
    {
        return $this->pdo;
    }
}