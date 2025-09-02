<?php
// Iniciar sesión si no está iniciada
if (!isset($_SESSION)) {
    session_start();
}

// Generar token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if (isset($_GET['error'])): ?>
    <script>
        alert("<?= htmlspecialchars($_GET['error']) ?>");
    </script>
<?php endif; ?>

<?php if (isset($_GET['success'])): ?>
    <script>
        alert("Cliente registrado correctamente.");
        window.onload = function() {
            const idInput = document.querySelector('input[name="idCliente"]');
            if (idInput) {
                idInput.focus();
            }
        };
    </script>
<?php endif; ?>

    <!-- Botón para cerrar sesión -->
    <form action="index.php?action=logout" method="post" class="logout-form">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <button type="submit" class="logout-btn">
            <span class="logout-text">Cerrar sesión</span>
        </button>
    </form>

    <!-- Imagen decorativa -->
    <img src="imagenes/clientes.png" alt="Cliente" width="100">

    <!-- Botón para crear nuevo cliente -->
    <a href="index.php?action=create" class="btn-enviar">Nuevo Cliente</a>
    
    <!-- Tabla responsive de clientes -->
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th style="text-align: center;"><img width="40" src="imagenes/id.png" alt=""></th>
                   <th style="text-align: center;"><img width="40" src="imagenes/nombre.png" alt=""></th>
                    <th style="text-align: center;"><img width="40" src="imagenes/telefono.png" alt=""></th>
                    <th style="text-align: center;"><img width="40" src="imagenes/mail.png" alt=""></th>
                    <th style="text-align: center;"><img width="40" src="imagenes/direccion.png" alt=""></th>
                    <th style="text-align: center;"><img width="40" src="imagenes/acciones.png" alt=""></th>
                   
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($clientes)): ?>
                    <tr>
                        <td data-label="ID"><?= $row['idCliente'] ?></td>
                        <td data-label="Nombre"><?= $row['NombresyApellidos'] ?></td>
                        <td data-label="Teléfono"><?= $row['telefono'] ?></td>
                        <td data-label="Correo"><?= $row['correo'] ?></td>
                        <td data-label="Dirección"><?= $row['direccion'] ?></td>
                        <td data-label="Acciones">
                            <a href="index.php?action=edit&id=<?= $row['idCliente'] ?>" class="btn-editar">Editar</a>
                            <a href="index.php?action=delete&id=<?= $row['idCliente'] ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que quieres eliminar este cliente?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
