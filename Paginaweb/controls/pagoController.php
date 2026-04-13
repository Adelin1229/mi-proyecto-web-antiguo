<?php
include_once "services/pagoServices.php";

class pagoController{

    public function __construct(){
    }

    public function index($pagoId = null){
        if ($pagoId) {
            $pago = pagoServices::getPago($pagoId);
            Lib::response($pago);
        } else {
            $pagos = pagoServices::getPagos();
            Lib::response($pagos);
        }
    }

    public function add(){
        $pago = pagoServices::createPago();
        Lib::response($pago);
    }

    public function remove($pagoId){
        pagoServices::removePago($pagoId);
        Lib::response("Pago eliminado correctamente");
    }

    public function update(){
        pagoServices::updatePago();
        Lib::response("Pago actualizado");
    }

    public function create(){
        Lib::response("Create pago");
    }

}