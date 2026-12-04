<?php
require_once __DIR__ . '/../models/Asignacion.php';

class AsignacionController extends Controller
{
    private $modelo;
    private $motivos = ['Devolución del beneficio', 'Renuncia del aprendiz', 'Retiro del programa', 'Graduación', 'Fin del periodo del beneficio'];

    public function __construct()
    {
        $this->soloCoordinador();
        $this->modelo = new Asignacion();
    }

    public function listar()
    {
        $estado = $_GET['estado'] ?? 'Activa';
        $buscar = trim($_GET['buscar'] ?? '');

        $this->vista('asignaciones/listar', [
            'titulo' => 'Asignaciones',
            'asignaciones' => $this->modelo->listar($estado, $buscar),
            'estado' => $estado,
            'buscar' => $buscar,
        ]);
    }

    public function devolucion()
    {
        $asignacion = $this->modelo->buscar($_GET['id'] ?? 0);
        if (!$asignacion || $asignacion['estado'] !== 'Activa') {
            $this->mensaje('error', 'Solo se puede registrar la devolución de una asignación activa.');
            $this->redirigir('asignacion', 'listar');
        }
        $this->vista('asignaciones/devolucion', [
            'titulo' => 'Registrar devolución',
            'asignacion' => $asignacion,
            'motivos' => $this->motivos,
        ]);
    }

    public function finalizar()
    {
        $id = $_POST['id_asignacion'] ?? 0;
        $fechaFin = trim($_POST['fecha_fin'] ?? '');
        $motivo = $_POST['motivo'] ?? '';
        $detalle = trim($_POST['detalle'] ?? '');

        $asignacion = $this->modelo->buscar($id);
        if (!$asignacion || $asignacion['estado'] !== 'Activa') {
            $this->mensaje('error', 'Solo se puede registrar la devolución de una asignación activa.');
            $this->redirigir('asignacion', 'listar');
        }

        $fecha = DateTime::createFromFormat('Y-m-d', $fechaFin);
        $error = null;
        if (!$fecha || $fecha->format('Y-m-d') !== $fechaFin) {
            $error = 'Escriba la fecha de la devolución.';
        } elseif ($fechaFin < $asignacion['fecha_inicio']) {
            $error = 'La fecha de devolución no puede ser anterior a la fecha de inicio (' . $asignacion['fecha_inicio'] . ').';
        } elseif (!in_array($motivo, $this->motivos, true)) {
            $error = 'Seleccione el motivo.';
        } elseif (mb_strlen($detalle) > 200) {
            $error = 'La observación puede tener máximo 200 caracteres.';
        }
        if ($error !== null) {
            $this->mensaje('error', $error);
            $this->redirigir('asignacion', 'devolucion', ['id' => $id]);
        }

        $observacion = $detalle === '' ? $motivo : $motivo . ': ' . $detalle;
        $this->modelo->finalizar($id, $fechaFin, $observacion);
        $this->mensaje('exito', 'Devolución registrada. El cupo del beneficio quedó libre.');
        $this->redirigir('asignacion', 'listar');
    }
}
