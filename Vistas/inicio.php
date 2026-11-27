<h2 class="text-pink fw-bold mb-4">Panel de inventario</h2>

<div class="row g-3">

    <!-- Cantidad de productos -->
    <div class="col-md-6">
        <div class="card card-pink">
            <div class="card-body text-center p-4">
                <i class="bi bi-box-seam text-pink" style="font-size: 3rem;"></i>
                <h2 class="mt-2 fw-bold"><?= (int) $cantidadTotal->cantidad ?></h2>
                <p class="text-muted mb-3">Productos disponibles</p>
                <a href="?c=producto&a=MostrarTodo" class="btn btn-pink">Ver productos</a>
            </div>
        </div>
    </div>

    <!-- Valor total del inventario -->
    <div class="col-md-6">
        <div class="card card-pink">
            <div class="card-body text-center p-4">
                <i class="bi bi-cash-stack text-pink" style="font-size: 3rem;"></i>
                <h2 class="mt-2 fw-bold">$<?= number_format($valorTotal->total ?? 0, 2) ?></h2>
                <p class="text-muted mb-3">Valor total del inventario</p>
                <a href="?c=marca&a=MostrarTodo" class="btn btn-pink">Ver marcas</a>
            </div>
        </div>
    </div>

</div>