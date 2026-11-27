<?php

class venta {
    private $pdo;

    public function __construct() {
        $this->pdo = BasedeDatos::Conectar();
    }

    public function TraerProductos() {
        try {
            $sql = "SELECT * FROM ventas";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchALL(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

}
?>