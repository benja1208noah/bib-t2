<?php
include_once("conexion.php");

class Libro {
    public $id;
    public $autor;
    public $titulo;
    public $edicion;
    public $año;
    public $origen;
    public $area;
    public $materia;

    private $db;

    public function __construct($id = null) {
        $this->db = new Conexion(); // Instancia la conexión
        if ($id) $this->cargar($id);
    }

    public function cargar($id) {
        $stmt = $this->db->prepare("SELECT * FROM libros_d WHERE id_libro = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $this->id = $row['id_libro'];
            $this->autor = $row['Autor'];
            $this->titulo = $row['Titulo'];
            $this->edicion = $row['edicion'];
            $this->año = $row['año'];
            $this->origen = $row['origen'];
            $this->area = $row['Area'];
            $this->materia = $row['Materia'];
        }
    }

    public static function listar() {
        $db = new Conexion(); // Instancia conexión
        $result = $db->query("SELECT * FROM libros_d ORDER BY Titulo");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function guardar() {
        if ($this->id) {
            $stmt = $this->db->prepare("
                UPDATE libros_d 
                SET Autor=?, Titulo=?, edicion=?, año=?, origen=?, Area=?, Materia=? 
                WHERE id_libro=?
            ");
            $stmt->bind_param(
                "ssissssi",
                $this->autor,
                $this->titulo,
                $this->edicion,
                $this->año,
                $this->origen,
                $this->area,
                $this->materia,
                $this->id
            );
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO libros_d (Autor, Titulo, edicion, año, origen, Area, Materia) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "ssissss",
                $this->autor,
                $this->titulo,
                $this->edicion,
                $this->año,
                $this->origen,
                $this->area,
                $this->materia
            );
        }
        $stmt->execute();
    }
}
