<?php
require_once "Modelos/ventas.php";
require_once "Modelos/productos.php";
class Ventacontrolador {

public $modelo;

public function __CONSTRUCT(){
    $this->modelo = new Venta();
}

public function MostrarTodo(){
    $ventas = $this->modelo->TraerTodo();
    require "Vistas/plantilla/encabezado.php";
    require "Vistas/ventas/listado.php";
    require "Vistas/plantilla/pie.php";
}
public function Formulario(){
    $productos = new Producto();
    $productos = $productos->TraerProductosVenta();
    require "Vistas/plantilla/encabezado.php";
    require "Vistas/ventas/formulario.php";
    require "Vistas/plantilla/pie.php";
}

public function RegistrarVenta(){
   header('Content-Type: application/json');

   $data = json_decode(file_get_contents('php://input'), true);
   $productos = $data['productos'] ?? [];
   if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    http_response_code(400);
    echo json_encode(['ok' =>false, 'mensaje' => 'Peticion invalida']);
    exit;
   }
    try {
        $id = (new Venta())-> Registrar($productos);
        echo json_encode(['ok'=>true, 'idVenta' =>$id]);
    } catch (\Throwable $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode(['ok'=>false, 'mensaje'=>'Error al registrar venta']);
    }
}

public function Detalle() {
    $id = $_GET['id'] ?? 0;
    $venta = $this->modelo->TraerPorId($id);

    if (!$venta) {
        header('location:?c=venta&a=MostrarTodo');
        exit;
    }

    $detalle = $this->modelo->TraerDetalle($id);
    require "Vistas/plantilla/encabezado.php";
    require "Vistas/ventas/detalle.php";
    require "Vistas/plantilla/pie.php";
}
}