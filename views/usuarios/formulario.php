<?php
$tituloFormulario = $editando ? 'Editar usuario' : 'Nuevo usuario';
$bloqueoDocumento = $editando ? 'readonly' : 'required';
$ayudaClave = $editando ? '(déjela vacía para no cambiarla)' : '';

$documento = htmlspecialchars($usuario['documento'] ?? '');
$nombre = htmlspecialchars($usuario['nombres_aprendiz'] ?? '');
$correo = htmlspecialchars($usuario['correo_apre'] ?? '');
$telefono = htmlspecialchars($usuario['tel_apre'] ?? '');

// Marca como "selected" la opción que tiene guardada el usuario
$marcar = function ($lista, $campo) use ($usuario) {
    foreach ($lista as $i => $opcion) {
        $lista[$i]['seleccionado'] = (string) ($usuario[$campo] ?? '') === (string) $opcion['id'] ? 'selected' : '';
        $lista[$i]['nombre'] = htmlspecialchars($opcion['nombre']);
    }
    return $lista;
};
$roles = $marcar($roles, 'id_rol');
$tipos = $marcar($tipos, 'id_tipo_documento');
$fichas = $marcar($fichas, 'ficha');
$estados = $marcar($estados, 'estado_apre');
?>

<h1><?= $tituloFormulario ?></h1>

<form method="post" action="index.php?c=usuario&a=guardar" class="tarjeta">
    <?php if ($editando): ?>
        <input type="hidden" name="editar" value="1">
    <?php endif; ?>

    <div class="formulario">
        <div class="campo">
            <label for="id_rol">Rol</label>
            <select id="id_rol" name="id_rol" required data-coordinador="<?= $idCoordinador ?>">
                <option value="">Seleccione...</option>
                <?php foreach ($roles as $rol): ?>
                    <option value="<?= $rol['id'] ?>" <?= $rol['seleccionado'] ?>><?= $rol['nombre'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="id_tipo_documento">Tipo de documento</label>
            <select id="id_tipo_documento" name="id_tipo_documento" required>
                <option value="">Seleccione...</option>
                <?php foreach ($tipos as $tipo): ?>
                    <option value="<?= $tipo['id'] ?>" <?= $tipo['seleccionado'] ?>><?= $tipo['nombre'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="documento">Número de documento</label>
            <input type="text" id="documento" name="documento" inputmode="numeric" maxlength="10" placeholder="Solo números" value="<?= $documento ?>" <?= $bloqueoDocumento ?>>
        </div>
        <div class="campo">
            <label for="nombres_aprendiz">Nombre completo</label>
            <input type="text" id="nombres_aprendiz" name="nombres_aprendiz" maxlength="100" required value="<?= $nombre ?>">
        </div>
        <div class="campo">
            <label for="correo_apre">Correo</label>
            <input type="email" id="correo_apre" name="correo_apre" maxlength="100" value="<?= $correo ?>">
        </div>
        <div class="campo">
            <label for="tel_apre">Teléfono</label>
            <input type="text" id="tel_apre" name="tel_apre" inputmode="numeric" maxlength="15" value="<?= $telefono ?>">
        </div>

        <div class="campo solo-aprendiz">
            <label for="ficha">Ficha</label>
            <select id="ficha" name="ficha">
                <option value="">Seleccione...</option>
                <?php foreach ($fichas as $ficha): ?>
                    <option value="<?= $ficha['id'] ?>" <?= $ficha['seleccionado'] ?>><?= $ficha['nombre'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo solo-aprendiz">
            <label for="estado_apre">Estado del aprendiz</label>
            <select id="estado_apre" name="estado_apre">
                <option value="">Seleccione...</option>
                <?php foreach ($estados as $estado): ?>
                    <option value="<?= $estado['id'] ?>" <?= $estado['seleccionado'] ?>><?= $estado['nombre'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo solo-coordinador">
            <label for="contrasena">Contraseña <?= $ayudaClave ?></label>
            <input type="password" id="contrasena" name="contrasena" minlength="8" autocomplete="new-password">
        </div>
    </div>

    <div class="acciones">
        <a href="index.php?c=usuario&a=listar" class="boton boton--blanco">Cancelar</a>
        <button type="submit" class="boton">Guardar</button>
    </div>
</form>
