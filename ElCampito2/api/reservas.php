<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../configuracion/basedatos.php';

$bd = new basedatos();
$conn = $bd->conectar();

if (!$conn) {
    http_response_code(500);
    echo json_encode(["error" => "No se pudo conectar a la base de datos."]);
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$datos = json_decode(file_get_contents("php://input"), true);

switch ($metodo) {
   // READ: Consultar todas o una por id_reserva (con datos legibles)
    case 'GET':
        $sqlBase = "SELECT r.id_reserva, r.id_usuario, r.id_cancha, r.id_horario, r.fecha, u.identificacion, u.nombres, u.apellidos,
                           c.nombre AS cancha, h.inicio, h.fin
                    FROM reservas r
                    INNER JOIN usuarios u ON r.id_usuario = u.id_usuario
                    INNER JOIN canchas c ON r.id_cancha = c.id_cancha
                    INNER JOIN horarios h ON r.id_horario = h.id_horario";

        if ($id) {
            $stmt = $conn->prepare($sqlBase . " WHERE r.id_reserva = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $resultado = $stmt->get_result()->fetch_assoc();
            echo json_encode($resultado ?: ["mensaje" => "Reserva no encontrada"]);
        } else {
            $resultado = $conn->query($sqlBase . " ORDER BY r.id_reserva DESC");
            echo json_encode($resultado->fetch_all(MYSQLI_ASSOC));
        }
        break;

    // CREATE: Crear nueva reserva
    case 'POST':
        if (empty($datos['id_usuario']) || empty($datos['id_cancha']) || empty($datos['id_horario']) || empty($datos['fecha'])) {
            http_response_code(400);
            echo json_encode(["error" => "Faltan campos obligatorios (id_usuario, id_cancha, id_horario, fecha)."]);
            break;
        }
        $stmt = $conn->prepare("INSERT INTO reservas (id_usuario, id_cancha, id_horario, fecha) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $datos['id_usuario'], $datos['id_cancha'], $datos['id_horario'], $datos['fecha']);
        $ok = $stmt->execute();
        http_response_code($ok ? 201 : 500);
        echo json_encode([
            "mensaje" => $ok ? "Reserva creada" : "Error al crear",
            "id_reserva" => $ok ? $conn->insert_id : null
        ]);
        break;

    // UPDATE: Actualizar reserva existente
    case 'PUT':
        if (!$id || empty($datos['id_cancha']) || empty($datos['id_horario']) || empty($datos['fecha'])) {
            http_response_code(400);
            echo json_encode(["error" => "Se requiere ?id= en la URL y los campos id_cancha, id_horario y fecha."]);
            break;
        }
        $stmt = $conn->prepare("UPDATE reservas SET id_cancha = ?, id_horario = ?, fecha = ? WHERE id_reserva = ?");
        $stmt->bind_param("iisi", $datos['id_cancha'], $datos['id_horario'], $datos['fecha'], $id);
        $ok = $stmt->execute();
        echo json_encode(["mensaje" => $ok ? "Reserva actualizada" : "Error al actualizar"]);
        break;

    // DELETE: Eliminar reserva
    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "Se requiere ?id= en la URL para eliminar."]);
            break;
        }
        $stmt = $conn->prepare("DELETE FROM reservas WHERE id_reserva = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        echo json_encode(["mensaje" => $ok ? "Reserva eliminada" : "Error al eliminar"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Método HTTP no permitido"]);
        break;
}
?>