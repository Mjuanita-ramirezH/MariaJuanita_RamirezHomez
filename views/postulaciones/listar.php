<?php
$hayPostulaciones = !empty($postulaciones);
$buscar = htmlspecialchars($filtros['buscar']);

foreach ($estados as $i => $estado) {
    $estados[$i]['seleccionado'] = (string) $filtros['estado'] === (string) $estado['id'] ? 'selected' : '';
}
foreach ($beneficios as $i => $b) {
    $beneficios[$i]['nombre'] = htmlspecialchars($b['beneficio']);
    $beneficios[$i]['seleccionado'] = (string) $filtros['beneficio'] === (string) $b['id_benef'] ? 'selected' : '';
}
foreach ($postulaciones as $i => $p) {
    $postulaciones[$i]['fecha'] = date('d/m/Y', strtotime($p['fecha_postulacion']));
    $postulaciones[$i]['nombre'] = htmlspecialchars($p['nombres_aprendiz']);
    $postulaciones[$i]['beneficio'] = htmlspecialchars($p['beneficio']);
    $postulaciones[$i]['claseEstado'] = 'chip--' . strtolower($p['estado']);
    $postulaciones[$i]['boton'] = $p['estado'] === 'Pendiente' ? 'Revisar' : 'Ver';
}
?>

<div class="titulo-fila">
    <h1>Postulaciones</h1>
</div>

<form method="get" action="index.php" class="tarjeta filtros">
    <input type="hidden" name="c" value="postulacion">
    <input type="hidden" name="a" value="listar">
    <div class="campo">
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="">Todos</option>
            <?php foreach ($estados as $estado): ?>
                <option value="<?= $estado['id'] ?>" <?= $estado['seleccionado'] ?>><?= $estado['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="beneficio">Beneficio</label>
        <select id="beneficio" name="beneficio">
            <option value="">Todos</option>
            <?php foreach ($beneficios as $b): ?>
                <option value="<?= $b['id_benef'] ?>" <?= $b['seleccionado'] ?>><?= $b['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="buscar">Documento, nombre o radicado</label>
        <input type="text" id="buscar" name="buscar" value="<?= $buscar ?>" placeholder="Buscar...">
    </div>
    <div class="acciones">
        <a href="index.php?c=postulacion&a=listar" class="boton boton--blanco">Limpiar</a>
        <button type="submit" class="boton boton--azul">Filtrar</button>
    </div>
</form>

<section class="tarjeta">
    <?php if (!$hayPostulaciones): ?>
        <p class="texto-suave">No hay postulaciones con ese filtro.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Radicado</th>
                    <th>Fecha</th>
                    <th>Documento</th>
                    <th>Aprendiz</th>
                    <th>Ficha</th>
                    <th>Beneficio</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($postulaciones as $p): ?>
                    <tr>
                        <td><strong><?= $p['id_postulacion'] ?></strong></td>
                        <td><?= $p['fecha'] ?></td>
                        <td><?= $p['documento'] ?></td>
                        <td><?= $p['nombre'] ?></td>
                        <td><?= $p['ficha'] ?></td>
                        <td><?= $p['beneficio'] ?></td>
                        <td><span class="chip <?= $p['claseEstado'] ?>"><?= $p['estado'] ?></span></td>
                        <td><a href="index.php?c=postulacion&a=formulario&id=<?= $p['id_postulacion'] ?>" class="boton boton--chico"><?= $p['boton'] ?></a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
