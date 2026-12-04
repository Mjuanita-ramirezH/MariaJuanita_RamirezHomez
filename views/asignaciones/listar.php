<?php
$hayAsignaciones = !empty($asignaciones);
$buscar = htmlspecialchars($buscar);

$opcionesEstado = [];
foreach (['Activa' => 'Activas', 'Finalizada' => 'Finalizadas', '' => 'Todas'] as $valor => $texto) {
    $opcionesEstado[] = ['valor' => $valor, 'texto' => $texto, 'seleccionado' => $estado === $valor ? 'selected' : ''];
}
foreach ($asignaciones as $i => $a) {
    $asignaciones[$i]['nombre'] = htmlspecialchars($a['nombres_aprendiz']);
    $asignaciones[$i]['beneficio'] = htmlspecialchars($a['beneficio']);
    $asignaciones[$i]['inicio'] = date('d/m/Y', strtotime($a['fecha_inicio']));
    $asignaciones[$i]['fin'] = $a['fecha_fin'] ? date('d/m/Y', strtotime($a['fecha_fin'])) : '—';
    $asignaciones[$i]['observacion'] = htmlspecialchars($a['observacion'] ?? '');
    $asignaciones[$i]['claseEstado'] = 'chip--' . strtolower($a['estado']);
    $asignaciones[$i]['activa'] = $a['estado'] === 'Activa';
}
?>

<div class="titulo-fila">
    <h1>Asignaciones</h1>
</div>
<p class="texto-suave">Beneficios entregados a los aprendices. Una asignación se crea al aprobar una postulación.</p>

<form method="get" action="index.php" class="tarjeta filtros">
    <input type="hidden" name="c" value="asignacion">
    <input type="hidden" name="a" value="listar">
    <div class="campo">
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <?php foreach ($opcionesEstado as $opcion): ?>
                <option value="<?= $opcion['valor'] ?>" <?= $opcion['seleccionado'] ?>><?= $opcion['texto'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="buscar">Documento o nombre</label>
        <input type="text" id="buscar" name="buscar" value="<?= $buscar ?>" placeholder="Buscar...">
    </div>
    <div class="acciones">
        <button type="submit" class="boton boton--azul">Filtrar</button>
    </div>
</form>

<section class="tarjeta">
    <?php if (!$hayAsignaciones): ?>
        <p class="texto-suave">No hay asignaciones con ese filtro.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Aprendiz</th>
                    <th>Documento</th>
                    <th>Beneficio</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Estado</th>
                    <th>Observación</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($asignaciones as $a): ?>
                    <tr>
                        <td><strong><?= $a['nombre'] ?></strong></td>
                        <td><?= $a['documento'] ?></td>
                        <td><?= $a['beneficio'] ?></td>
                        <td><?= $a['inicio'] ?></td>
                        <td><?= $a['fin'] ?></td>
                        <td><span class="chip <?= $a['claseEstado'] ?>"><?= $a['estado'] ?></span></td>
                        <td><small><?= $a['observacion'] ?></small></td>
                        <td>
                            <?php if ($a['activa']): ?>
                                <a href="index.php?c=asignacion&a=devolucion&id=<?= $a['id_asignacion'] ?>" class="boton boton--rojo boton--chico">Devolución</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
