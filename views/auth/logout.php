<?php
// Manejar logout
$authService = new AuthService();

if ($authService->logout()) {
    $_SESSION['success'] = 'Sesión cerrada correctamente';
}

// Redirigir al login
header('Location: ' . BASE_URL . '/login');
exit;
?>