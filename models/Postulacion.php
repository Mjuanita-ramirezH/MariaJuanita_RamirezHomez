<?php
class Postulacion
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    public function tienePendiente($documento, $idBeneficio)
    {
        $sql = "SELECT 1 FROM postulacion p
                INNER JOIN estado_postulacion e ON e.id_estado_postulacion = p.id_estado_postulacion
                WHERE p.documento = :documento AND p.id_benef = :beneficio AND e.nombre = 'Pendiente'";
        $consulta = $this->db->prepare($sql);
        $consulta->execute([':documento' => $documento, ':beneficio' => $idBeneficio]);
        return (bool) $consulta->fetchColumn();
    }

    public function crear($documento, $idBeneficio, $archivo)
    {
        $sql = "INSERT INTO postulacion (documento, id_benef, archivo, id_estado_postulacion)
                VALUES (:documento, :beneficio, :archivo,
                        (SELECT id_estado_postulacion FROM estado_postulacion WHERE nombre = 'Pendiente'))";
        $consulta = $this->db->prepare($sql);
        $consulta->execute([':documento' => $documento, ':beneficio' => $idBeneficio, ':archivo' => $archivo]);
        return $this->db->lastInsertId();
    }

    public function buscarRadicado($id)
    {
        $sql = "SELECT p.id_postulacion, p.fecha_postulacion, u.documento, u.nombres_aprendiz,
                       b.beneficio, e.nombre AS estado
                FROM postulacion p
                INNER JOIN usuario u ON u.documento = p.documento
                INNER JOIN beneficio b ON b.id_benef = p.id_benef
                INNER JOIN estado_postulacion e ON e.id_estado_postulacion = p.id_estado_postulacion
                WHERE p.id_postulacion = :id";
        $consulta = $this->db->prepare($sql);
        $consulta->execute([':id' => $id]);
        return $consulta->fetch();
    }

    public function estados()
    {
        return $this->db->query("SELECT id_estado_postulacion AS id, nombre FROM estado_postulacion ORDER BY id_estado_postulacion")->fetchAll();
    }

    public function listar($filtros)
    {
        $sql = "SELECT p.id_postulacion, p.fecha_postulacion, p.documento, u.nombres_aprendiz, u.ficha,
                       b.beneficio, e.nombre AS estado
                FROM postulacion p
                INNER JOIN usuario u ON u.documento = p.documento
                INNER JOIN beneficio b ON b.id_benef = p.id_benef
                INNER JOIN estado_postulacion e ON e.id_estado_postulacion = p.id_estado_postulacion
                WHERE 1 = 1";
        $parametros = [];

        if ($filtros['estado'] !== '') {
            $sql .= " AND p.id_estado_postulacion = :estado";
            $parametros[':estado'] = $filtros['estado'];
        }
        if ($filtros['beneficio'] !== '') {
            $sql .= " AND p.id_benef = :beneficio";
            $parametros[':beneficio'] = $filtros['beneficio'];
        }
        if ($filtros['buscar'] !== '') {
            $sql .= " AND (p.documento LIKE :buscar OR p.id_postulacion = :radicado OR u.nombres_aprendiz LIKE :nombre)";
            $parametros[':buscar'] = '%' . $filtros['buscar'] . '%';
            $parametros[':radicado'] = ctype_digit($filtros['buscar']) ? $filtros['buscar'] : 0;
            $parametros[':nombre'] = '%' . $filtros['buscar'] . '%';
        }
        $sql .= " ORDER BY e.nombre = 'Pendiente' DESC, p.fecha_postulacion DESC";

        $consulta = $this->db->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    public function buscarDetalle($id)
    {
        $sql = "SELECT p.*, e.nombre AS estado,
                       u.nombres_aprendiz, u.correo_apre, u.tel_apre, u.ficha, ea.nombre AS estado_aprendiz,
                       f.nom_forma, b.beneficio, b.condiciones, b.cupos_benef, b.valor_benf
                FROM postulacion p
                INNER JOIN estado_postulacion e ON e.id_estado_postulacion = p.id_estado_postulacion
                INNER JOIN usuario u ON u.documento = p.documento
                LEFT JOIN estado_aprendiz ea ON ea.id_estado_apre = u.estado_apre
                LEFT JOIN formacion f ON f.ficha_forma = u.ficha
                INNER JOIN beneficio b ON b.id_benef = p.id_benef
                WHERE p.id_postulacion = :id";
        $consulta = $this->db->prepare($sql);
        $consulta->execute([':id' => $id]);
        return $consulta->fetch();
    }

    public function otrasPendientes($documento, $id)
    {
        $sql = "SELECT COUNT(*) FROM postulacion p
                INNER JOIN estado_postulacion e ON e.id_estado_postulacion = p.id_estado_postulacion
                WHERE p.documento = :documento AND p.id_postulacion <> :id AND e.nombre = 'Pendiente'";
        $consulta = $this->db->prepare($sql);
        $consulta->execute([':documento' => $documento, ':id' => $id]);
        return (int) $consulta->fetchColumn();
    }

    public function rechazar($id, $observacion)
    {
        $sql = "UPDATE postulacion
                SET id_estado_postulacion = (SELECT id_estado_postulacion FROM estado_postulacion WHERE nombre = 'Rechazada'),
                    fecha_respuesta = NOW(), observacion = :observacion
                WHERE id_postulacion = :id";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute([':id' => $id, ':observacion' => $observacion]);
    }

    public function aprobar($id, $documento, $observacion)
    {
        // Todo se guarda junto o no se guarda nada
        $this->db->beginTransaction();
        try {
            $sql = "UPDATE postulacion
                    SET id_estado_postulacion = (SELECT id_estado_postulacion FROM estado_postulacion WHERE nombre = 'Aprobada'),
                        fecha_respuesta = NOW(), observacion = :observacion
                    WHERE id_postulacion = :id";
            $this->db->prepare($sql)->execute([':id' => $id, ':observacion' => $observacion]);

            // Las otras postulaciones pendientes del aprendiz quedan anuladas
            $sql = "UPDATE postulacion
                    SET id_estado_postulacion = (SELECT id_estado_postulacion FROM estado_postulacion WHERE nombre = 'Anulada'),
                        fecha_respuesta = NOW(), observacion = 'Se aprobó otro beneficio'
                    WHERE documento = :documento AND id_postulacion <> :id
                      AND id_estado_postulacion = (SELECT id_estado_postulacion FROM estado_postulacion WHERE nombre = 'Pendiente')";
            $this->db->prepare($sql)->execute([':documento' => $documento, ':id' => $id]);

            // Si ya tenía un beneficio activo, ese termina hoy
            $sql = "UPDATE asignacion a
                    INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                    SET a.id_estado_asignacion = (SELECT id_estado_asignacion FROM estado_asignacion WHERE nombre = 'Finalizada'),
                        a.fecha_fin = CURDATE(), a.observacion = 'Se aprobó otro beneficio'
                    WHERE p.documento = :documento
                      AND a.id_estado_asignacion = (SELECT id_estado_asignacion FROM estado_asignacion WHERE nombre = 'Activa')";
            $this->db->prepare($sql)->execute([':documento' => $documento]);

            $sql = "INSERT INTO asignacion (id_postulacion, fecha_inicio, id_estado_asignacion)
                    VALUES (:id, CURDATE(), (SELECT id_estado_asignacion FROM estado_asignacion WHERE nombre = 'Activa'))";
            $this->db->prepare($sql)->execute([':id' => $id]);

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
