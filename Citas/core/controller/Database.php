<?php
class Database {
    public static $db;
    public static $con;

    public $user;
    public $pass;
    public $host;
    public $ddbb;

    function __construct(){
        $this->user = "root";
        $this->pass = "";
        $this->host = "localhost";
        $this->ddbb = "sistema_citas"; // ⚠️ cambia esto si usas otro nombre
    }

    function connect(){
        $con = new mysqli($this->host, $this->user, $this->pass, $this->ddbb);

        if ($con->connect_error) {
            die("Error de conexión: " . $con->connect_error);
        }

        return $con;
    }

    public static function getCon(){
        if(self::$con == null && self::$db == null){
            self::$db = new Database();
            self::$con = self::$db->connect();
        }
        return self::$con;
    }
}
?>