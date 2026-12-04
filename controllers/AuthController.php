<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController extends Controller
{
    public function login()
    {
        if (!empty($_SESSION['coordinador'])) {
            $this->redirigir('panel');
        }
        $this->vista('auth/login', ['titulo' => 'Ingreso Bienestar']);
    }

    public function ingresar()
    {
        $documento = trim($_POST['documento'] ?? '');
        $clave = $_POST['contrasena'] ?? '';

        if ($documento === '' || $clave === '') {
            $this->mensaje('error', 'Escriba su documento y su contraseña.');
            $this->redirigir('auth', 'login');
        }
        if (!ctype_digit($documento)) {
            $this->mensaje('error', 'El documento solo puede tener números.');
            $this->redirigir('auth', 'login');
        }

        $usuario = (new Usuario())->buscarCoordinador($documento);

        // La contraseña está cifrada con password_hash, por eso se compara con password_verify
        if (!$usuario || !password_verify($clave, $usuario['contrasena'] ?? '')) {
            $this->mensaje('error', 'Documento o contraseña incorrectos.');
            $this->redirigir('auth', 'login');
        }

        session_regenerate_id(true);
        $_SESSION['coordinador'] = [
            'documento' => $usuario['documento'],
            'nombre' => $usuario['nombres_aprendiz'],
        ];
        $this->mensaje('exito', 'Bienvenido(a), ' . $usuario['nombres_aprendiz'] . '.');
        $this->redirigir('panel');
    }

    public function salir()
    {
        $_SESSION = [];
        session_destroy();
        session_start();
        $this->mensaje('exito', 'Sesión cerrada.');
        $this->redirigir('auth', 'login');
    }
}
