<?php
$p = $postulacion;
$pendiente = $p['estado'] === 'Pendiente';
$nombre = htmlspecialchars($p['nombres_aprendiz']);
$programa = htmlspecialchars($p['nom_forma'] ?? '');
$correo = htmlspecialchars($p['correo_apre'] ?? '—');
$telefono = htmlspecialchars($p['tel_apre'] ?? '—');
$beneficio = htmlspecialchars($p['beneficio']);
$condiciones = htmlspecialchars($p['condiciones'] ?? 'Sin condiciones');
$valor = '$' . number_format($p['valor_benf'], 0, ',', '.');
$fecha = date('d/m/Y h:i a', strtotime($p['fecha_postulacion']));
$respuesta = $p['fecha_respuesta'] ? date('d/m/Y h:i a', strtotime($p['fecha_respuesta'])) : '';
$observacion = htmlspecialchars($p['observacion'] ?? '');
$claseEstado = 'chip--' . strtolower($p['estado']);

$validaciones = [
    ['texto' => 'Aprendiz en formación (estado: ' . htmlspecialchars($p['estado_aprendiz']) . ')', 'ok' => $p['estado_aprendiz'] === 'En formación'],
    ['texto' => 'Cupos libres del beneficio: ' . $cuposLibres . ' de ' . $p['cupos_benef'], 'ok' => $cuposLibres > 0],
];
foreach ($validaciones as $i => $v) {
    $validaciones[$i]['icono'] = $v['ok'] ? '✓' : '✗';
    $validaciones[$i]['clase'] = $v['ok'] ? 'valida--si' : 'valida--no';
}
?>

<a href="index.php?c=postulacion&a=listar">← Volver a postulaciones</a>

<div class="titulo-fila espacio-arriba">
    <h1>Postulación <?= $p['id_postulacion'] ?></h1>
    <span class="chip <?= $claseEstado ?>"><?= $p['estado'] ?></span>
</div>

<div class="dos-columnas">
    <section class="tarjeta">
        <h2>Aprendiz</h2>
        <div class="formulario">
            <div><small class="texto-suave">Nombre</small><p><strong><?= $nombre ?></strong></p></div>
            <div><small class="texto-suave">Documento</small><p><?= $p['documento'] ?></p></div>
            <div><small class="texto-suave">Ficha · Programa</small><p><?= $p['ficha'] ?> · <?= $programa ?></p></div>
            <div><small class="texto-suave">Correo</small><p><?= $correo ?></p></div>
            <div><small class="texto-suave">Teléfono</small><p><?= $telefono ?></p></div>
            <div><small class="texto-suave">Fecha de postulación</small><p><?= $fecha ?></p></div>
        </div>

        <h2>Beneficio</h2>
        <p><strong><?= $beneficio ?></strong> · <?= $valor ?></p>
        <p><strong>Condiciones:</strong> <?= $condiciones ?></p>
        <p><a href="index.php?c=postulacion&a=pdf&id=<?= $p['id_postulacion'] ?>" target="_blank" class="boton boton--azul boton--chico">Abrir PDF del aprendiz</a></p>
    </section>

    <aside>
        <?php if ($pendiente): ?>
            <section class="tarjeta">
                <h2>Validaciones</h2>
                <ul class="validaciones">
                    <?php foreach ($validaciones as $v): ?>
                        <li class="<?= $v['clase'] ?>"><span><?= $v['icono'] ?></span> <?= $v['texto'] ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($otrasPendientes > 0): ?>
                    <p class="aviso">Tiene <?= $otrasPendientes ?> postulación(es) pendiente(s) más. Si apruebas esta, quedarán anuladas.</p>
                <?php endif; ?>
                <p class="aviso">Si el aprendiz ya tiene un beneficio activo, al aprobar pasará a Finalizado.</p>
            </section>

            <form method="post" class="tarjeta">
                <input type="hidden" name="id_postulacion" value="<?= $p['id_postulacion'] ?>">
                <div class="campo">
                    <label for="observacion">Observación (obligatoria si rechaza)</label>
                    <textarea id="observacion" name="observacion" rows="3" maxlength="255"></textarea>
                </div>
                <div class="acciones">
                    <button type="submit" formaction="index.php?c=postulacion&a=rechazar" class="boton boton--rojo">Rechazar</button>
                    <button type="submit" formaction="index.php?c=postulacion&a=aprobar" class="boton">Aprobar</button>
                </div>
            </form>
        <?php else: ?>
            <section class="tarjeta">
                <h2>Respuesta</h2>
                <p><small class="texto-suave">Fecha de respuesta</small><br><?= $respuesta ?></p>
                <p><small class="texto-suave">Observación</small><br><?= $observacion ?: '—' ?></p>
            </section>
        <?php endif; ?>
    </aside>
</div>
