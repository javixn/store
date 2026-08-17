<?php
// Este archivo recibe el formulario POST cuando alguien da clic en
// "Buy", "Pre-order" o "Select this plan". Solo agrega el producto
// (identificado por su "sku") al carrito guardado en la sesión.
require 'config.php';

$sku = $_POST['sku'];

if (isset($_SESSION['carrito'][$sku])) {
    // Ya estaba en el carrito: le sumamos 1 a la cantidad
    $_SESSION['carrito'][$sku] = $_SESSION['carrito'][$sku] + 1;
} else {
    // Es la primera vez que se agrega este producto
    $_SESSION['carrito'][$sku] = 1;
}

// Regresamos al usuario a la página donde estaba (no lo mandamos a otra pantalla)
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
