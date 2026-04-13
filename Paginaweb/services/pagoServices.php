<?php

include_once "models/Pago.php";

class pagoServices {

    public static function getPagos() {
        $pago = new Pago();
        return $pago->getAll();
    }

    public static function getPago($id) {
        $pago = new Pago($id);
        return $pago;
    }

    public static function createPago() {
        $pago = new Pago();
        $pago->id_cxc = 1;
        $pago->id_tipo_pago = 1;
        $pago->monto_pagado = 500;
        $pago->referencia = "REF001";
        $pago->estado = "pendiente";
        $pago->save();
        return $pago;
    }

    public static function updatePago() {
        $pago = new Pago(1);
        $pago->id_cxc = 1;
        $pago->id_tipo_pago = 1;
        $pago->monto_pagado = 700;
        $pago->referencia = "REF002";
        $pago->estado = "aprobado";
        $pago->save();
        return $pago;
    }

    public static function removePago($id) {
        $pago = new Pago($id);
        $pago->remove();
    }

    public static function deletePago() {

    }

}