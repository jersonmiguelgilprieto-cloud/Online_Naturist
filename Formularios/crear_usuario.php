<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="../css/registro.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
      // Limitar fecha de nacimiento a mayores de 18 años (lado cliente)
      document.addEventListener('DOMContentLoaded', () => {
        const fechaInput = document.getElementById('fecha_nc');
        if (!fechaInput) return;

        const hoy = new Date();
        hoy.setFullYear(hoy.getFullYear() - 18); // 18 años atrás

        const year  = hoy.getFullYear();
        const month = String(hoy.getMonth() + 1).padStart(2, '0');
        const day   = String(hoy.getDate()).padStart(2, '0');

        const maxDate = `${year}-${month}-${day}`;
        fechaInput.max = maxDate;
      });
    </script>
</head>
<body>
<?php
// Inicializar variables para que existan siempre
$fecha_nc   = $_POST["fecha_nc"]   ?? '';
$nombre     = $_POST["nombre"]     ?? '';
$apellido   = $_POST['apellido']   ?? '';
$cedula     = $_POST['cedula']     ?? '';
$correo     = $_POST['correo']     ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if (isset($_POST["botonregistrarse"])) {

    date_default_timezone_set("America/Bogota");
    $fechaActual = date("Y-m-d H:i:s");

    include("../conexion_bd/config.php");

    // Validación básica
    $errores = [];

    if ($nombre === '')     $errores[] = 'El nombre es obligatorio.';
    if ($apellido === '')   $errores[] = 'El apellido es obligatorio.';
    if ($cedula === '') {   
        $errores[] = 'La cédula es obligatoria.';
    } elseif (!preg_match('/^\d{10}$/', $cedula)) {
            $errores[] = 'La cédula debe tener exactamente 10 dígitos.';
    }
    if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Correo inválido.';
    }
    if (strlen($contrasena) < 6) {
        $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
    }

    // Validar mayoría de edad (18+)
    if ($fecha_nc === '') {
        $errores[] = 'La fecha de nacimiento es obligatoria.';
    } else {
        $fechaNacimiento = DateTime::createFromFormat('Y-m-d', $fecha_nc);
        $hoy = new DateTime();
        $diff = $hoy->diff($fechaNacimiento);

        if (!$fechaNacimiento) {
            $errores[] = 'Fecha de nacimiento inválida.';
        } elseif ($diff->y < 18) {
            $errores[] = 'Debes ser mayor de 18 años para registrarte.';
        }
    }

    if (empty($errores)) {

        // Encriptar contraseña
        //$hash = password_hash($contrasena, PASSWORD_DEFAULT);

        // Escapar datos para evitar inyección
        $cedula       = mysqli_real_escape_string($conexion, $cedula);
        $nombre       = mysqli_real_escape_string($conexion, $nombre);
        $apellido     = mysqli_real_escape_string($conexion, $apellido);
        $correo       = mysqli_real_escape_string($conexion, $correo);
        $fecha_nc     = mysqli_real_escape_string($conexion, $fecha_nc);
        $fechaActual  = mysqli_real_escape_string($conexion, $fechaActual);

        $sql = "INSERT INTO usuarios 
                (cedula, nombre, apellido, email, contrasena, fecha_nacimiento, fecha_creacion, rol)
                VALUES 
                ('$cedula','$nombre','$apellido','$correo','$contrasena','$fecha_nc','$fechaActual','cliente')";

        $resultado = mysqli_query($conexion, $sql);

        if ($resultado) { ?>
            <script>
                Swal.fire({
                    title: "¡Éxito!",
                    text: "Tu cuenta se creó correctamente.",
                    icon: "success",
                    confirmButtonText: "Aceptar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "../Formularios/inicios.php";
                    }
                });
            </script>
        <?php
        } else { ?>
            <script>
                Swal.fire({
                    title: "Error",
                    text: "Algo salió mal al guardar en la base de datos.",
                    icon: "error",
                    confirmButtonText: "Reintentar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "../Formularios/crear_usuario.php";
                    }
                });
            </script>
        <?php
        }
    } else {
        // Mostrar errores de validación en SweetAlert (sin perder datos del formulario)
        $mensajeErrores = implode("\n", $errores);
        ?>
        <script>
            Swal.fire({
                title: "Error de validación",
                text: "<?= htmlspecialchars($mensajeErrores) ?>",
                icon: "warning",
                confirmButtonText: "Corregir"
            });
        </script>
        <?php
    }
}
?>
<div class="phone">
    <div class="screen">
        <h1 class="title">Registrarse</h1>
    </div>
    <br>
    <form action="crear_usuario.php" method="post">
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                required
                value="<?= htmlspecialchars($nombre) ?>"
            >
        </div>

        <div class="form-group">
            <label for="apellido">Apellido</label>
            <input
                type="text"
                id="apellido"
                name="apellido"
                required
                value="<?= htmlspecialchars($apellido) ?>"
            >
        </div>

        <div class="form-group">
            <label for="cedula">Cédula</label>
            <input
                type="text"
                id="cedula"
                name="cedula"
                required
                maxlength="10"
                pattern="\d{10}"
                title="La cédula debe tener exactamente 10 números"
                value="<?= htmlspecialchars($cedula) ?>"
            >
        </div>

        <div class="form-group">
            <label for="correo">Correo</label>
            <input
                type="email"
                id="correo"
                name="correo"
                required
                value="<?= htmlspecialchars($correo) ?>"
            >
        </div>

        <div class="form-group">
            <label for="contrasena">Contraseña</label>
            <input
                type="password"
                id="contrasena"
                name="contrasena"
                required
            >
        </div>

        <div class="form-group">
            <label for="fecha_nc">Fecha de nacimiento</label>
            <input
                type="date"
                id="fecha_nc"
                name="fecha_nc"
                required
                value="<?= htmlspecialchars($fecha_nc) ?>"
            >
            <br><br>
        </div>

        <button type="submit" class="btn" name="botonregistrarse" id="botonregistrarse">
            Registrarse
        </button>
    </form>
</div>
</body>
</html>         