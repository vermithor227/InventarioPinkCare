<?php
require_once "Modelos/productos.php";
require_once "Modelos/marcas.php";

class ProductoControlador {
    private $modelo;

    const CARPETA_IMAGENES = "assets/imagenes/productos/";

    public function __construct() {
        $this->modelo = new Producto();
    }

    public function Inicio() {
        $this->MostrarTodo();
    }

    public function MostrarTodo() {
        $productos = $this->modelo->TraerProductos();
        require "Vistas/plantilla/encabezado.php";
        require "Vistas/productos/listado.php";
        require "Vistas/plantilla/pie.php";
    }

    public function Formulario() {
        $modeloMarca = new Marca();
        $marcas = $modeloMarca->TraerMarcas();

        if (isset($_GET['id']) && intval($_GET['id']) > 0) {
            $producto = $this->modelo->TraerPorId($_GET['id']);
        } else {
            $producto = null;
        }

        require "Vistas/plantilla/encabezado.php";
        require "Vistas/productos/formulario.php";
        require "Vistas/plantilla/pie.php";
    }

    public function Nuevo() {
        $this->Formulario();
    }

    public function Guardar() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->Redirigir("?c=producto&a=MostrarTodo");
        }

        $error = $this->Validar();
        if ($error != "") {
            $this->FormularioConError($error);
            return;
        }

        $_POST['nombre'] = trim($_POST['nombre']);

        $rutaImagen = $this->SubirImagen();

        if (isset($_POST['id']) && intval($_POST['id']) > 0) {
            $actual = $this->modelo->TraerPorId($_POST['id']);
            if (!$actual) {
                $this->Redirigir("?c=producto&a=MostrarTodo");
            }

            $hayImagenNueva = ($rutaImagen != "");
            if (!$hayImagenNueva) {
                $rutaImagen = $actual->imagen;
            }

            $this->modelo->Actualizar($_POST, $rutaImagen);

            if ($hayImagenNueva) {
                $this->BorrarImagen($actual->imagen);
            }
            $this->Redirigir("?c=producto&a=MostrarTodo&mensaje=producto_actualizado");
        } else {
            $this->modelo->Insertar($_POST, $rutaImagen);
            $this->Redirigir("?c=producto&a=MostrarTodo&mensaje=producto_guardado");
        }
    }

    public function Borrar() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->Redirigir("?c=producto&a=MostrarTodo");
        }

        $id = $_POST['id'] ?? 0;
        $producto = $this->modelo->TraerPorId($id);

        if ($producto) {
            $this->modelo->Eliminar($id);
            $this->BorrarImagen($producto->imagen);
        }

        $this->Redirigir("?c=producto&a=MostrarTodo&mensaje=producto_eliminado");
    }


    private function Validar() {
        $nombre = trim($_POST['nombre'] ?? "");
        $marca = $_POST['marca'] ?? "";
        $costo = $_POST['costo'] ?? "";
        $precio = $_POST['precio'] ?? "";
        $cantidad = $_POST['cantidad'] ?? "";

        if ($nombre == "") {
            return "El nombre del producto es obligatorio.";
        }

        $modeloMarca = new Marca();
        if (!is_numeric($marca) || !$modeloMarca->TraerPorId($marca)) {
            return "Selecciona una marca válida.";
        }

        if (!is_numeric($costo) || $costo < 0) {
            return "El costo debe ser un número mayor o igual a 0.";
        }

        if (!is_numeric($precio) || $precio < 0) {
            return "El precio debe ser un número mayor o igual a 0.";
        }

        if (filter_var($cantidad, FILTER_VALIDATE_INT) === false || $cantidad < 0) {
            return "La cantidad debe ser un número entero mayor o igual a 0.";
        }

        if (!empty($_FILES['imagen']['name'])) {
            if ($_FILES['imagen']['error'] != UPLOAD_ERR_OK) {
                return "No se pudo subir la imagen. Intenta con otra (máximo 2 MB).";
            }

            $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            $permitidas = array("jpg", "jpeg", "png", "gif", "webp");
            if (!in_array($extension, $permitidas)) {
                return "La imagen debe ser jpg, jpeg, png, gif o webp.";
            }

            if ($_FILES['imagen']['size'] > 2 * 1024 * 1024) {
                return "La imagen no puede pesar más de 2 MB.";
            }

            if (getimagesize($_FILES['imagen']['tmp_name']) === false) {
                return "El archivo seleccionado no es una imagen válida.";
            }
        }

        return "";
    }

    private function SubirImagen() {
        if (empty($_FILES['imagen']['name'])) {
            return "";
        }

        $limpio = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['imagen']['name']));

        $nombreArchivo = time() . "_" . $limpio;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], self::CARPETA_IMAGENES . $nombreArchivo)) {
            return self::CARPETA_IMAGENES . $nombreArchivo;
        }
        return "";
    }

    private function BorrarImagen($ruta) {
        if ($ruta != "" && strpos($ruta, self::CARPETA_IMAGENES) === 0 && strpos($ruta, "..") === false && file_exists($ruta)) {
            unlink($ruta);
        }
    }

    private function FormularioConError($error) {
        $modeloMarca = new Marca();
        $marcas = $modeloMarca->TraerMarcas();

        $producto = (object) $_POST;
        $producto->imagen = "";

        if (!empty($_POST['id'])) {
            $actual = $this->modelo->TraerPorId($_POST['id']);
            if ($actual) {
                $producto->imagen = $actual->imagen;
            }
        }

        require "Vistas/plantilla/encabezado.php";
        require "Vistas/productos/formulario.php";
        require "Vistas/plantilla/pie.php";
    }

    private function Redirigir($url) {
        header("location:" . $url);
        exit;
    }
}
?>