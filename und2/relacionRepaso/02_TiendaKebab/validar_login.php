<?php
declare(strict_types=1);
require_once __DIR__ . '/usuarios.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'] ?? '';
    $pass = $_POST['clave'] ?? '';
    if (!is_string($correo) || !is_string($pass)) {
        $error = 'Datos de acceso incorrectos.';
    } else {
        $correo = strtolower(trim($correo));
        $cuenta = $usuarios[$correo] ?? null;
        if ($correo !== null && password_verify($pass, $cuenta['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['kebab_usuario']['nombre'] = $cuenta['nombre'];
            $_SESSION['kebab_usuario']['correo'] = $correo;
            header('Location: panel.php');
            exit;
        } else {
            $error = 'Datos de acceso incorrectos.';
            header('Location: login.php');
            exit;
        }
    }
} else {
    http_response_code(405);
    exit('Método no permitido.');
}


// Completar el proceso de inicio de sesión:
// 1. Iniciar sesión y cargar usuarios.php.
// 2. Leer correo y clave recibidos por POST; rechazar datos que no sean texto.
// 3. Pasar el correo a minúsculas y quitar espacios exteriores.
// 4. Comprobar usuario y contraseña con password_verify().
// 5. Si falla, mostrar «Datos de acceso incorrectos.» y un enlace a login.php.
//    No se envían errores en la URL.
// 6. Si acierta, regenerar el ID y guardar nombre y correo en
//    $_SESSION['kebab_usuario']; redirigir a panel.php.
