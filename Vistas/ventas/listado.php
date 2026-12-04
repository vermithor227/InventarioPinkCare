<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="text-pink fw-bold">Listado de Ventas</h2>
    <a href="?c=venta&a=formulario" class="btn btn-pink">
        <i class="bi bi-plus-circle me-1"></i>Registrar Venta
    </a>
</div>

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
                <?php if (!empty($ventas)) : ?>
                    <?php foreach ($ventas as $venta) : ?>
                        <tr>
                            <td><?= $venta->id ?></td>
                            <td><?= date('d/m/Y', strtotime($venta->fecha)) ?></td>
                            <td class="text-success fw-bold">$<?= number_format($venta->valor_total, 0, ',', '.') ?></td>
                            <td class="text-end">
                                <a href="?c=venta&a=detalle&id=<?= $venta->id ?>" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No hay ventas registradas</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>