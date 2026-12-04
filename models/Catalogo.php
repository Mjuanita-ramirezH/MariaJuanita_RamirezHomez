<?php
class Catalogo
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    public function roles()
    {
        return $this->db->query("SELECT id_rol AS id, nombre FROM rol ORDER BY id_rol")->fetchAll();
    }

    public function tiposDocumento()
    {
        return $this->db->query("SELECT id_tipo_documento AS id, nombre FROM tipo_documento ORDER BY id_tipo_documento")->fetchAll();
    }

    public function estadosAprendiz()
    {
        return $this->db->query("SELECT id_estado_apre AS id, nombre FROM estado_aprendiz ORDER BY id_estado_apre")->fetchAll();
    }

    public function estadosBeneficio()
    {
        return $this->db->query("SELECT id_estado_benef AS id, nombre FROM estado_beneficio ORDER BY id_estado_benef")->fetchAll();
    }

    public function fichas()
    {
        return $this->db->query("SELECT ficha_forma AS id, CONCAT(ficha_forma, ' · ', nom_forma) AS nombre FROM formacion ORDER BY ficha_forma")->fetchAll();
    }

    public function idRol($nombre)
    {
        $consulta = $this->db->prepare("SELECT id_rol FROM rol WHERE nombre = :nombre");
        $consulta->execute([':nombre' => $nombre]);
        return (int) $consulta->fetchColumn();
    }

    public function existe($tabla, $id)
    {
        // El nombre de una tabla no se puede enviar como parámetro, por eso solo se aceptan estas
        $permitidas = [
            'tipo_documento' => 'id_tipo_documento',
            'rol' => 'id_rol',
            'estado_aprendiz' => 'id_estado_apre',
            'estado_beneficio' => 'id_estado_benef',
            'formacion' => 'ficha_forma',
        ];
        if (!isset($permitidas[$tabla])) {
            return false;
        }
        $consulta = $this->db->prepare("SELECT 1 FROM $tabla WHERE {$permitidas[$tabla]} = :id");
        $consulta->execute([':id' => $id]);
        return (bool) $consulta->fetchColumn();
    }
}
