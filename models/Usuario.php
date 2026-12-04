<?php
class Usuario
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    public function buscarCoordinador($documento)
    {
        $sql = "SELECT u.documento, u.nombres_aprendiz, u.contrasena
                FROM usuario u
                INNER JOIN rol r ON r.id_rol = u.id_rol
                WHERE u.documento = :documento AND r.nombre = 'Coordinador'";
        $consulta = $this->db->prepare($sql);
        $consulta->execute([':documento' => $documento]);
        return $consulta->fetch();
    }

    public function buscarAprendiz($documento)
    {
        $sql = "SELECT u.documento, u.nombres_aprendiz, u.ficha, e.nombre AS estado
                FROM usuario u
                INNER JOIN rol r ON r.id_rol = u.id_rol
                LEFT JOIN estado_aprendiz e ON e.id_estado_apre = u.estado_apre
                WHERE u.documento = :documento AND r.nombre = 'Aprendiz'";
        $consulta = $this->db->prepare($sql);
        $consulta->execute([':documento' => $documento]);
        return $consulta->fetch();
    }

    public function listar($idRol = null, $buscar = '')
    {
        $sql = "SELECT u.documento, u.nombres_aprendiz, u.correo_apre, u.tel_apre, u.ficha,
                       r.nombre AS rol, e.nombre AS estado, f.nom_forma AS programa
                FROM usuario u
                INNER JOIN rol r ON r.id_rol = u.id_rol
                LEFT JOIN estado_aprendiz e ON e.id_estado_apre = u.estado_apre
                LEFT JOIN formacion f ON f.ficha_forma = u.ficha
                WHERE 1 = 1";
        $parametros = [];

        if ($idRol !== null) {
            $sql .= " AND u.id_rol = :rol";
            $parametros[':rol'] = $idRol;
        }
        if ($buscar !== '') {
            $sql .= " AND (u.documento LIKE :buscar OR u.nombres_aprendiz LIKE :buscar2)";
            $parametros[':buscar'] = '%' . $buscar . '%';
            $parametros[':buscar2'] = '%' . $buscar . '%';
        }
        $sql .= " ORDER BY r.nombre, u.nombres_aprendiz";

        $consulta = $this->db->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    public function buscar($documento)
    {
        $consulta = $this->db->prepare("SELECT * FROM usuario WHERE documento = :documento");
        $consulta->execute([':documento' => $documento]);
        return $consulta->fetch();
    }

    public function crear($datos)
    {
        $sql = "INSERT INTO usuario (documento, id_tipo_documento, nombres_aprendiz, correo_apre, tel_apre,
                                     id_rol, estado_apre, ficha, contrasena)
                VALUES (:documento, :tipo, :nombre, :correo, :telefono, :rol, :estado, :ficha, :contrasena)";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute($this->parametros($datos));
    }

    public function actualizar($datos)
    {
        // Si la contraseña viene vacía (null) se deja la que ya tenía
        $sql = "UPDATE usuario SET id_tipo_documento = :tipo, nombres_aprendiz = :nombre, correo_apre = :correo,
                       tel_apre = :telefono, id_rol = :rol, estado_apre = :estado, ficha = :ficha,
                       contrasena = COALESCE(:contrasena, contrasena)
                WHERE documento = :documento";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute($this->parametros($datos));
    }

    public function quitarContrasena($documento)
    {
        $consulta = $this->db->prepare("UPDATE usuario SET contrasena = NULL WHERE documento = :documento");
        return $consulta->execute([':documento' => $documento]);
    }

    public function eliminar($documento)
    {
        $consulta = $this->db->prepare("DELETE FROM usuario WHERE documento = :documento");
        return $consulta->execute([':documento' => $documento]);
    }

    private function parametros($datos)
    {
        return [
            ':documento' => $datos['documento'],
            ':tipo' => $datos['id_tipo_documento'],
            ':nombre' => $datos['nombres_aprendiz'],
            ':correo' => $datos['correo_apre'],
            ':telefono' => $datos['tel_apre'],
            ':rol' => $datos['id_rol'],
            ':estado' => $datos['estado_apre'],
            ':ficha' => $datos['ficha'],
            ':contrasena' => $datos['contrasena'],
        ];
    }
}
