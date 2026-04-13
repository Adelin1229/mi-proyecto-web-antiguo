<?php
include_once "services/clienteServices.php";

class clienteController{

    public function __construct(){
        // Aquí puedes inicializar cualquier recurso necesario
    }

    public function index($clienteId = null){
        if ($clienteId) {
            $cliente = clienteServices::getCliente($clienteId);
            Lib::response($cliente);
        } else {
            $clientes = clienteServices::getClientes();
            Lib::response($clientes);
        }
    }

    public function add(){
        $cliente = clienteServices::createCliente();
        Lib::response($cliente);
    }

    public function remove($clienteId){
        clienteServices::removeCliente($clienteId);
        Lib::response("Cliente eliminado correctamente");
    }

    public function update(){
        clienteServices::updateCliente();
        Lib::response("Cliente actualizado");
    }

    public function create(){
        Lib::response("Create cliente");
    }

}