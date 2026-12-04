<?php
$encabezadoCsv = implode(',', $columnas);
$rechazadas = $resultado['rechazadas'] ?? [];
$hayRechazadas = !empty($rechazadas);
$hayFichas = !empty($fichas);
?>

<div class="titulo-fila">
    <h1>Formación: carga por CSV</h1>
</div>

<form method="post" action="index.php?c=formacion&a=cargar" enctype="multipart/form-data" class="tarjeta">
    <p><strong>El archivo debe tener esta primera fila:</strong></p>
    <p><code><?= $encabezadoCsv ?></code></p>
    <p class="texto-suave">
        id_nivel_forma: 1 = Técnico, 2 = Tecnólogo · jornada_forma: Mañana, Tarde, Noche o Mixta ·
        id_ambiente: debe estar creado en <a href="index.php?c=ambiente&a=listar">Ambientes</a>.
    </p>

    <label for="archivo" class="subir-archivo">
        <span class="subir-archivo__icono">⬆</span>
        <span>
            <strong>Seleccionar archivo .csv</strong>
            <small id="nombreArchivo">Ningún archivo seleccionado</small>
        </span>
        <input type="file" id="archivo" name="archivo" accept=".csv" required>
    </label>

    <div class="acciones">
        <button type="submit" class="boton">Cargar archivo</button>
    </div>
</form>

<?php if ($hayRechazadas): ?>
    <section class="tarjeta">
        <h2>Filas rechazadas</h2>
        <table>
            <thead>
                <tr>
                    <th>Fila</th>
                    <th>Ficha</th>
                    <th>Motivo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rechazadas as $rechazada): ?>
                    <tr>
                        <td><?= $rechazada['fila'] ?></td>
                        <td><?= htmlspecialchars($rechazada['ficha']) ?></td>
                        <td class="texto-error"><?= htmlspecialchars($rechazada['motivo']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php endif; ?>

<section class="tarjeta">
    <h2>Fichas registradas</h2>
    <?php if (!$hayFichas): ?>
        <p class="texto-suave">Todavía no hay fichas cargadas.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Ficha</th>
                    <th>Programa</th>
                    <th>Nivel</th>
                    <th>Jornada</th>
                    <th>Ambiente</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fichas as $ficha): ?>
                    <tr>
                        <td><strong><?= $ficha['ficha_forma'] ?></strong></td>
                        <td><?= htmlspecialchars($ficha['nom_forma']) ?></td>
                        <td><span class="chip"><?= htmlspecialchars($ficha['nivel']) ?></span></td>
                        <td><?= htmlspecialchars($ficha['jornada_forma']) ?></td>
                        <td><?= $ficha['id_ambiente'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
