<?php
class Ambiente
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    public function listar()
    {
        return $this->db->query("SELECT id_ambiente, descripcion FROM ambiente ORDER BY id_ambiente")->fetchAll();
    }

    public function buscar($id)
    {
        $consulta = $this->db->prepare("SELECT id_ambiente, descripcion FROM ambiente WHERE id_ambiente = :id");
        $consulta->execute([':id' => $id]);
        return $consulta->fetch();
    }

    public function crear($id, $descripcion)
    {
        $consulta = $this->db->prepare("INSERT INTO ambiente (id_ambiente, descripcion) VALUES (:id, :descripcion)");
        return $consulta->execute([':id' => $id, ':descripcion' => $descripcion]);
    }

    public function actualizar($id, $descripcion)
    {
        $consulta = $this->db->prepare("UPDATE ambiente SET descripcion = :descripcion WHERE id_ambiente = :id");
        return $consulta->execute([':id' => $id, ':descripcion' => $descripcion]);
    }

    public function eliminar($id)
    {
        $consulta = $this->db->prepare("DELETE FROM ambiente WHERE id_ambiente = :id");
        return $consulta->execute([':id' => $id]);
    }
}
