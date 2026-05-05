<?php
session_start();
include( __DIR__ . "/../conexion_bd/config.php");

// Solo usuarios logueados y que aún no sean tienda
if (
    !isset($_SESSION['usuario_id']) ||
    !isset($_SESSION['usuario_rol']) ||
    $_SESSION['usuario_rol'] === 'tienda'
) {
    header('Location: ../index.php');
    exit;
}

$errores       = [];
$nombre_tienda = $_POST['nombre_tienda'] ?? '';
$ciudad        = $_POST['ciudad'] ?? '';
$direccion     = $_POST['direccion'] ?? '';
$descripcion   = $_POST['descripcion'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($nombre_tienda === '') $errores[] = 'El nombre de la tienda es obligatorio.';
    if ($ciudad === '')        $errores[] = 'La ciudad es obligatoria.';
    if ($direccion === '')     $errores[] = 'La dirección es obligatoria.';

    if (empty($errores)) {
        $cedulaInt     = (int) $_SESSION['usuario_id'];
        $nombre_tienda = mysqli_real_escape_string($conexion, $nombre_tienda);
        $ciudad        = mysqli_real_escape_string($conexion, $ciudad);
        $direccion     = mysqli_real_escape_string($conexion, $direccion);
        $descripcion   = mysqli_real_escape_string($conexion, $descripcion);

        date_default_timezone_set("America/Bogota");
        $fechaActual = date("Y-m-d H:i:s");
        $fechaActual = mysqli_real_escape_string($conexion, $fechaActual);

        // Actualizar el rol del usuario a "tienda"
        $sqlUpdate = "
            UPDATE usuarios 
            SET rol = 'tienda' 
            WHERE cedula = $cedulaInt
        ";
        mysqli_query($conexion, $sqlUpdate);

        // Insertar en tiendas (usuario_id = cédula)
        $sqlTienda = "
            INSERT INTO tiendas (usuario_id, nombre, ciudad, direccion, descripcion, fecha_creacion)
            VALUES ($cedulaInt, '$nombre_tienda', '$ciudad', '$direccion', '$descripcion', '$fechaActual')
        ";
        mysqli_query($conexion, $sqlTienda);

        // Actualizar la sesión
        $_SESSION['usuario_rol'] = 'tienda';

        // Redirigir por ahora al inicio
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Convertirse en tienda - Online Naturist</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/convertir_tienda.css">
    <body class="fondo">

<header class="header">
  <div class="logo">
    <img src="../css/logo.jpeg" alt="logo"> 
    <span>Online Naturist</span>
  </div>
</header>
  <?php if (!empty($errores)): ?>
    <div style="background:#ffe0e0;padding:10px;border-radius:4px;margin-bottom:10px;">
      <?php foreach ($errores as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
   
    <form method="post" class="container">

    <div class="container2">
      Conviértete en vendedor
    </div>

    <div class="container3">
      Completa la información de tu tienda para empezar a vender tus productos.
    </div>

    <div class="card">
    <form method="post" style="max-width:500px;">
    <p>
      <label>Nombre de la tienda<br>
        <input type="text" name="nombre_tienda" value="<?= htmlspecialchars($nombre_tienda) ?>" required>
      </label>
    </p>
    <p>
      <label>Ciudad<br>
        <input type="text" name="ciudad" value="<?= htmlspecialchars($ciudad) ?>" required>
      </label>
    </p>
    <p>
      <label>Dirección<br>
        <input type="text" name="direccion" value="<?= htmlspecialchars($direccion) ?>" required>
      </label>
    </p>
    <p>
      <label>Descripción breve<br>
        <textarea name="descripcion" rows="4" style="width:100%;"><?= htmlspecialchars($descripcion) ?></textarea>
      </label>
    </p>
    <p>
      <button type="submit">Guardar datos</button>
    </p>
  </form>
</section>

</body>
</html>