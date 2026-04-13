<?php

include_once "models/Detalle.php";

class detalleServices {

    public static function getDetalles() {
        $detalle = new Detalle();
        return $detalle->getAll();
    }

    public static function getDetalle($id) {
        $detalle = new Detalle($id);
        return $detalle;
    }

    public static function createDetalle() {
        $detalle = new Detalle();
        $detalle->id_cliente = 1;
        $detalle->id_producto = 11;
        $detalle->cantidad = 2;
        $detalle->subtotal = 200.00;
        $detalle->save();
        return $detalle;
    }

    public static function updateDetalle() {
        $detalle = new Detalle(1);
        $detalle->id_cliente = 1;
        $detalle->id_producto = 11;
        $detalle->cantidad = 3;
        $detalle->subtotal = 300.00;
        $detalle->save();
        return $detalle;
    }

    public static function removeDetalle($id) {
        $detalle = new Detalle($id);
        $detalle->remove();
    }

    public static function deleteDetalle() {

    }

}