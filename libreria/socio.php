<?php
include_once("conexion.php");

class Socio {
    public $id;
    public $nombre;
    public $apellido;
    public $email;

    private $db;

    public function __construct($id = null) {
        $this->db = new Conexion(); // Instanciamos conexión
        if ($id) $this->cargar($id);
    }

    public function cargar($id) {
        $stmt = $this->db->prepare("SELECT * FROM socios WHERE id_socio = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $this->id = $row['id_socio'];
            $this->nombre = $row['nombre'];
            $this->apellido = $row['apellido'];
            $this->email = $row['email'];
        }
    }

    public static function listar() {
        $db = new Conexion(); // Instanciamos conexión
        $result = $db->query("SELECT * FROM socios ORDER BY apellido, nombre");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function guardar() {
        if ($this->id) {
            $stmt = $this->db->prepare("
                UPDATE socios SET nombre=?, apellido=?, email=? WHERE id_socio=?
            ");
            $stmt->bind_param("sssi", $this->nombre, $this->apellido, $this->email, $this->id);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO socios (nombre, apellido, email) VALUES (?, ?, ?)
            ");
            $stmt->bind_param("sss", $this->nombre, $this->apellido, $this->email);
        }
        $stmt->execute();
    }
}
