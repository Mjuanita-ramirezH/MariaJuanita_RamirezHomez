<?php
$hayUsuarios = !empty($usuarios);
$buscar = htmlspecialchars($buscar);

foreach ($roles as $i => $rol) {
    $roles[$i]['seleccionado'] = $idRol === (int) $rol['id'] ? 'selected' : '';
}

foreach ($usuarios as $i => $u) {
    $usuarios[$i]['nombre'] = htmlspecialchars($u['nombres_aprendiz']);
    $usuarios[$i]['rol'] = htmlspecialchars($u['rol']);
    $usuarios[$i]['ficha_programa'] = $u['ficha'] ? $u['ficha'] . ' · ' . htmlspecialchars($u['programa']) : '—';
    $usuarios[$i]['correo'] = htmlspecialchars($u['correo_apre'] ?? '—');
    $usuarios[$i]['telefono'] = htmlspecialchars($u['tel_apre'] ?? '—');
    $usuarios[$i]['estado'] = htmlspecialchars($u['estado'] ?? '—');
}
?>

<div class="titulo-fila">
    <h1>Usuarios</h1>
    <a href="index.php?c=usuario&a=formulario" class="boton">+ Nuevo usuario</a>
</div>

<form method="get" action="index.php" class="tarjeta filtros">
    <input type="hidden" name="c" value="usuario">
    <input type="hidden" name="a" value="listar">
    <div class="campo">
        <label for="rol">Rol</label>
        <select id="rol" name="rol">
            <option value="">Todos</option>
            <?php foreach ($roles as $rol): ?>
                <option value="<?= $rol['id'] ?>" <?= $rol['seleccionado'] ?>><?= $rol['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="buscar">Documento o nombre</label>
        <input type="text" id="buscar" name="buscar" value="<?= $buscar ?>" placeholder="Buscar...">
    </div>
    <div class="acciones">
        <a href="index.php?c=usuario&a=listar" class="boton boton--blanco">Limpiar</a>
        <button type="submit" class="boton boton--azul">Filtrar</button>
    </div>
</form>

<section class="tarjeta">
    <?php if (!$hayUsuarios): ?>
        <p class="texto-suave">No hay usuarios con ese filtro.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Nombre</th>
                    <th>Rol</th>
                    <th>Ficha · Programa</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['documento'] ?></td>
                        <td><strong><?= $u['nombre'] ?></strong></td>
                        <td><span class="chip"><?= $u['rol'] ?></span></td>
                        <td><?= $u['ficha_programa'] ?></td>
                        <td><?= $u['correo'] ?></td>
                        <td><?= $u['telefono'] ?></td>
                        <td><?= $u['estado'] ?></td>
                        <td>
                            <a href="index.php?c=usuario&a=formulario&documento=<?= $u['documento'] ?>" class="boton boton--blanco boton--chico">Editar</a>
                            <form method="post" action="index.php?c=usuario&a=eliminar" style="display:inline">
                                <input type="hidden" name="documento" value="<?= $u['documento'] ?>">
                                <button type="submit" class="boton boton--rojo boton--chico confirmar">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
