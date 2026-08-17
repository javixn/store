<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Google Store - Home</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link rel="stylesheet" href="css/styleindex.css">
  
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

  <main class="main-container">

<!-- Hero Main Section -->
<section class="hero-banner">
  <div class="hero-header">
    <p class="hero-subtitle-top">Made by Google</p>
    <h1 class="hero-title">Meet the next generation<br>of Google Pixel.</h1>
    <p class="hero-subtitle">Watch the latest devices and features unveiled at the livestream event.</p>
  </div>

  <div class="hero-video-container">
    <div class="video-wrapper">
      <!-- Si usas un video embebido de YouTube: -->
<iframe width="560" height="315" src="https://www.youtube.com/embed/c84y9gAY90c?si=swDxcuHlIAgO98eP" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      <!-- O si sigues usando tu archivo .mp4 local: -->
      <!--
      <video autoplay loop muted playsinline controls>
          <source src="img/video.mp4" type="video/mp4">
      </video>
      -->
    </div>

</section>

    <!-- Savings Offer Section -->
    <section>
      <h2 class="section-title">Your new Google Pixel with exclusive savings.</h2>
      <div style="text-align: center; margin-bottom: 32px;">
      </div>

      <div class="offers-grid">
        <div class="offer-card">
        <div class="icon">
            <img src="img/icontrans.png" alt="icono" style="width: 50px; height: 50px; object-fit: contain; vertical-align: middle;">
        </div>
        <h3>Up to $600 back with eligible trade-in on Google Pixel 11 Pro unlocked phones.</h3>
        <p>Plus choose $250 off the new Google Pixel Watch 5 or $200 in Google Store Credit. Ends 8/27/26.</p>
        </div>
        <div class="offer-card">
          <div>
            <div class="icon"><img src="img/iconbarras.png" alt="" style="width: 40px; height: 40px; object-fit: contain; vertical-align: middle;"></div>
            <h3>Get Google Pixel 11 Pro on us, plus $10/mo off your phone plan when you join Google Fi Wireless.</h3>
            <p>Get $300 off instantly and $799 back over 24 monthly credits. Plus, a $10/mo service credit for 2 years on the Unlimited Premium plan. Ends 10/05/26.</p>
          </div>
        </div>

        <div class="offer-card">
          <div>
            <div class="icon">
                <img src="img/icongemini.png" alt="" style="width: 30px; height: 30px; object-fit: contain; vertical-align: middle;">
            </div>
            <h3>Google Pixel 11 Pro comes with 6 months of Google AI Pro on us ($119 value).</h3>
            <p>Plus additional premium Google services with any unlocked or carrier phone. Ends 10/31/27.</p>
          </div>
        </div>
      </div>
    </section>


    <!-- Gemini Intelligence Section -->
    <section>
      <h2 class="section-title">Get used to a whole new<br>way of (not) doing things.</h2>
      
      <div class="gemini-section">
        <div>
          <h3 style="font-size: 24px; font-weight: 500; margin-bottom: 10px;">Pass that task off with Gemini Intelligence.</h3>
          <p style="color: var(--text-sub); margin-bottom: 24px;">Offload everyday, routine tasks - like ordering groceries, booking a ride, or reordering your usual - to Gemini. While it works with your apps in the background, you can view or end a task, so you're in control.</p>
        </div>
        <video autoplay loop muted playsinline>
            <source src="img/gemini.mp4" type="video/mp4">
            Tu navegador no soporta videos en HTML5.
        </video>
      </div>
    </section>

       <!-- Popular Categories -->
    <section>
      <h2 class="section-title">Shop popular categories.</h2>
      <div class="category-grid">
        <div class="category-card">
          <img src="img/cel.png" alt="Phones">
          <p style="font-weight: 500;">Phones</p>
        </div>
        <div class="category-card">
          <img src="img/reloh.png" alt="Watches & Trackers">
          <p style="font-weight: 500;">Watches & Trackers</p>
        </div>
        <div class="category-card">
          <img src="img/buds.png" alt="Earbuds">
          <p style="font-weight: 500;">Earbuds</p>
        </div>
        <div class="category-card">
          <img src="img/camara.png" alt="Cameras">
          <p style="font-weight: 500;">Cameras</p>
        </div>
      </div>
    </section>

        <!-- Discover Pixel World (Articles) -->
    <section>
      <h2 class="section-title">Discover the world of Google Pixel.</h2>
      <div class="article-grid">
        <div class="article-card">
          <img src="img/ds1.jpg" alt="Pixel HiLight">
          <div class="article-card-body">
            <h4 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Pixel HiLight: Custom Contact & Gemini Light Guide</h4>

          </div>
        </div>

        <div class="article-card">
          <img src="img/ds2.jpg" alt="Task Assistance">
          <div class="article-card-body">
            <h4 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Task Assistance with Gemini: Automate Your Digital Chores</h4>

          </div>
        </div>

        <div class="article-card">
          <img src="img/ds3.jpg" alt="Night Sight">
          <div class="article-card-body">
            <h4 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Night Sight on Google Pixel Phones</h4>

          </div>
        </div>
      </div>
    </section>

        <!-- Explore Latest Phones Grid -->
    <section>
    <h2 class="section-title">Explore the latest phones.</h2>
    <div class="promo-grid-3">
        
        <!-- Tarjeta 1 (Rosa / Coral) -->
        <div class="promo-card" style="background-color: #fbf0ee;">
        <div class="promo-card-content">
            <h3 style="font-size: 28px; font-weight: 500;">Google Pixel 11 Pro and Pro XL</h3>
            <p style="color: var(--text-sub); margin: 8px 0 16px 0;">Attention-grabbing. Not attention-seeking.</p>
        </div>
        <img src="img/f1.png" alt="Google Pixel 11 Pro">
        </div>

        <!-- Tarjeta 2 (Verde Sage) -->
        <div class="promo-card" style="background-color: #f1f4ee;">
        <div class="promo-card-content">
            <h3 style="font-size: 28px; font-weight: 500;">Google Pixel 11 Pro Fold</h3>
            <p style="color: var(--text-sub); margin: 8px 0 16px 0;">Eye-opening performance.</p>
        </div>
        <img src="img/f2.png" alt="Google Pixel 11 Pro Fold">
        </div>

        <!-- Tarjeta 3 (Lila / Violeta) -->
        <div class="promo-card" style="background-color: #f1f0f8;">
        <div class="promo-card-content">
            <h3 style="font-size: 28px; font-weight: 500;">Google Pixel 11</h3>
            <p style="color: var(--text-sub); margin: 8px 0 16px 0;">More brilliant than ever.</p>
        </div>
        <img src="img/f3.png" alt="Google Pixel 11">
        </div>

    </div>
    </section>

        <!-- Pair with Pixel Section -->
    <section>
      <h2 class="section-title">Pair with your Google Pixel.</h2>
      <div class="promo-grid-3">
                <!-- 1. Google Pixel Watch 5 (Blanco / Mente / Gris muy claro) -->
        <div class="promo-card" style="background-color: #f6f8f7;">
        <div class="promo-card-content">
            <h3 style="font-size: 28px; font-weight: 500;">Google Pixel Watch 5</h3>
            <p style="color: var(--text-sub); margin: 8px 0 16px 0;">A smarter way to a healthier you.</p>
        </div>
        <img src="img/watch1.png" alt="Google Pixel Watch 5">
        </div>

        <!-- 2. Google Pixel Buds Pro 2 (Verde oliva / Sage muy claro) -->
        <div class="promo-card" style="background-color: #f3f5ee;">
        <div class="promo-card-content">
            <h3 style="font-size: 28px; font-weight: 500;">Google Pixel Buds Pro 2</h3>
            <p style="color: var(--text-sub); margin: 8px 0 16px 0;">Light ears ahead.</p>
        </div>
        <img src="img/bud2.png" alt="Google Pixel Buds Pro 2">
        </div>

        <!-- 3. Google Fitbit Air (Azul / Violeta helado muy claro) -->
        <div class="promo-card" style="background-color: #f1f3f9;">
        <div class="promo-card-content">
            <h3 style="font-size: 28px; font-weight: 500;">Google Fitbit Air</h3>
            <p style="color: var(--text-sub); margin: 8px 0 16px 0;">Lighter gets mightier.</p>
        </div>
        <img src="img/cor3.png" alt="Google Fitbit Air">
        </div>
      </div>
    </section>

        <!-- Wireless & Pixel Drop Banner Grid -->
    <section class="promo-grid-2">
      <div class="promo-card" style="background-color: #f7ebe1;">
        <div>
          <span style="font-weight: 500; font-size: 14px;">Google Fi Wireless</span>
          <h3 style="font-size: 28px; font-weight: 500; margin: 12px 0;">Wireless, reimagined by Google.</h3>
          <p style="color: var(--text-sub); margin-bottom: 20px;">Stay connected with ultra-reliable 5G coverage and industry-leading security, plus plenty of perks at no extra cost.</p>
        </div>
        <img src="img/chica1.png" alt="Fi Wireless Person holding phone">
      </div>

      <div class="promo-card" style="background-color: #f5ece9; text-align: center;">
        <div>
          <span style="font-weight: 500; font-size: 14px;">Pixel Drop</span>
          <h3 style="font-size: 28px; font-weight: 500; margin: 12px 0;">Continuous updates. Constant delight.</h3>
          <p style="color: var(--text-sub); margin-bottom: 20px;">Every Pixel Drop brings you new and improved features, including the latest AI innovations. Get that new-phone feeling for 7 years.</p>
        </div>
        <img src="img/drop.png" alt="Pixel Drop 3D Graphic">
      </div>
    </section>

    <!-- Merchandise Promo -->
    <section class="promo-card" style="flex-direction: row; text-align: left; background-color: #f3ede8; margin-bottom: 100px;">
      <img src="img/gorra.jpg" alt="Google Fan Merchandise Cap" style="margin-top: 0; width: 60%;">
      <div style="padding-right: 40px;">
        <span style="color: var(--text-sub); font-size: 14px;">Google Store</span>
        <h2 style="font-size: 36px; font-weight: 500; margin: 10px 0 20px 0;">For the real Google fans.</h2>
      </div>
    </section>


    <!-- Newsletter Sign-up Box -->
    <section class="newsletter-box">
      <div style="font-size: 28px; color: var(--accent-blue); margin-bottom: 16px;">🏷️</div>
      <h2>Get news, offers, cart reminders, personalized emails, and surveys from the Google Store.</h2>
    </section>

  </main>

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