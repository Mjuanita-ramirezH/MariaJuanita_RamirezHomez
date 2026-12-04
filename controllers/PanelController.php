<?php
class PanelController extends Controller
{
    public function index()
    {
        $this->soloCoordinador();
        $this->vista('coordinador/panel', ['titulo' => 'Panel del coordinador']);
    }
}
