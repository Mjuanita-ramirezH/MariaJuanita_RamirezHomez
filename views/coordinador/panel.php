<?php
$opciones = [
    ['enlace' => 'index.php?c=ambiente&a=listar', 'nombre' => 'Ambientes', 'texto' => 'Crear y editar los salones (ej. 4111).'],
    ['enlace' => 'index.php?c=formacion&a=listar', 'nombre' => 'Formación (CSV)', 'texto' => 'Cargar las fichas y programa desde el archivo CSV.'],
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
