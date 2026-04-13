<?php
include_once "Entity.php";

class Cliente extends Entity {
    public $id_cliente;
    public $nombre;
    public $apellido;
    public $correo;
    public $contrasena;
    public $telefono;
    public $direccion;
    public $fecha_registro;

    public function getTable()
    {
        return "cliente";
    }

    public function getPrimaryKey()
    {
        return "id_cliente";
    }

    public function __construct($id = null) {
        if($id){
            $this->getById($id);
        }
    }
}