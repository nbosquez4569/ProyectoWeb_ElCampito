  <?php if (isset($mensaje) &&$mensaje !== "") { ?>
        <div class="<?= $mensaje === 'Usuario registrado satisfactoriamente.' ? 'verde' : 'rojo'; ?>">
            <?= htmlspecialchars($mensaje); ?>
        </div>
    <?php } ?>

    <a href="index.php" class="volver">&larr; Volver al menú principal</a>
</div>