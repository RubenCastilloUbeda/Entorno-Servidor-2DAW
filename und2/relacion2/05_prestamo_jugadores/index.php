<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/EquipoRepositorio.php';

function mostrar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

// Completa las acciones POST y recupera los equipos y préstamos.
// Utiliza htmlspecialchars() para mostrar datos de la base de datos.

$nuevoRepo = new EquipoRepositorio(conectar());
$equipos = $nuevoRepo->listar();



?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Préstamos de equipos</title>
</head>

<body>
    <h1>Préstamos de equipos</h1>
    <!-- Completa las tablas y los formularios. -->
    <table>
        <tr>
            <th>Nombre</th>
            <th>Unidades</th>
            <th>Disponible</th>
        </tr>
        <?php foreach ($equipos as $equipo): ?>
                <tr>
                    <td><?= mostrar($equipo['nombre']) ?></td>
                    <td><?= (int)($equipo['unidades']) ?></td>
                    <td> Disponible </td>
                </tr>
            </table>
        <?php endforeach; ?>
</body>

</html>