<?php
class Connection
{
    private static $conn = null;
    public static $count = 0;
    private function __construct() {}
    private function  __clone(){}
    public static function getConnection()
    {
        if (self::$conn === null) {
            $dbhost = "localhost";
            $dbname = "AuthSystem";
            $dbuser = "root";
            $dbpass = "";
            self::$conn = new PDO(
                "mysql:host=$dbhost;dbname=$dbname",
                $dbuser,
                $dbpass
            );
            self::$count++;
            echo "\n".self::$count."\n";
        }
        return self::$conn;
    }
}