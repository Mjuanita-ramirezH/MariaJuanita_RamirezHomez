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
}
