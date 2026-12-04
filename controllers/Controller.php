<?php
class Controller
{
    protected function vista($vista, $datos = [])
    {
        extract($datos);
        require __DIR__ . '/../views/menus/header.php';
        require __DIR__ . '/../views/' . $vista . '.php';
        require __DIR__ . '/../views/menus/footer.php';
    }

    protected function redirigir($controlador, $accion = 'index', $extra = [])
    {
        $url = 'index.php?c=' . $controlador . '&a=' . $accion;
        foreach ($extra as $clave => $valor) {
            $url .= '&' . urlencode($clave) . '=' . urlencode($valor);
        }
        header('Location: ' . $url);
        exit;
    }

    protected function mensaje($tipo, $texto)
    {
        $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    protected function soloCoordinador()
    {
        if (empty($_SESSION['coordinador'])) {
            $this->mensaje('error', 'Debe iniciar sesión para entrar a esta página.');
            $this->redirigir('auth', 'login');
        }
    }
}
