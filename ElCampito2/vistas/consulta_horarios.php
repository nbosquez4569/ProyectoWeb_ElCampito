<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Consulta de horarios</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="main">
<main class="contenedor">
<header class="encabezado">
<h3>Consulta de horarios</h3>
<p>Seleccione una cancha y una fecha para consultar su disponibilidad</p>
</header>
<form method="GET" action="index.php">
<input type="hidden" name="accion" value="consulta_horarios">
<div class="campo">
<label for="cancha">Cancha</label>
<select id="cancha" name="cancha" required>
<option value="">Seleccione una cancha</option>
<?php while ($fila = $canchas->fetch_assoc()) { ?>
<option value="<?= (int) $fila["id_cancha"] ?>"
<?= (isset($cancha_id) && (int) $cancha_id === (int) $fila["id_cancha"]) ? "selected" : "" ?>>
<?= htmlspecialchars($fila["nombre"]) ?>
</option>
<?php } ?>
</select>
</div>
<div class="campo">
<label for="fecha">Fecha</label>
<input type="date" id="fecha" name="fecha" value="<?= htmlspecialchars($fecha ?? date('Y-m-d')) ?>" required>
</div>
<button type="submit" class="registrar">Consultar horarios</button>
</form>

<?php if (isset($horarios_disponibles) && $horarios_disponibles !== null) { ?>
<section class="resultado-horarios">
<h2>Horarios de la cancha</h2>
<div class="tabla-contenedor">
<table class="tabla-horarios">
<thead>
<tr>
<th>Inicio</th>
<th>Fin</th>
<th>Estado</th>
</tr>
</thead>
<tbody>
<?php while ($fila = $horarios_disponibles->fetch_assoc()) { ?>
<tr>
<td><?= htmlspecialchars($fila["inicio"]) ?></td>
<td><?= htmlspecialchars($fila["fin"]) ?></td>
<td class="<?= $fila["reserva"] === null ? "disponible" : "reservado" ?>">
<?= $fila["reserva"] === null ? "Disponible" : "Reservado" ?>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</section>
<?php } ?>
<a href="index.php" class="volver">← Volver al menú principal</a>
</main>
</div>
</body>
</html>