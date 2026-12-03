<?php

declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
$pedidos = $repo->listarPedidos();

// Leer la cookie kebab_salsa; si falta o no es válida, usar Yogur.
// Leer kebab_favoritos y convertir el JSON en array con json_decode(..., true).
// Si no es un array de IDs válidos, utilizar [].

$cookieJson = $_COOKIE['kebab_favoritos'] ?? '[]';
$favoritos = json_decode($cookieJson, true);
if (!is_array($favoritos) || !array_is_list($favoritos)) {
    $favoritos = [];
}


?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Panel - Tienda de kebabs</title>
</head>

<body>
    <h1>Tienda de kebabs</h1>
    <p>Hola, <?= e((string)$_SESSION['kebab_usuario']['nombre']) ?>.</p>
    <!-- Mostrar aquí la salsa habitual recuperada de la cookie. -->
    <p>Salsa favorita: <?= !empty($_SESSION['kebab_salsa']) ? ((string)$_SESSION['kebab_salsa']) : ' Yogurt' ?>.</p>
    <p><a href="nuevo_pedido.php">Nuevo pedido</a> | <a href="preferencias.php">Mis preferencias</a></p>
    <h2>Carta</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Favorito</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= (int) $producto['id'] ?></td>
                    <td><?= e((string) $producto['nombre']) ?></td>
                    <td><?= e((string) $producto['categoria']) ?></td>
                    <td><?= number_format((float) $producto['precio'], 2, ',', '.') ?> €</td>
                    <!-- <td><?= in_array((int) $producto['id'], $favoritos, true) ? 'Sí' : 'No' ?></td> -->
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <h2>Pedidos registrados</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Salsa</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pedidos as $pedido): ?>
                <tr>
                    <td><?= (int) $pedido['id'] ?></td>
                    <td><?= e((string) $pedido['cliente']) ?></td>
                    <td><?= e((string) $pedido['producto']) ?></td>
                    <td><?= (int) $pedido['cantidad'] ?></td>
                    <td><?= e((string) $pedido['salsa']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <!-- Crear formulario POST con botón Cerrar sesión (logout.php). -->
    <form action="logout.php" method="post">
        <button type="submit">Cerrar sesión</button>
    </form>
</body>

</html>