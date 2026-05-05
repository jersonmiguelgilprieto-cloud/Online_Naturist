<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Online Naturist</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/inicio.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php
session_start();

if (isset($_POST["botonIngresar"])) {
    include("../conexion_bd/config.php");

    $cedula   = $_POST['cedula']   ?? '';
    $password = $_POST['password'] ?? '';

    if ($cedula === '' || $password === '') {
        ?>
        <script>
            Swal.fire({
                title: "Error",
                text: "Debes ingresar cédula y contraseña.",
                icon: "error",
                confirmButtonText: "Aceptar"
            });
        </script>
        <?php
    } else {
        // Escapar cédula y contraseña (mínimo de seguridad para SQL)
        $cedula   = mysqli_real_escape_string($conexion, $cedula);
        $password = mysqli_real_escape_string($conexion, $password);

        $sql = "
            SELECT * 
            FROM usuarios 
            WHERE cedula = '$cedula' 
              AND contrasena = '$password'
            LIMIT 1
        ";
        $resultado = mysqli_query($conexion, $sql);

        if ($resultado && mysqli_num_rows($resultado) === 1) {
            $user = mysqli_fetch_assoc($resultado);

            // Guardar datos en sesión (usamos la cédula como ID)
            $_SESSION['usuario_id']     = $user['cedula'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['usuario_rol']    = $user['rol'];

            ?>
            <script>
                Swal.fire({
                    title: "¡Éxito!",
                    text: "Has iniciado sesión correctamente.",
                    icon: "success",
                    confirmButtonText: "Aceptar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "../index.php";
                    }
                });
            </script>
            <?php
        } else {
            ?>
            <script>
                Swal.fire({
                    title: "Error",
                    text: "Credenciales incorrectas.",
                    icon: "error",
                    confirmButtonText: "Reintentar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Volver al formulario de login
                        window.location.href = "inicios.php";
                    }
                });
            </script>
            <?php
        }
    }
}
?>

<div class="phone">
    <div class="screen">
        <h1 class="title">Online Naturist</h1>
        <br>
        <div class="contenedorImagen">
            <img src="/css/logo.jpeg" alt="Logo Naturist" class="logo">
        </div>
        <br><br>

        <form action="inicios.php" method="post">
            <div class="form-group">
                <label for="cedula">Cédula</label>
                <input type="text" id="cedula" name="cedula" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>

            <a href="crear_usuario.php" class="link">Registrarse</a>

            <button type="submit" class="btn" name="botonIngresar" id="botonIngresar">
                Ingresar
            </button>
        </form>
    </div>
</div>

</body>
</html>