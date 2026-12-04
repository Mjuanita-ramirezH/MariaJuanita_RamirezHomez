<?php
$hayBeneficios = !empty($beneficios);
$hoy = date('Y-m-d');

foreach ($beneficios as $i => $b) {
    // Se ve en el index si está Abierto y hoy está entre sus fechas
    $visible = $b['estado'] === 'Abierto' && $hoy >= $b['fecha_inicio'] && $hoy <= $b['fecha_fin'];

    $beneficios[$i]['nombre'] = htmlspecialchars($b['beneficio']);
    $beneficios[$i]['condiciones'] = htmlspecialchars($b['condiciones'] ?? '');
    $beneficios[$i]['estado'] = htmlspecialchars($b['estado']);
    $beneficios[$i]['cupos'] = $b['cupos_libres'] . ' de ' . $b['cupos_benef'];
    $beneficios[$i]['valor'] = '$' . number_format($b['valor_benf'], 0, ',', '.');
    $beneficios[$i]['vigencia'] = $b['fecha_inicio'] . ' al ' . $b['fecha_fin'];
    $beneficios[$i]['visible'] = $visible ? 'Sí' : 'No';
}
?>

<div class="titulo-fila">
    <h1>Beneficios</h1>
    <a href="index.php?c=beneficio&a=formulario" class="boton">+ Nuevo beneficio</a>
</div>
<p class="texto-suave">Un beneficio aparece en la página principal si está <strong>Abierto</strong> y la fecha de hoy está entre su fecha de inicio y su fecha de fin.</p>

<section class="tarjeta">
    <?php if (!$hayBeneficios): ?>
        <p class="texto-suave">Todavía no hay beneficios.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Beneficio</th>
                    <th>Estado</th>
                    <th>Cupos libres</th>
                    <th>Valor</th>
                    <th>Vigencia</th>
                    <th>¿Visible hoy?</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($beneficios as $b): ?>
                    <tr>
                        <td><strong><?= $b['nombre'] ?></strong><br><small class="texto-suave"><?= $b['condiciones'] ?></small></td>
                        <td><span class="chip"><?= $b['estado'] ?></span></td>
                        <td><?= $b['cupos'] ?></td>
                        <td><?= $b['valor'] ?></td>
                        <td><?= $b['vigencia'] ?></td>
                        <td><?= $b['visible'] ?></td>
                        <td>
                            <a href="index.php?c=beneficio&a=formulario&id=<?= $b['id_benef'] ?>" class="boton boton--blanco boton--chico">Editar</a>
                            <form method="post" action="index.php?c=beneficio&a=eliminar" style="display:inline">
                                <input type="hidden" name="id_benef" value="<?= $b['id_benef'] ?>">
                                <button type="submit" class="boton boton--rojo boton--chico confirmar">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
