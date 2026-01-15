<?php
/**
 * PÁGINA DE EDICIÓN DE USUARIO
 */

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    redirect('login');
}

// Obtener configuración de base de datos
require_once __DIR__ . '/../../config/config.php';

// Verificar si se recibió un ID válido
$usuario_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($usuario_id <= 0) {
    redirect('usuarios');
}

try {
    // Si es POST, procesar actualización
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $rol = trim($_POST['rol'] ?? '');
        $estado = trim($_POST['estado'] ?? '');
        
        // Validaciones básicas
        if (empty($nombre) || empty($email) || empty($rol) || empty($estado)) {
            $error = "Todos los campos son obligatorios";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "El email no es válido";
        } else {
            // Verificar que el email no esté en uso por otro usuario
            $stmt = db()->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->execute([$email, $usuario_id]);
            
            if ($stmt->rowCount() > 0) {
                $error = "El email ya está siendo usado por otro usuario";
            } else {
                // Actualizar usuario
                $activo_value = ($estado === 'activo') ? 1 : 0;
                $stmt = db()->prepare("
                    UPDATE usuarios 
                    SET nombre = ?, email = ?, rol = ?, activo = ?, fecha_actualizacion = NOW() 
                    WHERE id = ?
                ");
                
                if ($stmt->execute([$nombre, $email, $rol, $activo_value, $usuario_id])) {
                    $_SESSION['success_message'] = "Usuario actualizado exitosamente";
                    header('Location: /app-web-Enciso/public/usuarios');
                    exit;
                } else {
                    $error = "Error al actualizar el usuario";
                }
            }
        }
    }
    
    // Obtener datos del usuario
    $stmt = db()->prepare("SELECT *, CASE WHEN activo = 1 THEN 'activo' ELSE 'inactivo' END as estado FROM usuarios WHERE id = ?");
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
$pageTitle = 'Editar Usuario - Sistema de Gestión';



include __DIR__ . '/../partials/header.php'; 
?>

    <!-- Navbar -->
    <?php include __DIR__ . '/../partials/navbar-simple.php'; ?>
    
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(45deg, #667eea, #764ba2); border-radius: 20px 20px 0 0;">
                        <h3 class="mb-0">
                            <i class="fas fa-user-edit"></i> 
                            Editar Usuario
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nombre" class="form-label">
                                            <i class="fas fa-user text-primary"></i> Nombre Completo
                                        </label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" 
                                               value="<?php echo htmlspecialchars($usuario['nombre'] ?? ''); ?>" 
                                               required maxlength="100">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope text-primary"></i> Correo Electrónico
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>" 
                                               required maxlength="150">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="rol" class="form-label">
                                            <i class="fas fa-user-tag text-primary"></i> Rol
                                        </label>
                                        <select class="form-control" id="rol" name="rol" required>
                                            <option value="">Seleccionar rol...</option>
                                            <option value="administrador" <?php echo ($usuario['rol'] ?? '') === 'administrador' ? 'selected' : ''; ?>>
                                                Administrador
                                            </option>
                                            <option value="encargado" <?php echo ($usuario['rol'] ?? '') === 'encargado' ? 'selected' : ''; ?>>
                                                Encargado
                                            </option>
                                            <option value="auditor" <?php echo ($usuario['rol'] ?? '') === 'auditor' ? 'selected' : ''; ?>>
                                                Auditor
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="estado" class="form-label">
                                            <i class="fas fa-toggle-on text-primary"></i> Estado
                                        </label>
                                        <select class="form-control" id="estado" name="estado" required>
                                            <option value="">Seleccionar estado...</option>
                                            <option value="activo" <?php echo ($usuario['estado'] ?? '') === 'activo' ? 'selected' : ''; ?>>
                                                Activo
                                            </option>
                                            <option value="inactivo" <?php echo ($usuario['estado'] ?? '') === 'inactivo' ? 'selected' : ''; ?>>
                                                Inactivo
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="<?php echo url('usuarios'); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Actualizar Usuario
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Información adicional -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">
                            <i class="fas fa-info-circle"></i> Información del Usuario
                        </h6>
                        <div class="row text-sm">
                            <div class="col-md-6">
                                <p><strong>ID:</strong> #<?php echo $usuario['id']; ?></p>
                                <p><strong>Creado:</strong> <?php echo date('d/m/Y H:i', strtotime($usuario['fecha_creacion'] ?? '')); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Última actualización:</strong> 
                                   <?php echo $usuario['fecha_actualizacion'] ? date('d/m/Y H:i', strtotime($usuario['fecha_actualizacion'])) : 'Nunca'; ?>
                                </p>
                                <p><strong>Último acceso:</strong> 
                                   <?php echo $usuario['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($usuario['ultimo_acceso'])) : 'Nunca'; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../partials/footer.php'; ?>