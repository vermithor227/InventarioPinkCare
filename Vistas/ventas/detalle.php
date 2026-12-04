<h2 class="text-pink fw-bold">Venta #<?= $venta->id ?></h2>
<p>Fecha: <?= date('d/m/Y', strtotime($venta->fecha)) ?></p>

<table class="table table-pink">
    <thead>
        <tr>
            <th>Producto</th><th>Marca</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($detalle as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d->nombre) ?></td>
                <td><?= htmlspecialchars($d->marca ?? '') ?></td>
                <td>$<?= number_format($d->precio, 0, ',', '.') ?></td>
                <td><?= $d->cantidad ?></td>
                <td>$<?= number_format($d->precio * $d->cantidad, 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" class="text-end">Total:</th>
            <th>$<?= number_format($venta->valor_total, 0, ',', '.') ?></th>
        </tr>
    </tfoot>
</table>