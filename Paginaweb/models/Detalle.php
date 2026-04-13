<?php
include_once "Entity.php";

class Detalle extends Entity {
    public $id_carrito;
    public $id_cliente;
    public $id_producto;
    public $cantidad;
    public $subtotal;
    public $fecha_agregado;

    public function getTable()
    {
        return "carrito";
    }

    public function getPrimaryKey()
    {
        return "id_carrito";
    }

    public function __construct($id = null) {
        if($id){
            $this->getById($id);
        }
    }
}