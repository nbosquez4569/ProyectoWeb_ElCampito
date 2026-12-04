<?php
require_once 'configuracion/basedatos.php';
require_once 'modelo/reserva.php';

class reservacontrol {
    private $db;
    private $reservaModel;

    public function __construct() {
        $database = new basedatos();
        $this->db = $database->conectar();
        $this->reservaModel = new reserva($this->db);
    }

    public function procesarRegistro() {
        $mensaje = "";
        if (isset($_POST["guardar"])) {
            $mensaje = $this->reservaModel->registrar($_POST["usuario"], $_POST["cancha"], $_POST["fecha"], $_POST["horario"]);
        }
        
        $usuarios = $this->reservaModel->obtenerUsuarios();
        $canchas = $this->reservaModel->obtenerCanchas();
        $horarios = $this->reservaModel->obtenerHorariosBase();
        
        require_once 'vistas/registro_reserva.php';
    }

    public function listar() {
        $reservas = $this->reservaModel->obtenerListado();
        require_once 'vistas/ver_reservas.php';
    }

    public function consultarHorarios() {
        $canchas = $this->reservaModel->obtenerCanchas();
        $cancha_id = $_GET["cancha"] ?? 0;
        $fecha = $_GET["fecha"] ?? date("Y-m-d");
        
        $horarios_disponibles = null;
        if ($cancha_id > 0) {
            $horarios_disponibles = $this->reservaModel->obtenerDisponibilidad($cancha_id, $fecha);
        }
        
        require_once 'vistas/consulta_horarios.php';
    }
}
?>