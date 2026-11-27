<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="text-pink fw-bold">Listado de Productos</h2>
    <a href="?c=producto&a=Nuevo" class="btn btn-pink">
        <i class="bi bi-plus-circle me-1"></i>Agregar Producto
    </a>
</div>

<?php require "Vistas/plantilla/mensajes.php"; ?>

<div class="card card-pink">
    <div class="card-body table-responsive p-4">
        <table class="table table-pink table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Marca</th>
                    <th>Costo</th>
                    <th>Precio Venta</th>
                    <th>Cantidad</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($productos)): ?>
                    <?php foreach ($productos as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td>
                                <?php if (!empty($p['imagen'])): ?>
                                    <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="Producto" class="img-producto">
                                <?php else: ?>
                                    <span class="badge bg-secondary">Sin imagen</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($p['nombre']) ?></td>
                            <td>
                                <?php if (!empty($p['marca_nombre'])): ?>
                                    <?= htmlspecialchars($p['marca_nombre']) ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Sin marca</span>
                                <?php endif; ?>
                            </td>
                            <td>$<?= number_format($p['costo'], 2) ?></td>
                            <td class="text-success fw-bold">$<?= number_format($p['precio'], 2) ?></td>
                            <td>
                                <span class="badge <?= $p['cantidad'] > 5 ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $p['cantidad'] ?> uds.
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="?c=producto&a=Formulario&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="?c=producto&a=Borrar" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No hay productos registrados en el inventario.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>