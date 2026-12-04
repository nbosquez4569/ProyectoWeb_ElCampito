<?php
require_once 'configuracion/basedatos.php';
require_once 'modelo/usuario.php';

class usuariocontrol {
    public function procesarRegistro() {
        $mensaje = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cedula = trim($_POST['identificacion'] ?? '');
            $nombres = trim($_POST['nombres'] ?? '');
            $apellidos = trim($_POST['apellidos'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');

            if ($cedula === '' || $nombres === '' || $apellidos === '' || $correo === '' || $telefono === '') {
                $mensaje = "Todos los campos son obligatorios.";
            } else {
                $database = new basedatos();
                $db = $database->conectar();
                
                $usuarioModel = new usuario($db);
                $mensaje = $usuarioModel->registrar($cedula, $nombres, $apellidos, $correo, $telefono);
            }
        }
        
        // Cargar la vista y pasarle la variable $mensaje
        require_once 'vistas/registro_usuario.php';
    }
}
?>