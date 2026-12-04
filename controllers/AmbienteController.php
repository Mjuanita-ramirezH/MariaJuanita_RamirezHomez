<?php
require_once __DIR__ . '/../models/Ambiente.php';

class AmbienteController extends Controller
{
    private $modelo;

    public function __construct()
    {
        $this->soloCoordinador();
        $this->modelo = new Ambiente();
    }

    public function listar()
    {
        $this->vista('ambientes/listar', [
            'titulo' => 'Ambientes',
            'ambientes' => $this->modelo->listar(),
        ]);
    }

    public function formulario()
    {
        $ambiente = null;
        if (isset($_GET['id'])) {
            $ambiente = $this->modelo->buscar($_GET['id']);
            if (!$ambiente) {
                $this->mensaje('error', 'El ambiente no existe.');
                $this->redirigir('ambiente', 'listar');
            }
        }
        $this->vista('ambientes/formulario', [
            'titulo' => $ambiente ? 'Editar ambiente' : 'Nuevo ambiente',
            'ambiente' => $ambiente,
        ]);
    }

    public function guardar()
    {
        $id = trim($_POST['id_ambiente'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $descripcion = $descripcion === '' ? null : $descripcion;
        $editando = isset($_POST['editar']);
        $volver = $editando ? ['id' => $id] : [];

        if (!ctype_digit($id) || strlen($id) < 3 || strlen($id) > 6) {
            $this->mensaje('error', 'El número del ambiente debe tener solo números (ej. 4111).');
            $this->redirigir('ambiente', 'formulario', $volver);
        }
        if ($descripcion !== null && mb_strlen($descripcion) > 100) {
            $this->mensaje('error', 'La descripción puede tener máximo 100 caracteres.');
            $this->redirigir('ambiente', 'formulario', $volver);
        }

        if ($editando) {
            $this->modelo->actualizar($id, $descripcion);
            $this->mensaje('exito', 'Ambiente actualizado.');
        } else {
            if ($this->modelo->buscar($id)) {
                $this->mensaje('error', 'El ambiente ' . $id . ' ya existe.');
                $this->redirigir('ambiente', 'formulario');
            }
            $this->modelo->crear($id, $descripcion);
            $this->mensaje('exito', 'Ambiente ' . $id . ' creado.');
        }
        $this->redirigir('ambiente', 'listar');
    }

    public function eliminar()
    {
        try {
            $this->modelo->eliminar($_POST['id_ambiente'] ?? 0);
            $this->mensaje('exito', 'Ambiente eliminado.');
        } catch (PDOException $e) {
            // La llave foránea no deja borrar un ambiente que tiene fichas
            $this->mensaje('error', 'No se puede eliminar: hay fichas asignadas a este ambiente.');
        }
        $this->redirigir('ambiente', 'listar');
    }
}
