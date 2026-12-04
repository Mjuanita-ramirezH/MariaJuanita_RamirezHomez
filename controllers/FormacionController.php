<?php
require_once __DIR__ . '/../models/Formacion.php';

class FormacionController extends Controller
{
    // Columnas que debe tener el CSV, en el mismo orden de la tabla formacion
    private $columnas = ['ficha_forma', 'nom_forma', 'id_nivel_forma', 'jornada_forma', 'id_ambiente'];
    private $jornadas = ['Mañana', 'Tarde', 'Noche', 'Mixta'];
    private $modelo;

    public function __construct()
    {
        $this->soloCoordinador();
        $this->modelo = new Formacion();
    }

    public function listar()
    {
        $resultado = $_SESSION['resultado_csv'] ?? null;
        unset($_SESSION['resultado_csv']);

        $this->vista('formacion/cargar', [
            'titulo' => 'Formación (CSV)',
            'fichas' => $this->modelo->listar(),
            'resultado' => $resultado,
            'columnas' => $this->columnas,
        ]);
    }

    public function cargar()
    {
        if (empty($_FILES['archivo']['tmp_name']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
            $this->mensaje('error', 'Seleccione un archivo CSV.');
            $this->redirigir('formacion', 'listar');
        }
        $extension = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
        if ($extension !== 'csv') {
            $this->mensaje('error', 'El archivo debe ser .csv');
            $this->redirigir('formacion', 'listar');
        }

        $archivo = fopen($_FILES['archivo']['tmp_name'], 'r');

        // Excel en español guarda con punto y coma; se acepta ese separador o la coma
        // Si Excel guardó el archivo en ANSI se pasa a UTF-8 para no dañar la ñ y las tildes
        $contenido = file_get_contents($_FILES['archivo']['tmp_name']);
        if (!mb_check_encoding($contenido, 'UTF-8')) {
            fclose($archivo);
            $archivo = fopen('php://temp', 'r+');
            fwrite($archivo, mb_convert_encoding($contenido, 'UTF-8', 'Windows-1252'));
            rewind($archivo);
        }

        $primeraLinea = fgets($archivo);
        $separador = substr_count($primeraLinea, ';') > substr_count($primeraLinea, ',') ? ';' : ',';
        $primeraLinea = preg_replace('/^\xEF\xBB\xBF/', '', $primeraLinea);
        $encabezado = array_map(fn($columna) => strtolower(trim($columna)), str_getcsv($primeraLinea, $separador));

        if ($encabezado !== $this->columnas) {
            fclose($archivo);
            $this->mensaje('error', 'El encabezado debe ser: ' . implode($separador, $this->columnas));
            $this->redirigir('formacion', 'listar');
        }

        $cargadas = 0;
        $rechazadas = [];
        $numeroFila = 1;

        while (($datos = fgetcsv($archivo, 0, $separador)) !== false) {
            $numeroFila++;
            if (count($datos) === 1 && trim($datos[0]) === '') {
                continue;
            }
            if (count($datos) !== count($this->columnas)) {
                $rechazadas[] = ['fila' => $numeroFila, 'ficha' => $datos[0] ?? '', 'motivo' => 'No tiene 5 columnas'];
                continue;
            }

            $fila = array_combine($this->columnas, array_map('trim', $datos));
            $error = $this->validarFila($fila);

            if ($error !== null) {
                $rechazadas[] = ['fila' => $numeroFila, 'ficha' => $fila['ficha_forma'], 'motivo' => $error];
                continue;
            }

            $this->modelo->crear($fila);
            $cargadas++;
        }
        fclose($archivo);

        $_SESSION['resultado_csv'] = ['cargadas' => $cargadas, 'rechazadas' => $rechazadas];
        $tipo = $cargadas > 0 ? 'exito' : 'error';
        $this->mensaje($tipo, "Carga terminada: $cargadas fichas cargadas y " . count($rechazadas) . ' rechazadas.');
        $this->redirigir('formacion', 'listar');
    }

    private function validarFila($fila)
    {
        if (!ctype_digit($fila['ficha_forma'])) {
            return 'La ficha debe tener solo números';
        }
        if ($fila['nom_forma'] === '') {
            return 'Falta el nombre del programa';
        }
        if (!ctype_digit($fila['id_nivel_forma']) || !$this->modelo->existeNivel($fila['id_nivel_forma'])) {
            return 'El nivel de formación no existe';
        }
        if (!in_array($fila['jornada_forma'], $this->jornadas, true)) {
            return 'Jornada no válida (Mañana, Tarde, Noche o Mixta)';
        }
        if (!ctype_digit($fila['id_ambiente']) || !$this->modelo->existeAmbiente($fila['id_ambiente'])) {
            return 'El ambiente no existe; créelo primero';
        }
        if ($this->modelo->existe($fila['ficha_forma'])) {
            return 'La ficha ya está registrada';
        }
        return null;
    }
}
