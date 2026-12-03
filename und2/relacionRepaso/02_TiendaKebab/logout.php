<?php

declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
// Iniciar la sesión y dejar $_SESSION vacío.
// Eliminar la cookie de identificación PHP con los mismos parámetros
// de ruta/dominio usados por la sesión y caducidad en el pasado.
// Ejecutar session_destroy().
// Eliminar TAMBIÉN kebab_salsa y kebab_favoritos con path=/,
// caducidad pasada y los mismos parámetros usados al crearlas.
// Redirigir a login.php y terminar.

session_start();
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite']
    ]);
}

if (ini_get('kebab_salsa')) {
    $params = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => '/',
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite']
    ]);
}

if (ini_get('kebab_favoritos')) {
    $params = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => '/',
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite']
    ]);
}

session_destroy();
header('Location: login.php');
exit;
