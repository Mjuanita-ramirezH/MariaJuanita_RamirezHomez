<?php
$nombre = htmlspecialchars($beneficio['beneficio']);
$condiciones = htmlspecialchars($beneficio['condiciones'] ?? 'Sin condiciones adicionales');
$valor = '$' . number_format($beneficio['valor_benf'], 0, ',', '.');
$cupos = $beneficio['cupos_libres'] . ' de ' . $beneficio['cupos_benef'];
$documento = htmlspecialchars($documento);
?>

<a href="index.php">← Volver a beneficios</a>

<div class="dos-columnas">
    <form method="post" action="index.php?c=solicitud&a=guardar" enctype="multipart/form-data" class="tarjeta">
        <h1>Formulario de postulación</h1>
        <input type="hidden" name="id_benef" value="<?= $beneficio['id_benef'] ?>">

        <div class="campo">
            <label for="documento">Número de documento</label>
            <input type="text" id="documento" name="documento" inputmode="numeric" maxlength="10" placeholder="Ej: 1104939292" value="<?= $documento ?>" required>
        </div>

        <label for="archivo" class="subir-archivo">
            <span class="subir-archivo__icono">⬆</span>
            <span>
                <strong>Sube tu PDF con todos los documentos</strong>
                <small id="nombreArchivo">Un solo archivo PDF de máximo 5 MB</small>
            </span>
            <input type="file" id="archivo" name="archivo" accept="application/pdf" required>
        </label>

        <div class="acciones">
            <a href="index.php" class="boton boton--blanco">Cancelar</a>
            <button type="submit" class="boton">Enviar postulación</button>
        </div>
    </form>

    <aside>
        <div class="resumen-beneficio">
            <small>Beneficio</small>
            <h2><?= $nombre ?></h2>
            <p><?= $valor ?> · <?= $cupos ?> cupos</p>
            <p><strong>Condiciones:</strong> <?= $condiciones ?></p>
        </div>
        <div class="tarjeta">
            <strong>Al enviar se revisa que:</strong>
            <ul>
                <li>Estés registrado y en formación</li>
                <li>El beneficio siga abierto y con cupos</li>
                <li>No tengas otra postulación pendiente a este beneficio</li>
                <li>El archivo sea un PDF de máximo 5 MB</li>
            </ul>
        </div>
    </aside>
</div>
