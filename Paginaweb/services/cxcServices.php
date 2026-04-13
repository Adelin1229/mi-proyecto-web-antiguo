<?php

include_once "models/Cxc.php";

class cxcServices {

    public static function getCxcs() {
        $cxc = new Cxc();
        return $cxc->getAll();
    }

    public static function getCxc($id) {
        $cxc = new Cxc($id);
        return $cxc;
    }

    public static function createCxc() {
        $cxc = new Cxc();
        $cxc->id_pedido = 1;
        $cxc->monto_pendiente = 1000.00;
        $cxc->fecha_vencimiento = "2026-04-26";
        $cxc->estado = "pendiente";
        $cxc->save();
        return $cxc;
    }

    public static function updateCxc() {
        $cxc = new Cxc(1);
        $cxc->id_pedido = 1;
        $cxc->monto_pendiente = 800.00;
        $cxc->fecha_vencimiento = "2026-04-30";
        $cxc->estado = "abonado";
        $cxc->save();
        return $cxc;
    }

    public static function removeCxc($id) {
        $cxc = new Cxc($id);
        $cxc->remove();
    }

    public static function deleteCxc() {

    }

}