<?php

class Marca {
    private $pdo;

    public function __construct() {
        $this->pdo = BasedeDatos::Conectar();
    }

    public function TraerMarcas() {
        try {
            $sql = "SELECT * FROM marca";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function TraerPorId($id) {
        try {
            $sql = "SELECT * FROM marca WHERE id = ?";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute(array($id));
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Insertar($datosMarca) {
        $datos = array(
            $datosMarca['nombre'],
            $datosMarca['descripcion'],
        );

        try {
            $sql = "INSERT INTO marca (nombre, descripcion) VALUES (?, ?)";
            return $this->pdo->prepare($sql)->execute($datos);
        } catch (Exception $e) {
            die("No pudo insertar la marca: " . $e->getMessage());
        }
    }

    public function Actualizar($datosMarca) {
        $datos = array(
            $datosMarca['nombre'],
            $datosMarca['descripcion'],
            $datosMarca['id'],
        );

        try {
            $sql = "UPDATE marca SET nombre = ?, descripcion = ? WHERE id = ?";
            return $this->pdo->prepare($sql)->execute($datos);
        } catch (Exception $e) {
            die("No pudo actualizar la marca: " . $e->getMessage());
        }
    }

    public function Eliminar($id) {
        try {
            $sql = "DELETE FROM marca WHERE id = ?";
            $this->pdo->prepare($sql)->execute(array($id));
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                return false;
            }
            die("No pudo eliminar la marca: " . $e->getMessage());
        }
    }
}
?>