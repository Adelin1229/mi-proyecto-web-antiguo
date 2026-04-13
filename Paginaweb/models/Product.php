<?php
include_once "Entity.php";

class Product extends Entity {
    public $id_producto;
    public $id_categoria;
    public $nombre;
    public $descripcion;
    public $precio;
    public $stock;
    public $imagen;
    public $estado;
    public $fecha_creacion;

    public function getTable()
    {
        return "productos";
    }
    
 public function getPrimaryKey()
    {
        return "id_producto";
    }
    public function __construct($id = null) {
        if($id){
            $this->getById($id);
        }
    }
}