<?php
class reserva {
    private $conexion;

    public function __construct($db) {
        $this->conexion = $db;
    }

    public function obtenerUsuarios() {
        return $this->conexion->query("SELECT * FROM usuarios");
    }

    public function obtenerCanchas() {
        return $this->conexion->query("SELECT * FROM canchas");
    }

    public function obtenerHorariosBase() {
        return $this->conexion->query("SELECT * FROM horarios");
    }

    public function obtenerListado() {
        $sql = "SELECT r.id_reserva, u.identificacion, u.nombres, u.apellidos, c.nombre AS cancha, r.fecha, h.inicio, h.fin 
                FROM reservas r 
                INNER JOIN usuarios u ON r.id_usuario = u.id_usuario 
                INNER JOIN canchas c ON r.id_cancha = c.id_cancha 
                INNER JOIN horarios h ON r.id_horario = h.id_horario 
                ORDER BY r.fecha, h.inicio";
        return $this->conexion->query($sql);
    }

    public function obtenerDisponibilidad($cancha, $fecha) {
        $sql = $this->conexion->prepare("SELECT h.inicio, h.fin, r.id_cancha AS reserva FROM horarios h LEFT JOIN reservas r ON h.id_horario = r.id_horario AND r.id_cancha = ? AND r.fecha = ? ORDER BY h.inicio");
        $sql->bind_param("is", $cancha, $fecha);
        $sql->execute();
        return $sql->get_result();
    }

    public function registrar($usuario, $cancha, $fecha, $horario) {
        $sql = $this->conexion->prepare("SELECT id_reserva FROM reservas WHERE id_cancha = ? AND fecha = ? AND id_horario = ?");
        $sql->bind_param("isi", $cancha, $fecha, $horario);
        $sql->execute();
        
        if ($sql->get_result()->num_rows > 0) {
            return "La cancha ya está reservada en ese horario.";
        }

        $sql_insert = $this->conexion->prepare("INSERT INTO reservas (id_usuario, id_cancha, fecha, id_horario) VALUES (?, ?, ?, ?)");
        $sql_insert->bind_param("iisi", $usuario, $cancha, $fecha, $horario);
        
        if ($sql_insert->execute()) {
            return "Reserva registrada correctamente.";
        }
        return "No se pudo registrar la reserva.";
    }
}
?>