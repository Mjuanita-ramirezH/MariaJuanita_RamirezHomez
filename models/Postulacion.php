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
        // El id de la postulación es el número de radicado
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
}
