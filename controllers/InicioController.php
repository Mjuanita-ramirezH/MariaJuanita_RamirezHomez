<?php
class InicioController extends Controller
{
    public function index()
    {
        $this->vista('inicio/index', ['titulo' => 'Inicio']);
    }
}
