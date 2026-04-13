<?php
include_once "services/categoriaServices.php";

class categoriaController{

    public function __construct(){
        // Aquí puedes inicializar cualquier recurso necesario
    }

    public function index($categoriaId = null){
        if ($categoriaId) {
            $categoria = categoriaServices::getCategoria($categoriaId);
            Lib::response($categoria);
        } else {
            $categorias = categoriaServices::getCategorias();
            Lib::response($categorias);
        }
    }

    public function add(){
        $categoria = categoriaServices::createCategoria();
        Lib::response($categoria);
    }

    public function remove($categoriaId){
        categoriaServices::removeCategoria($categoriaId);
        Lib::response("Categoria eliminada correctamente");
    }

    public function update(){
        categoriaServices::updateCategoria();
        Lib::response("Categoria actualizada");
    }

    public function create(){
        Lib::response("Create categoria");
    }

}