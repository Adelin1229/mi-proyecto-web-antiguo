<?php

include_once "models/Product.php";

class productServices {

    public static function getProducts() {
        $product = new Product();
        return $product->getAll();
    }

    public static function getProduct($id) {
        $product = new Product($id);
        return $product;
    }

    public static function createProduct() {
        $product = new Product();
        $product->id_categoria = 1;
        $product->nombre = "Producto de prueba";
        $product->descripcion = "Descripcion de prueba";
        $product->precio = 100;
        $product->stock = 10;
        $product->imagen = "producto.jpg";
        $product->estado = "disponible";
        $product->save();
        return $product;
    }

    public static function updateProduct() {
        $product = new Product(11);
        $product->id_categoria = 1;
        $product->nombre = "Producto actualizado";
        $product->descripcion = "Descripcion actualizada";
        $product->precio = 120;
        $product->stock = 15;
        $product->imagen = "producto_actualizado.jpg";
        $product->estado = "disponible";
        $product->save();
        return $product;
    }

    public static function removeProduct($id) {
        $product = new Product($id);
        $product->remove();
    }

    public static function deleteProduct() {

    }

}