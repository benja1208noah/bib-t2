<?php
include_once("config.php"); // <- Esto asegura que las constantes estén definidas
if (!class_exists('Conexion')) {
    class Conexion extends mysqli {
        public function __construct() {
            parent::__construct(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            if ($this->connect_errno) {
                die("Error de conexión: " . $this->connect_error);
            }
        }
    }
}
