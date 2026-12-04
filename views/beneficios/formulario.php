<?php
$editando = $id !== null;
$tituloFormulario = $editando ? 'Editar beneficio' : 'Nuevo beneficio';

$nombre = htmlspecialchars($beneficio['beneficio'] ?? '');
$cupos = htmlspecialchars($beneficio['cupos_benef'] ?? '');
$valor = htmlspecialchars($beneficio['valor_benf'] ?? '');
$inicio = htmlspecialchars($beneficio['fecha_inicio'] ?? '');
$fin = htmlspecialchars($beneficio['fecha_fin'] ?? '');
$condiciones = htmlspecialchars($beneficio['condiciones'] ?? '');

foreach ($estados as $i => $estado) {
    $estados[$i]['seleccionado'] = (string) ($beneficio['estado_benef'] ?? '') === (string) $estado['id'] ? 'selected' : '';
}
?>

<h1><?= $tituloFormulario ?></h1>

<form method="post" action="index.php?c=beneficio&a=guardar" class="tarjeta">
    <?php if ($editando): ?>
        <input type="hidden" name="id_benef" value="<?= $id ?>">
    <?php endif; ?>

    <div class="formulario">
        <div class="campo">
            <label for="beneficio">Nombre del beneficio</label>
            <input type="text" id="beneficio" name="beneficio" maxlength="100" required placeholder="Ej: Auxilio de transporte" value="<?= $nombre ?>">
        </div>
        <div class="campo">
            <label for="estado_benef">Estado</label>
            <select id="estado_benef" name="estado_benef" required>
                <?php foreach ($estados as $estado): ?>
                    <option value="<?= $estado['id'] ?>" <?= $estado['seleccionado'] ?>><?= $estado['nombre'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="cupos_benef">Cupos</label>
            <input type="number" id="cupos_benef" name="cupos_benef" min="1" required value="<?= $cupos ?>">
        </div>
        <div class="campo">
            <label for="valor_benf">Valor ($)</label>
            <input type="number" id="valor_benf" name="valor_benf" min="0" step="0.01" required value="<?= $valor ?>">
        </div>
        <div class="campo">
            <label for="fecha_inicio">Fecha de inicio</label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" required value="<?= $inicio ?>">
        </div>
        <div class="campo">
            <label for="fecha_fin">Fecha de fin</label>
            <input type="date" id="fecha_fin" name="fecha_fin" required value="<?= $fin ?>">
        </div>
    </div>
    <div class="campo espacio-arriba">
        <label for="condiciones">Condiciones (documentos que debe subir el aprendiz en el PDF)</label>
        <textarea id="condiciones" name="condiciones" rows="3" maxlength="500"><?= $condiciones ?></textarea>
    </div>

    <div class="acciones">
        <a href="index.php?c=beneficio&a=listar" class="boton boton--blanco">Cancelar</a>
        <button type="submit" class="boton">Guardar</button>
    </div>
</form>
