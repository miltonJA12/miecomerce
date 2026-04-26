<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Ecommerce</title>

    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php
require_once 'Controllers/ProductoController.php';
$controller = new ProductoController();
$controller->mostrarCatalogo();
?>

<!-- Botón flotante WhatsApp -->
<a class="whatsapp-float"
   href="https://wa.me/52XXXXXXXXXX?text=Hola%20quiero%20más%20información%20sobre%20el%20producto"
   target="_blank"
   rel="noopener noreferrer">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="32"
         height="32"
         fill="white"
         viewBox="0 0 24 24">
        <path d="M20.52 3.48A11.93 11.93 0 0 0 12 0C5.37 0 0 5.37 0 12c0 2.12.56 4.18 1.62 6.01L0 24l6.19-1.62A11.94 11.94 0 0 0 12 24c6.63 0 12-5.37 12-12 0-3.2-1.24-6.27-3.48-8.52z"/>
    </svg>

</a>

</body>
</html>