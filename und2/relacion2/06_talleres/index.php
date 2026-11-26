<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/TallerRepositorio.php';

// Completa las acciones POST y recupera talleres e inscripciones.
// Utiliza htmlspecialchars() para mostrar datos de la base de datos.

function mostrar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$repo = new TallerRepositorio(conectar());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'cancelar') {
        $insId = filter_var($_POST['insId'] ?? null, FILTER_VALIDATE_INT);

        if ($insId === false || $insId <= 0) {
            exit;
        }
        $cancelar = $repo->cancelar($insId);
    } elseif ($accion === 'inscribirse') {
        $tallerId = filter_var($_POST['tallerId'] ?? null, FILTER_VALIDATE_INT);
        $nombre = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';

        if ($tallerId === false || $tallerId <= 0) {
            exit;
        }

        if (!is_string($nombre) || trim($nombre) === '') {
            exit;
        }

        if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            exit;
        }
        $ins = $repo->inscribir($tallerId, trim($nombre), trim($email));

    } else {
        exit;
    }
}

$talleres = $repo->listarTalleres();
$inscripciones = $repo->listarInscripciones();


$talleres = $repo->listarTalleres();
$inscripciones = $repo->listarInscripciones();

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Talleres</title>
</head>

<body>
    <h1>Talleres</h1>
    <!-- Completa las tablas y los formularios. -->
    <table border="1">
        <tr>
            <th>Titulo</th>
            <th>Plazas Totales</th>
            <th>Confirmadas</th>
            <th>En espera</th>
        </tr>
        <?php foreach ($talleres as $taller): ?>
            <tr>
                <td><?= mostrar($taller['titulo']) ?></td>
                <td><?= (int)($taller['plazas']) ?></td>
                <td><?= (int)($taller['confirmadas']) ?></td>
                <td><?= (int)($taller['espera']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Titulo taller</th>
            <th>Nombre persona </th>
            <th>Email</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($inscripciones as $ins): ?>
            <tr>
                <td><?= (int)($ins['id']) ?></td>
                <td><?= mostrar($ins['titulo']) ?></td>
                <td><?= mostrar($ins['nombre']) ?></td>
                <td><?= mostrar($ins['email']) ?></td>
                <td><?= mostrar($ins['estado']) ?></td>
                <td>
                    <form action="index.php" method="post">
                        <input type="hidden" name="accion" value="cancelar">
                        <input type="hidden" name="insId" value="<?= (int)($ins['id']) ?>">
                        <button type="submit" name="accion" value="cancelar">Cancelar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <form method="POST" action="index.php">
        <label for="taller">Inscripcion a taller:</label>
        <select id="taller" name="tallerId" required>
            <option value="" disabled selected> -- Selecciona un taller -- </option>
            <?php foreach ($talleres as $taller): ?>
                <option value="<?= (int)($taller['id']) ?>">
                    <?= mostrar($taller['titulo']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br>
        <label for="nombre">Nombre:
            <input type="text" id="nombre" name="nombre" required><br>
        </label><label for="email">Email:
            <input type="email" id="email" name="email" required><br>
        </label>
        <button type="submit" name="accion" value="inscribirse">Inscribirse</button><br>
    </form>
</body>

</html>