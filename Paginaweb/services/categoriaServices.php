<?php

include_once "models/Categoria.php";

class categoriaServices {

    public static function getCategorias() {
        $categoria = new Categoria();
        return $categoria->getAll();
    }

    public static function getCategoria($id) {
        $categoria = new Categoria($id);
        return $categoria;
    }

    public static function createCategoria() {
        $categoria = new Categoria();
        $categoria->nombre_categoria = "Categoria nueva";
        $categoria->descripcion = "Descripcion nueva";
        $categoria->save();
        return $categoria;
    }

    public static function updateCategoria() {
        $categoria = new Categoria(1);
        $categoria->nombre_categoria = "Categoria actualizada";
        $categoria->descripcion = "Descripcion actualizada";
        $categoria->save();
        return $categoria;
    }

    public static function removeCategoria($id) {
        $categoria = new Categoria($id);
        $categoria->remove();
    }

    public static function deleteCategoria() {

    }

}