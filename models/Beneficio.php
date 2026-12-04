<?php
class Beneficio
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    public function listar()
    {
        // Los cupos libres no se guardan: son los cupos menos las asignaciones activas
        $sql = "SELECT b.*, e.nombre AS estado,
                       b.cupos_benef - (
                           SELECT COUNT(*)
                           FROM asignacion a
                           INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                           INNER JOIN estado_asignacion ea ON ea.id_estado_asignacion = a.id_estado_asignacion
                           WHERE p.id_benef = b.id_benef AND ea.nombre = 'Activa'
                       ) AS cupos_libres
                FROM beneficio b
                INNER JOIN estado_beneficio e ON e.id_estado_benef = b.estado_benef
                ORDER BY b.fecha_inicio DESC, b.beneficio";
        return $this->db->query($sql)->fetchAll();
    }

    public function listarVisibles()
    {
        // Abierto, con la fecha de hoy entre sus fechas y con cupos libres
        $sql = "SELECT * FROM (
                    SELECT b.id_benef, b.beneficio, b.cupos_benef, b.valor_benf, b.condiciones, b.fecha_inicio, b.fecha_fin,
                           b.cupos_benef - (
                               SELECT COUNT(*)
                               FROM asignacion a
                               INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                               INNER JOIN estado_asignacion ea ON ea.id_estado_asignacion = a.id_estado_asignacion
                               WHERE p.id_benef = b.id_benef AND ea.nombre = 'Activa'
                           ) AS cupos_libres
                    FROM beneficio b
                    INNER JOIN estado_beneficio e ON e.id_estado_benef = b.estado_benef
                    WHERE e.nombre = 'Abierto' AND CURDATE() BETWEEN b.fecha_inicio AND b.fecha_fin
                ) AS visibles
                WHERE cupos_libres > 0
                ORDER BY fecha_fin";
        return $this->db->query($sql)->fetchAll();
    }

    public function buscarVisible($id)
    {
        foreach ($this->listarVisibles() as $beneficio) {
            if ((string) $beneficio['id_benef'] === (string) $id) {
                return $beneficio;
            }
        }
        return false;
    }

    public function buscarConCupos($id)
    {
        foreach ($this->listar() as $beneficio) {
            if ((string) $beneficio['id_benef'] === (string) $id) {
                return $beneficio;
            }
        }
        return false;
    }

    public function buscar($id)
    {
        $consulta = $this->db->prepare("SELECT * FROM beneficio WHERE id_benef = :id");
        $consulta->execute([':id' => $id]);
        return $consulta->fetch();
    }

    public function crear($datos)
    {
        $sql = "INSERT INTO beneficio (beneficio, estado_benef, cupos_benef, valor_benf, condiciones, fecha_inicio, fecha_fin)
                VALUES (:beneficio, :estado, :cupos, :valor, :condiciones, :inicio, :fin)";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute($this->parametros($datos));
    }

    public function actualizar($id, $datos)
    {
        $sql = "UPDATE beneficio SET beneficio = :beneficio, estado_benef = :estado, cupos_benef = :cupos,
                       valor_benf = :valor, condiciones = :condiciones, fecha_inicio = :inicio, fecha_fin = :fin
                WHERE id_benef = :id";
        $parametros = $this->parametros($datos);
        $parametros[':id'] = $id;
        $consulta = $this->db->prepare($sql);
        return $consulta->execute($parametros);
    }

    public function eliminar($id)
    {
        $consulta = $this->db->prepare("DELETE FROM beneficio WHERE id_benef = :id");
        return $consulta->execute([':id' => $id]);
    }

    public function asignacionesActivas($id)
    {
        $sql = "SELECT COUNT(*) FROM asignacion a
                INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                INNER JOIN estado_asignacion ea ON ea.id_estado_asignacion = a.id_estado_asignacion
                WHERE p.id_benef = :id AND ea.nombre = 'Activa'";
        $consulta = $this->db->prepare($sql);
        $consulta->execute([':id' => $id]);
        return (int) $consulta->fetchColumn();
    }

    private function parametros($datos)
    {
        return [
            ':beneficio' => $datos['beneficio'],
            ':estado' => $datos['estado_benef'],
            ':cupos' => $datos['cupos_benef'],
            ':valor' => $datos['valor_benf'],
            ':condiciones' => $datos['condiciones'] === '' ? null : $datos['condiciones'],
            ':inicio' => $datos['fecha_inicio'],
            ':fin' => $datos['fecha_fin'],
        ];
    }
}
