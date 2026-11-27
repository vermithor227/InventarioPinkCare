<?php
$m = (isset($marca) && is_object($marca)) ? $marca : null;

$esEdicion = $m && !empty($m->id);

$idMarca     = $esEdicion ? $m->id : '';
$nombre      = $m ? htmlspecialchars($m->nombre ?? '') : '';
$descripcion = $m ? htmlspecialchars($m->descripcion ?? '') : '';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-pink">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h4 class="mb-0 text-pink fw-bold">
                    <?= $esEdicion ? 'Editar Marca' : 'Registrar Nueva Marca' ?>
                </h4>
            </div>
            <div class="card-body p-4">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="?c=marca&a=Guardar" method="POST">
                    <input type="hidden" name="id" value="<?= $idMarca ?>">

                    <div class="mb-3">
                        <label class="form-label fw-medium">Nombre de la Marca</label>
                        <input type="text" name="nombre" maxlength="50" class="form-control" required value="<?= $nombre ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Descripción</label>
                        <textarea name="descripcion" maxlength="100" rows="3" class="form-control" required><?= $descripcion ?></textarea>
                        <div class="form-text">Máximo 100 caracteres.</div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="?c=marca&a=MostrarTodo" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-pink">
                            <i class="bi bi-save me-1"></i>Guardar Marca
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>