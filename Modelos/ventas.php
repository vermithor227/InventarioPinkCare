<?php
class Venta{
    private $pdo;
    
    public function __CONSTRUCT(){
        $this->pdo = BasedeDatos::Conectar();
    }

    public function TraerTodo(){
        try {
            $sql = "SELECT * FROM ventas";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchALL(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Registrar(array $productos){
        $this->pdo->beginTransaction();
        try {
            $this->pdo->exec("INSERT INTO ventas (fecha, valor_total, usuario_id, cliente_id) values (Now(), 0, 1, 1)");
            $idVenta = (int) $this->pdo->lastInsertId();
            $total =0;
            $consultaPrecio = $this->pdo->prepare("SELECT precio,costo from productos WHERE id=?");
            $consultaDetalle = $this->pdo->prepare("INSERT INTO ventas_productos (ventas_id, productos_id, costo, precio, cantidad) values (?, ?, ?, ?, ?) ");
            foreach ($productos as $p) {
                $id = (int) ($p['id'] ?? 0);
                $cantidad = (int) ($p['cantidad'] ?? 0);
                if($id <=0 || $cantidad <=0) throw new Exception("Error en el id o la cantidad de producto");
                $consultaPrecio->execute([$id]);
                $precioCosto = $consultaPrecio->fetch(PDO::FETCH_OBJ);

                $consultaDetalle->execute([$idVenta, $id, $precioCosto->costo, $precioCosto->precio, $cantidad]);
                $total += $precioCosto->precio * $cantidad;
                
            }

        $this->pdo->prepare("UPDATE ventas SET valor_total = ? WHERE id =?")->execute([$total, $idVenta]);
        $this->pdo->commit();

            return $idVenta;

        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function TraerPorId($id){
        try {
            $sql = "SELECT * FROM ventas WHERE id=?";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute([$id]);
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function TraerDetalle($id){
        try {
            $sql = "SELECT p.nombre, m.nombre AS marca, vp.precio, vp.cantidad
                FROM ventas_productos vp
                INNER JOIN productos p ON vp.productos_id = p.id
                LEFT JOIN marca m ON p.marca = m.id
                WHERE vp.ventas_id = ?";
        $consulta = $this->pdo->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}