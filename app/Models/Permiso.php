<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Permiso
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** =========================
     *  LISTA DE PERMISOS
     *  ========================= */
    public function getAll()
    {
        $sql = "SELECT permisos.*, usuarios.nombre_usuario 
                FROM permisos
                LEFT JOIN usuarios ON usuarios.id_usuario = permisos.id_usuario
                ORDER BY id_permiso DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /** =========================
     *  OBTENER USUARIOS (SOLO ADMIN, EXCLUYE SUPERADMIN)
     *  ========================= */
    public function obtenerUsuarios()
    {
        return $this->db
            ->query("SELECT id_usuario, nombre_usuario, email 
                     FROM usuarios 
                     WHERE rol = 'admin' 
                     AND (is_superadmin = 0 OR is_superadmin IS NULL)
                     ORDER BY nombre_usuario")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /** =========================
     *  MÓDULOS DISPONIBLES
     *  ========================= */
    public function obtenerModulos()
    {
        return [
            "facturas",
            "empresas",
            "productos",
            "usuarios",
            "pagos",
            "resolucion",
            "clientes",
            "metodos_pago",
            "categorias"
        ];
    }

    /** =========================
     *  GUARDAR UN PERMISO INDIVIDUAL
     *  ========================= */
    public function guardarPermiso($id_usuario, $modulo, $accion, $permitido)
    {
        $sql = "INSERT INTO permisos (id_usuario, modulo, accion, permitido)
                VALUES (:id_usuario, :modulo, :accion, :permitido)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_usuario' => $id_usuario,
            ':modulo' => $modulo,
            ':accion' => $accion,
            ':permitido' => $permitido
        ]);
    }

    /** =========================
     *  CREAR UN PERMISO INDIVIDUAL
     *  ========================= */
    public function crear($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO permisos (id_usuario, modulo, accion, permitido)
            VALUES (:id_usuario, :modulo, :accion, :permitido)
        ");

        return $stmt->execute([
            ':id_usuario' => $data['id_usuario'],
            ':modulo' => $data['modulo'],
            ':accion' => $data['accion'],
            ':permitido' => $data['permitido']
        ]);
    }

    /** =========================
     *  BUSCAR UN PERMISO POR ID
     *  ========================= */
    public function buscar($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM permisos WHERE id_permiso = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM permisos WHERE id_permiso = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** =========================
     *  EDITAR UN PERMISO
     *  ========================= */
    public function editar($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE permisos
            SET id_usuario = :id_usuario, modulo = :modulo, accion = :accion, permitido = :permitido
            WHERE id_permiso = :id
        ");

        return $stmt->execute([
            ':id_usuario' => $data['id_usuario'],
            ':modulo' => $data['modulo'],
            ':accion' => $data['accion'],
            ':permitido' => $data['permitido'],
            ':id' => $id
        ]);
    }

    /** =========================
     *  ELIMINAR PERMISO
     *  ========================= */
    public function eliminar($id)
    {
        $stmt = $this->db->prepare("DELETE FROM permisos WHERE id_permiso = ?");
        return $stmt->execute([$id]);
    }
}
