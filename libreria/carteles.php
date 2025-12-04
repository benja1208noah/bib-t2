<?php
include("motor.php");

class Cartel {
    public $id_cartel;
    public $categoria;
    public $titulo;
    public $texto;
    public $imagen;
    public $plantilla;
    public $v_desde;
    public $v_hasta;
    public $activo;
    public $link;
    public $texto1;
    public $texto2;
    public $imagen1;

    function guardar() {  // crea cartel
        $sql = "INSERT INTO carteles(categoria,titulo,texto,imagen,plantilla,v_desde,v_hasta,activo,link,texto1,texto2,imagen1)
                VALUES ('$this->categoria','$this->titulo','$this->texto','$this->imagen','$this->plantilla',
                        '$this->v_desde','$this->v_hasta','$this->activo','$this->link','$this->texto1','$this->texto2','$this->imagen1')";
        $objConn = new Conexion();
        $objConn->query($sql);
    }

    function actualizar($nro = 0) {  // actualiza cartel
        $sql = "UPDATE carteles SET categoria='$this->categoria', titulo='$this->titulo', texto='$this->texto',
                imagen='$this->imagen', plantilla='$this->plantilla', v_desde='$this->v_desde',
                v_hasta='$this->v_hasta', activo='$this->activo', link='$this->link',
                texto1='$this->texto1', texto2='$this->texto2', imagen1='$this->imagen1'
                WHERE id_cartel = $nro";
        $objConn = new Conexion();
        $objConn->query($sql);
    }

    function borrar($nro = 0) {
        $sql = "DELETE FROM carteles WHERE id_cartel = $nro";
        $objConn = new Conexion();
        $objConn->query($sql);
    }

    static function traer_datos($nro = 0) {
        if ($nro != 0) {
            $sql = "SELECT * FROM carteles WHERE id_cartel = $nro";
            $objConn = new Conexion();
            $result = $objConn->query($sql);
            $row = mysqli_fetch_array($result);
            return $row;
        }
    }

    static function buscar($str) {
        $sql = "SELECT * FROM carteles WHERE categoria LIKE '%$str%' OR titulo LIKE '%$str%' OR texto LIKE '%$str%' OR link LIKE '%$str%' OR id_cartel='$str'";
        $objConn = new Conexion();
        $rs = $objConn->query($sql);
        $est = array();
        while ($fila = mysqli_fetch_assoc($rs)) {
            $est[] = $fila;
        }
        return $est;
    }

    static function seleccionar($str) {
        $sql = "SELECT * FROM carteles WHERE categoria = '$str' AND activo = 1";
        if (is_numeric($str)) {
            $sql = "SELECT * FROM carteles WHERE id_cartel = '$str'";
        }
        $objConn = new Conexion();
        $rs = $objConn->query($sql);
        $est = array();
        while ($fila = mysqli_fetch_assoc($rs)) {
            $est[] = $fila;
        }
        return $est;
    }

    static function categorias() {
        $sql = "SELECT categoria, COUNT(id_cartel) FROM carteles WHERE activo=1 GROUP BY categoria";
        $objConn = new Conexion();
        $rs = $objConn->query($sql);
        $est = array();
        while ($fila = mysqli_fetch_assoc($rs)) {
            $est[] = $fila;
        }
        return $est;
    }
}
?>
