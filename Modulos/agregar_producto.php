<?php
session_start();
require __DIR__ . '/../conexion_bd/config.php';

// 1. Verificar que el usuario haya iniciado sesión y sea tienda
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'tienda') {
    header('Location: formularios/inicios.php');
    exit;
}

// 2. Obtener el id_tienda correspondiente a este usuario
$usuarioId = $_SESSION['usuario_id'];

$sqlTienda = "SELECT id_tienda, nombre 
              FROM tiendas 
              WHERE usuario_id = ?";
$stmtT = $conexion->prepare($sqlTienda);
$stmtT->bind_param('i', $usuarioId);
$stmtT->execute();
$resultT = $stmtT->get_result();
$tienda = $resultT->fetch_assoc();

if (!$tienda) {
    die('No se encontró la tienda asociada a este usuario.');
}

$idTienda = (int)$tienda['id_tienda'];

// 3. Definir categorías
$categorias = [
    1  => 'Vitaminas y Suplementos',
    2  => 'Belleza Natural',
    3  => 'Alimentos Saludables',
    4  => 'Aromaterapia',
    5  => 'Cuidado Personal',
    6  => 'Medicina Natural',
    99 => 'Otros'
];

// 4. Inicializar variables de formulario
$nombre        = $_POST['nombre']        ?? '';
$descripcion   = $_POST['descripcion']   ?? '';
$precio        = $_POST['precio']        ?? '';
$stock         = $_POST['stock']         ?? '';
$imagen        = $_POST['imagen']        ?? '';
$categoria_id  = $_POST['categoria_id']  ?? null;
$errores       = [];
$exito         = false;

// 5. Procesar envío del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validaciones básicas
    if ($nombre === '')        $errores[] = 'El nombre del producto es obligatorio.';
    if ($descripcion === '')   $errores[] = 'La descripción es obligatoria.';

    // precio viene formateado con puntos, ej: "20.000"
    $precio_limpio = str_replace('.', '', $precio);

    if ($precio_limpio === '' || !is_numeric($precio_limpio) || $precio_limpio <= 0) {
        $errores[] = 'El precio debe ser un número mayor a 0.';
    }

    if ($stock === '' || !ctype_digit($stock) || (int)$stock < 0) {
        $errores[] = 'El stock debe ser un número entero mayor o igual a 0.';
    }

    if ($categoria_id === '' || $categoria_id === null) {
        $errores[] = 'La categoría es obligatoria.';
    } elseif (!array_key_exists((int)$categoria_id, $categorias)) {
        $errores[] = 'La categoría seleccionada no es válida.';
    }

    if (empty($errores)) {
        // Preparar INSERT seguro
        $sql = "INSERT INTO productos 
                (id_tienda, categoria_id, nombre, descripcion, precio, stock, imagen)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);

        $categoria_id_int = (int)$categoria_id;
        $precioDecimal    = (float)$precio_limpio;
        $stockInt         = (int)$stock;

        $stmt->bind_param(
            'iissdis',
            $idTienda,
            $categoria_id_int,
            $nombre,
            $descripcion,
            $precioDecimal,
            $stockInt,
            $imagen
        );

        if ($stmt->execute()) {
            $exito = true;
            // Limpiar campos tras éxito
            $nombre = $descripcion = $precio = $stock = $imagen = '';
            $categoria_id = null;
        } else {
            $errores[] = 'Error al guardar el producto en la base de datos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar producto</title>
    <link rel="stylesheet" href="../css/agregar_productos.css">
</head>
<body>

<div class="phone">
    <div class="screen">
        <h1 class="title">Agregar producto</h1>
        <p>Tienda: <?php echo htmlspecialchars($tienda['nombre']); ?></p>
        <a class="volver-link" href="panel_tienda.php">&larr; Volver al panel</a>
    </div>

    <?php if (!empty($errores)): ?>
            <?php foreach ($errores as $e): ?>
                <div><?php echo htmlspecialchars($e); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($exito): ?>
        <div class="mensaje exito">
            Producto creado correctamente.
        </div>
    <?php endif; ?>

    <form action="agregar_producto.php" method="post">
        <div class="form-group">
            <label for="nombre">Nombre del producto</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                required
                value="<?php echo htmlspecialchars($nombre); ?>"
            >
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea
                id="descripcion"
                name="descripcion"
                rows="4"
                style="width: 94%; padding: 10px; border-radius: 8px; border: 1px solid rgba(0,0,0,0.2);"
                required
            ><?php echo htmlspecialchars($descripcion); ?></textarea>
        </div>

        <div class="form-group">
            <label for="precio">Precio</label>
            <input
                type="text"
                id="precio"
                name="precio"
                required
                inputmode="numeric"
                placeholder="Ej: 20.000"
                value="<?php echo htmlspecialchars($precio); ?>"
            >
        </div>

        <div class="form-group">
            <label for="stock">Stock</label>
            <input
                type="number"
                min="0"
                id="stock"
                name="stock"
                required
                value="<?php echo htmlspecialchars($stock); ?>"
            >
        </div>

        <div class="form-group">
            <label for="imagen">Imagen (ruta o nombre de archivo)</label>
            <input
                type="text"
                id="imagen"
                name="imagen"
                placeholder="ej: images/producto1.jpg"
                value="<?php echo htmlspecialchars($imagen); ?>"
            >
        </div>

        <div class="form-group">
            <label for="categoria_id">Categoría</label>
            <select
                id="categoria_id"
                name="categoria_id"
                required
                style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 8px; border: 1px solid rgba(0,0,0,0.2); background: rgba(255,255,255,0.6);"
            >
                <option value="">Selecciona una categoría</option>
                <?php foreach ($categorias as $idCat => $nombreCat): ?>
                    <option
                        value="<?php echo $idCat; ?>"
                        <?php echo ($categoria_id == $idCat) ? 'selected' : ''; ?>
                    >
                        <?php echo htmlspecialchars($nombreCat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn">
            Guardar producto
        </button>
    </form>
</div>

<script>
  // Formatear con puntos de miles mientras escribe
  const precioInput = document.getElementById('precio');

  function formatearMiles(valor) {
    valor = valor.replace(/\D/g, '');
    if (valor === '') return '';
    return valor.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  if (precioInput) {
    // Al cargar la página, por si hay valor previo
    precioInput.value = formatearMiles(precioInput.value);

    precioInput.addEventListener('input', function () {
      const posicion = this.selectionStart;
      const largoAntes = this.value.length;

      let soloDigitos = this.value.replace(/\D/g, '');
      this.value = formatearMiles(soloDigitos);

      const diferencia = this.value.length - largoAntes;
      this.selectionEnd = posicion + diferencia;
    });
  }
</script>

</body>
</html>