<?php
require_once __DIR__ . '/../models/Beneficio.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Postulacion.php';

class SolicitudController extends Controller
{
    private $tamanoMaximo = 5 * 1024 * 1024; // 5 MB

    public function registrar()
    {
        $beneficio = (new Beneficio())->buscarVisible($_GET['id'] ?? 0);
        if (!$beneficio) {
            $this->mensaje('error', 'El beneficio no está disponible para postularse.');
            $this->redirigir('inicio');
        }

        $documento = $_SESSION['documento_anterior'] ?? '';
        unset($_SESSION['documento_anterior']);

        $this->vista('solicitudes/registrar', [
            'titulo' => 'Postularme',
            'beneficio' => $beneficio,
            'documento' => $documento,
        ]);
    }

    public function guardar()
    {
        $idBeneficio = $_POST['id_benef'] ?? 0;
        $documento = trim($_POST['documento'] ?? '');

        $error = $this->validar($documento, $idBeneficio);
        if ($error !== null) {
            $_SESSION['documento_anterior'] = $documento;
            $this->mensaje('error', $error);
            $this->redirigir('solicitud', 'registrar', ['id' => $idBeneficio]);
        }

        // Nombre único para el PDF: documento + fecha y hora + código al azar
        $nombreArchivo = $documento . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.pdf';
        move_uploaded_file($_FILES['archivo']['tmp_name'], __DIR__ . '/../uploads/' . $nombreArchivo);

        $radicado = (new Postulacion())->crear($documento, $idBeneficio, 'uploads/' . $nombreArchivo);

        // Solo quien se postuló puede ver su radicado
        $_SESSION['radicado'] = $radicado;
        $this->redirigir('solicitud', 'radicado');
    }

    public function radicado()
    {
        $postulacion = isset($_SESSION['radicado']) ? (new Postulacion())->buscarRadicado($_SESSION['radicado']) : false;
        if (!$postulacion) {
            $this->redirigir('inicio');
        }
        $this->vista('solicitudes/radicado', [
            'titulo' => 'Postulación enviada',
            'postulacion' => $postulacion,
        ]);
    }

    private function validar($documento, $idBeneficio)
    {
        if (!ctype_digit($documento)) {
            return 'Escriba su número de documento (solo números).';
        }

        $aprendiz = (new Usuario())->buscarAprendiz($documento);
        if (!$aprendiz) {
            return 'No hay un aprendiz registrado con ese documento.';
        }
        if ($aprendiz['estado'] !== 'En formación') {
            return 'Solo se pueden postular aprendices en formación. Su estado es: ' . $aprendiz['estado'] . '.';
        }

        // buscarVisible revisa que esté Abierto, dentro de sus fechas y con cupos libres
        if (!(new Beneficio())->buscarVisible($idBeneficio)) {
            return 'El beneficio ya no está abierto o no tiene cupos.';
        }
        if ((new Postulacion())->tienePendiente($documento, $idBeneficio)) {
            return 'Ya tiene una postulación pendiente a este beneficio.';
        }

        $archivo = $_FILES['archivo'] ?? null;
        if (!$archivo || $archivo['error'] !== UPLOAD_ERR_OK) {
            return 'Adjunte su PDF con los documentos.';
        }
        if ($archivo['size'] > $this->tamanoMaximo) {
            return 'El PDF no puede pesar más de 5 MB.';
        }
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $tipo = mime_content_type($archivo['tmp_name']);
        if ($extension !== 'pdf' || $tipo !== 'application/pdf') {
            return 'El archivo debe ser un PDF.';
        }
        return null;
    }
}
