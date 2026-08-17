CREATE DATABASE IF NOT EXISTS tienda_google CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tienda_google;

CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(50) NOT NULL UNIQUE,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255) NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  categoria VARCHAR(50) NOT NULL,
  imagen VARCHAR(255) NOT NULL
);

INSERT INTO productos (sku, nombre, descripcion, precio, categoria, imagen) VALUES
-- --- Teléfonos, relojes, audio y planes (phone.php / watch.php / earbuds.php / wires.php) ---
('pixel-11-pro',              'Google Pixel 11 Pro & Pro XL',       'Pantalla Super Actua y cámara triple Pro',              499.00, 'Teléfonos',  'ph4.png'),
('pixel-11-pro-fold',         'Google Pixel 11 Pro Fold',           'Pantalla plegable 6.5" + 8" Super Actua Flex',          899.00, 'Teléfonos',  'ph5.png'),
('pixel-11',                  'Google Pixel 11',                    'Cámara triple avanzada y pantalla Actua',               399.00, 'Teléfonos',  'ph6.png'),
('pixel-10a',                 'Google Pixel 10a',                   'Gran valor con IA integrada',                           424.00, 'Teléfonos',  'ph7.png'),
('pixel-watch-3',             'Google Pixel Watch 3',               'Tu compañero de salud y fitness',                       349.99, 'Relojes',    'w2.jpg'),
('fitbit-inspire',            'Google Fitbit Inspire',              'Seguimiento de actividad simple y ligero',               99.99, 'Relojes',    'w3.jpg'),
('fitbit-charge-6',           'Google Fitbit Charge 6',             'Seguimiento avanzado de salud y ejercicio',             159.95, 'Relojes',    'w4.png'),
('pixel-watch-5',             'Google Pixel Watch 5',               'El reloj insignia de Google',                           399.99, 'Relojes',    'rel3.png'),
('buds-pro-2',                'Google Pixel Buds Pro 2',            'Audio inmersivo con cancelación de ruido',              189.00, 'Audio',      'offert29.png'),
('buds-2a',                   'Google Pixel Buds 2a',               'Todo el día de batería y audio nítido',                  99.00, 'Audio',      'offert28.png'),
('usbc-cable',                'Cable USB-C a USB-C de Google',      'Carga y transferencia de datos rápida',                  25.99, 'Accesorios', 'acce1.png'),
('usbc-charger',              'Cargador USB-C de 45W de Google',    'Carga rápida para tus dispositivos',                     59.99, 'Accesorios', 'acce2.png'),
('plan-premium',              'Fi Wireless - Unlimited Premium',    'Máximos beneficios y conectividad global',              110.00, 'Planes',     'avion.png'),
('plan-standard',             'Fi Wireless - Unlimited Standard',   'Hotspot tethering para tus dispositivos',                80.00, 'Planes',     'avion.png'),
('plan-essentials',           'Fi Wireless - Unlimited Essentials', 'Nuestro plan más económico',                             60.00, 'Planes',     'avion.png'),
('pixel-11-pro-fi-bundle',    'Pixel 11 Pro + Fi Wireless',         'Pixel 11 Pro con Google Fi Wireless Unlimited Premium', 799.00, 'Planes',     'offert1.png'),

-- --- Tablets (tablets.php) ---
('pixel-tablet',              'Google Pixel Tablet',                'Ayuda en tu mano. Y en casa.',                          399.00, 'Tablets',    'tablet2.jpg'),

-- --- Accesorios (accesorios.php) ---
('case-pixel-11',             'Pixelsnap Case for Pixel 11',        'Funda con carga magnética Pixelsnap',                    49.99, 'Accesorios', 'pieza2.png'),
('case-pixel-11-basic',       'Pixel 11 Case',                      'Funda oficial para Pixel 11',                            34.99, 'Accesorios', 'pieza3.png'),
('case-pixel-11-pro-fold',    'Pixel 11 Pro Fold Case',             'Funda oficial para Pixel 11 Pro Fold',                   49.99, 'Accesorios', 'pieza4.png'),
('belkin-powerbank-5k',       'Belkin BoostCharge Pro Power Bank',  'Power bank magnético 5K con Qi2 15W',                    59.99, 'Accesorios', 'pieza5.png'),
('power-adapter-45w',         'Google 45W USB-C Power Adapter',     'Adaptador de corriente USB-C de 45W',                    29.99, 'Accesorios', 'pieza6.png'),
('pixelsnap-charger',         'Pixelsnap Charger',                  'Cargador inalámbrico magnético Pixelsnap',               39.99, 'Accesorios', 'pieza7.png'),
('pixelsnap-ring-stand',      'Pixelsnap Ring Stand',               'Soporte anillo magnético Pixelsnap',                     29.99, 'Accesorios', 'pieza8.png'),
('pixel-tag',                 'Google Pixel Tag',                   'Localizador de objetos con Encuentra mi dispositivo',    29.99, 'Accesorios', 'pieza9.png'),
('pixelsnap-charger-stand',   'Pixelsnap Charger with Stand',       'Cargador Pixelsnap con soporte incorporado',             69.99, 'Accesorios', 'pieza10.png'),
('pixel-flex-67w-charger',    'Pixel Flex 67W USB-C Fast Charger',  'Cargador rápido de doble puerto USB-C 67W',              59.99, 'Accesorios', 'pieza11.png'),
('native-union-wallet',       'Native Union Active Wallet Stand',   'Soporte cartera magnético para tu Pixel',                39.99, 'Accesorios', 'pieza12.png'),
('bellroy-leather-case-fold', 'Bellroy Leather Case (Fold)',        'Funda de cuero con Pixelsnap para Pixel 11 Pro Fold',    74.99, 'Accesorios', 'pieza13.png'),
('mous-thin-case-fold',       'Mous Super Thin Case (Fold)',        'Funda ultradelgada con Pixelsnap para Pro Fold',         54.99, 'Accesorios', 'pieza14.png'),
('mous-aramid-case-fold',     'Mous Aramid Fibre Case (Fold)',      'Funda de fibra de aramida para Pixel 11 Pro Fold',       79.99, 'Accesorios', 'pieza15.png'),
('dbrand-screen-protector-fold','dbrand Prism Screen Protector (Fold)','Protector de pantalla para Pixel 11 Pro Fold',        34.99, 'Accesorios', 'pieza16.png'),
('zagg-crystal-palace-fold',  'ZAGG Crystal Palace Snap Lite (Fold)','Funda con Pixelsnap para Pixel 11 Pro Fold',           69.99, 'Accesorios', 'pieza17.png'),
('zagg-xtr5-fold',            'ZAGG InvisibleShield XTR5 (Fold)',   'Protector de vidrio para Pixel 11 Pro Fold',             59.99, 'Accesorios', 'pieza18.png'),
('zagg-elite-fold',           'ZAGG InvisibleShield Elite (Fold)',  'Protector de vidrio premium para Pixel 11 Pro Fold',     59.99, 'Accesorios', 'pieza19.png'),

-- --- Ofertas nuevas (offerts.php) que no existían en el catálogo ---
('nest-wifi-1pack',           'Nest Wifi Pro 1-pack',               'Router mesh Nest Wifi Pro, paquete de 1',               149.99, 'Smart Home', 'su1.png'),
('nest-wifi-2pack',           'Nest Wifi Pro 2-pack',               'Router mesh Nest Wifi Pro, paquete de 2',               149.99, 'Smart Home', 'su1.png'),
('nest-wifi-12pack',          'Nest Wifi Pro 12-pack',              'Router mesh Nest Wifi Pro, paquete de 12',              149.99, 'Smart Home', 'su1.png'),
('fitbit-charge-6-offer',     'Fitbit Charge 6 (Oferta)',           'Seguimiento avanzado de salud y ejercicio - precio de oferta', 119.95, 'Relojes', 'offert5.png'),
('fitbit-inspire-offer',      'Fitbit Inspire 3 (Oferta)',          'Seguimiento de actividad simple y ligero - precio de oferta',   79.95, 'Relojes', 'offert6.png'),
('pixel-watch-4',             'Google Pixel Watch 4',               'El reloj inteligente de Google, generación anterior',   329.99, 'Relojes',    'offert26.png'),
('fitbit-sense-2',            'Fitbit Sense 2',                     'Monitoreo avanzado de estrés y salud del corazón',      249.95, 'Relojes',    'offert25.png'),

-- --- Smart Home (smarthome.php) ---
('home-speaker',              'Google Home Speaker',                'Bocina inteligente con Gemini para un hogar más útil',   99.99, 'Smart Home', 'smart.jpg'),
('nest-cam-outdoor',          'Nest Cam Outdoor (2nd gen)',         'Cámara exterior 2K con Gemini',                          149.99, 'Smart Home', 'smart1.jpg'),
('cat-cameras',               'Nest Cam',                           'Cámara inteligente para interior o exterior',           129.99, 'Smart Home', 'smart2.png'),
('cat-doorbells',             'Nest Doorbell',                      'Timbre inteligente con video en tiempo real',           179.99, 'Smart Home', 'smart3.png'),
('cat-thermostats',           'Nest Thermostat',                    'Termostato inteligente que ahorra energía',             129.99, 'Smart Home', 'smart5.png'),
('cat-streaming',             'Chromecast with Google TV',          'Streaming en 4K para tu televisor',                      49.99, 'Smart Home', 'smart7.png'),
('cat-displays',              'Nest Hub',                           'Pantalla inteligente para tu hogar',                     99.99, 'Smart Home', 'smart8.png'),
('cat-smart-lock',            'Nest x Yale Lock',                   'Cerradura inteligente para tu puerta',                  279.99, 'Smart Home', 'smart7.png')

ON DUPLICATE KEY UPDATE
  nombre = VALUES(nombre),
  descripcion = VALUES(descripcion),
  precio = VALUES(precio),
  categoria = VALUES(categoria),
  imagen = VALUES(imagen);
  
CREATE TABLE IF NOT EXISTS compras (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente VARCHAR(100) NOT NULL,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL DEFAULT 1,
  total DECIMAL(10,2) NOT NULL,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (producto_id) REFERENCES productos(id)
);
