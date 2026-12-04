<?php
$editando = $ambiente !== null;
$tituloFormulario = $editando ? 'Editar ambiente' : 'Nuevo ambiente';
$numero = $ambiente['id_ambiente'] ?? '';
$descripcion = htmlspecialchars($ambiente['descripcion'] ?? '');
$bloqueo = $editando ? 'readonly' : 'required';
?>

<h1><?= $tituloFormulario ?></h1>

<form method="post" action="index.php?c=ambiente&a=guardar" class="tarjeta">
    <?php if ($editando): ?>
        <input type="hidden" name="editar" value="1">
    <?php endif; ?>

    <div class="formulario">
        <div class="campo">
            <label for="id_ambiente">Número del ambiente</label>
            <input type="text" id="id_ambiente" name="id_ambiente" inputmode="numeric" placeholder="Ej: 4111" value="<?= $numero ?>" <?= $bloqueo ?>>
            <small class="texto-suave">Bloque, piso y salón. Ej: 4111 = bloque 4, piso 1, salón 11.</small>
        </div>
        <div class="campo">
            <label for="descripcion">Descripción (opcional)</label>
            <input type="text" id="descripcion" name="descripcion" maxlength="100" placeholder="Ej: Laboratorio de software" value="<?= $descripcion ?>">
        </div>
    </div>

    <div class="acciones">
        <a href="index.php?c=ambiente&a=listar" class="boton boton--blanco">Cancelar</a>
        <button type="submit" class="boton">Guardar</button>
    </div>
</form>
