<?php
include_once "services/detalleServices.php";

class detalleController{

    public function __construct(){
    }

    public function index($detalleId = null){
        if ($detalleId) {
            $detalle = detalleServices::getDetalle($detalleId);
            Lib::response($detalle);
        } else {
            $detalles = detalleServices::getDetalles();
            Lib::response($detalles);
        }
    }

    public function add(){
        $detalle = detalleServices::createDetalle();
        Lib::response($detalle);
    }

    public function remove($detalleId){
        detalleServices::removeDetalle($detalleId);
        Lib::response("Detalle eliminado correctamente");
    }

    public function update(){
        detalleServices::updateDetalle();
        Lib::response("Detalle actualizado");
    }

    public function create(){
        Lib::response("Create detalle");
    }

}