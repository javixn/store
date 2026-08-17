<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Accessories - Google Store</title>
    <link rel="stylesheet" href="css/styleaccesorios.css">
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
 
    <!-- Hero Banner Pixelsnap -->
    <section class="pixelsnap-hero">
        <div class="pixelsnap-info">
            <h2>Snap on. Power up. Do more.</h2>
            <p>Pixel 11 Pro/Pro XL, Pixel 11 Pro Fold and Pixel 11 have Pixelsnap magnetic technology that lets you effortlessly snap on wireless chargers for more efficient charging.<sup>1,2,3</sup> You'll also have a world of magnetic accessories to choose from – stands, grips, wallets and more.</p>
            <a href="#p">Browse Pixelsnap accessories &gt;</a>
        </div>
        <div class="pixelsnap-gallery">
            <img src="img/nomedejo3.png" alt="Charger Stand" class="large-img" height=200>
            <img src="img/nomedejo2.png" alt="Ring Stand">
            <img src="img/nomedejo1.png" alt="Magnetic Puck">
        </div>
    </section>

    <!-- Catálogo de Accesorios -->
    <main class="catalog-container" id="p">
            <!-- Productos (Grilla) -->
            <section class="products-grid" >
                
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza2.png" alt="Pixel Case Clear">
                    </div>
                    <div>
                        <div class="product-name">Pixelsnap Case for Pixel 11</div>
                        <div class="product-price">$49.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                        <input type="hidden" name="sku" value="case-pixel-11">
                        <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza3.png" alt="Pixel Case Lilac">
                    </div>
                    <div>
                        <div class="product-name">Pixel 11 Case</div>
                        <div class="product-price">$34.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="case-pixel-11-basic">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza4.png" alt="Pixel Pro Fold Case">
                    </div>
                    <div>
                        <div class="product-name">Pixel 11 Pro Fold Case</div>
                        <div class="product-price">$49.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="case-pixel-11-pro-fold">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza5.png" alt="Belkin Power Bank">
                    </div>
                    <div>
                        <div class="product-name">Belkin BoostCharge Pro Magnetic Power Bank 5K with Qi2 15W</div>
                        <div class="product-price">$59.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="belkin-powerbank-5k">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza6.png" alt="Google 45W Adapter">
                    </div>
                    <div>
                        <div class="product-name">Google 45W USB-C Power Adapter</div>
                        <div class="product-price">$29.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="power-adapter-45w">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza7.png" alt="Pixelsnap Charger">
                    </div>
                    <div>
                        <div class="product-name">Pixelsnap Charger</div>
                        <div class="product-price">$39.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="pixelsnap-charger">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 7 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza8.png" alt="Pixelsnap Ring Stand">
                    </div>
                    <div>
                        <div class="product-name">Pixelsnap Ring Stand</div>
                        <div class="product-price">$29.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="pixelsnap-ring-stand">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 8 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza9.png" alt="Google Pixel Tag">
                    </div>
                    <div>
                        <div class="product-name">Google Pixel Tag</div>
                        <div class="product-price">From $29.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="pixel-tag">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 9 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza10.png" alt="Pixelsnap Charger with Stand">
                    </div>
                    <div>
                        <div class="product-name">Pixelsnap Charger with Stand</div>
                        <div class="product-price">$69.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="pixelsnap-charger-stand">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 10 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza11.png" alt="Pixel Flex 67W Charger">
                    </div>
                    <div>
                        <div class="product-name">Pixel Flex Dual Port 67W USB-C Fast Charger</div>
                        <div class="product-price">$59.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="pixel-flex-67w-charger">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 11 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza12.png" alt="Native Union Wallet">
                    </div>
                    <div>
                        <div class="product-name">Native Union Active Wallet Stand - Magnetic</div>
                        <div class="product-price">$39.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="native-union-wallet">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 12 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza13.png" alt="Bellroy Leather Case">
                    </div>
                    <div>
                        <div class="color-dots">
                            <span class="dot" style="background:#111827;"></span>
                            <span class="dot" style="background:#ef4444;"></span>
                        </div>
                        <div class="product-name">Bellroy Leather Case with Pixelsnap for Pixel 11 Pro Fold</div>
                        <div class="product-price">$74.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="bellroy-leather-case-fold">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 13 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza14.png" alt="Mous Super Thin Case">
                    </div>
                    <div>
                        <div class="color-dots">
                            <span class="dot" style="background:#111827;"></span>
                            <span class="dot" style="background:#166534;"></span>
                        </div>
                        <div class="product-name">Mous Super Thin Case with Pixelsnap for Pixel 11 Pro Fold</div>
                        <div class="product-price">$54.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="mous-thin-case-fold">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 14 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza15.png" alt="Mous Aramid Fibre Case">
                    </div>
                    <div>
                        <div class="color-dots"></div>
                        <div class="product-name">Mous Ultra Thin Aramid Fibre Case with Pixelsnap for Pixel 11 Pro Fold</div>
                        <div class="product-price">$79.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="mous-aramid-case-fold">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 15 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza16.png" alt="dbrand Screen Protector">
                    </div>
                    <div>
                        <div class="product-name">dbrand Prism Screen Protector for Pixel 11 Pro Fold</div>
                        <div class="product-price">$34.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="dbrand-screen-protector-fold">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 16 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza17.png" alt="ZAGG Crystal Palace">
                    </div>
                    <div>
                        <div class="product-name">ZAGG Crystal Palace Snap Lite Case with Pixelsnap for Pixel 11 Pro Fold</div>
                        <div class="product-price">$69.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="zagg-crystal-palace-fold">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 17 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza18.png" alt="ZAGG InvisibleShield XTR5">
                    </div>
                    <div>
                        <div class="product-name">ZAGG InvisibleShield® Glass XTR5 for Pixel 11 Pro Fold</div>
                        <div class="product-price">$59.99</div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="zagg-xtr5-fold">
                            <br>
                            <button type="submit" class="btn-pill btn-blue">Buy</button>
                        </form>
                    </div>
                </div>

                <!-- Product 18 -->
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="img/pieza19.png" alt="ZAGG InvisibleShield Elite">
                    </div>
                    <div>
                        <div class="product-name">ZAGG InvisibleShield® Glass Elite for Pixel 11 Pro Fold</div>
                        <div class="product-price">$59.99 <s style="color:var(--text-sub); font-size: 14px;">$79.99</s> <span class="badge">Save $20</span></div>
                        <form action="agregar_carrito.php" method="POST" style="display:contents;">
                            <input type="hidden" name="sku" value="zagg-elite-fold">
                            <br>
                            <button type="submit" class="btn-pill btn-blue" style="margin-top: 8px;">Buy</button>
                        </form>
                    </div>
                </div>

            </section>
        </div>

    </main>

    <!-- Legales pequeños de la página -->
    <div class="section-container">
        <div class="footnotes">
        <p>1 Compared to Qi 1.3 wireless charging. Requires Qi 2.0-certified wireless charger (sold separately).</p>
        <p>2 Chargers and magnetic accessories each sold separately.</p>
        <p>3 Pixelsnap accessories are compatible with Pixel 11, Pixel 11 Pro, Pixel 11 Pro XL, Pixel 11 Pro Fold, Pixel 10, Pixel 10 Pro, Pixel 10 Pro XL, Pixel 10 Pro Fold only.</p>
        </div>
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