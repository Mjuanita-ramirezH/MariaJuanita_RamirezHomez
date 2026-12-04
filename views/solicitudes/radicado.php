<?php
$numero = $postulacion['id_postulacion'];
$nombre = htmlspecialchars($postulacion['nombres_aprendiz']);
$beneficio = htmlspecialchars($postulacion['beneficio']);
$estado = htmlspecialchars($postulacion['estado']);
$fecha = date('d/m/Y h:i a', strtotime($postulacion['fecha_postulacion']));
?>

<section class="radicado">
    <div class="radicado__arriba">
        <span class="radicado__check">✓</span>
        <h1>¡Postulación enviada!</h1>
        <p>Guarda tu número de radicado para consultar el estado.</p>
    </div>
    <div class="radicado__abajo">
        <small>Número de radicado</small>
        <p class="radicado__numero"><?= $numero ?></p>

        <div class="formulario">
            <div><small>Aprendiz</small><p><strong><?= $nombre ?></strong></p></div>
            <div><small>Beneficio</small><p><strong><?= $beneficio ?></strong></p></div>
            <div><small>Fecha</small><p><strong><?= $fecha ?></strong></p></div>
            <div><small>Estado</small><p><span class="chip chip--pendiente"><?= $estado ?></span></p></div>
        </div>

        <div class="acciones">
            <a href="index.php" class="boton">Volver a beneficios</a>
        </div>
    </div>
</section>
