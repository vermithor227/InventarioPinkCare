<?php
require_once "Modelos/productos.php";

class InicioControlador {
    private $modelo;

    public function __construct() {
        $this->modelo = new Producto();
    }
    public function Inicio() {
        $cantidadTotal = $this->modelo->Cantidad();
        $valorTotal = $this->modelo->CalcularTotal();
        require "Vistas/plantilla/encabezado.php";
        require "Vistas/inicio.php";
        require "Vistas/plantilla/pie.php";
    }
}
?>