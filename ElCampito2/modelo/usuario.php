<?php
class usuario {
    private $conexion;

    public function __construct($db) {
        $this->conexion = $db;
    }

    public function registrar($cedula, $nombres, $apellidos, $correo, $telefono) {
        // Verificar si existe
        $stmt_check = $this->conexion->prepare('SELECT id_usuario FROM usuarios WHERE identificacion = ?');
        $stmt_check->bind_param('s', $cedula);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            return "El usuario con cédula $cedula ya está registrado.";
        }

        // Insertar nuevo usuario
        $stmt = $this->conexion->prepare('INSERT INTO usuarios(identificacion, nombres, apellidos, correo, telefono) VALUES(?,?,?,?,?)');
        $stmt->bind_param('sssss', $cedula, $nombres, $apellidos, $correo, $telefono);
        
        if ($stmt->execute()) {
            return "Usuario registrado satisfactoriamente.";
        } else {
            return "Error al registrar usuario.";
        }
    }
}
?>