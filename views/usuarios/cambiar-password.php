<?php
/**
 * PÁGINA DE CAMBIO DE CONTRASEÑA
 */

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    redirect('login');
}

// Obtener configuración de base de datos
require_once __DIR__ . '/../../config/config.php';

// Obtener ID del usuario (puede ser el actual o uno específico)
$usuario_id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['usuario_id'];

// Solo administradores pueden cambiar contraseña de otros usuarios
$es_admin = ($_SESSION['rol'] ?? '') === 'administrador';
if ($usuario_id !== $_SESSION['usuario_id'] && !$es_admin) {
    header('Location: /app-web-Enciso/public/usuarios');
    exit;
}

try {
    // Si es POST, procesar cambio de contraseña
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password_actual = $_POST['password_actual'] ?? '';
        $nueva_password = $_POST['nueva_password'] ?? '';
        $confirmar_password = $_POST['confirmar_password'] ?? '';
        
        // Validaciones
        if ($usuario_id === $_SESSION['usuario_id'] && empty($password_actual)) {
            $error = "Debe ingresar su contraseña actual";
        } elseif (strlen($nueva_password) < 6) {
            $error = "La nueva contraseña debe tener al menos 6 caracteres";
        } elseif ($nueva_password !== $confirmar_password) {
            $error = "Las contraseñas no coinciden";
        } else {
            // Si está cambiando su propia contraseña, verificar la actual
            if ($usuario_id === $_SESSION['usuario_id']) {
                $stmt = db()->prepare("SELECT password_hash FROM usuarios WHERE id = ?");
                $stmt->execute([$usuario_id]);
                $user = $stmt->fetch();
                
                if (!$user || !password_verify($password_actual, $user['password_hash'])) {
                    $error = "La contraseña actual es incorrecta";
                }
            }
            
            if (!isset($error)) {
                // Actualizar contraseña
                $hashed_password = password_hash($nueva_password, PASSWORD_DEFAULT);
                $stmt = db()->prepare("
                    UPDATE usuarios 
                    SET password_hash = ?, fecha_actualizacion = NOW() 
                    WHERE id = ?
                ");
                
                if ($stmt->execute([$hashed_password, $usuario_id])) {
                    $_SESSION['success_message'] = "Contraseña actualizada exitosamente";
                    redirect('usuarios');
                } else {
                    $error = "Error al actualizar la contraseña";
                }
            }
        }
    }
    
    // Obtener datos del usuario
    $stmt = db()->prepare("SELECT nombre, email FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$usuario) {
        redirect('usuarios');
    }
    
} catch (Exception $e) {
    $error = "Error de base de datos: " . $e->getMessage();
}
?>

<?php 
$pageTitle = 'Cambiar Contraseña - Sistema de Gestión';



include __DIR__ . '/../partials/header.php'; 
?>

    <!-- Navbar -->
    <?php include __DIR__ . '/../partials/navbar-simple.php'; ?>
    
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(45deg, #667eea, #764ba2); border-radius: 20px 20px 0 0;">
                        <h3 class="mb-0">
                            <i class="fas fa-key"></i> 
                            Cambiar Contraseña
                        </h3>
                        <p class="mb-0 mt-2 opacity-75">
                            <?php echo htmlspecialchars($usuario['nombre']); ?>
                        </p>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" id="passwordForm">
                            <?php if ($usuario_id === $_SESSION['usuario_id']): ?>
                            <div class="mb-3">
                                <label for="password_actual" class="form-label">
                                    <i class="fas fa-lock text-warning"></i> Contraseña Actual
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password_actual" name="password_actual" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_actual')">
                                        <i class="fas fa-eye" id="password_actual_icon"></i>
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="nueva_password" class="form-label">
                                    <i class="fas fa-key text-primary"></i> Nueva Contraseña
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="nueva_password" name="nueva_password" 
                                           required minlength="6" oninput="checkPasswordStrength()">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('nueva_password')">
                                        <i class="fas fa-eye" id="nueva_password_icon"></i>
                                    </button>
                                </div>
                                <div class="password-strength bg-light" id="password_strength"></div>
                                <small class="text-muted">Mínimo 6 caracteres</small>
                            </div>

                            <div class="mb-3">
                                <label for="confirmar_password" class="form-label">
                                    <i class="fas fa-check-circle text-success"></i> Confirmar Contraseña
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="confirmar_password" name="confirmar_password" 
                                           required oninput="checkPasswordMatch()">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirmar_password')">
                                        <i class="fas fa-eye" id="confirmar_password_icon"></i>
                                    </button>
                                </div>
                                <small id="password_match" class="text-muted"></small>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="<?php echo url('usuarios'); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                    <i class="fas fa-save"></i> Cambiar Contraseña
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Consejos de seguridad -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">
                            <i class="fas fa-shield-alt text-primary"></i> Consejos de Seguridad
                        </h6>
                        <ul class="text-sm text-muted mb-0">
                            <li>Use una combinación de letras mayúsculas y minúsculas</li>
                            <li>Incluya números y símbolos especiales</li>
                            <li>Evite usar información personal fácil de adivinar</li>
                            <li>No reutilice contraseñas de otras cuentas</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../partials/footer.php'; ?>