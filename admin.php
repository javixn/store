<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

require 'config.php'; // ya trae la conexión $pdo (y no vuelve a iniciar la sesión)

$productos = $pdo->query("SELECT * FROM productos")->fetchAll();

$compras = $pdo->query(
    "SELECT c.id, c.cliente, p.nombre AS producto, c.cantidad, c.total, c.fecha
     FROM compras c
     JOIN productos p ON c.producto_id = p.id
     ORDER BY c.fecha DESC"
)->fetchAll();
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Admin - Store</title>
  <link rel="stylesheet" href="css/styleadmin.css">

</head>
<body>

  <!-- NAVBAR -->
  <header class="nav">
      <div class="logo">
        <a href="index2.php">
          <svg width="24" height="24" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
          </svg>
          Store Admin
        </a>
      </div>
      <div class="acciones">
          <span class="user-badge">Hola, <?= htmlspecialchars($_SESSION['usuario']) ?></span>
          <a href="logout.php" class="logout-btn">Cerrar sesión</a>
      </div>
  </header>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="admin-wrap">
      <!-- TABLA COMPRAS -->
      <div class="table-card">
        <div class="table-card-header">
          <h2>Compras</h2>
          <span class="badge-count"><?= count($compras) ?> registros</span>
        </div>

        <?php if (empty($compras)): ?>
            <p class="empty-msg">Todavía no hay compras registradas.</p>
        <?php else: ?>
        <div class="table-container">
          <table>
              <thead>
                <tr>
                    <th>ID</th><th>Cliente</th><th>Producto</th><th>Cantidad</th><th>Total</th><th>Fecha</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($compras as $c): ?>
                <tr>
                    <td class="id-col">#<?= $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['cliente']) ?></td>
                    <td><?= htmlspecialchars($c['producto']) ?></td>
                    <td><?= $c['cantidad'] ?></td>
                    <td class="price-col">$<?= number_format($c['total'], 2) ?></td>
                    <td><?= $c['fecha'] ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
  </div>

</body>
</html>