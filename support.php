<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Google Store - Hardware Support & Products</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="css/stylesupport.css">
</head>
<body>

    <!-- Fixed Header Container -->
    <div class="nav-wrapper" id="navWrapper">
        <header class="navbar">
            <div class="nav-left">
                <!-- Google Multi-color Logo SVG envuelto en <a> con enlace -->
                <a href="index2.php" title="Google Store Home">
                  <svg class="google-logo" viewBox="0 0 24 24">
                      <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                      <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                      <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                      <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                  </svg>
                </a>
                <ul class="nav-links">
                    <li><a href="phone.php">Phones</a></li>
                    <li><a href="wires.php">Fi Wireless</a></li>
                    <li><a href="watch.php">Watches & Trackers</a></li>
                    <li><a href="earbuds.php">Earbuds</a></li>
                    <li><a href="smarthome.php">Smart Home</a></li>
                    <li><a href="tablets.php">Tablets</a></li>
                    <li><a href="accesorios.php">Accessories</a></li>
                    <li><a href="offerts.php">Offers</a></li>
                    <li><a href="support.php">Support</a></li>
                </ul>
            </div>
            <div class="nav-right">
                <!-- 2. Enlace Tiendas / Stores -->
                <a href="URL_TIENDAS_AQUI" class="nav-icon-btn" title="Stores">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    <span>Stores</span>
                </a>
                <!-- 3. Enlace Carrito / Cart -->
                <a href="carrito.php" class="nav-icon-btn" title="Cart" id="cartBtn">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                    <span class="cart-badge" id="cartCount" style="<?php echo $totalCarrito > 0 ? 'display:flex;' : 'display:none;'; ?>"><?php echo $totalCarrito; ?></span>
                </a>
                <!-- 4. Enlace MySQL -->
                <a class="nav-icon-btn mysql-btn" title="Ver base de datos MySQL" href="admin.php" target="_blank">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M12 3C7.58 3 4 4.79 4 7s3.58 4 8 4 8-1.79 8-4-3.58-4-8-4zM4 9v3c0 2.21 3.58 4 8 4s8-1.79 8-4V9c0 2.21-3.58 4-8 4s-8-1.79-8-4zm0 6v3c0 2.21 3.58 4 8 4s8-1.79 8-4v-3c0 2.21-3.58 4-8 4s-8-1.79-8-4z"/></svg>
                    <span>MySQL</span>
                </a>
                <!-- 6. Enlace Iniciar Sesión / Sign In -->
                <a href="login.php" class="btn-sign-in">Sign in</a>
            </div>
        </header>
    </div>

    <div class="nav-spacer"></div>

  <!-- ================= 1. SUPPORT HEADER & QUICK HELP ================= -->
  <section class="section-container text-center" style="margin-top: 40px;">
    <h1 class="main-title">Google Hardware Support.<br>We’re here to help.</h1>
    <h2 class="sub-title">Quick help</h2>

    <div class="grid-2" style="max-width: 800px; margin: 0 auto 80px auto;">
      <div class="support-card">
        <div class="support-icon-blue"><img src="img/supporticon2.svg" alt=""></div>
        <h3>Start a repair</h3>
      </div>
      <div class="support-card">
        <div class="support-icon-blue"><img src="img/supporticon3.svg" alt=""></div>
        <h3>Manage orders</h3>
      </div>
    </div>

<!-- What do you need help with? -->
    <h2 class="sub-title">What do you need help with?</h2>
    <div class="grid-4" style="margin-bottom: 24px;">
      <a href="carrito.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <img src="img/su1.png" alt="Shopping and orders" class="help-device-img">
        <span class="help-device-title">Shopping and orders</span>
      </a>
      <a href="phone.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <img src="img/su2.png" alt="Pixel phone" class="help-device-img">
        <span class="help-device-title">Pixel phone</span>
      </a>
      <a href="watch.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <img src="img/su3.png" alt="Pixel Watch" class="help-device-img">
        <span class="help-device-title">Pixel Watch</span>
      </a>
      <a href="#" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <img src="img/su5.png" alt="Pixel Tablet" class="help-device-img">
        <span class="help-device-title">Pixel Tablet</span>
      </a>
    </div>

    <div class="grid-3" style="max-width: 960px; margin: 0 auto 96px auto;">
      <a href="earbuds.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <img src="img/su4.png" alt="Pixel Buds" class="help-device-img">
        <span class="help-device-title">Pixel Buds</span>
      </a>
      <a href="smarthome.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <img src="img/su6.png" alt="Smart Home" class="help-device-img">
        <span class="help-device-title">Smart Home</span>
      </a>
      <a href="" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <img src="img/su7.png" alt="Fitbit" class="help-device-img">
        <span class="help-device-title">Fitbit</span>
      </a>
    </div>
  </section>

  <!-- ================= 3. SUPPORT RESOURCES GRID ================= -->
  <section class="section-container">
    <h2 class="sub-title text-center" style="margin-bottom: 48px;">Check out these support resources</h2>
    
    <div class="grid-2" style="margin-bottom: 48px;">
      <div class="card-rounded">
        <div class="card-img-wrapper">
          <img src="img/sup1.png" alt="Device financing">
        </div>
        <div class="text-center" style="width: 100%;">
          <div style="font-size: 24px; color: var(--google-blue); margin-bottom: 8px;"></div>
          <h4 style="font-size: 18px; margin-bottom: 8px;">Device financing</h4>
          <p style="font-size: 14px; color: var(--text-sub); margin-bottom: 16px;">Use Google Store Financing to get 0% APR on qualified purchases with equal monthly payments. All with no annual fee.</p>
        </div>
      </div>

      <div class="card-rounded">
        <div class="card-img-wrapper">
          <img src="img/sup2.png" alt="Trade-in Information">
        </div>
        <div class="text-center" style="width: 100%;">
          <div style="font-size: 24px; color: var(--google-blue); margin-bottom: 8px;"></div>
          <h4 style="font-size: 18px; margin-bottom: 8px;">Trade-in Information</h4>
          <p style="font-size: 14px; color: var(--text-sub); margin-bottom: 16px;">Get credit toward your new phone when you trade in your old one.</p>
        </div>
      </div>
    </div>

    <!-- Nest Check & Pixel Care+ -->
    <div class="grid-2" style="margin-bottom: 64px;">
      <div class="card-rounded">
        <div class="card-img-wrapper">
          <img src="img/sup3.png" alt="Nest compatibility checker">
        </div>
        <div class="text-center" style="width: 100%;">
          <h4 style="font-size: 18px; margin-bottom: 8px;">Nest compatibility checker</h4>
          <p style="font-size: 14px; color: var(--text-sub); margin-bottom: 16px;">Determine if a Nest thermostat is compatible with your heating and cooling system.</p>
        </div>
      </div>

      <div class="card-rounded">
        <div class="card-img-wrapper">
          <img src="img/sup4.png" alt="Pixel Care+">
        </div>
        <div class="text-center" style="width: 100%;">
          <h4 style="font-size: 18px; margin-bottom: 8px;">Pixel Care+</h4>
          <p style="font-size: 14px; color: var(--text-sub); margin-bottom: 16px;">Get Pixel coverage against accidental damage, mechanical failures, and more.</p>
        </div>
      </div>
    </div>

    <!-- 3 Cards Grid (Pixel Setup, Youtube, Appointments) -->
    <div class="grid-3">
      <div class="card-rounded text-center">
        <div class="card-img-wrapper"><img src="img/sup5.png" alt="Pixel setup help"></div>
        <div style="font-size: 20px; color: var(--google-blue); margin-bottom: 8px;"></div>
        <h4>Pixel setup help</h4>
        <p style="font-size: 13px; color: var(--text-sub); margin: 8px 0 16px 0;">24/7, free online support from Pixel experts via phone or chat.</p>
      </div>

      <div class="card-rounded text-center">
        <div class="card-img-wrapper"><img src="img/sup6.png" alt="Device info on YouTube"></div>
        <div style="font-size: 20px; color: var(--google-blue); margin-bottom: 8px;"></div>
        <h4>Device info on YouTube</h4>
        <p style="font-size: 13px; color: var(--text-sub); margin: 8px 0 16px 0;">Watch videos about the latest Pixel news and get help with troubleshooting.</p>
      </div>

      <div class="card-rounded text-center">
        <div class="card-img-wrapper"><img src="img/sup7.png" alt="In-person appointments"></div>
        <div style="font-size: 20px; color: var(--google-blue); margin-bottom: 8px;"></div>
        <h4>In-person appointments</h4>
        <p style="font-size: 13px; color: var(--text-sub); margin: 8px 0 16px 0;">Let's help you pick the perfect Pixel device or get you set up.</p>
      </div>
    </div>
  </section>

<!-- ================= 4. CONTACT US GRID (BLUE ICONS) ================= -->
  <section class="section-container text-center">
    <h2 class="main-title" style="margin-bottom: 8px;">Contact us</h2>
    <p style="color: var(--text-sub); margin-bottom: 48px;">Choose what you need help with and get connected with the right agent</p>

    <div class="grid-4" style="margin-bottom: 24px;">
      <a href="carrito.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <svg class="help-icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0"/></svg>
        <span class="help-device-title">Retail and orders</span>
      </a>
      <a href="phone.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <svg class="help-icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
        <span class="help-device-title">Pixel phone</span>
      </a>
      <a href="watch.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <svg class="help-icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="7"/><polyline points="12 9 12 12 13.5 13.5"/><path d="M16.51 17.35l-.85 3.19a1 1 0 01-.97.74H9.31a1 1 0 01-.97-.74l-.85-3.19M16.51 6.65l-.85-3.19a1 1 0 00-.97-.74H9.31a1 1 0 00-.97.74l-.85 3.19"/></svg>
        <span class="help-device-title">Pixel Watch</span>
      </a>
      <a href="smarthome.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <svg class="help-icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <span class="help-device-title">Smart Home</span>
      </a>
    </div>

    <div class="grid-4">
      <a href="tablets.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <svg class="help-icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        <span class="help-device-title">Pixel Tablet</span>
      </a>
      <a href="earbuds.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <svg class="help-icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18v-6a9 9 0 0118 0v6"/><path d="M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3z"/></svg>
        <span class="help-device-title">Pixel Buds</span>
      </a>
      <a href="watch.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <svg class="help-icon-blue" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="6" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="18" r="2"/><circle cx="6" cy="12" r="2"/><circle cx="18" cy="12" r="2"/></svg>
        <span class="help-device-title">Fitbit</span>
      </a>
      <a href="watch.php" target="_blank" rel="noopener noreferrer" class="help-device-card">
        <svg class="help-icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="4" width="12" height="16" rx="3"/><line x1="10" y1="1" x2="14" y2="1"/><line x1="10" y1="23" x2="14" y2="23"/></svg>
        <span class="help-device-title">Fitbit Ace LTE</span>
      </a>
    </div>
  </section>


  <!-- ================= 7. FOOTER ================= -->
  <footer>
    <div class="footer-container">
      <div class="footer-brand">Google Store</div>

      <div class="footer-links-grid">
        <div class="footer-col">
          <h5>About</h5>
          <ul>
            <li><a href="#">Google Store</a></li>
            <li><a href="#">Google Careers</a></li>
            <li><a href="#">Sustainability</a></li>
            <li><a href="#">Press</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5>Orders</h5>
          <ul>
            <li><a href="#">Track order</a></li>
            <li><a href="#">Reorder</a></li>
            <li><a href="#">Terms of Sale</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5>Support</h5>
          <ul>
            <li><a href="#">Contact us</a></li>
            <li><a href="#">Disability support</a></li>
            <li><a href="#">Returns</a></li>
            <li><a href="#">Recycling</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5>Sustainability</h5>
          <ul>
            <li><a href="#">Clean energy</a></li>
            <li><a href="#">Circular economy</a></li>
            <li><a href="#">Impact reports</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div style="display: flex; gap: 24px;">
          <span>United States</span>
          <a href="#" style="color: var(--text-sub); text-decoration: none;">Privacy</a>
          <a href="#" style="color: var(--text-sub); text-decoration: none;">Google Store Terms</a>
          <a href="#" style="color: var(--text-sub); text-decoration: none;">Terms of Service</a>
        </div>
        <div>© 2026 Google LLC</div>
      </div>
    </div>
  </footer>

    <script src="js/main.js"></script>
</body>
</html>