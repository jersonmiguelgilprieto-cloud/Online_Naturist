<?php
// index.php
session_start();
require 'conexion_bd/config.php';

// Si todavía no cargas productos desde la BD, dejamos $products como arreglo vacío
$products = [];
$sql = "SELECT 
            p.id,
            p.nombre       AS product_name,
            p.descripcion,
            p.precio,
            p.imagen,
            t.nombre       AS store_name
        FROM productos p
        INNER JOIN tiendas t ON p.id_tienda = t.id_tienda
        ORDER BY p.fecha_creacion DESC
        LIMIT 20";  // puedes ajustar el límite

$result = $conexion->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Naturist - Marketplace de Tiendas Naturistas</title>

  <!-- Estilos base -->
  <link rel="stylesheet" href="css/styles.css">

  <!-- SweetAlert2 para el index -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <!-- HEADER -->
  <header class="header">
    <div class="logo">
      <span>Online Naturist</span>
    </div>

    <nav class="nav">
      <a href="#inicio">Inicio</a>
      <a href="#productos">Productos</a>
      <a href="#tiendas">Tiendas</a>
      <a href="#ofertas">Ofertas</a>
      <a href="#blog">Blog</a>
      <a href="#ayuda">Ayuda</a>
    </nav>

    <div class="user-actions">
      <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] !== null): ?>
        <div class="user-menu">
          <button class="user-menu-toggle">
            👤 <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
          </button>
          <div class="user-menu-dropdown">
            <a href="#">Mi perfil</a>
            <a href="#">Mis pedidos</a>
            <?php if (empty($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'tienda'): ?>
               <a href="Modulos/convertir_tienda.php">Quiero vender</a>
            <?php else: ?>
              <a href="Modulos/panel_tienda.php">Panel de tienda</a>
            <?php endif; ?>
            <a href="Modulos/logout.php" class="logout-link">Cerrar sesión</a>
          </div>
        </div>
      <?php else: ?>
        <a href="formularios/inicios.php"><button>Iniciar sesión</button></a>
        <a href="formularios/crear_usuario.php"><button>Registrarse</button></a>
      <?php endif; ?>

      <a href="#carrito" class="cart-link">🛒 Carrito (0)</a>
    </div>
  </header>

  <!-- BANNER / HERO -->
  <section id="inicio" class="hero">
    <div class="hero-content">
      <h1>El marketplace de tiendas naturistas</h1>
      <p>Descubre productos naturales, suplementos, cosmética natural, alimentos, medicina entre otros en tiendas verificadas.</p>
      <form class="search-bar">
        <input type="text" placeholder="Buscar productos, marcas o tiendas...">
        <select>
          <option value="">Todas las categorías</option>
          <option>Vitaminas y Suplementos</option>
          <option>Belleza Natural</option>
          <option>Alimentos Saludables</option>
          <option>Aromaterapia</option>
          <option>Cuidado Personal</option>
          <option>Medicina Natural</option>
          <option>Otros</option>
        </select>
        <button type="submit">Buscar</button>
      </form>
    </div>
  </section>

  <!-- CATEGORÍAS DESTACADAS -->
  <section class="categories">
    <h2>Categorías destacadas</h2>
    <div class="category-grid">
      <article class="category-card">Vitaminas y Suplementos</article>
      <article class="category-card">Belleza Natural</article>
      <article class="category-card">Alimentos Saludables</article>
      <article class="category-card">Cuidado personal</article>
      <article class="category-card">Medicina Natural</article>
    </div>
  </section>

  <!-- LISTADO DE PRODUCTOS -->
  <section id="productos" class="product-section">
    <div class="section-header">
      <h2>Productos naturistas</h2>
      <div class="filters">
        <select>
          <option>Ordenar por: Relevancia</option>
          <option>Precio: menor a mayor</option>
          <option>Precio: mayor a menor</option>
          <option>Mejor valorados</option>
        </select>
      </div>
    </div>

    <div class="layout">
      <!-- FILTROS LATERALES -->
      <aside class="sidebar">
        <h3>Filtros</h3>
        <div class="filter-block">
          <h4>Certificaciones</h4>
          <label><input type="checkbox"> Orgánico</label>
          <label><input type="checkbox"> Vegano</label>
          <label><input type="checkbox"> Sin azúcar añadida</label>
        </div>
        <div class="filter-block">
          <h4>Rango de precio</h4>
          <input type="number" placeholder="Mín">
          <input type="number" placeholder="Máx">
        </div>
        <div class="filter-block">
          <h4>Envío desde</h4>
          <select>
            <option>Todo Colombia</option>
            <option>Bogotá</option>
            <option>Medellín</option>
            <option>Cali</option>
          </select>
        </div>
      </aside>

      <!-- GRID DE PRODUCTOS (DINÁMICO) -->
      <div class="product-grid">
        <?php if (empty($products)): ?>
          <p>No hay productos publicados todavía.</p>
        <?php else: ?>
          <?php foreach ($products as $product): ?>
            <article class="product-card">
              <img
                src="<?= htmlspecialchars($product['imagen'] ?: 'images/placeholder.jpg') ?>"
                alt="<?= htmlspecialchars($product['product_name']) ?>"
              >
              <h3><?= htmlspecialchars($product['product_name']) ?></h3>
              <p class="store-name">
                Tienda: <?= htmlspecialchars($product['store_name']) ?>
              </p>
              <p class="price">
                $<?= number_format($product['precio'], 0, ',', '.') ?>
              </p>
              <p class="tags">Naturista</p>
              <button>Ver detalle</button>
              <button
                class="btn-secondary"
                data-product-id="<?= (int)$product['id'] ?>"
              >
                Agregar al carrito
              </button>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- TIENDAS -->
  <section id="tiendas" class="stores">
    <h2>Tiendas naturistas verificadas</h2>
    <div class="store-grid">
      <article class="store-card">
        <h3>Naturaleza Viva</h3>
        <p>Bogotá, Colombia</p>
        <p>Especialidad: superfoods y suplementos.</p>
        <button>Ver tienda</button>
      </article>

      <article class="store-card">
        <h3>EcoSalud</h3>
        <p>Medellín, Colombia</p>
        <p>Especialidad: alimentos saludables y cosmética natural.</p>
        <button>Ver tienda</button>
      </article>
    </div>
  </section>

  <!-- OFERTAS -->
  <section id="ofertas" class="offers">
    <h2>Ofertas y combos</h2>
    <p>Encuentra packs y promociones especiales de tus tiendas favoritas.</p>
  </section>

  <!-- BLOG -->
  <section id="blog" class="blog">
    <h2>Vida saludable y naturismo</h2>
    <div class="blog-grid">
      <article class="blog-card">
        <h3>¿Qué son los superfoods y cómo incluirlos en tu día a día?</h3>
        <p>Aprende a usar chia, maca, cacao y otros superalimentos en recetas sencillas.</p>
        <button>Leer más</button>
      </article>
      <article class="blog-card">
        <h3>Cosmética natural: guía básica para principiantes</h3>
        <p>Conoce los beneficios de cambiar a productos de cuidado personal naturales.</p>
        <button>Leer más</button>
      </article>
    </div>
  </section>

  <!-- AYUDA -->
  <section id="ayuda" class="help">
    <h2>Centro de ayuda</h2>
    <div class="help-grid">
      <div>
        <h3>¿Eres comprador?</h3>
        <ul>
          <li>Cómo comprar en Online_Naturist</li>
          <li>Métodos de pago y seguridad</li>
          <li>Envíos y tiempos de entrega</li>
        </ul>
      </div>
      <div>
        <h3>¿Tienes una tienda?</h3>
        <ul>
          <li>Cómo registrarte como tienda naturista</li>
          <li>Publicar y gestionar tus productos</li>
          <li>Pagos y comisiones</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- CARRITO -->
  <section id="carrito" class="cart">
    <h2>Carrito de compras</h2>
    <p>No tienes productos en el carrito (versión demo, solo contador en el header).</p>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <p>&copy; 2026 Online_Naturist. Todos los derechos reservados.</p>
    <p>La información sobre productos no sustituye el consejo médico profesional.</p>
  </footer>

  <!-- Scripts -->
  <script src="js/main.js"></script>
</body>
</html>