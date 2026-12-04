<?php
class Asignacion
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    public function listar($estado, $buscar)
    {
        $sql = "SELECT a.id_asignacion, a.fecha_inicio, a.fecha_fin, a.observacion, ea.nombre AS estado,
                       p.id_postulacion, p.documento, u.nombres_aprendiz, u.ficha, b.beneficio, b.valor_benf
                FROM asignacion a
                INNER JOIN estado_asignacion ea ON ea.id_estado_asignacion = a.id_estado_asignacion
                INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                INNER JOIN usuario u ON u.documento = p.documento
                INNER JOIN beneficio b ON b.id_benef = p.id_benef
                WHERE 1 = 1";
        $parametros = [];

        if ($estado !== '') {
            $sql .= " AND ea.nombre = :estado";
            $parametros[':estado'] = $estado;
        }
        if ($buscar !== '') {
            $sql .= " AND (p.documento LIKE :buscar OR u.nombres_aprendiz LIKE :nombre)";
            $parametros[':buscar'] = '%' . $buscar . '%';
            $parametros[':nombre'] = '%' . $buscar . '%';
        }
        $sql .= " ORDER BY ea.nombre = 'Activa' DESC, a.fecha_inicio DESC";

        $consulta = $this->db->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    public function buscar($id)
    {
        $sql = "SELECT a.*, ea.nombre AS estado, p.documento, u.nombres_aprendiz, u.ficha, b.beneficio
                FROM asignacion a
                INNER JOIN estado_asignacion ea ON ea.id_estado_asignacion = a.id_estado_asignacion
                INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                INNER JOIN usuario u ON u.documento = p.documento
                INNER JOIN beneficio b ON b.id_benef = p.id_benef
                WHERE a.id_asignacion = :id";
        $consulta = $this->db->prepare($sql);
        $consulta->execute([':id' => $id]);
        return $consulta->fetch();
    }

    public function finalizar($id, $fechaFin, $observacion)
    {
        $sql = "UPDATE asignacion
                SET id_estado_asignacion = (SELECT id_estado_asignacion FROM estado_asignacion WHERE nombre = 'Finalizada'),
                    fecha_fin = :fin, observacion = :observacion
                WHERE id_asignacion = :id";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute([':id' => $id, ':fin' => $fechaFin, ':observacion' => $observacion]);
    }
}
