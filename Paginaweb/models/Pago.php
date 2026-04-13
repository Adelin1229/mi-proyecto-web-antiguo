<?php
include_once "Entity.php";

class Pago extends Entity {
    public $id_pago;
    public $id_cxc;
    public $id_tipo_pago;
    public $monto_pagado;
    public $fecha_pago;
    public $referencia;
    public $estado;

    public function getTable()
    {
        return "pago";
    }

    public function getPrimaryKey()
    {
        return "id_pago";
    }

    public function __construct($id = null) {
        if($id){
            $this->getById($id);
        }
    }
}
