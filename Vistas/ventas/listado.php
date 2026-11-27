<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="text-pink fw-bold">Listado Ventas</h2>
    <a href="?c=venta&a=Nuevo" class="btn btn-pink">
        <i class="bi bi-plus-circle me-1"></i>Agregar de Ventas
    </a>
</div>

<?php require "Vistas/plantilla/mensajes.php"; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'enuso'): ?>
    <div class="alert alert-warning">
        No se puede eliminar la marca porque hay productos que la están usando.
    </div>
<?php endif; ?>

<div class="card card-pink">
    <div class="card-body table-responsive p-4">
        <table class="table table-pink table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Valor Total</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($marcas)): ?>
                    <?php foreach ($marcas as $m): ?>
                        <tr>
                            <td><?= $m['id'] ?></td>
                            <td class="fw-semibold text-pink"><?= htmlspecialchars($m['nombre']) ?></td>
                            <td><?= htmlspecialchars($m['descripcion']) ?></td>
                            <td class="text-end">
                                <a href="?c=venta&a=formulario&id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="?c=venta&a=Borrar" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Estás seguro de eliminar esta venta?');">
                                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No hay ventas registradas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>