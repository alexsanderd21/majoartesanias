<!DOCTYPE html>
<html lang="es">
<head>
    <title><?= isset($row) ? "Editar" : "Nuevo" ?> Cliente</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<form method="POST" action="index.php?action=<?= isset($row) ? 'update' : 'store' ?>">
    <?php if(isset($row)): ?>
        <input type="hidden" name="idCliente" value="<?= $row['idCliente'] ?>">
    <?php else: ?>
        <input type="text" name="idCliente" placeholder="Cédula" required>
    <?php endif; ?>

    <input type="text" name="NombresyApellidos" placeholder="Nombres y Apellidos" value="<?= $row['NombresyApellidos'] ?? '' ?>" required>
    <input type="text" name="telefono" placeholder="Teléfono" value="<?= $row['telefono'] ?? '' ?>" required>
    <input type="email" name="correo" placeholder="Correo" value="<?= $row['correo'] ?? '' ?>" required>
    <input type="text" name="direccion" placeholder="Dirección" value="<?= $row['direccion'] ?? '' ?>" required>
    <input type="submit" class="btn-enviar" value="<?= isset($row) ? 'Actualizar' : 'Crear' ?>">    
    <button onclick="window.location.href="index.php">Volver</button>
</form>


</body>
</html>  