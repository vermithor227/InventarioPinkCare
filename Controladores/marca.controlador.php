<?php
require_once "Modelos/marcas.php";

class MarcaControlador {
    private $modelo;

    public function __construct() {
        $this->modelo = new Marca();
    }

    public function Inicio() {
        $this->MostrarTodo();
    }

    public function MostrarTodo() {
        $marcas = $this->modelo->TraerMarcas();
        require "Vistas/plantilla/encabezado.php";
        require "Vistas/marcas/listado.php";
        require "Vistas/plantilla/pie.php";
    }

    public function Formulario() {
        if (isset($_GET['id']) && intval($_GET['id']) > 0) {
            $marca = $this->modelo->TraerPorId($_GET['id']);
        } else {
            $marca = null;
        }
        require "Vistas/plantilla/encabezado.php";
        require "Vistas/marcas/formulario.php";
        require "Vistas/plantilla/pie.php";
    }

    public function Nuevo() {
        $this->Formulario();
    }

    public function Guardar() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->Redirigir("?c=marca&a=MostrarTodo");
        }

        $nombre = trim($_POST['nombre'] ?? "");
        $descripcion = trim($_POST['descripcion'] ?? "");
        $error = "";

        if ($nombre == "") {
            $error = "El nombre de la marca es obligatorio.";
        } elseif (mb_strlen($nombre) > 50) {
            $error = "El nombre no puede tener más de 50 caracteres.";
        } elseif ($descripcion == "") {
            $error = "La descripción es obligatoria.";
        } elseif (mb_strlen($descripcion) > 100) {
            $error = "La descripción no puede tener más de 100 caracteres.";
        }

        if ($error != "") {
            $marca = (object) $_POST;
            require "Vistas/plantilla/encabezado.php";
            require "Vistas/marcas/formulario.php";
            require "Vistas/plantilla/pie.php";
            return;
        }

        $_POST['nombre'] = $nombre;
        $_POST['descripcion'] = $descripcion;

        if (isset($_POST['id']) && intval($_POST['id']) > 0) {
            $this->modelo->Actualizar($_POST);
            $this->Redirigir("?c=marca&a=MostrarTodo&mensaje=marca_actualizada");
        } else {
            $this->modelo->Insertar($_POST);
            $this->Redirigir("?c=marca&a=MostrarTodo&mensaje=marca_guardada");
        }
    }

    public function Borrar() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->Redirigir("?c=marca&a=MostrarTodo");
        }

        $id = $_POST['id'] ?? 0;
        $eliminada = $this->modelo->Eliminar($id);

        if ($eliminada) {
            $this->Redirigir("?c=marca&a=MostrarTodo&mensaje=marca_eliminada");
        } else {
            $this->Redirigir("?c=marca&a=MostrarTodo&error=enuso");
        }
    }

    private function Redirigir($url) {
        header("location:" . $url);
        exit;
    }
}
?>