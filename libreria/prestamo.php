<?php
include_once("conexion.php");

class Prestamo {
    public $id;
    public $id_libro;
    public $id_socio;
    public $fecha_prestamo;
    public $fecha_devolucion;
    public $devuelto;

    private $db;

    public function __construct($id = null) {
        $this->db = new Conexion(); // <-- instanciamos la conexión
        if ($id) $this->cargar($id);
    }

    public function cargar($id) {
        $stmt = $this->db->prepare("SELECT * FROM prestamos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $this->id = $row['id'];
            $this->id_libro = $row['id_libro'];
            $this->id_socio = $row['id_socio'];
            $this->fecha_prestamo = $row['fecha_prestamo'];
            $this->fecha_devolucion = $row['fecha_devolucion'];
            $this->devuelto = $row['devuelto'];
        }
    }

    public function guardar() {
        if ($this->id) {
            $stmt = $this->db->prepare("
                UPDATE prestamos 
                SET id_libro=?, id_socio=?, fecha_prestamo=?, fecha_devolucion=?, devuelto=? 
                WHERE id=?
            ");
            $stmt->bind_param(
                "iissii", 
                $this->id_libro, 
                $this->id_socio, 
                $this->fecha_prestamo, 
                $this->fecha_devolucion, 
                $this->devuelto, 
                $this->id
            );
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO prestamos (id_libro, id_socio, fecha_prestamo, fecha_devolucion, devuelto) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "iissi", 
                $this->id_libro, 
                $this->id_socio, 
                $this->fecha_prestamo, 
                $this->fecha_devolucion, 
                $this->devuelto
            );
        }
        $stmt->execute();
    }

    public static function listar() {
        $db = new Conexion(); // <-- instanciamos conexión
        $result = $db->query("
            SELECT p.*, l.Titulo, s.nombre, s.apellido 
            FROM prestamos p 
            JOIN libros_d l ON p.id_libro = l.id_libro
            JOIN socios s ON p.id_socio = s.id_socio
            ORDER BY p.fecha_prestamo DESC
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
