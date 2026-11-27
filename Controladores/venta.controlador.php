<?php

require_once "Modelos/ventas.php";

class ventacontrolador {
    public $modelo;

    public function __construct() {
        $this->modelo = new venta();
    }


    public function MostrarTodo() {
        $ventas = $this->modelo->TraerProductos();
        require "Vistas/plantilla/encabezado.php";
        require "Vistas/ventas/listado.php";
        require "Vistas/plantilla/pie.php";
    }

    public function Formulario() {
        require "Vistas/plantilla/encabezado.php";
        require "Vistas/ventas/formulario.php";
        require "Vistas/plantilla/pie.php";
    }
}
?>