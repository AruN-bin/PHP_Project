<?php
require_once __DIR__ . '/../import.class.php';

class Databash
{

    public static $conn = null;

    public static function Getconnection()
    {
        if (self::$conn === null) {

            // $config = json_decode(
            //     file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/htdocs/db_of_wayen.json'),
            //     true
            // );
            $config = $GLOBALS['CONFIG'];

            self::$conn = new mysqli(
                $config['db_server'],
                $config['db_uname'],
                $config['db_password'],
                $config['db_dname']
            );

            if (self::$conn->connect_error) {
                die("Connection failed: " . self::$conn->connect_error);
            }

            echo "New connection created!! ";
        } else {
            echo "Using existing connection!! ";
        }

        return self::$conn;
    }
    public static function CloseConnection()
    {
        if (self::$conn) {
            self::$conn->close();
            self::$conn = null;
        }
    }
}
