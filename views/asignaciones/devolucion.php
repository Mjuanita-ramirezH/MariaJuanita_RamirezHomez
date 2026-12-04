<?php
$nombre = htmlspecialchars($asignacion['nombres_aprendiz']);
$beneficio = htmlspecialchars($asignacion['beneficio']);
$inicio = date('d/m/Y', strtotime($asignacion['fecha_inicio']));
$hoy = date('Y-m-d');
?>

<a href="index.php?c=asignacion&a=listar">← Volver a asignaciones</a>

<div class="dos-columnas espacio-arriba">
    <form method="post" action="index.php?c=asignacion&a=finalizar" class="tarjeta">
        <h1>Registrar devolución</h1>
        <input type="hidden" name="id_asignacion" value="<?= $asignacion['id_asignacion'] ?>">

        <div class="formulario">
            <div class="campo">
                <label for="fecha_fin">Fecha de la devolución</label>
                <input type="date" id="fecha_fin" name="fecha_fin" value="<?= $hoy ?>" min="<?= $asignacion['fecha_inicio'] ?>" required>
            </div>
            <div class="campo">
                <label for="motivo">Motivo</label>
                <select id="motivo" name="motivo" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($motivos as $motivo): ?>
                        <option value="<?= $motivo ?>"><?= $motivo ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="campo espacio-arriba">
            <label for="detalle">Observación (opcional)</label>
            <textarea id="detalle" name="detalle" rows="3" maxlength="200" placeholder="Ej: entregó el kit en buen estado"></textarea>
        </div>

        <div class="acciones">
            <a href="index.php?c=asignacion&a=listar" class="boton boton--blanco">Cancelar</a>
            <button type="submit" class="boton">Registrar devolución</button>
        </div>
    </form>

    <aside class="resumen-beneficio">
        <small>Beneficio activo</small>
        <h2><?= $beneficio ?></h2>
        <p><?= $nombre ?> · <?= $asignacion['documento'] ?></p>
        <p>Desde el <?= $inicio ?></p>
        <p>Al registrar la devolución, la asignación pasa a Finalizada y se libera el cupo.</p>
    </aside>
</div>
