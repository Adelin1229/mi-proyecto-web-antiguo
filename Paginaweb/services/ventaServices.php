<?php

include_once "models/Venta.php";

class ventaServices {

    public static function getVentas() {
        $venta = new Venta();
        return $venta->getAll();
    }

    public static function getVenta($id) {
        $venta = new Venta($id);
        return $venta;
    }

    public static function createVenta() {
        $venta = new Venta();
        $venta->id_cliente = 1;
        $venta->total = 1000.00;
        $venta->estado = "pendiente";
        $venta->save();
        return $venta;
    }

    public static function updateVenta() {
        $venta = new Venta(1);
        $venta->id_cliente = 1;
        $venta->total = 1500.00;
        $venta->estado = "procesando";
        $venta->save();
        return $venta;
    }

    public static function removeVenta($id) {
        $venta = new Venta($id);
        $venta->remove();
    }

    public static function deleteVenta() {

    }

}