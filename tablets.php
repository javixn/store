<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pixel Tablet - Google Store</title>
  
  <!-- Google Fonts: Google Sans & Material Symbols -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styletablets.css">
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

  <!-- ========================================================================
       3. HERO SECTION (BANNER PRINCIPAL)
       ======================================================================== -->
  <div class="hero-section">
    <!-- 1. Video de fondo -->
    <video class="hero-bg-video" autoplay muted loop playsinline>
      <source src="img/tablet1.mp4" type="video/mp4">
    </video>

    <!-- 2. Contenido del texto -->
    <div class="hero-content">
      <h1 class="hero-title">Help in your hand. And at home.</h1>
      <div class="hero-price">From $399</div>
      <div class="hero-financing">or $33.25/month with 12-month financing*</div>
      <br>
      
      <form action="agregar_carrito.php" method="POST" style="margin-bottom: 24px;">
        <input type="hidden" name="sku" value="pixel-tablet">
        <button type="submit" class="btn-primary">Buy</button>
      </form>
      
      <div>
      </div>
    </div>
  </div>

    <!-- BANNER DE TRADE-IN -->
    <div class="trade-in-banner">
      <div class="trade-in-left">
        <span class="material-symbols-outlined">tablet</span>
        <span>Apply the value of your old tablet to your new tablet.</span>
      </div>
      <a href="#">Get estimate for trade-in &gt;</a>
    </div>
  </section>

  <!-- ========================================================================
       4. SECCIÓN "THE TABLET ONLY GOOGLE COULD MAKE"
       ======================================================================== -->
  <section class="container features-section">
    <h2>The tablet only Google could make.</h2>
    <a href="#" style="display: inline-block; margin-bottom: 30px;">
      <span class="material-symbols-outlined" style="vertical-align: middle;">play_circle</span> Explore the tablet
    </a>

    <div class="features-grid">
      <div class="feature-item">
        <span class="material-symbols-outlined">dock</span>
        <p>Get the Charging Speaker Dock for extra flexibility.</p>
      </div>
      <div class="feature-item">
        <span class="material-symbols-outlined">memory</span>
        <p>Personalized help with Google Tensor G2.</p>
      </div>
      <div class="feature-item">
        <span class="material-symbols-outlined">smart_display</span>
        <p>Integrated entertainment with Google TV and more.<sup>1</sup></p>
      </div>
      <div class="feature-item">
        <span class="material-symbols-outlined">devices_other</span>
        <p>Pairs with Pixel phones and earbuds.<sup>2</sup></p>
      </div>
      <div class="feature-item">
        <span class="material-symbols-outlined">home</span>
        <p>Easily control your home with the Google Home app.<sup>3</sup></p>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       5. DETALLES DE PANTALLA, BATERÍA Y PROCESADOR (GRID)
       ======================================================================== -->
  <section class="container section-padding">
    <div class="card" style="text-align: center; margin-bottom: 24px;">
      <h3>Immersive 11-inch screen.<sup>4</sup></h3>
      <img src="img/tablet2.jpg" alt="Immersive screen" style="margin: 20px auto 0;">
    </div>

    <div class="card-grid-2">
      <div class="card">
        <h3>Long-lasting adaptive battery.<sup>5</sup></h3>
        <img src="img/tablet3.jpg" alt="Batería">
      </div>
      <div class="card">
        <h3>Easy to dock and undock.</h3>
        <img src="img/tablet4.jpg" alt="Docking">
      </div>
    </div>
  </section>

  <!-- ========================================================================
       6. CHARGING SPEAKER DOCK & TENSOR G2
       ======================================================================== -->
  <section class="container section-padding">
    <div style="text-align: center; margin-bottom: 40px;">
      <span style="font-size: 14px; text-transform: uppercase; letter-spacing: 1px; color: #5f6368;">Charging Speaker Dock</span>
      <h2 style="font-size: 40px; font-weight: 400; margin-top: 8px;">The dock that helps you do more.</h2>
      <a href="#" style="display: inline-block; margin-top: 8px;">View in your space</a>
    </div>

    <div class="card" style="margin-bottom: 80px;">
      <video autoplay muted loop playsinline>
        <source src="img/tablet.mp4" type="video/mp4">
    </video>
    </div>

    <div style="text-align: center; margin-bottom: 40px;">
      <span style="font-size: 14px; text-transform: uppercase; letter-spacing: 1px; color: #5f6368;">Performance and entertainment</span>
      <h2 style="font-size: 40px; font-weight: 400; margin-top: 8px;">Incredibly fast. Uniquely entertaining.</h2>
    </div>

    <div class="card-grid-2">
      <div class="card">
        <div>
          <h3>The power and speed of Google Tensor G2.</h3>
          <p>The Pixel Tablet is the first tablet with the Tensor G2 chip built in. It features Google AI, fast streaming, high-quality video calls, and smooth multitasking.</p>
        </div>
        <a href="#" style="margin-top: 24px;">Learn more &gt;</a>
      </div>
      <div class="card" style="background-color: #e2e3e5; align-items: center; justify-content: center;">
        <img src="https://via.placeholder.com/300x300?text=Tensor+G2+Chip" alt="Tensor G2">
      </div>
    </div>
  </section>

  <!-- ========================================================================
       7. GEMINI & FUNCIONALIDADES SMART HOME
       ======================================================================== -->
  <section class="container section-padding">
    <div style="text-align: center; margin-bottom: 40px;">
      <h2 style="font-size: 36px; font-weight: 400;">Gemini built in, for more AI-mazing.</h2>
    </div>

    <div class="card" style="margin-bottom: 80px;">
      <div style="max-width: 600px; margin: 0 auto; text-align: center;">
        <span class="material-symbols-outlined" style="color: #1a73e8; font-size: 32px;">auto_awesome</span>
        <h3 style="margin-top: 12px;">One ask, done across your apps.<sup>14</sup></h3>
        <p>Save time by asking Gemini to find information and get things done across your Google apps—like Gmail, Maps, YouTube Music, and Drive.</p>
        <a href="#" style="display: inline-block; margin-top: 16px;">Explore &gt;</a>
      </div>
    </div>

    <div class="card-grid-2">
      <div class="card">
          <video autoplay muted loop playsinline>
            <source src="img/tablet8.mp4" type="video/mp4">
        </video>
      </div>
      <div class="card">
        <h3>The only tablet with Chromecast built in.</h3>
        <p>The Pixel Tablet is the first tablet that comes with Chromecast. So you can cast music and videos from your phone to your docked tablet with just a few steps.<sup>1</sup></p>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       8. TESTIMONIAL / CITAS & ACCESORIOS
       ======================================================================== -->
  <section class="container section-padding">
    <!-- Accesorios -->
    <div style="text-align: center; margin-bottom: 40px;">
      <h2 style="font-size: 36px; font-weight: 400;">Accessorize your tablet.</h2>
    </div>

    <div class="card-grid-2" style="margin-bottom: 60px;">
          <video autoplay muted loop playsinline>
            <source src="img/tablet10.mp4" type="video/mp4">
        </video>
      <div class="card">
        <h3>The do-it-all case that lets you do more.</h3>
        <p>The Pixel Tablet Case protects from scratches and drops. It has a built-in polished metal ring stand for viewing at almost any angle. And you can dock without removing the case.</p>
      </div>
    </div>
  </section>

  <section class="container section-padding">
    <div style="text-align: center; margin-bottom: 40px;">
      <h2 style="font-size: 36px; font-weight: 400;">Why buy on the Google Store.</h2>
    </div>

    <div class="card-grid-3" style="margin-bottom: 80px;">
      <div class="card" style="text-align: center; align-items: center;">
        <span class="material-symbols-outlined" style="font-size: 40px; color: #34a853;">calculate</span>
        <h4 style="margin: 16px 0 8px;">Finance your Pixel Tablet.</h4>
      </div>
      <div class="card" style="text-align: center; align-items: center;">
        <span class="material-symbols-outlined" style="font-size: 40px; color: #34a853;">verified_user</span>
        <h4 style="margin: 16px 0 8px;">Pixel Care+ for added protection.</h4>
      </div>
      <div class="card" style="text-align: center; align-items: center;">
        <span class="material-symbols-outlined" style="font-size: 40px; color: #fbbc05;">local_shipping</span>
        <h4 style="margin: 16px 0 8px;">Free shipping and returns.</h4>
      </div>
    </div>

    <!-- Acordeón FAQ -->
    <div class="faq-section">
      <div>
        <h2 style="font-size: 32px; font-weight: 400;">Frequently asked questions.</h2>
      </div>
      <div>
        <div class="faq-item">
          <h4>Does the Charging Speaker Dock come with the Pixel Tablet?</h4>
          <span class="material-symbols-outlined">expand_more</span>
        </div>
        <div class="faq-item">
          <h4>Can I control my Nest devices with the Pixel Tablet?</h4>
          <span class="material-symbols-outlined">expand_more</span>
        </div>
        <div class="faq-item">
          <h4>What is Quick Share and what devices can it work with?</h4>
          <span class="material-symbols-outlined">expand_more</span>
        </div>
        <div class="faq-item">
          <h4>Can the Pixel Tablet charge with a regular USB-C® cord?</h4>
          <span class="material-symbols-outlined">expand_more</span>
        </div>
        <div class="faq-item">
          <h4>Does the Pixel Tablet have a cellular plan option?</h4>
          <span class="material-symbols-outlined">expand_more</span>
        </div>
        <div class="faq-item">
          <h4>Can the Charging Speaker Dock pair with any Bluetooth audio device?</h4>
          <span class="material-symbols-outlined">expand_more</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Footnotes & Footer Section -->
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

    <!-- Footer Main -->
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