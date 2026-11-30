<?php

declare(strict_types=1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

// TODO: vaciar $_SESSION.

$_SESSION = [];

// TODO: eliminar la cookie de sesión PHP (con los parámetros de la sesión).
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

// TODO: destruir la sesión y redirigir a login.php.

session_destroy();
header('Location: login.php');
exit;