<?php
require_once __DIR__ . '/../models/Beneficio.php';

class InicioController extends Controller
{
    public function index()
    {
        $this->vista('inicio/index', [
            'titulo' => 'Inicio',
            'beneficios' => (new Beneficio())->listarVisibles(),
        ]);
    }
}
