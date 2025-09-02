<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Registro</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-3">
                <h1 style="text-align: center;">Ingrese datos</h1>
                <div style="text-align: center;">
                    <img width="100" src="../imagenes/clientes.png" alt="">
                </div>
                <form action="../controlador/insertarControlador.php" method="POST">
                    <input type="text" class="form-control mb-2" name="idCliente" placeholder="id Cliente" required>
                    <input type="text" class="form-control mb-2" name="NombresyApellidos" placeholder="Nombres y Apellidos" required>
                    <input type="text" class="form-control mb-2" name="telefono" placeholder="teléfono" required>
                    <input type="email" class="form-control mb-2" name="correo" placeholder="correo" required>
                    <input type="text" class="form-control mb-2" name="direccion" placeholder="dirección" required>
                    <input type="submit" class="btn-enviar" value="Registra">                    
                    <button onclick="window.location.href='http://localhost/majoartesanias/VIEWS/'">Volver</button>
   
                                
                </form>
               
            </div>
        </div>
    </div>

    <script>
        <?php if (isset($_SESSION['registro_exitoso']) && $_SESSION['registro_exitoso'] == true) { ?>
            alert("Gracias por registrarse");
            <?php unset($_SESSION['registro_exitoso']); ?>
        <?php } ?>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementsByName("idCliente")[0].focus();
        });
    </script>
</body>

</html>