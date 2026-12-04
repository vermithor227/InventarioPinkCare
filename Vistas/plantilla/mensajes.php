<?php
$textos = array(
    'producto_guardado'    => 'Producto guardado correctamente.',
    'producto_actualizado' => 'Producto actualizado correctamente.',
    'producto_eliminado'   => 'Producto eliminado correctamente.',
    'marca_guardada'       => 'Marca guardada correctamente.',
    'marca_actualizada'    => 'Marca actualizada correctamente.',
    'marca_eliminada'      => 'Marca eliminada correctamente.',
    'venta_guardada'       => 'Venta guardada correctamente.',
    'venta_actualizada'    => 'Venta actualizada correctamente.',
    'venta_eliminada'      => 'Venta eliminada correctamente.',
);
?>

<?php if (isset($_GET['mensaje']) && isset($textos[$_GET['mensaje']])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-1"></i><?= $textos[$_GET['mensaje']] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>