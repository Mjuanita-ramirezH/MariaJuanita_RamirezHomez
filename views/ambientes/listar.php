<?php
$hayAmbientes = !empty($ambientes);
$total = count($ambientes);
?>

<div class="titulo-fila">
    <h1>Ambientes</h1>
    <a href="index.php?c=ambiente&a=formulario" class="boton">+ Nuevo ambiente</a>
</div>

<section class="tarjeta">
    <p class="texto-suave">Total: <?= $total ?></p>

    <?php if (!$hayAmbientes): ?>
        <p class="texto-suave">Todavía no hay ambientes.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ambientes as $ambiente): ?>
                    <tr>
                        <td><strong><?= $ambiente['id_ambiente'] ?></strong></td>
                        <td><?= htmlspecialchars($ambiente['descripcion'] ?? '—') ?></td>
                        <td>
                            <a href="index.php?c=ambiente&a=formulario&id=<?= $ambiente['id_ambiente'] ?>" class="boton boton--blanco boton--chico">Editar</a>
                            <form method="post" action="index.php?c=ambiente&a=eliminar" style="display:inline">
                                <input type="hidden" name="id_ambiente" value="<?= $ambiente['id_ambiente'] ?>">
                                <button type="submit" class="boton boton--rojo boton--chico confirmar">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
