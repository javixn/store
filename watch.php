<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Google Store - Watches & Trackers</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="css/stylewatch.css">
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




    <!-- 3. SPLIT FITBIT SECTION -->
  <section class="hero-section-full">
    <h2 class="section-title text-center" style="max-width: 800px; margin-left: auto; margin-right: auto;">
      Make every move a healthy one with Google Pixel and Fitbit.
    </h2>
      <div class="hero-card">
      <video class="hero-video" autoplay loop muted playsinline>
        <source src="img/w1.mp4" type="video/mp4">
      </video>
    </div>
  </section>

  <!-- 2. HEALTH & FITBIT FEATURED SECTION -->
  <section class="health-wrapper text-center">
    <div class="section-container" style="margin-bottom: 0;">
      <div class="health-logo">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="#ea4335"/></svg>
        <span>Google Health</span>
      </div>
      <h2 class="health-title">A new relationship<br>with your health.</h2>
      <p class="health-subtitle">Effortless tracking and personalized health coaching that's built with Gemini and adapts to you.<sup>1</sup></p>

      <!-- Athlete Card con Flotante -->
      <div class="athlete-card">
        <img src="img/fit.jpg" alt="Stephen Curry Workout">
      </div>

      <!-- Quote -->
      <div class="quote-block">
        <blockquote>“I'm excited for what this is going to mean for the world, for health and wellness.”</blockquote>
        <p class="quote-author">— Stephen Curry, Google Health Performance Advisor</p>
        <a href="#" class="btn-pill">Explore Google Health Premium</a>
      </div>
    </div>
  </section>


  <!-- 4. WHICH ONE IS RIGHT FOR YOU (PRODUCTS) -->
  <section class="section-container">
    <h2 class="section-title">Which one is right for you?</h2>
    <a href="#" class="btn-pill btn-blue" style="margin-bottom: 40px;">Compare all</a>

    <div class="grid-3">
      <!-- Item 1 -->
      <div class="product-card">
        <div>
          <div class="product-img-box">
            <img src="img/w2.jpg" alt="Google Pixel Watch 3">
          </div>
          <h3 class="product-title">Google Pixel Watch 3</h3>
          <p class="product-price">From $349.99</p>
        </div>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="pixel-watch-3">
          <button type="submit" class="btn-pill btn-blue">Pre-order</button>
        </form>
      </div>

      <!-- Item 2 -->
      <div class="product-card">
        <div>
          <div class="product-img-box">
            <img src="img/w3.jpg" alt="Google Fitbit Inspire">
          </div>
          <h3 class="product-title">Google Fitbit Inspire</h3>
          <p class="product-price">From $99.99</p>
        </div>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="fitbit-inspire">
          <button type="submit" class="btn-pill btn-blue">Buy</button>
        </form>
      </div>

      <!-- Item 3 -->
      <div class="product-card">
        <div>
          <div class="product-img-box">
            <img src="img/w4.png" alt="Google Fitbit Charge 6">
          </div>
          <h3 class="product-title">Google Fitbit Charge 6</h3>
          <p class="product-price">$159.95</p>
        </div>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="fitbit-charge-6">
          <button type="submit" class="btn-pill btn-blue">Buy</button>
        </form>
      </div>
    </div>
  </section>

  <!-- 5. BANDS SECTION -->
  <section class="section-container">
    <div style="margin-bottom: 10px;">
      <h2 class="section-title">Bands that go everywhere.<br>And go with everything.</h2>

    </div>

    <div class="grid-2">
      <div class="card-rounded">
          <img src="img/w5.jpg" alt="Google Fitbit Bands " style="border-radius:30px;">
      
      </div>

      <div class="card-rounded">
          <img src="img/w6.jpg" alt="Google Pixel Watch Bands" style="border-radius:30px;">
      </div>
    </div>
  </section>

  <!-- 6. ECOSYSTEM SECTION -->
  <section class="section-container">
    <h2 class="section-title">Wait, there's even more to love.</h2>
    <a href="#" class="btn-pill" style="margin-bottom: 32px;">Explore the ecosystem</a>

    <div class="grid-3">
      <div class="card-rounded">
        <div class="card-img-wrapper">
          <img src="img/f1.png" alt="Shop Pixel Phone">
        </div>
        <a href="phone.php" class="btn-pill">Shop Google Pixel</a>
      </div>

      <div class="card-rounded">
        <div class="card-img-wrapper">
          <img src="img/f2.png" alt="Shop Pixel Buds">
        </div>
        <a href="earbuds.php" class="btn-pill">Shop Google Pixel Buds</a>
      </div>

      <div class="card-rounded">
        <div class="card-img-wrapper">
          <img src="img/f3.png" alt="Shop Pixel Tablet">
        </div>
        <a href="tablets.php" class="btn-pill">Shop Google Pixel Tablet</a>
      </div>
    </div>
  </section>

  <!-- 7. PIXEL CARE+ BANNER -->
  <section class="section-container">
    <div class="banner-full-card" style="">
      <div class="banner-full-content">
        <p style="font-weight: 500; margin-bottom: 8px;">🛡️ Pixel Care+</p>
        <h2 style="font-size: 36px; line-height: 1.2; margin-bottom: 16px;">Google's flagship device protection program.</h2>
        <p style="color: var(--text-sub); margin-bottom: 24px;">Get peace of mind with unlimited $0 screen and battery repairs.</p>

      </div>
      <div>
        <img src="img/w7.webp" alt="Pixel Family Devices" class="banner-full-img">
      </div>
    </div>
  </section>

  <!-- 8. WHY BUY ON GOOGLE STORE -->
  <section class="section-container">
    <h2 class="section-title">Why buy on the Google Store.</h2>
    <div class="grid-4">
      <div class="feature-card">
        <div class="feature-icon">⇄</div>
        <h4>Save more when you trade in.</h4>

      </div>
      <div class="feature-card">
        <div class="feature-icon">%</div>
        <h4>Finance with 0% APR for 36 months.</h4>
   
      </div>
      <div class="feature-card">
        <div class="feature-icon">$</div>
        <h4>Get our price match promise.</h4>

      </div>
      <div class="feature-card">
        <div class="feature-icon">📦</div>
        <h4>Free shipping.</h4>

      </div>
    </div>
  </section>

    <!-- 8. Footnotes -->
  <footer class="section-container">
    <div class="footnotes">
            <p>1 Special Edition available while supplies last. Not available in all countries.</p>
            <p>2 5G service not available in all areas; speed and performance depend on factors like device configuration and capabilities, network traffic location, signal strength and signal obstruction. Actual results may vary. For more information visit g.co/fi/broadband-facts.</p>
            <p>3 0% APR with Google Store Financing on Phone and Qualifying Purchases: Google Store Financing is a credit card issued and serviced solely by Synchrony Bank and can be used only for purchases at store.google.com. Credit card application decisions are made solely by Synchrony Bank. 0% APR with equal monthly payments is available every day on Phone Purchases (as defined in the credit card agreement). At times, we may offer Equal Pay Financing promotions with 0% APR on identified Qualifying Purchases (and all other items purchased in the same sales transaction). No interest will be charged on Phone Purchases or Qualifying Purchases and equal monthly payments are required equal to the total Phone or Qualifying Purchase amount divided by the number of months in the applicable promotional period, rounded to the whole cent. Any estimated monthly payments shown on a Phone Purchase or Qualifying Purchase may be shown rounded to the next whole dollar (for ease of display) or may be shown rounded to the whole cent. See your billing statement for your actual equal monthly payment required, which will be rounded to the whole cent. If you make your payments by the due date each month, the monthly payment (adjusted for taxes, delivery and any other items purchased in the same sale transaction) should allow you to pay off the Phone Purchase or Qualifying Purchase within the number of months advertised if this balance is the only balance on your account during the promotional period. If you have other balances on your account, this monthly payment will be added to the monthly payment applicable to those balances. New Accounts as of 6/27/24: Purchase APR for Phone Purchases 0.00%. Purchase APR for Other Purchases 34.99%. Penalty APR 39.99%. Min Interest Charge $2. Existing cardholders: See your credit card agreement terms. Subject to credit approval.</p>
            <p>* Your Pixel will generally receive Pixel Drops during the applicable Android update and support periods for the phone. See g.co/pixel/updates for details. Availability of some Pixel Drops may vary by phone and device model.</p>
            <p>† All orders that deliver free of charge use the lowest-cost option unless otherwise noted.</p>
            <p>§ Google Fitbit Air works with most phones running on Android 11 or higher and Apple iOS 16.4 or higher. Google Health and Google Fitbit Air require Google Account, Google Health app and internet connection. Feature availability varies; some features require Google Health Premium membership. Gemini features work independently of Gemini apps. Check responses for accuracy; results may vary. Not intended for medical purposes. See g.co/health/fitbit-air and g.co/fitbit/compatibility for more information.</p>
            <p>‡ Compared to other Google wearable devices.</p>
            <p>§§ Requires Google Home app, Wi-Fi, and internet connection. Features subject to change; available in select countries and languages. Gemini features work independently of Gemini apps. Check responses for accuracy; results may vary.</p>
            <p>** Available only to those who sign up with a Google Account for marketing emails from store.google.com between 7/15/2026 at 10:00am PT and 8/7/2026 at 11:59pm PT.<br><br>Promotional code expires 8/27/2026 at 11:59 pm PT; while supplies last. Must be US resident, aged 18 years or older, with US shipping address. Must be redeemed on Google Store only. Limit 1 per customer. The coupon code can only be used for purchase of the advertised specified Pixel 11 (unlocked or Fi) devices and cannot be applied to any other devices, Google subscriptions, services nor Google Merchandise products. Promotional code and redemption instructions will be emailed after sign-up on 8/11/2026.</p>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-logo">Google Store</div>
            <div class="footer-links-grid">
                <div class="footer-col">
                    <h5>About</h5>
                    <ul>
                        <li><a href="#">Find a Store</a></li>
                        <li><a href="#">Magazine</a></li>
                        <li><a href="#">Pixel for Business</a></li>
                        <li><a href="#">Official Merch</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>Orders</h5>
                    <ul>
                        <li><a href="#">Tracking an order</a></li>
                        <li><a href="#">Shipping options</a></li>
                        <li><a href="#">Country availability</a></li>
                        <li><a href="#">Pixel Care+</a></li>
                        <li><a href="#">Trade-in</a></li>
                        <li><a href="#">Financing</a></li>
                        <li><a href="#">Return Policy</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>Support</h5>
                    <ul>
                        <li><a href="#">Get help</a></li>
                        <li><a href="#">Repairs</a></li>
                        <li><a href="#">Installations</a></li>
                        <li><a href="#">Disability Support</a></li>
                        <li><a href="#">Contact us</a></li>
                        <li><a href="#">Send Feedback</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>Sustainability</h5>
                    <ul>
                        <li><a href="#">Sustainability</a></li>
                        <li><a href="#">Device recycling</a></li>
                        <li><a href="#">Refurbished devices</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-bottom-left">
                    <div class="country-selector">
                        <span>🇺🇸</span>
                        <span>United States</span>
                    </div>
                    <a href="https://policies.google.com/privacy" style="color:#5f6368; text-decoration:none;">Privacy</a>
                    <a href="https://safety.google/intl/en_US/products/nest/" style="color:#5f6368; text-decoration:none;">Google Nest Commitment to Privacy</a>
                    <a href="https://store.google.com/intl/en-US_us/about/device-terms/" style="color:#5f6368; text-decoration:none;">Sales Terms</a>
                    <a href="https://policies.google.com/terms?hl=en-US&gl=us&client_theme=dark" style="color:#5f6368; text-decoration:none;">Terms of Service</a>
                    <a href="https://www.google.com/about/careers/applications/hardware/?&src=Online/Direct/MadebyGoogle" style="color:#5f6368; text-decoration:none;">Careers</a>
                </div>
                <div class="social-links">
                    <a href="#">X</a>
                    <a href="#">📷</a>
                    <a href="#">f</a>
                    <a href="#">▶</a>
                    <a href="#">🎵</a>
                </div>
            </div>
        </div>
    </footer>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>