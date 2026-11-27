<?php

class BasedeDatos {
    const servidor = "localhost";
    const usuariobd = "root";
    const clave = "";
    const nombredb = "inventariopinkcare";

    public static function Conectar() {
        try {
            $conexion = new PDO("mysql:host=" . self::servidor . ";dbname=" . self::nombredb . ";charset=utf8", self::usuariobd, self::clave);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (PDOException $e) {
            // Si no conecta, detenemos todo y mostramos el motivo
            die("No se pudo conectar a la base de datos: " . $e->getMessage());
        }
    }
}
?>