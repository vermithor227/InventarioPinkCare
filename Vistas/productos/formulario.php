<?php
$p = (isset($producto) && is_object($producto)) ? $producto : null;

$esEdicion = $p && !empty($p->id);

$idProducto = $esEdicion ? $p->id : '';
$nombre     = $p ? htmlspecialchars($p->nombre ?? '') : '';
$costo      = $p ? htmlspecialchars($p->costo ?? '') : '';
$precio     = $p ? htmlspecialchars($p->precio ?? '') : '';
$cantidad   = $p ? htmlspecialchars($p->cantidad ?? '') : '';
$marcaElegida = $p ? ($p->marca ?? '') : '';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-pink">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h4 class="mb-0 text-pink fw-bold">
                    <?= $esEdicion ? 'Editar Producto' : 'Registrar Nuevo Producto' ?>
                </h4>
            </div>
            <div class="card-body p-4">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="?c=producto&a=Guardar" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="id" value="<?= $idProducto ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Nombre del Producto</label>
                            <input type="text" name="nombre" class="form-control" required value="<?= $nombre ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Marca</label>
                            <select name="marca" class="form-select" required>
                                <option value="">Selecciona una marca</option>
                                <?php foreach ($marcas as $m): ?>
                                    <option value="<?= $m['id'] ?>" <?= ($marcaElegida == $m['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-medium">Costo ($)</label>
                            <input type="number" step="0.01" min="0" name="costo" class="form-control" required value="<?= $costo ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-medium">Precio de Venta ($)</label>
                            <input type="number" step="0.01" min="0" name="precio" class="form-control" required value="<?= $precio ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-medium">Cantidad en Stock</label>
                            <input type="number" min="0" step="1" name="cantidad" class="form-control" required value="<?= $cantidad ?>">
                        </div>

                        <div class="col-12" id="cajaImagen">
                            <label class="form-label fw-medium">Imagen del Producto</label>

                            <?php if ($p && !empty($p->imagen)): ?>
                                <div id="imagenActual">
                                    <img src="<?= htmlspecialchars($p->imagen) ?>" alt="<?= $nombre ?>" class="w-25 d-block mb-2 rounded" id="img-imagen">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-cambiar">
                                        <i class="bi bi-arrow-repeat me-1"></i>Cambiar imagen
                                    </button>
                                </div>
                            <?php else: ?>
                                <input type="file" name="imagen" id="input-imagen" class="form-control" accept="image/*">
                            <?php endif; ?>

                            <div class="form-text">Formatos: jpg, png, gif o webp. Máximo 2 MB.</div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="?c=producto&a=MostrarTodo" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-pink">
                            <i class="bi bi-save me-1"></i>Guardar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const btnCambiar = document.getElementById("btn-cambiar");

    if (btnCambiar) {
        const cajaImagen = document.getElementById("cajaImagen");
        const imagenActual = document.getElementById("imagenActual");

        btnCambiar.addEventListener("click", function () {
            imagenActual.style.display = "none";

            const inputImagen = document.createElement("input");
            inputImagen.type = "file";
            inputImagen.name = "imagen";
            inputImagen.id = "input-imagen";
            inputImagen.className = "form-control";
            inputImagen.accept = "image/*";

            cajaImagen.insertBefore(inputImagen, cajaImagen.querySelector(".form-text"));
        });
    }
</script>