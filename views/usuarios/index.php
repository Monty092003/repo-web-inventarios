<?php
/**
 * PÁGINA DE GESTIÓN DE USUARIOS
 */

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    redirect('login');
}

// Obtener configuración de base de datos
require_once __DIR__ . '/../../config/config.php';

// Inicializar variables por defecto
$usuarios = [];
$total_usuarios = 0;
$usuarios_activos = 0;
$administradores = 0;

try {
    // Obtener filtros
    $buscar = $_GET['buscar'] ?? '';
    $rol_filter = $_GET['rol'] ?? '';
    $estado_filter = $_GET['estado'] ?? '';
    
    // Construir consulta con filtros
    $where_conditions = [];
    $params = [];
    
    if (!empty($buscar)) {
        $where_conditions[] = "(nombre LIKE ? OR email LIKE ?)";
        $params[] = "%$buscar%";
        $params[] = "%$buscar%";
    }
    
    if (!empty($rol_filter)) {
        $where_conditions[] = "rol = ?";
        $params[] = $rol_filter;
    }
    
    if (!empty($estado_filter)) {
        $where_conditions[] = $estado_filter === 'activo' ? "activo = 1" : "activo = 0";
    }
    
    $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
    
    // Obtener usuarios
    $stmt = db()->prepare("
        SELECT *, 
               (SELECT COUNT(*) FROM movimientos_inventario WHERE usuario_id = usuarios.id) as total_movimientos,
               CASE WHEN activo = 1 THEN 'activo' ELSE 'inactivo' END as estado
        FROM usuarios 
        $where_clause 
        ORDER BY nombre ASC
    ");
    $stmt->execute($params);
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Obtener estadísticas
    $stmt = db()->query("SELECT COUNT(*) as total FROM usuarios");
    $total_usuarios = $stmt->fetch()['total'];
    
    $stmt = db()->query("SELECT COUNT(*) as total FROM usuarios WHERE activo = 1");
    $usuarios_activos = $stmt->fetch()['total'];
    
    $stmt = db()->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'administrador'");
    $administradores = $stmt->fetch()['total'];
    
} catch (Exception $e) {
    $error = "Error de base de datos: " . $e->getMessage();
}
?>

<?php 
$pageTitle = 'Usuarios - Sistema de Gestión';
$cssFile = 'dashboard.css';
include __DIR__ . '/../partials/header.php'; 
?>

    <!-- Navbar -->
    <?php include __DIR__ . '/../partials/navbar-simple.php'; ?>
    
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h2"><i class="fas fa-users text-primary"></i> Gestión de Usuarios</h1>
                    <?php if (($_SESSION['rol'] ?? '') === 'administrador'): ?>
                    <a href="/app-web-Enciso/public/usuarios/agregar" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Usuario
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Mensajes -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo htmlspecialchars($_SESSION['success_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Filtros -->
        <form method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="buscar" 
                           placeholder="Buscar por nombre o email..."
                           value="<?php echo htmlspecialchars($buscar); ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-control" name="rol">
                        <option value="">Todos los roles</option>
                        <option value="administrador" <?php echo $rol_filter === 'administrador' ? 'selected' : ''; ?>>Administrador</option>
                        <option value="encargado" <?php echo $rol_filter === 'encargado' ? 'selected' : ''; ?>>Encargado</option>
                        <option value="auditor" <?php echo $rol_filter === 'auditor' ? 'selected' : ''; ?>>Auditor</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-control" name="estado">
                        <option value="">Todos los estados</option>
                        <option value="activo" <?php echo $estado_filter === 'activo' ? 'selected' : ''; ?>>Activo</option>
                        <option value="inactivo" <?php echo $estado_filter === 'inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </div>
            </div>
        </form>

        <!-- Tabla de Usuarios -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list"></i> Lista de Usuarios</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Último Acceso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($usuarios)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No se encontraron usuarios</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?php echo $usuario['id']; ?></td>
                                    <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                    <td>
                                        <span class="badge 
                                            <?php 
                                                echo $usuario['rol'] === 'administrador' ? 'bg-danger' : 
                                                    ($usuario['rol'] === 'encargado' ? 'bg-primary' : 'bg-info'); 
                                            ?>">
                                            <?php echo ucfirst($usuario['rol']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $usuario['estado'] === 'activo' ? 'bg-success' : 'bg-secondary'; ?>">
                                            <?php echo ucfirst($usuario['estado']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                            if ($usuario['ultimo_acceso']) {
                                                echo date('d/m/Y H:i', strtotime($usuario['ultimo_acceso']));
                                            } else {
                                                echo '<span class="text-muted">Nunca</span>';
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if (($_SESSION['rol'] ?? '') === 'administrador' || $usuario['id'] == $_SESSION['usuario_id']): ?>
                                            <a href="/app-web-Enciso/public/usuarios/editar?id=<?php echo $usuario['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if (($_SESSION['rol'] ?? '') === 'administrador' || $usuario['id'] == $_SESSION['usuario_id']): ?>
                                            <a href="/app-web-Enciso/public/usuarios/cambiar-password?id=<?php echo $usuario['id']; ?>" 
                                               class="btn btn-sm btn-outline-warning" title="Cambiar contraseña">
                                                <i class="fas fa-key"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a href="/app-web-Enciso/public/usuarios/perfil?id=<?php echo $usuario['id']; ?>" 
                                           class="btn btn-sm btn-outline-secondary" title="Ver perfil">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-users fa-2x text-primary mb-2"></i>
                        <h4><?php echo $total_usuarios ?? 0; ?></h4>
                        <p class="text-muted">Total Usuarios</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                        <h4><?php echo $usuarios_activos ?? 0; ?></h4>
                        <p class="text-muted">Activos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-shield fa-2x text-danger mb-2"></i>
                        <h4><?php echo $administradores ?? 0; ?></h4>
                        <p class="text-muted">Administradores</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-filter fa-2x text-info mb-2"></i>
                        <h4><?php echo isset($usuarios) ? count($usuarios) : 0; ?></h4>
                        <p class="text-muted">Encontrados</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../partials/footer.php'; ?>