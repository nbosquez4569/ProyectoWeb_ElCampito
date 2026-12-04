<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Listado de reservas</title>
<link rel="stylesheet" href="estilo.css">
<style>
    .btn-accion { padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; font-size: 13px; color: #fff; margin: 2px; }
    .btn-editar { background-color: #0f7b3e; }
    .btn-eliminar { background-color: #d62828; }
    .panel-editar { display: none; background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; margin-bottom: 18px; }
    .panel-editar-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-bottom: 10px; }
    .panel-editar-acciones { display: flex; gap: 10px; }
</style>
</head>
<body>
<div class="main">
<main class="contenedor contenedor-listado">
    <header class="encabezado">
        <h3>Listado de reservas</h3>
        <p>Consulte, edite o elimine las reservas registradas</p>
    </header>

    <div id="mensajeApi"></div>

    <!-- Formulario oculto para editar (PUT) usando tus mismas clases -->
    <form id="formEditar" class="panel-editar">
        <input type="hidden" id="edit_id">
        <div class="panel-editar-grid">
            <div class="campo">
                <label for="edit_cancha">ID Cancha</label>
                <input type="number" id="edit_cancha" required>
            </div>
            <div class="campo">
                <label for="edit_horario">ID Horario</label>
                <input type="number" id="edit_horario" required>
            </div>
            <div class="campo">
                <label for="edit_fecha">Fecha</label>
                <input type="date" id="edit_fecha" required>
            </div>
        </div>
        <div class="panel-editar-acciones">
            <button type="submit" class="registrar">Guardar cambios</button>
            <button type="button" class="btn-accion btn-eliminar" onclick="cerrarEdicion()">Cancelar</button>
        </div>
    </form>

    <div class="tabla-contenedor">
        <table class="tabla-horarios">
            <thead>
                <tr>
                    <th>N.º</th>
                    <th>Cédula</th>
                    <th>Usuario</th>
                    <th>Cancha</th>
                    <th>Fecha</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="cuerpoTabla">
                <tr><td colspan="8">Cargando reservas...</td></tr>
            </tbody>
        </table>
    </div>
    <a href="index.php" class="volver">← Volver al menú principal</a>
</main>
</div>

<script>
const API_URL = 'api/reservas.php';

async function cargarReservas() {
    const res = await fetch(API_URL);
    const datos = await res.json();
    const tbody = document.getElementById('cuerpoTabla');
    tbody.innerHTML = '';

    if (!Array.isArray(datos) || datos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8">No hay reservas registradas.</td></tr>';
        return;
    }

    datos.forEach(fila => {
        tbody.innerHTML += `
            <tr>
                <td>${fila.id_reserva}</td>
                <td>${fila.identificacion}</td>
                <td>${fila.nombres} ${fila.apellidos}</td>
                <td>${fila.cancha}</td>
                <td>${fila.fecha}</td>
                <td>${fila.inicio}</td>
                <td>${fila.fin}</td>
                <td>
                    <button class="btn-accion btn-editar" onclick="abrirEdicion(${fila.id_reserva}, ${fila.id_cancha}, ${fila.id_horario}, '${fila.fecha}')">Editar</button>
                    <button class="btn-accion btn-eliminar" onclick="eliminarReserva(${fila.id_reserva})">Eliminar</button>
                </td>
            </tr>
        `;
    });
}

function abrirEdicion(id, cancha, horario, fecha) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_cancha').value = cancha;
    document.getElementById('edit_horario').value = horario;
    document.getElementById('edit_fecha').value = fecha;
    document.getElementById('formEditar').style.display = 'block';
}

function cerrarEdicion() {
    document.getElementById('formEditar').style.display = 'none';
}

document.getElementById('formEditar').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('edit_id').value;
    const payload = {
        id_cancha: parseInt(document.getElementById('edit_cancha').value),
        id_horario: parseInt(document.getElementById('edit_horario').value),
        fecha: document.getElementById('edit_fecha').value
    };

    const res = await fetch(`${API_URL}?id=${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    const resultado = await res.json();
    mostrarMensaje(resultado.mensaje || resultado.error, res.ok);
    cerrarEdicion();
    cargarReservas();
});

async function eliminarReserva(id) {
    if (!confirm('¿Deseas eliminar la reserva N.º ' + id + '?')) return;
    const res = await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' });
    const resultado = await res.json();
    mostrarMensaje(resultado.mensaje || resultado.error, res.ok);
    cargarReservas();
}

function mostrarMensaje(texto, exito) {
    const div = document.getElementById('mensajeApi');
    div.className = exito ? 'verde' : 'rojo';
    div.textContent = texto;
}

cargarReservas();
</script>
</body>
</html>