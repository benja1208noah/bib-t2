<?php
include("motor.php");

// Clase Persona: manejo de datos de personas en la base de datos
class Persona {
    public $id;
    public $nombre;
    public $apellido;
    public $sexo;
    public $dni;
    public $carrera;
    public $telefono;
    public $email;
    public $user;
    public $passwd;
    public $rol;
    static $recs;

    // -------------------------
    // MÉTODOS DE INSTANCIA
    // -------------------------

    // Guarda una nueva persona
    function guardar() {
        $pass = md5($this->passwd);
        $sql = "INSERT INTO personas(nombre,apellido,sexo,dni,carrera,telefono,email,user,passwd,rol)
                VALUES('$this->nombre','$this->apellido','$this->sexo','$this->dni','$this->carrera',
                       '$this->telefono','$this->email','$this->user','$pass','$this->rol')";
        $objConn = new Conexion();
        $objConn->query($sql);
    }

    // Actualiza una persona existente
    function actualizar($nro = 0) {
        $pass = ($this->passwd != "") ? md5($this->passwd) : md5("1234");
        $sql = "UPDATE personas SET
                    nombre='$this->nombre',
                    apellido='$this->apellido',
                    sexo='$this->sexo',
                    dni='$this->dni',
                    carrera='$this->carrera',
                    telefono='$this->telefono',
                    email='$this->email',
                    user='$this->user',
                    passwd='$pass',
                    rol='$this->rol'
                WHERE id = $nro";
        $objConn = new Conexion();
        $objConn->query($sql);
    }

    // Elimina una persona
    function borrar($nro = 0) {
        $sql = "DELETE FROM personas WHERE id = $nro";
        $objConn = new Conexion();
        $objConn->query($sql);
    }

    // -------------------------
    // MÉTODOS ESTÁTICOS
    // -------------------------

    // Trae los datos de una persona por ID
    static function traer_datos($nro = 0) {
        if ($nro != 0) {
            $sql = "SELECT * FROM personas WHERE id = $nro";
            $objConn = new Conexion();
            $result = $objConn->query($sql);
            if ($result && $result->num_rows > 0) {
                return $result->fetch_assoc();
            }
        }
        return null;
    }

    // Busca personas por varios campos
    static function buscar($str) {
        $sql = "SELECT * FROM personas 
                WHERE carrera LIKE '%$str%' 
                   OR user LIKE '%$str%' 
                   OR nombre LIKE '%$str%' 
                   OR apellido LIKE '%$str%' 
                   OR id='$str' 
                   OR dni='$str'";
        $objConn = new Conexion();
        $rs = $objConn->query($sql);
        $est = array();
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $est[] = $fila;
            }
        }
        return $est;
    }
}
