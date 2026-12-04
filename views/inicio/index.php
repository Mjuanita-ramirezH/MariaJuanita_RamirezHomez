<?php
$hayBeneficios = !empty($beneficios);

foreach ($beneficios as $i => $b) {
    $beneficios[$i]['nombre'] = htmlspecialchars($b['beneficio']);
    $beneficios[$i]['condiciones'] = htmlspecialchars($b['condiciones'] ?? 'Sin condiciones adicionales');
    $beneficios[$i]['valor'] = '$' . number_format($b['valor_benf'], 0, ',', '.');
    $beneficios[$i]['cierre'] = date('d/m/Y', strtotime($b['fecha_fin']));
}
?>

<section class="hero">
    <div>
        <p class="hero__etiqueta">Convocatoria abierta</p>
        <h1>Tu beneficio, en tres pasos</h1>
        <p>Elige un beneficio, sube tu PDF y Bienestar revisa tu postulación.
            No necesitas crear cuenta: solo tu número de documento.</p>
    </div>
    <ol class="pasos">
        <li><span>1</span> Elige el beneficio</li>
        <li><span>2</span> Escribe tu documento y adjunta tu PDF</li>
        <li><span>3</span> Recibe tu radicado y espera la respuesta</li>
    </ol>
</section>

<h2>Beneficios abiertos</h2>

<?php if (!$hayBeneficios): ?>
    <p class="texto-suave">En este momento no hay beneficios abiertos.</p>
<?php else: ?>
    <div class="tiquetes">
        <?php foreach ($beneficios as $b): ?>
            <article class="tiquete">
                <div class="tiquete__talon">
                    <strong><?= $b['cupos_libres'] ?></strong>
                    <small>cupos de <?= $b['cupos_benef'] ?></small>
                </div>
                <div class="tiquete__cuerpo">
                    <h3><?= $b['nombre'] ?></h3>
                    <p class="tiquete__valor"><?= $b['valor'] ?></p>
                    <p><strong>Condiciones:</strong> <?= $b['condiciones'] ?></p>
                    <p class="texto-suave">Abierto hasta el <?= $b['cierre'] ?></p>
                    <a href="index.php?c=solicitud&a=registrar&id=<?= $b['id_benef'] ?>" class="boton">Postularme →</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
