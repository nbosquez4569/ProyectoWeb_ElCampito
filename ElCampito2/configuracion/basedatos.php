<?php
class basedatos {
    private $servidor = 'localhost';
    private $usuario = 'root';
    private $clave = '';
    private $basedatos = 'reserva_canchas';
    private $conexion;

    public function conectar() {
        $this->conexion = null;
        try {
            $this->conexion = new mysqli($this->servidor, $this->usuario, $this->clave, $this->basedatos);
            $this->conexion->set_charset("utf8mb4");
        } catch (Exception $e) {
            die('Error en la conexión a la BD: ' . $e->getMessage());
        }
        return $this->conexion;
    }
}
?>