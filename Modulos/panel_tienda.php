<?php
session_start();
require __DIR__ . '/../conexion_bd/config.php';

// 1. Verificar que el usuario haya iniciado sesión y sea tienda
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'tienda') {
    header('Location: formularios/inicios.php');
    exit;
}

// 2. Obtener el identificador del usuario actual
$usuarioId = $_SESSION['usuario_id']; // Debe coincidir con tiendas.usuario_id

// 3. Consultar los datos de la tienda asociada a este usuario
$sql = "SELECT id_tienda, usuario_id, nombre, ciudad, direccion, descripcion, fecha_creacion
        FROM tiendas
        WHERE usuario_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param('i', $usuarioId); // 'i' porque usuario_id es INT(10)
$stmt->execute();
$result = $stmt->get_result();
$tienda = $result->fetch_assoc();

if (!$tienda) {
    die('No se encontró la tienda asociada a este usuario.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de tienda</title>
    <link rel="stylesheet" href="../css/panel_tienda.css">
</head>
<body class="fondo">

<header class="header-tienda">
    <div class="left">
        <img src="../css/logoredondo.png" alt="logo">
        <div class="titulo">
            <span>Tu tienda</span>
            <small>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></small>
         </div>
    </div>
    <div class="right">
        <a href="../index.php">Ir al inicio</a>
        <a href="logout.php">Cerrar sesión</a>
    </div>
</header>

<main class="panel-tienda">
    <!-- Información de la tienda -->
    <section class="card">
        <h2>Datos de tu tienda</h2>
        <p><strong>ID tienda:</strong> <?php echo htmlspecialchars($tienda['id_tienda']); ?></p>
        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($tienda['nombre']); ?></p>
        <p><strong>Ciudad:</strong> <?php echo htmlspecialchars($tienda['ciudad']); ?></p>
        <p><strong>Dirección:</strong> <?php echo htmlspecialchars($tienda['direccion']); ?></p>
        <p><strong>Fecha de creación:</strong> <?php echo htmlspecialchars($tienda['fecha_creacion']); ?></p>
        <p><strong>Descripción:</strong></p>
        <div class="descripcion-box">
         <?php  echo nl2br(htmlspecialchars($tienda['descripcion'])); ?>   
        </div>
    </section>

    <!-- Acciones de la tienda -->
    <aside class="card acciones-lista">
        <h2>Acciones</h2>
        <ul>
            <li><a href="agregar_producto.php">Agregar producto</a></li>
            <li><a href="#">Ver mis productos</a></li>
            <li><a href="#">Ver pedidos</a></li>
            <li><a href="#">Editar datos de mi tienda</a></li>
        </ul>
    </aside>
</main>

</body>
</html>