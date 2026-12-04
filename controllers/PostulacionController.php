<?php
require_once __DIR__ . '/../models/Postulacion.php';
require_once __DIR__ . '/../models/Beneficio.php';

class PostulacionController extends Controller
{
    private $modelo;

    public function __construct()
    {
        $this->soloCoordinador();
        $this->modelo = new Postulacion();
    }

    public function listar()
    {
        $filtros = [
            'estado' => $_GET['estado'] ?? '',
            'beneficio' => $_GET['beneficio'] ?? '',
            'buscar' => trim($_GET['buscar'] ?? ''),
        ];
        $this->vista('postulaciones/listar', [
            'titulo' => 'Postulaciones',
            'postulaciones' => $this->modelo->listar($filtros),
            'estados' => $this->modelo->estados(),
            'beneficios' => (new Beneficio())->listar(),
            'filtros' => $filtros,
        ]);
    }

    public function formulario()
    {
        $postulacion = $this->modelo->buscarDetalle($_GET['id'] ?? 0);
        if (!$postulacion) {
            $this->mensaje('error', 'La postulación no existe.');
            $this->redirigir('postulacion', 'listar');
        }
        $beneficio = (new Beneficio())->buscarConCupos($postulacion['id_benef']);

        $this->vista('postulaciones/formulario', [
            'titulo' => 'Revisar postulación',
            'postulacion' => $postulacion,
            'cuposLibres' => $beneficio['cupos_libres'],
            'otrasPendientes' => $this->modelo->otrasPendientes($postulacion['documento'], $postulacion['id_postulacion']),
        ]);
    }

    public function aprobar()
    {
        $id = $_POST['id_postulacion'] ?? 0;
        $observacion = trim($_POST['observacion'] ?? '');
        $postulacion = $this->validarPendiente($id);

        if ($postulacion['estado_aprendiz'] !== 'En formación') {
            $this->volver($id, 'No se puede aprobar: el aprendiz no está en formación.');
        }
        $beneficio = (new Beneficio())->buscarConCupos($postulacion['id_benef']);
        if ($beneficio['cupos_libres'] <= 0) {
            $this->volver($id, 'No se puede aprobar: el beneficio no tiene cupos libres.');
        }

        $guardado = $this->modelo->aprobar($id, $postulacion['documento'], $observacion === '' ? null : $observacion);
        if (!$guardado) {
            $this->volver($id, 'No se pudo aprobar la postulación. Intente de nuevo.');
        }
        $this->mensaje('exito', 'Postulación ' . $id . ' aprobada. Se creó la asignación del beneficio.');
        $this->redirigir('postulacion', 'listar');
    }

    public function rechazar()
    {
        $id = $_POST['id_postulacion'] ?? 0;
        $observacion = trim($_POST['observacion'] ?? '');
        $this->validarPendiente($id);

        if ($observacion === '') {
            $this->volver($id, 'Para rechazar debe escribir una observación.');
        }
        $this->modelo->rechazar($id, $observacion);
        $this->mensaje('exito', 'Postulación ' . $id . ' rechazada.');
        $this->redirigir('postulacion', 'listar');
    }

    public function pdf()
    {
        $postulacion = $this->modelo->buscarDetalle($_GET['id'] ?? 0);
        $ruta = $postulacion ? realpath(__DIR__ . '/../' . $postulacion['archivo']) : false;
        $carpeta = realpath(__DIR__ . '/../uploads');

        // Solo se entregan archivos que estén dentro de uploads
        if (!$ruta || strpos($ruta, $carpeta) !== 0) {
            http_response_code(404);
            die('El archivo no existe.');
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="postulacion_' . $postulacion['id_postulacion'] . '.pdf"');
        readfile($ruta);
        exit;
    }

    private function validarPendiente($id)
    {
        $postulacion = $this->modelo->buscarDetalle($id);
        if (!$postulacion) {
            $this->mensaje('error', 'La postulación no existe.');
            $this->redirigir('postulacion', 'listar');
        }
        if ($postulacion['estado'] !== 'Pendiente') {
            $this->volver($id, 'Esta postulación ya fue respondida.');
        }
        return $postulacion;
    }

    private function volver($id, $error)
    {
        $this->mensaje('error', $error);
        $this->redirigir('postulacion', 'formulario', ['id' => $id]);
    }
}
