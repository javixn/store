<?php
require 'config.php'; 

$mensaje = '';
$mensajeTipo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];

    if ($accion === 'quitar') {
        $sku = $_POST['sku'];
        unset($_SESSION['carrito'][$sku]);
        header('Location: carrito.php');
        exit;
    }

    if ($accion === 'actualizar') {
        $sku = $_POST['sku'];
        $cantidad = (int)$_POST['cantidad'];
        if ($cantidad <= 0) {
            unset($_SESSION['carrito'][$sku]);
        } else {
            $_SESSION['carrito'][$sku] = $cantidad;
        }
        header('Location: carrito.php');
        exit;
    }

    if ($accion === 'comprar' && count($_SESSION['carrito']) > 0) {

        $cliente = 'Cliente Web';
        if (isset($_SESSION['usuario'])) {
            $cliente = $_SESSION['usuario'];
        }

        foreach ($_SESSION['carrito'] as $sku => $cantidad) {

            $buscar = $pdo->prepare('SELECT id, precio FROM productos WHERE sku = ?');
            $buscar->execute([$sku]);
            $producto = $buscar->fetch();

            if ($producto) {
                $totalLinea = $producto['precio'] * $cantidad;

                $guardar = $pdo->prepare(
                    'INSERT INTO compras (cliente, producto_id, cantidad, total) VALUES (?, ?, ?, ?)'
                );
                $guardar->execute([$cliente, $producto['id'], $cantidad, $totalLinea]);
            }
        }

        $_SESSION['carrito'] = array();
        header('Location: carrito.php?compra=ok');
        exit;
    }
}

if (isset($_GET['compra']) && $_GET['compra'] === 'ok') {
    $mensaje = '¡Tu compra se realizó con éxito! Ya quedó guardada en la base de datos y puedes verla en el botón MySQL.';
    $mensajeTipo = 'exito';
}

$items = array();
$total = 0;

foreach ($_SESSION['carrito'] as $sku => $cantidad) {

    $buscar = $pdo->prepare('SELECT * FROM productos WHERE sku = ?');
    $buscar->execute([$sku]);
    $producto = $buscar->fetch();

    if ($producto) {
        $subtotal = $producto['precio'] * $cantidad;
        $total = $total + $subtotal;

        $items[] = array(
            'sku'      => $producto['sku'],
            'nombre'   => $producto['nombre'],
            'precio'   => $producto['precio'],
            'imagen'   => $producto['imagen'],
            'cantidad' => $cantidad,
            'subtotal' => $subtotal,
        );
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart - Google Store</title>
  <!-- Google Fonts para emular la tipografía Google Sans / Roboto -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/stylecarrito.css">
</head>
<body>

  <!-- Encabezado -->
  <header>
    <div class="header-left">
      <!-- Logo de Google -->
       <a href="index2.php">
        <svg class="logo" width="24" height="24" viewBox="0 0 24 24">
          <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
          <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
          <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
          <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
        </svg>
      </a>
    </div>

    <div class="header-title">Cart</div>

  </header>

  <!-- Cuerpo de la Página -->
  <main>

    <?php if ($mensaje): ?>
      <div class="cart-alert <?= htmlspecialchars($mensajeTipo) ?>"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>

      <!-- Estado vacío: exactamente el diseño original -->
      <section class="empty-cart-section">
        <h1>Your cart is empty</h1>
          <a href="index2.php" class="btn-continue">Continue shopping</a>
      </section>

    <?php else: ?>

      <!-- Carrito con productos: se llena con lo que el usuario agregó desde
           las páginas de producto (Buy / Pre-order / Select this plan) -->
      <div class="cart-header-row">
        <h1>Your cart</h1>
        <span><?= count($items) ?> <?= count($items) === 1 ? 'item' : 'items' ?></span>
      </div>

      <div class="cart-items-card">
        <?php foreach ($items as $it): ?>
          <div class="cart-item-row">
            <img class="cart-item-img" src="img/<?= htmlspecialchars($it['imagen']) ?>" alt="<?= htmlspecialchars($it['nombre']) ?>" onerror="this.style.visibility='hidden'">

            <div class="cart-item-info">
              <h3><?= htmlspecialchars($it['nombre']) ?></h3>
              <div class="cart-item-price">$<?= number_format($it['precio'], 2) ?> c/u</div>
              <form method="POST" style="margin-top:10px; display:flex; align-items:center; gap:10px;">
                <input type="hidden" name="accion" value="actualizar">
                <input type="hidden" name="sku" value="<?= htmlspecialchars($it['sku']) ?>">
                <div class="cart-item-qty-form">
                  <label style="font-size:13px; color:#444746;">Cant.</label>
                  <input type="number" name="cantidad" value="<?= (int)$it['cantidad'] ?>" min="0" max="99">
                </div>
                <button type="submit" class="btn-small">Actualizar</button>
              </form>
              <form method="POST" style="margin-top:8px;">
                <input type="hidden" name="accion" value="quitar">
                <input type="hidden" name="sku" value="<?= htmlspecialchars($it['sku']) ?>">
                <button type="submit" class="btn-remove">Quitar</button>
              </form>
            </div>

            <div class="cart-item-subtotal">$<?= number_format($it['subtotal'], 2) ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="cart-summary">
        <div>
          <div class="cart-total-label">Total</div>
          <div class="cart-total-amount">$<?= number_format($total, 2) ?></div>
        </div>
        <form method="POST">
          <input type="hidden" name="accion" value="comprar">
          <button type="submit" class="btn-checkout">Comprar ahora</button>
        </form>
      </div>

    <?php endif; ?>

    <section class="saved-for-later-card">
      <h2>Saved for later</h2>
      <div class="divider"></div>
      <div class="saved-info">
        <h3>No items saved yet</h3>
        <p>Add items you're not buying today to this list</p>
      </div>
    </section>
  </main>

  <!-- Pie de Página -->
  <footer>
    <div class="footer-content">
      <div class="flag-container">
        <!-- SVG Bandera de Estados Unidos -->
        <svg class="flag-icon" viewBox="0 0 640 480">
          <g fill-rule="evenodd" stroke-width="1pt">
            <path fill="#bd3d44" d="M0 0h640v480H0z"/>
            <path fill="#fff" d="M0 36.9h640v36.9H0zm0 73.8h640v36.9H0zm0 73.9h640v36.9H0zm0 73.8h640v36.9H0zm0 73.9h640v36.9H0zm0 73.8h640v36.9H0z"/>
            <path fill="#192f5d" d="M0 0h280v258.5H0z"/>
          </g>
        </svg>
        <span>United States</span>
      </div>
      <div class="footer-links">
        <a href="https://policies.google.com/privacy">Privacy</a>
        <a href="https://safety.google/intl/en_US/products/nest/">Google Nest Commitment to Privacy</a>
        <a href="https://store.google.com/intl/en-US_us/about/device-terms/">Sales Terms</a>
        <a href="https://policies.google.com/terms?hl=en-US&gl=us&client_theme=dark">Terms of Service</a>
        <a href="https://www.google.com/about/careers/applications/hardware/?&src=Online/Direct/MadebyGoogle">Careers</a>
      </div>
    </div>
  </footer>

</body>
</html>
