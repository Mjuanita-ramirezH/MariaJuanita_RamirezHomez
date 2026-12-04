<?php
class Formacion
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    public function listar()
    {
        $sql = "SELECT f.ficha_forma, f.nom_forma, n.nombre AS nivel, f.jornada_forma, f.id_ambiente
                FROM formacion f
                INNER JOIN nivel_formacion n ON n.id_nivel_forma = f.id_nivel_forma
                ORDER BY f.ficha_forma";
        return $this->db->query($sql)->fetchAll();
    }

    public function existe($ficha)
    {
        $consulta = $this->db->prepare("SELECT 1 FROM formacion WHERE ficha_forma = :ficha");
        $consulta->execute([':ficha' => $ficha]);
        return (bool) $consulta->fetchColumn();
    }

    public function existeNivel($idNivel)
    {
        $consulta = $this->db->prepare("SELECT 1 FROM nivel_formacion WHERE id_nivel_forma = :id");
        $consulta->execute([':id' => $idNivel]);
        return (bool) $consulta->fetchColumn();
    }

    public function existeAmbiente($idAmbiente)
    {
        $consulta = $this->db->prepare("SELECT 1 FROM ambiente WHERE id_ambiente = :id");
        $consulta->execute([':id' => $idAmbiente]);
        return (bool) $consulta->fetchColumn();
    }

    public function crear($fila)
    {
        $sql = "INSERT INTO formacion (ficha_forma, nom_forma, id_nivel_forma, jornada_forma, id_ambiente)
                VALUES (:ficha, :nombre, :nivel, :jornada, :ambiente)";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute([
            ':ficha' => $fila['ficha_forma'],
            ':nombre' => $fila['nom_forma'],
            ':nivel' => $fila['id_nivel_forma'],
            ':jornada' => $fila['jornada_forma'],
            ':ambiente' => $fila['id_ambiente'],
        ]);
    }
}
