<?php
$coordinador = $_SESSION['coordinador'] ?? null;
$tituloPagina = htmlspecialchars($titulo ?? 'Inicio');
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);

$pestanas = [
    'index.php?c=panel' => 'Inicio',
    'index.php?c=ambiente&a=listar' => 'Ambientes',
    'index.php?c=formacion&a=listar' => 'Formación (CSV)',
    'index.php?c=usuario&a=listar' => 'Usuarios',
    'index.php?c=beneficio&a=listar' => 'Beneficios',
    'index.php?c=postulacion&a=listar' => 'Postulaciones',
    'index.php?c=asignacion&a=listar' => 'Asignaciones',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloPagina ?> · Bienestar SENA</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="encabezado">
    <div class="contenedor encabezado__fila">
        <a href="index.php" class="logo">
            <span class="logo__icono">★</span>
            <span><strong>Bienestar SENA</strong><small>Beneficios al aprendiz</small></span>
        </a>
        <nav class="menu">
            <?php if ($coordinador): ?>
                <span class="etiqueta">Coordinador(a): <?= htmlspecialchars($coordinador['nombre']) ?></span>
                <a href="index.php?c=auth&a=salir" class="menu__salir">Cerrar sesión</a>
            <?php else: ?>
                <a href="index.php">Beneficios</a>
                <a href="index.php?c=auth&a=login" class="menu__boton">Ingreso Bienestar</a>
            <?php endif; ?>
        </nav>
    </div>
    <?php if ($coordinador): ?>
        <nav class="contenedor pestanas">
            <?php foreach ($pestanas as $enlace => $nombre): ?>
                <a href="<?= $enlace ?>"><?= $nombre ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
</header>

<main class="contenedor contenido">
    <?php if ($mensaje): ?>
        <div class="alerta alerta--<?= $mensaje['tipo'] ?>"><?= htmlspecialchars($mensaje['texto']) ?></div>
    <?php endif; ?>
