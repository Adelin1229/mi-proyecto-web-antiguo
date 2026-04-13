<?php
include_once "services/ventaServices.php";

class ventaController{

    public function __construct(){
        // Aquí puedes inicializar cualquier recurso necesario
    }

    public function index($ventaId = null){
        if ($ventaId) {
            $venta = ventaServices::getVenta($ventaId);
            Lib::response($venta);
        } else {
            $ventas = ventaServices::getVentas();
            Lib::response($ventas);
        }
    }

    public function add(){
        $venta = ventaServices::createVenta();
        Lib::response($venta);
    }

    public function remove($ventaId){
        ventaServices::removeVenta($ventaId);
        Lib::response("Venta eliminada correctamente");
    }

    public function update(){
        ventaServices::updateVenta();
        Lib::response("Venta actualizada");
    }

    public function create(){
        Lib::response("Create venta");
    }

}