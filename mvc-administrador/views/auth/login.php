<!DOCTYPE html>
<html lang="es">
<head>
    <title>Iniciar Sesión</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <?php if(isset($error)): ?>
            <p style="color:red;"><?= $error ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="usuario" placeholder="Usuario" class="form-control" required autocomplete="username">

            <div style="position: relative;">
                <input type="password" name="clave" id="clave" placeholder="Contraseña" class="form-control" required autocomplete="current-password" style="padding-right: 40px;">
                <span id="toggleIcon" onclick="mostrarClave()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">👁️</span>
            </div>

            <input type="submit" value="Ingresar" class="btn-enviar">
        </form>
        <p>¿No tienes cuenta? <a href="index.php?action=register">Regístrate aquí</a></p>
    </div>

    <script>
        function mostrarClave() {
            const campo = document.getElementById("clave");
            const icono = document.getElementById("toggleIcon");

            if (campo.type === "password") {
                campo.type = "text";
                icono.textContent = "🙈";
            } else {
                campo.type = "password";
                icono.textContent = "👁️";
            }
        }
    </script>
</body>
</html>
