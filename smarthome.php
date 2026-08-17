<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Google Store - Smart Home</title>
  
  <!-- Tipografía Google Sans e Íconos Material Symbols -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="css/stylehome.css">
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

  <main>
    <section class="container">
      <div class="hero-title-section">
        <h1>A smarter, safer,<br>more helpful home.</h1>
        <p>Discover next-gen devices that elevate home security and simplify everyday tasks. With a Google Home Premium subscription, you get Gemini, our most capable AI, for a more effortless home.<sup>1</sup></p>
      </div>

      <!-- Tarjetas Principales / Hero -->
      <div class="hero-cards-grid">
        <!-- Tarjeta 1: Google Home Speaker -->
        <div class="hero-card hero-card-green">
          <div>
            <span class="tag">New</span>
            <h2>Google Home Speaker</h2>
            <p class="subtitle">A smart speaker with Gemini for a more helpful home.<sup>1</sup></p>
            <div class="price">$99.99</div>
            <div class="financing">or make 4 payments of $25.00</div>
            <div style="display: flex; gap: 12px; align-items: center;">
              <form action="agregar_carrito.php" method="POST" style="display:contents;">
                <input type="hidden" name="sku" value="home-speaker">
                <button type="submit" style="font-weight: 500; background:none; border:none; color:inherit; cursor:pointer; padding:0; font-size:inherit; font-family:inherit;">Buy &gt;</button>
              </form>
            </div>
          </div>
          <img src="" alt="Google Home Speaker" style="align-self: flex-end; margin-top: 20px; object-fit:cover;">
        </div>

        <!-- Tarjeta 2: Nest Cam Outdoor -->
        <div class="hero-card hero-card-grey">
          <div>
            <h2>Nest Cam Outdoor<br>(wired, 2nd gen)</h2>
            <p class="subtitle">Outsmart the unknown with 2K and Gemini.<sup>2,12</sup></p>
            <div class="price">From $149.99</div>
            <div class="financing">or $12.50/month with 12-month financing*</div>
            <div style="display: flex; gap: 12px; align-items: center;">
              <form action="agregar_carrito.php" method="POST" style="display:contents;">
                <input type="hidden" name="sku" value="nest-cam-outdoor">
                <button type="submit" style="font-weight: 500; background:none; border:none; color:inherit; cursor:pointer; padding:0; font-size:inherit; font-family:inherit;">Buy &gt;</button>
              </form>
            </div>
          </div>
           <img src="" alt="Google Home Speaker" style="align-self: flex-end; margin-top: 20px;">
        </div>
      </div>



    <section class="container">
      <div class="category-pills">
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="cat-cameras">
          <button type="submit" class="pill-item" style="border:none; font:inherit;">
            <img src="img/smart2.png" alt="Cameras">
            <span>Cameras </span>
          </button>
        </form>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="cat-doorbells">
          <button type="submit" class="pill-item" style="border:none; font:inherit;">
            <img src="img/smart3.png" alt="Doorbells">
            <span>Doorbells</span>
          </button>
        </form>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="home-speaker">
          <button type="submit" class="pill-item" style="border:none; font:inherit;">
            <img src="img/smart4.png" alt="Speaker">
            <span>Speaker</span>
          </button>
        </form>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="cat-thermostats">
          <button type="submit" class="pill-item" style="border:none; font:inherit;">
            <img src="img/smart5.png" alt="Thermostats">
            <span>Thermostats</span>
          </button>
        </form>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="cat-streaming">
          <button type="submit" class="pill-item" style="border:none; font:inherit;">
            <img src="img/smart7.png" alt="Streaming">
            <span>Streaming</span>
          </button>
        </form>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="cat-displays">
          <button type="submit" class="pill-item" style="border:none; font:inherit;">
            <img src="img/smart8.png" alt="Displays">
            <span>Displays</span>
          </button>
        </form>
      </div>
    </section>

    <!-- ======================================================================
         3. GOOGLE HOME APP SECTION
         ====================================================================== -->
    <section class="container section-padding">
      <div class="section-header-icon">
        <span class="material-symbols-outlined" style="color: #ea4335; font-size: 32px;">home</span>
      </div>
      <h2 class="section-title">Google Home app. Your<br>home controls in one place.</h2>
      <a href="#" class="section-subtitle-link">Learn more &gt;</a>

      <div class="split-feature-layout">
          <img src="img/smart9.jpg" alt="Google Home App" style="border-radius:30px;">


        <div class="accordion-list">
          <div class="accordion-item">
            <div class="accordion-header">
              <span>See your devices, automations, and live streams in one app. It's called the Favorites tab for a reason.<sup>3,4</sup></span>
              <span class="material-symbols-outlined">expand_less</span>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Know more about what went down.</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Automate your home, effortlessly.</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         4. BANNER GOOGLE HOME PREMIUM
         ====================================================================== -->
    <section class="container">
      <div class="premium-banner">
        <div>
          <span class="material-symbols-outlined" style="color: #4285f4; font-size: 28px;">home</span>
          <p style="font-weight: 500; margin: 8px 0;">Google Home Premium</p>
          <h2 style="font-size: 32px; font-weight: 400; margin-bottom: 16px;">A smarter home across all your devices.</h2>
          <p style="color: #444746; font-size: 14px; margin-bottom: 24px;">Discover rich event descriptions, up to 60 days of video history, easier ways to search, and help from Gemini.<sup>2,12</sup></p>
  
        </div>

        <!-- Bento Grid en miniatura -->
        <div class="bento-mini-grid">
          <div class="bento-card">
            <img src="img/smart11.png" alt="Cam">
          </div>
        </div>
    </section>


    <section class="container section-padding">
      <h2 class="section-title text-center" style="margin-bottom: 40px;">Peace of mind, inside and out.</h2>

      <div class="split-feature-layout">
          <img src="img/smart10.jpg" alt="Video History" style="border-radius:15px;">


        <div class="accordion-list">
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Go back in time with event video history.</span>
              <span class="material-symbols-outlined">expand_less</span>
            </div>
            <div class="accordion-content">
              Catch six hours of event video previews included. Or, elevate your security with up to 60 days of video history when you subscribe to Google Home Premium.<sup>5</sup>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Know more about what went down.</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Automate your home, effortlessly.</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>DXOMARK Gold Camera 2026</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Pills de productos relacionados -->
      <div class="category-pills">
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="cat-cameras">
          <button type="submit" class="pill-item" style="border:none; font:inherit;"><img src="img/offert32.png" alt=""><span>Cameras</span></button>
        </form>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="cat-doorbells">
          <button type="submit" class="pill-item" style="border:none; font:inherit;"><img src="img/smart3.png" alt=""><span>Doorbells</span></button>
        </form>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="cat-smart-lock">
          <button type="submit" class="pill-item" style="border:none; font:inherit;"><img src="img/smart7.png" alt=""><span>Smart Lock</span></button>
        </form>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="cat-displays">
          <button type="submit" class="pill-item" style="border:none; font:inherit;"><img src="img/smart8.png" alt=""><span>Displays</span></button>
        </form>
        <form action="agregar_carrito.php" method="POST" style="display:contents;">
          <input type="hidden" name="sku" value="nest-wifi-1pack">
          <button type="submit" class="pill-item" style="border:none; font:inherit;"><img src="img/offert30.png" alt=""><span>Wi-Fi</span></button>
        </form>
      </div>
    </section>

    <!--  6. ENTERTAINMENT-->
    <section class="container section-padding">
      <p style="font-size: 13px; color: #5f6368; font-weight: 500;">Entertainment</p>
      <h2 class="section-title">All your favorites, streamlined.</h2>

      <div class="split-feature-layout" style="margin-top: 40px;">
        <div class="feature-media-card" style="padding: 0; border-radius: 28px; overflow: hidden;">
          <img src="img/smart12.jpg" alt="Entertainment">
        </div>

        <div class="accordion-list">
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Everything you need to stay entertained.</span>
              <span class="material-symbols-outlined">expand_less</span>
            </div>
            <div class="accordion-content">
              Catch up on your favorite TV shows, watch YouTube videos, and enjoy music and podcasts from your preferred services.<sup>6</sup>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Enjoy your favorite streaming anytime, anywhere.</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Get hands-free help with Gemini.</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Home panel comes to the big screen.</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. ENERGY AND SAVINGS-->
    <section class="container section-padding">
      <p style="font-size: 13px; color: #5f6368; font-weight: 500;">Energy and savings</p>
      <h2 class="section-title">A more conscious<br>home starts here.</h2>

      <div class="split-feature-layout" style="margin-top: 40px; border-radius:10px;">

          <img src="img/smart13.jpg" alt="Thermostat" style="border-radius:20px;">
    

        <div class="accordion-list">
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Eco-conscious comfort.</span>
              <span class="material-symbols-outlined">expand_less</span>
            </div>
            <div class="accordion-content">
              Nest thermostats help you save energy while you're away and make it easy to control temps in the Google Home app.
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Take advantage of cleaner or less expensive energy.</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <span>Catch many HVAC system issues early.</span>
              <span class="material-symbols-outlined">expand_more</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Banner Nest Renew -->
      <div class="callout-banner">
        <div class="callout-content">
          <span class="material-symbols-outlined" style="color: #34a853; font-size: 28px;">bolt</span>
          <div>
            <strong style="display: block; font-size: 15px;">Nest Renew</strong>
            <span style="font-size: 13px; color: #444746;">Take advantage of cleaner or less expensive energy.<sup>9</sup></span>
          </div>
        </div>
      </div>
    </section>

    <!-- 8. IDEAS AND INFO-->
    <section class="container section-padding">
      <h2 class="section-title text-center">Ideas and info.</h2>

      <div class="cards-carousel-3">
        <div class="info-card">
          <img src="img/smart14.jpg" alt="Nest Cam Outdoor">
          <h4>Meet the new Nest Cam Outdoor.</h4>
          <a href="#">Read article &gt;</a>
        </div>
        <div class="info-card">
          <img src="img/smart15.jpg" alt="Smart Home">
          <h4>Your dream smart home, by Google Nest.</h4>
        </div>
        <div class="info-card">
          <img src="img/smart16.jpg" alt="Doorbell">
          <h4>Never miss a moment with the latest wired smart doorbell from Nest.</h4>
        </div>
      </div>
    </section>

    <!--9. BOOK A PROFESSIONAL INSTALLATION & OUR AMBITION-->
    <section class="container section-padding">
      <div class="split-feature-layout" style="margin-bottom: 100px;">
        <img src="img/smart17.jpg" alt="Installer" style="border-radius: 28px;">
        <div>
          <h2 style="font-size: 32px; font-weight: 400; margin-bottom: 16px;">Book a professional installation.</h2>
          <p style="color: #444746; margin-bottom: 24px; font-size: 15px;">Get your connected home products up and running quickly with an installation expert.</p>
          <a href="#" class="btn-outline">Book a pro &gt;</a>
        </div>
      </div>

      <!-- Our Ambition -->
      <div class="ambition-section">
        <span style="font-size: 12px; font-weight: 500; color: #5f6368; text-transform: uppercase;">Our ambition</span>
        <h2 style="font-size: 36px; font-weight: 400; margin: 12px 0 16px;">Thoughtfully made. Built to last.</h2>

        <div class="ambition-gallery">
          <img src="img/homep1.png" alt="Materials">
          <img src="img/homep2.png" alt="Nest Cam">
          <img src="img/homep3.png" alt="Details">
          <img src="img/homep4.png" alt="Pink Cam">
        </div>
      </div>
    </section>

    <!-- 10. WHY BUY ON THE GOOGLE STORE-->
    <section class="container section-padding">
      <h2 class="section-title text-center">Why buy on the Google Store.</h2>

      <div class="why-buy-grid">
        <div class="why-buy-card">
          <img src="img/homeicon1.svg" alt="" class="material-symbols-outlined">
          <p>Pro installation.<sup>11</sup></p>
        </div>
        <div class="why-buy-card">
          <img src="img/homeicon2.svg" alt="" class="material-symbols-outlined">
          <p>Call 800-600-2804 to add 24/7 security from ADT.</p>
        </div>
        <div class="why-buy-card">
          <img src="img/homeicon3.svg" alt="" class="material-symbols-outlined">
          <p>Free shipping and returns.*</p>
        </div>
        <div class="why-buy-card">
          <img src="img/homeicon4.svg" alt="" class="material-symbols-outlined">
          <p>Finance your device.</p>
        </div>
      </div>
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