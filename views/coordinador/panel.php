<?php
$opciones = [
    ['enlace' => 'index.php?c=ambiente&a=listar', 'nombre' => 'Ambientes', 'texto' => 'Crear y editar los salones (ej. 4111).'],
    ['enlace' => 'index.php?c=formacion&a=listar', 'nombre' => 'Formación (CSV)', 'texto' => 'Cargar las fichas y programa desde el archivo CSV.'],
    ['enlace' => 'index.php?c=usuario&a=listar', 'nombre' => 'Usuarios', 'texto' => 'Crear aprendices y coordinadores.'],
    ['enlace' => 'index.php?c=beneficio&a=listar', 'nombre' => 'Beneficios', 'texto' => 'Crear beneficios con sus cupos, valor y fechas.'],
];
?>

<div class="titulo-fila">
    <h1>Panel del coordinador</h1>
</div>

<div class="formulario">
    <?php foreach ($opciones as $opcion): ?>
        <a class="tarjeta" href="<?= $opcion['enlace'] ?>">
            <h2><?= $opcion['nombre'] ?></h2>
            <p class="texto-suave"><?= $opcion['texto'] ?></p>
        </a>
    <?php endforeach; ?>
</div>
