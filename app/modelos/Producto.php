<?php
namespace Cls\Mvc2app;

class Producto
{
    private $bd;

    public function __construct()
    {
        $this->bd = new Db();
    }

    public function obtenerProductos(){
        $this->bd->query("SELECT * FROM productos");
        return $this->bd->registros();
    }

    public function obtenerProductoById($id){
        $this->bd->query("SELECT * FROM productos WHERE codProd = :id");
        $this->bd->bind(':id', $id, \PDO::PARAM_INT);
        return $this->bd->registro();
    }

    public function obtenerProductosById($id){
        $this->bd->query("SELECT * FROM productos WHERE categoria = :id");
        $this->bd->bind(':id', $id, \PDO::PARAM_INT);
        return $this->bd->registros();
    }
}