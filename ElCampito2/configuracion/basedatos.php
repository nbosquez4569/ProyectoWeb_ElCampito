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
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $this->conexion = new mysqli($this->servidor, $this->usuario, $this->clave);
            $this->conexion->set_charset("utf8mb4");

            $this->conexion->query(
                "CREATE DATABASE IF NOT EXISTS `{$this->basedatos}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
            );
            $this->conexion->select_db($this->basedatos);

            $this->inicializarTablas();
        } catch (Exception $e) {
            die('Error en la conexión a la BD: ' . $e->getMessage());
        }
        return $this->conexion;
    }

    private function inicializarTablas() {
        $this->conexion->query("
            CREATE TABLE IF NOT EXISTS usuarios (
                id_usuario INT AUTO_INCREMENT PRIMARY KEY,
                identificacion VARCHAR(20) NOT NULL UNIQUE,
                nombres VARCHAR(100) NOT NULL,
                apellidos VARCHAR(100) NOT NULL,
                correo VARCHAR(100) NOT NULL,
                telefono VARCHAR(20) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $this->conexion->query("
            CREATE TABLE IF NOT EXISTS canchas (
                id_cancha INT AUTO_INCREMENT PRIMARY KEY,
                nombre VARCHAR(100) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $this->conexion->query("
            CREATE TABLE IF NOT EXISTS horarios (
                id_horario INT AUTO_INCREMENT PRIMARY KEY,
                inicio TIME NOT NULL,
                fin TIME NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $this->conexion->query("
            CREATE TABLE IF NOT EXISTS reservas (
                id_reserva INT AUTO_INCREMENT PRIMARY KEY,
                id_usuario INT NOT NULL,
                id_cancha INT NOT NULL,
                id_horario INT NOT NULL,
                fecha DATE NOT NULL,
                UNIQUE KEY uq_cancha_fecha_horario (id_cancha, fecha, id_horario),
                FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
                FOREIGN KEY (id_cancha) REFERENCES canchas(id_cancha) ON DELETE CASCADE,
                FOREIGN KEY (id_horario) REFERENCES horarios(id_horario) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $resCanchas = $this->conexion->query("SELECT COUNT(*) AS total FROM canchas");
        if ((int) $resCanchas->fetch_assoc()['total'] === 0) {
            $this->conexion->query("
                INSERT INTO canchas (nombre) VALUES
                ('Cancha 1'),
                ('Cancha 2'),
                ('Cancha 3')
            ");
        }

        $resHorarios = $this->conexion->query("SELECT COUNT(*) AS total FROM horarios");
        if ((int) $resHorarios->fetch_assoc()['total'] === 0) {
            $this->conexion->query("
                INSERT INTO horarios (inicio, fin) VALUES
                ('08:00:00', '09:00:00'),
                ('09:00:00', '10:00:00'),
                ('10:00:00', '11:00:00'),
                ('11:00:00', '12:00:00'),
                ('14:00:00', '15:00:00'),
                ('15:00:00', '16:00:00'),
                ('16:00:00', '17:00:00'),
                ('17:00:00', '18:00:00'),
                ('18:00:00', '19:00:00'),
                ('19:00:00', '20:00:00'),
                ('20:00:00', '21:00:00'),
                ('21:00:00', '22:00:00')
            ");
        }
    }
}
?>