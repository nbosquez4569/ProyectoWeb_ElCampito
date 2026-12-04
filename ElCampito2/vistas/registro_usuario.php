<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuarios</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="main">
    <div class="contenedor">
        <div class="encabezado">
            <h3>Registro de Usuarios</h3>
            <p>Complete la información del usuario</p>
        </div>
        <form method="POST" action="index.php?accion=registrar_usuario">
            <div class="campo">
                <label for="identificacion">Identificación</label>
                <input type="text" id="identificacion" name="identificacion" placeholder="Ingrese su identificación" maxlength="10" required>
            </div>
            <div class="fila">
                <div class="campo">
                    <label for="nombres">Nombres</label>
                    <input type="text" id="nombres" name="nombres" placeholder="Nombres" required>
                </div>
                <div class="campo">
                    <label for="apellidos">Apellidos</label>
                    <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos" required>
                </div>
            </div>
            <div class="campo">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
            </div>
            <div class="campo">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" placeholder="Ingrese su teléfono" maxlength="10" required>
            </div>
            <button type="submit" class="registrar" name="registrar">Registrar usuario</button>
        </form>

        <?php if (isset($mensaje) && $mensaje !== "") { ?>
            <div class="<?= $mensaje === 'Usuario registrado satisfactoriamente.' ? 'verde' : 'rojo'; ?>">
                <?= htmlspecialchars($mensaje); ?>
            </div>
        <?php } ?>

        <a href="index.php" class="volver">&larr; Volver al menú principal</a>
    </div>
</div>
</body>
</html>