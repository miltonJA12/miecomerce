<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Catálogo</title>
<link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<h1>Catálogo de Productos</h1>
<div class="contenedor-productos">
<?php foreach ($productos as $producto): ?>
<div class="producto">
<img src="<?php echo $producto['imagen']; ?>">
<h3><?php echo $producto['nombre']; ?></h3>
<p><?php echo $producto['descripcion']; ?></p>
<p>$<?php echo $producto['precio']; ?></p>
</div>
<?php endforeach; ?>
</div>
</body>
</html>