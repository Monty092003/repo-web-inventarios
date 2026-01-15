<?php
/**
 * PÁGINA DE DETALLES DEL UTENSILIO
 */

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    redirect('login');
}

// Obtener ID del utensilio
$utensilio_id = $_GET['id'] ?? null;
if (!$utensilio_id) {
    $_SESSION['error'] = 'ID de utensilio no válido';
    redirect('inventario');
}

try {
    
    // Obtener datos del utensilio
    $stmt = db()->prepare("SELECT * FROM utensilios WHERE id = ?");
    $stmt->execute([$utensilio_id]);
    $utensilio = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$utensilio) {
        $_SESSION['error'] = 'Utensilio no encontrado';
        header('Location: /app-web-Enciso/public/inventario');
        exit;
    }
    
    // Obtener todos los movimientos
    $stmt = db()->prepare("SELECT m.*, u.nombre as usuario_nombre FROM movimientos_inventario m 
                           LEFT JOIN usuarios u ON m.usuario_id = u.id 
                           WHERE m.utensilio_id = ? ORDER BY m.fecha_movimiento DESC LIMIT 50");
    $stmt->execute([$utensilio_id]);
    $movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Estadísticas simplificadas
    $stmt = db()->prepare("SELECT 
        COUNT(*) as total_movimientos,
        SUM(CASE WHEN tipo_movimiento = 'entrada' THEN cantidad ELSE 0 END) as total_entradas,
        SUM(CASE WHEN tipo_movimiento = 'salida' THEN cantidad ELSE 0 END) as total_salidas
        FROM movimientos_inventario WHERE utensilio_id = ?");
    $stmt->execute([$utensilio_id]);
    $estadisticas = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $error = $e->getMessage();
}

// Función para obtener el icono según el tipo de movimiento
function getMovementIcon($tipo) {
    switch($tipo) {
        case 'entrada': return 'fas fa-arrow-down text-success';
        case 'salida': return 'fas fa-arrow-up text-danger';
        default: return 'fas fa-circle text-secondary';
    }
}

// Función para obtener el color del badge según el tipo
function getBadgeClass($tipo) {
    switch($tipo) {
        case 'entrada': return 'bg-success';
        case 'salida': return 'bg-danger';
        default: return 'bg-secondary';
    }
}
?>

<?php 
$pageTitle = 'Detalles del Utensilio - Sistema CAYEJERO';



include __DIR__ . '/../partials/header.php'; 
?>

    <!-- Navbar -->
    <?php include __DIR__ . '/../partials/navbar-simple.php'; ?>
    
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-info-circle text-primary"></i> Detalles del Utensilio</h2>
            <div class="btn-group" role="group">
                <a href="/app-web-Enciso/public/inventario/editar?id=<?php echo $utensilio_id; ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="/app-web-Enciso/public/inventario/movimiento?id=<?php echo $utensilio_id; ?>" class="btn btn-info">
                    <i class="fas fa-exchange-alt"></i> Movimiento
                </a>
                <a href="/app-web-Enciso/public/inventario" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Información principal -->
            <div class="col-md-8">
                <!-- Datos del utensilio -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-utensils"></i> <?php echo htmlspecialchars($utensilio['nombre']); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">ID:</th>
                                        <td><?php echo $utensilio['id']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Nombre:</th>
                                        <td><?php echo htmlspecialchars($utensilio['nombre']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Categoría:</th>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($utensilio['categoria']); ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Estado:</th>
                                        <td>
                                            <span class="badge bg-<?php echo $utensilio['estado'] === 'disponible' ? 'success' : 'warning'; ?>">
                                                <?php 
                                                echo $utensilio['estado'] === 'disponible' ? 'Disponible' : 
                                                    ($utensilio['estado'] === 'mantenimiento' ? 'En Reparación' : ucfirst($utensilio['estado'])); 
                                                ?>
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Ubicación:</th>
                                        <td><?php echo htmlspecialchars($utensilio['ubicacion'] ?: 'No especificada'); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Fecha de Registro:</th>
                                        <td><?php echo date('d/m/Y H:i', strtotime($utensilio['fecha_registro'])); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Última Actualización:</th>
                                        <td><?php echo date('d/m/Y H:i', strtotime($utensilio['fecha_actualizacion'])); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <?php if ($utensilio['descripcion']): ?>
                            <div class="mt-3">
                                <h6>Descripción:</h6>
                                <p class="text-muted"><?php echo nl2br(htmlspecialchars($utensilio['descripcion'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Estadísticas de movimientos -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Estadísticas de Movimientos</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="card stat-card border-0 bg-light">
                                    <div class="card-body py-3">
                                        <div class="text-primary">
                                            <i class="fas fa-list-ol fa-2x"></i>
                                        </div>
                                        <h4 class="mt-2 mb-1"><?php echo $estadisticas['total_movimientos'] ?? 0; ?></h4>
                                        <small class="text-muted">Total Movimientos</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card stat-card border-0 bg-light">
                                    <div class="card-body py-3">
                                        <div class="text-success">
                                            <i class="fas fa-arrow-down fa-2x"></i>
                                        </div>
                                        <h4 class="mt-2 mb-1"><?php echo $estadisticas['total_entradas'] ?? 0; ?></h4>
                                        <small class="text-muted">Entradas</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card stat-card border-0 bg-light">
                                    <div class="card-body py-3">
                                        <div class="text-danger">
                                            <i class="fas fa-arrow-up fa-2x"></i>
                                        </div>
                                        <h4 class="mt-2 mb-1"><?php echo $estadisticas['total_salidas'] ?? 0; ?></h4>
                                        <small class="text-muted">Salidas</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel lateral -->
            <div class="col-md-4">
                <!-- Estado actual -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-tachometer-alt"></i> Estado Actual</h6>
                    </div>
                    <div class="card-body text-center">
                        <div class="row">
                            <div class="col-12">
                                <div class="bg-primary text-white rounded p-4">
                                    <h2 class="mb-1"><?php echo $utensilio['cantidad_total']; ?></h2>
                                    <small>Cantidad Total en Inventario</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Información adicional -->
                        <div class="mt-3">
                            <small class="text-muted">Estado: <?php echo ucfirst($utensilio['estado']); ?></small>
                        </div>
                    </div>
                </div>

                <!-- Acciones rápidas -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-bolt"></i> Acciones Rápidas</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="/app-web-Enciso/public/inventario/movimiento?id=<?php echo $utensilio_id; ?>" 
                               class="btn btn-info btn-sm">
                                <i class="fas fa-exchange-alt"></i> Registrar Movimiento
                            </a>
                            <a href="/app-web-Enciso/public/inventario/editar?id=<?php echo $utensilio_id; ?>" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Editar Información
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historial de movimientos -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Historial de Movimientos</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($movimientos)): ?>
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <h5>No hay movimientos registrados</h5>
                                <p>Cuando se registren movimientos aparecerán aquí</p>
                            </div>
                        <?php else: ?>
                            <div class="timeline">
                                <?php foreach ($movimientos as $mov): ?>
                                    <div class="timeline-item">
                                        <div class="timeline-icon border-<?php echo str_replace('bg-', '', getBadgeClass($mov['tipo_movimiento'])); ?>">
                                            <i class="<?php echo getMovementIcon($mov['tipo_movimiento']); ?>"></i>
                                        </div>
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body py-3">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div>
                                                        <span class="badge <?php echo getBadgeClass($mov['tipo_movimiento']); ?> me-2">
                                                            <?php echo ucfirst($mov['tipo_movimiento']); ?>
                                                        </span>
                                                        <strong>Cantidad: <?php echo $mov['cantidad']; ?></strong>
                                                    </div>
                                                    <small class="text-muted">
                                                        <?php echo date('d/m/Y H:i', strtotime($mov['fecha_movimiento'])); ?>
                                                    </small>
                                                </div>
                                                
                                                <?php if ($mov['motivo']): ?>
                                                    <p class="mb-1 text-muted">
                                                        <i class="fas fa-comment-alt me-1"></i>
                                                        <?php echo htmlspecialchars($mov['motivo']); ?>
                                                    </p>
                                                <?php endif; ?>
                                                
                                                <?php if ($mov['usuario_nombre']): ?>
                                                    <small class="text-muted">
                                                        <i class="fas fa-user me-1"></i>
                                                        Registrado por: <?php echo htmlspecialchars($mov['usuario_nombre']); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../partials/footer.php'; ?>