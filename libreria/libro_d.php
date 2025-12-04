<?php
class Libro_d {

    public $id;
    public $id_libro;
    public $autor;
    public $titulo;
    public $edicion;
    public $anio;
    public $origen;
    public $tipo;
    public $area;
    public $materia;
    public $comentario;
    public $archivo;

    // ============================================
    // GUARDAR
    // ============================================
    function guardar($conn){
        $sql="INSERT INTO libros_d(autor,titulo,edicion,año,origen,tipo,area,materia,comentario,archivo)
              VALUES('$this->autor','$this->titulo','$this->edicion','$this->anio',
                     '$this->origen','$this->tipo','$this->area','$this->materia',
                     '$this->comentario','$this->archivo')";
        $conn->query($sql);
    }

    // ============================================
    // ACTUALIZAR
    // ============================================
    function actualizar($conn,$nro=0){
        $sql="UPDATE libros_d SET 
                Autor='$this->autor',
                Titulo='$this->titulo',
                año='$this->anio',
                origen='$this->origen',
                tipo='$this->tipo',
                Area='$this->area',
                Materia='$this->materia',
                Comentario='$this->comentario',
                Archivo='$this->archivo'
              WHERE id_libro = $nro";

        $conn->query($sql);
    }

    // ============================================
    // ELIMINAR
    // ============================================
    function borrar($conn,$nro=0){
        $sql="DELETE FROM libros_d WHERE id_libro=$nro";
        $conn->query($sql);
    }	

    // ============================================
    // TRAER DATOS (STATIC)
    // ============================================
    static function traer_datos($conn,$nro=0){
        if ($nro != 0){
            $sql="SELECT * FROM libros_d WHERE id_libro = $nro";
            $result = $conn->query($sql);
            return $result->fetch_assoc();
        }
        return null;
    }

    // ============================================
    // MOSTRAR TODOS
    // ============================================
    static function mostrar_todos($conn){
        $sql="SELECT * FROM libros_d";
        $rs = $conn->query($sql);

        $lib = array();
        while($fila = $rs->fetch_assoc()){
            $lib[] = $fila;
        }
        return $lib;
    }

    // ============================================
    // BUSCAR
    // ============================================
    static function buscar($conn,$str){
        $sql="SELECT * FROM libros_d 
              WHERE autor LIKE '%$str%' 
                 OR titulo LIKE '%$str%' 
                 OR tipo LIKE '%$str%' 
                 OR Area LIKE '%$str%' 
                 OR Materia LIKE '%$str%' 
                 OR id_libro='$str'
              ORDER BY titulo";

        $rs = $conn->query($sql);
        $lib=array();

        while($fila = $rs->fetch_assoc()){
            $lib[] = $fila;
        }
        return $lib;
    }

    // ============================================
    // AUTOCOMPLETAR
    // ============================================
    static function buscar_tit($conn,$str,$tipo){

        if($tipo=='origen'){
            $sql="SELECT DISTINCT origen 
                  FROM libros_d 
                  WHERE origen LIKE '".$str."%' 
                  ORDER BY origen ASC";

            $resultado = $conn->query($sql);

            $data = array();
            while ($fila = $resultado->fetch_assoc()) {
                $data[] = $fila['origen'];	
            }
            return $data;
        }

        return array();
    }
}
