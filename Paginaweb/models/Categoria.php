<?php
include_once "Entity.php";

class Categoria extends Entity {
    public $id_categoria;
    public $nombre_categoria;
    public $descripcion;

    public function getTable()
    {
        return "categorias";
    }

    public function getPrimaryKey()
    {
        return "id_categoria";
    }

    public function __construct($id = null) {
        if($id){
            $this->getById($id);
        }
    }
}