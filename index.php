<?php
require "Modelos/BasedeDatos.php";

if (!isset($_GET['c'])) {
    require_once "Controladores/inicio.controlador.php";
    $controlador = new InicioControlador();
    $controlador->Inicio();
} else {
    $nombre = $_GET['c'];
    if (!file_exists('Controladores/' . $nombre . '.controlador.php')) {
        require "Vistas/usuario/error.php";
    } else {
        require_once "Controladores/$nombre.controlador.php";
        $clase = ucwords($nombre) . "Controlador";
        $controlador = new $clase;
        $accion = isset($_GET['a']) ? $_GET['a'] : "Inicio";
        if (method_exists($controlador, $accion)) {
            $controlador->$accion();
        } else {
            require "Vistas/usuario/error.php";
        }
    }
}
?>