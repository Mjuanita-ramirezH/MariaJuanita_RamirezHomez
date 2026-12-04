<?php
session_start();
date_default_timezone_set('America/Bogota');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/Controller.php';

// Solo se pueden cargar los controladores de esta lista
$controladores = [
    'inicio'      => 'InicioController',
    'auth'        => 'AuthController',
    'panel'       => 'PanelController',
    'ambiente'    => 'AmbienteController',
    'formacion'   => 'FormacionController',
    'usuario'     => 'UsuarioController',
    'beneficio'   => 'BeneficioController',
    'solicitud'   => 'SolicitudController',
    'postulacion' => 'PostulacionController',
    'asignacion'  => 'AsignacionController',
];

$c = $_GET['c'] ?? 'inicio';
$a = $_GET['a'] ?? 'index';

if (!isset($controladores[$c])) {
    http_response_code(404);
    die('Página no encontrada.');
}

$clase = $controladores[$c];
require_once __DIR__ . '/controllers/' . $clase . '.php';
$controlador = new $clase();

if (!method_exists($controlador, $a)) {
    http_response_code(404);
    die('Acción no encontrada.');
}

$controlador->$a();
