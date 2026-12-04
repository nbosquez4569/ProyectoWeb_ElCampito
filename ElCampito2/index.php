<?php
require_once 'controles/usuariocontrol.php';
require_once 'controles/reservacontrol.php';

$accion = $_GET['accion'] ?? 'inicio';

switch ($accion) {
    case 'registrar_usuario':
        $controller = new usuariocontrol();
        $controller->procesarRegistro();
        break;
    case 'registrar_reserva':
        $controller = new reservacontrol();
        $controller->procesarRegistro();
        break;
    case 'ver_reservas':
        $controller = new reservacontrol();
        $controller->listar();
        break;
    case 'consulta_horarios':
        $controller = new reservacontrol();
        $controller->consultarHorarios();
        break;
    case 'inicio':
    default:
        require_once 'vistas/menu_principal.php';
        break;
}
?>