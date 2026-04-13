<?php
include_once "Entity.php";

class Venta extends Entity {
    public $id_pedido;
    public $id_cliente;
    public $fecha_pedido;
    public $total;
    public $estado;

    public function getTable()
    {
        return "pedido";
    }

    public function getPrimaryKey()
    {
        return "id_pedido";
    }

    public function __construct($id = null) {
        if($id){
            $this->getById($id);
        }
    }
}