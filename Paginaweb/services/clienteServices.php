<?php

include_once "models/Cliente.php";

class clienteServices {

    public static function getClientes() {
        $cliente = new Cliente();
        return $cliente->getAll();
    }

    public static function getCliente($id) {
        $cliente = new Cliente($id);
        return $cliente;
    }

    public static function createCliente() {
        $cliente = new Cliente();
        $cliente->nombre = "Miguel";
        $cliente->apellido = "Garcia";
        $cliente->correo = "miguelgarcia@email.com";
        $cliente->contrasena = "123456";
        $cliente->telefono = "8090000000";
        $cliente->direccion = "Hato Mayor";
        $cliente->save();
        return $cliente;
    }

    public static function updateCliente() {
        $cliente = new Cliente(1);
        $cliente->nombre = "Miguel Actualizado";
        $cliente->apellido = "Garcia Actualizado";
        $cliente->correo = "miguelgarciaactualizado@email.com";
        $cliente->contrasena = "654321";
        $cliente->telefono = "8091111111";
        $cliente->direccion = "Santo Domingo";
        $cliente->save();
        return $cliente;
    }

    public static function removeCliente($id) {
        $cliente = new Cliente($id);
        $cliente->remove();
    }

    public static function deleteCliente() {

    }

}