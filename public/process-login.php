<?php
/**
 * PROCESADOR DE LOGIN LIMPIO Y DIRECTO
 */

// Cargar configuración si no está cargada
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config/config.php';
}

// Solo procesar si es POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login');
}

try {
    $email = $_POST['email'] ?? '';
    $user_password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($user_password)) {
        throw new Exception('Por favor ingrese email y contraseña');
    }
    
    // Buscar usuario usando el helper db()
    $stmt = db()->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    
    if ($usuario && password_verify($user_password, $usuario['password_hash'])) {
        // Login exitoso - guardar en sesión
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_email'] = $usuario['email'];
        $_SESSION['usuario_rol'] = $usuario['rol'];
        $_SESSION['last_activity'] = time();
        
        // Actualizar último acceso
        $stmt = db()->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
        $stmt->execute([$usuario['id']]);
        
        // Forzar guardado de sesión antes de redirigir
        session_write_close();
        
        // Redirección inmediata
        header('Location: ' . url('dashboard'));
        exit;
        
    } else {
        throw new Exception("Credenciales incorrectas");
    }
    
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    redirect('login');
}
?>