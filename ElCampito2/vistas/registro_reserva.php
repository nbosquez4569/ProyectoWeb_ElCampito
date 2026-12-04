<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar reserva</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="main">
    <main class="contenedor">
        <header class="encabezado">
            <h3>Registrar reserva</h3>
            <p>Complete la información para reservar una cancha</p>
        </header>
        <form id="formRegistro" method="POST" action="index.php?accion=registrar_reserva">
            <div class="campo">
                <label for="usuario">Usuario</label>
                <select id="usuario" name="usuario" required>
                    <option value="">Seleccione un usuario</option>
                    <?php while ($fila = $usuarios->fetch_assoc()) { ?>
                        <option value="<?= (int) $fila["id_usuario"] ?>">
                            <?= htmlspecialchars($fila["nombres"] . " " . $fila["apellidos"]) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="campo">
                <label for="cancha">Cancha</label>
                <select id="cancha" name="cancha" required>
                    <option value="">Seleccione una cancha</option>
                    <?php while ($fila = $canchas->fetch_assoc()) { ?>
                        <option value="<?= (int) $fila["id_cancha"] ?>">
                            <?= htmlspecialchars($fila["nombre"]) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="campo">
                <label for="fecha">Fecha</label>
                <input type="date" id="fecha" name="fecha" min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="campo">
                <label for="horario">Horario</label>
                <select id="horario" name="horario" required>
                    <option value="">Seleccione un horario</option>
                    <?php while ($fila = $horarios->fetch_assoc()) { ?>
                        <option value="<?= (int) $fila["id_horario"] ?>">
                            <?= htmlspecialchars($fila["inicio"] . " - " . $fila["fin"]) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="registrar" name="guardar">Registrar reserva</button>
        </form>

        <?php if (isset($mensaje) && $mensaje !== "") { ?>
            <div class="<?= $mensaje === 'Reserva registrada correctamente.' ? 'verde' : 'rojo'; ?>">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php } ?>

        <a href="index.php" class="volver">← Volver al menú principal</a>
    </main>
</div>
</body>
</html>