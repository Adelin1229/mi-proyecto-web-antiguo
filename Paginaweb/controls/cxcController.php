<?php
include_once "services/cxcServices.php";

class cxcController{

    public function __construct(){
    }

    public function index($cxcId = null){
        if ($cxcId) {
            $cxc = cxcServices::getCxc($cxcId);
            Lib::response($cxc);
        } else {
            $cxcs = cxcServices::getCxcs();
            Lib::response($cxcs);
        }
    }

    public function add(){
        $cxc = cxcServices::createCxc();
        Lib::response($cxc);
    }

    public function remove($cxcId){
        cxcServices::removeCxc($cxcId);
        Lib::response("CxC eliminado correctamente");
    }

    public function update(){
        cxcServices::updateCxc();
        Lib::response("CxC actualizado");
    }

    public function create(){
        Lib::response("Create cxc");
    }

}