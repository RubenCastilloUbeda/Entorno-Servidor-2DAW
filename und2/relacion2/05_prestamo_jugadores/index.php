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
$equipos = $nuevoRepo->listarEquipos();
$prestamos =$nuevoRepo->listarPrestamos();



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
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Unidades</th>
            <th>Disponibles</th>
        </tr>
        <?php foreach ($equipos as $equipo): ?>
            <tr>
                <td><?= mostrar($equipo['nombre']) ?></td>
                <td><?= (int)($equipo['unidades']) ?></td>
                <td><?= (int)($equipo['disponibles']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <form method="POST" action="index.php">
        <label for="equipo">Equipo a prestar:</label>
        <select id="equipo" name="equipo" required>
            <option value="" disabled selected> -- Selecciona un equipo -- </option>
            <?php foreach ($equipos as $equipo): ?>
                <option value="<?= mostrar($equipo['nombre']) ?>">
                    <?= mostrar($equipo['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
<br>
        <label for="persona">Nombre:</label><br>
        <input type="text" id="persona" name="persona" required><br>
        <button type="submit" name="prestar">Prestar equipo</button><br>
    </form>
<br>
        <table border="1">
        <tr>
            <th>Id del equipo</th>
            <th>Nombre Persona</th>
            <th>Devuelto</th>
        </tr>
        <?php foreach ($prestamos as $prestamo): ?>
            <tr>
                <td><?= $prestamo['equipo_id'] ?></td>
                <td><?= ($prestamo['persona']) ?></td>
                <td> <?php if ($prestamo['devuelto'] == 0): ?>
                    No devuelto
                    </td>
                    <td> 
                        <form action="index.php" method="post">
                            <button type="submit">Devolver</button>
                        </form>
                    </td>
                <?php else: ?>
                    Devuelto
                <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
</body>

</html>