<?php
include_once "Entity.php";

class Cxc extends Entity {
    public $id_cxc;
    public $id_pedido;
    public $monto_pendiente;
    public $fecha_emision;
    public $fecha_vencimiento;
    public $estado;

    public function getTable()
    {
        return "cxc";
    }

    public function getPrimaryKey()
    {
        return "id_cxc";
    }

    public function __construct($id = null) {
        if($id){
            $this->getById($id);
        }
    }
}