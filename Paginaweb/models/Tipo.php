<?php
include_once "Entity.php";

class Tipo extends Entity {
    public $nombre_tipo;

    public function getTable()
    {
        return "tipo";
    }

    public function __construct($id = null) {
        if($id){
            $this->getById($id);
        }
    }
}