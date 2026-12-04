<?php
require_once __DIR__ . '/../models/Beneficio.php';
require_once __DIR__ . '/../models/Catalogo.php';

class BeneficioController extends Controller
{
    private $modelo;
    private $catalogo;

    public function __construct()
    {
        $this->soloCoordinador();
        $this->modelo = new Beneficio();
        $this->catalogo = new Catalogo();
    }

    public function listar()
    {
        $this->vista('beneficios/listar', [
            'titulo' => 'Beneficios',
            'beneficios' => $this->modelo->listar(),
        ]);
    }

    public function formulario()
    {
        $beneficio = null;
        if (isset($_GET['id'])) {
            $beneficio = $this->modelo->buscar($_GET['id']);
            if (!$beneficio) {
                $this->mensaje('error', 'El beneficio no existe.');
                $this->redirigir('beneficio', 'listar');
            }
        }
        $anterior = $_SESSION['formulario_anterior'] ?? null;
        unset($_SESSION['formulario_anterior']);

        $this->vista('beneficios/formulario', [
            'titulo' => $beneficio ? 'Editar beneficio' : 'Nuevo beneficio',
            'beneficio' => $anterior ?? $beneficio,
            'id' => $beneficio['id_benef'] ?? null,
            'estados' => $this->catalogo->estadosBeneficio(),
        ]);
    }

    public function guardar()
    {
        $id = isset($_POST['id_benef']) && ctype_digit($_POST['id_benef']) ? (int) $_POST['id_benef'] : null;
        $datos = [
            'beneficio' => trim($_POST['beneficio'] ?? ''),
            'estado_benef' => trim($_POST['estado_benef'] ?? ''),
            'cupos_benef' => trim($_POST['cupos_benef'] ?? ''),
            'valor_benf' => trim($_POST['valor_benf'] ?? ''),
            'condiciones' => trim($_POST['condiciones'] ?? ''),
            'fecha_inicio' => trim($_POST['fecha_inicio'] ?? ''),
            'fecha_fin' => trim($_POST['fecha_fin'] ?? ''),
        ];

        $error = $this->validar($datos, $id);
        if ($error !== null) {
            $_SESSION['formulario_anterior'] = $datos;
            $this->mensaje('error', $error);
            $this->redirigir('beneficio', 'formulario', $id ? ['id' => $id] : []);
        }

        if ($id) {
            $this->modelo->actualizar($id, $datos);
            $this->mensaje('exito', 'Beneficio actualizado.');
        } else {
            $this->modelo->crear($datos);
            $this->mensaje('exito', 'Beneficio "' . $datos['beneficio'] . '" creado.');
        }
        $this->redirigir('beneficio', 'listar');
    }

    public function eliminar()
    {
        try {
            $this->modelo->eliminar($_POST['id_benef'] ?? 0);
            $this->mensaje('exito', 'Beneficio eliminado.');
        } catch (PDOException $e) {
            $this->mensaje('error', 'No se puede eliminar: ya tiene postulaciones. Puede cambiar su estado a Cerrado.');
        }
        $this->redirigir('beneficio', 'listar');
    }

    private function validar($d, $id)
    {
        if ($d['beneficio'] === '' || mb_strlen($d['beneficio']) > 100) {
            return 'Escriba el nombre del beneficio (máximo 100 caracteres).';
        }
        if (!ctype_digit($d['estado_benef']) || !$this->catalogo->existe('estado_beneficio', $d['estado_benef'])) {
            return 'Seleccione el estado del beneficio.';
        }
        if (!ctype_digit($d['cupos_benef']) || (int) $d['cupos_benef'] < 1) {
            return 'Los cupos deben ser un número mayor que 0.';
        }
        if (!is_numeric($d['valor_benf']) || (float) $d['valor_benf'] < 0) {
            return 'El valor debe ser un número mayor o igual a 0.';
        }
        if (mb_strlen($d['condiciones']) > 500) {
            return 'Las condiciones pueden tener máximo 500 caracteres.';
        }
        if (!$this->fechaValida($d['fecha_inicio']) || !$this->fechaValida($d['fecha_fin'])) {
            return 'Escriba la fecha de inicio y la fecha de fin.';
        }
        if ($d['fecha_fin'] < $d['fecha_inicio']) {
            return 'La fecha de fin no puede ser anterior a la fecha de inicio.';
        }
        if ($id) {
            $activas = $this->modelo->asignacionesActivas($id);
            if ((int) $d['cupos_benef'] < $activas) {
                return 'No puede dejar menos cupos que las asignaciones activas (' . $activas . ').';
            }
        }
        return null;
    }

    private function fechaValida($fecha)
    {
        $f = DateTime::createFromFormat('Y-m-d', $fecha);
        return $f && $f->format('Y-m-d') === $fecha;
    }
}
