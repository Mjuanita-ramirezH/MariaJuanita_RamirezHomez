<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Catalogo.php';

class UsuarioController extends Controller
{
    private $modelo;
    private $catalogo;

    public function __construct()
    {
        $this->soloCoordinador();
        $this->modelo = new Usuario();
        $this->catalogo = new Catalogo();
    }

    public function listar()
    {
        $idRol = isset($_GET['rol']) && ctype_digit($_GET['rol']) ? (int) $_GET['rol'] : null;
        $buscar = trim($_GET['buscar'] ?? '');

        $this->vista('usuarios/listar', [
            'titulo' => 'Usuarios',
            'usuarios' => $this->modelo->listar($idRol, $buscar),
            'roles' => $this->catalogo->roles(),
            'idRol' => $idRol,
            'buscar' => $buscar,
        ]);
    }

    public function formulario()
    {
        $usuario = null;
        if (isset($_GET['documento'])) {
            $usuario = $this->modelo->buscar($_GET['documento']);
            if (!$usuario) {
                $this->mensaje('error', 'El usuario no existe.');
                $this->redirigir('usuario', 'listar');
            }
        }
        // Si hubo un error se muestran otra vez los datos que había escrito
        $anterior = $_SESSION['formulario_anterior'] ?? null;
        unset($_SESSION['formulario_anterior']);

        $this->vista('usuarios/formulario', [
            'titulo' => $usuario ? 'Editar usuario' : 'Nuevo usuario',
            'usuario' => $anterior ?? $usuario,
            'editando' => $usuario !== null,
            'roles' => $this->catalogo->roles(),
            'tipos' => $this->catalogo->tiposDocumento(),
            'estados' => $this->catalogo->estadosAprendiz(),
            'fichas' => $this->catalogo->fichas(),
            'idCoordinador' => $this->catalogo->idRol('Coordinador'),
        ]);
    }

    public function guardar()
    {
        $editando = isset($_POST['editar']);
        $datos = [
            'documento' => trim($_POST['documento'] ?? ''),
            'id_tipo_documento' => trim($_POST['id_tipo_documento'] ?? ''),
            'nombres_aprendiz' => trim($_POST['nombres_aprendiz'] ?? ''),
            'correo_apre' => trim($_POST['correo_apre'] ?? ''),
            'tel_apre' => trim($_POST['tel_apre'] ?? ''),
            'id_rol' => trim($_POST['id_rol'] ?? ''),
            'estado_apre' => trim($_POST['estado_apre'] ?? ''),
            'ficha' => trim($_POST['ficha'] ?? ''),
            'contrasena' => $_POST['contrasena'] ?? '',
        ];

        $error = $this->validar($datos, $editando);
        if ($error !== null) {
            unset($datos['contrasena']);
            $_SESSION['formulario_anterior'] = $datos;
            $this->mensaje('error', $error);
            $this->redirigir('usuario', 'formulario', $editando ? ['documento' => $datos['documento']] : []);
        }

        $esCoordinador = (int) $datos['id_rol'] === $this->catalogo->idRol('Coordinador');
        $datos['correo_apre'] = $datos['correo_apre'] === '' ? null : $datos['correo_apre'];
        $datos['tel_apre'] = $datos['tel_apre'] === '' ? null : $datos['tel_apre'];

        if ($esCoordinador) {
            $datos['estado_apre'] = null;
            $datos['ficha'] = null;
            $datos['contrasena'] = $datos['contrasena'] === '' ? null : password_hash($datos['contrasena'], PASSWORD_DEFAULT);
        } else {
            $datos['contrasena'] = null;
        }

        if ($editando) {
            $this->modelo->actualizar($datos);
            if (!$esCoordinador) {
                $this->modelo->quitarContrasena($datos['documento']);
            }
            $this->mensaje('exito', 'Usuario actualizado.');
        } else {
            $this->modelo->crear($datos);
            $this->mensaje('exito', 'Usuario ' . $datos['nombres_aprendiz'] . ' creado.');
        }
        $this->redirigir('usuario', 'listar');
    }

    public function eliminar()
    {
        $documento = $_POST['documento'] ?? 0;

        if ((string) $documento === (string) $_SESSION['coordinador']['documento']) {
            $this->mensaje('error', 'No puede eliminar su propio usuario.');
            $this->redirigir('usuario', 'listar');
        }
        try {
            $this->modelo->eliminar($documento);
            $this->mensaje('exito', 'Usuario eliminado.');
        } catch (PDOException $e) {
            $this->mensaje('error', 'No se puede eliminar: el usuario tiene postulaciones registradas. Puede cambiar su estado a Retirado.');
        }
        $this->redirigir('usuario', 'listar');
    }

    private function validar($d, $editando)
    {
        if (!ctype_digit($d['documento']) || strlen($d['documento']) < 6 || strlen($d['documento']) > 10 || (int) $d['documento'] > 4294967295) {
            return 'El documento debe tener entre 6 y 10 números.';
        }
        if (!$editando && $this->modelo->buscar($d['documento'])) {
            return 'Ya existe un usuario con el documento ' . $d['documento'] . '.';
        }
        if (!ctype_digit($d['id_tipo_documento']) || !$this->catalogo->existe('tipo_documento', $d['id_tipo_documento'])) {
            return 'Seleccione el tipo de documento.';
        }
        if ($d['nombres_aprendiz'] === '' || mb_strlen($d['nombres_aprendiz']) > 100) {
            return 'Escriba el nombre completo (máximo 100 caracteres).';
        }
        if (!ctype_digit($d['id_rol']) || !$this->catalogo->existe('rol', $d['id_rol'])) {
            return 'Seleccione el rol.';
        }
        if ($d['correo_apre'] !== '' && !filter_var($d['correo_apre'], FILTER_VALIDATE_EMAIL)) {
            return 'El correo no es válido.';
        }
        if ($d['tel_apre'] !== '' && !preg_match('/^[0-9]{7,15}$/', $d['tel_apre'])) {
            return 'El teléfono debe tener entre 7 y 15 números.';
        }

        $esCoordinador = (int) $d['id_rol'] === $this->catalogo->idRol('Coordinador');

        if ($esCoordinador) {
            if (!$editando && $d['contrasena'] === '') {
                return 'El coordinador necesita una contraseña.';
            }
            if ($d['contrasena'] !== '' && strlen($d['contrasena']) < 8) {
                return 'La contraseña debe tener mínimo 8 caracteres.';
            }
        } else {
            if ($d['correo_apre'] === '' || $d['tel_apre'] === '') {
                return 'El aprendiz necesita correo y teléfono.';
            }
            if (!ctype_digit($d['ficha']) || !$this->catalogo->existe('formacion', $d['ficha'])) {
                return 'Seleccione la ficha del aprendiz.';
            }
            if (!ctype_digit($d['estado_apre']) || !$this->catalogo->existe('estado_aprendiz', $d['estado_apre'])) {
                return 'Seleccione el estado del aprendiz.';
            }
        }
        return null;
    }
}
