<?php
/**
 * PÁGINA PARA REGISTRAR MOVIMIENTOS DE INVENTARIO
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
    
    // Crear tabla de movimientos si no existe
    db()->exec("CREATE TABLE IF NOT EXISTS movimientos_inventario (
        id INT AUTO_INCREMENT PRIMARY KEY,
        utensilio_id INT NOT NULL,
        tipo_movimiento ENUM('entrada', 'salida') NOT NULL,
        cantidad INT NOT NULL,
        motivo VARCHAR(255),
        usuario_id INT,
        fecha_movimiento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (utensilio_id) REFERENCES utensilios(id)
    )");
    
    // Procesar formulario si es POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tipo_movimiento = $_POST['tipo_movimiento'] ?? '';
        $cantidad = (int)($_POST['cantidad'] ?? 0);
        $motivo = $_POST['motivo'] ?? '';
        
        if (empty($tipo_movimiento) || $cantidad <= 0) {
            throw new Exception('Por favor complete todos los campos requeridos');
        }
        
        // Validar que el motivo sea obligatorio para TODOS los movimientos
        if (in_array($tipo_movimiento, ['entrada', 'salida'])) {
            if (empty($motivo)) {
                $tipo_texto = match($tipo_movimiento) {
                    'entrada' => 'entrada al inventario',
                    'salida' => 'salida del inventario',
                    default => $tipo_movimiento
                };
                throw new Exception("El motivo es obligatorio para la {$tipo_texto}. Por favor describe la razón del movimiento para mantener la trazabilidad del inventario.");
            }
            
            // Validar longitud mínima del motivo (al menos 10 caracteres)
            if (strlen(trim($motivo)) < 10) {
                throw new Exception("El motivo debe ser más descriptivo (mínimo 10 caracteres). Por favor proporciona más detalles sobre la razón del movimiento.");
            }
        }
        
        // Validar movimientos según tipo
        if ($tipo_movimiento === 'salida') {
            if ($cantidad > $utensilio['cantidad_total']) {
                throw new Exception('No hay suficiente cantidad en el inventario. Disponible: ' . $utensilio['cantidad_total']);
            }
        }
        
        // Iniciar transacción
        db()->beginTransaction();
        
        try {
            // Registrar movimiento
            $stmt = db()->prepare("INSERT INTO movimientos_inventario (utensilio_id, tipo_movimiento, cantidad, motivo, usuario_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$utensilio_id, $tipo_movimiento, $cantidad, $motivo, $_SESSION['usuario_id']]);
            
            // Actualizar cantidades en utensilio
            switch ($tipo_movimiento) {
                case 'entrada':
                    $stmt = db()->prepare("UPDATE utensilios SET cantidad_total = cantidad_total + ? WHERE id = ?");
                    $stmt->execute([$cantidad, $utensilio_id]);
                    break;
                    
                case 'salida':
                    $stmt = db()->prepare("UPDATE utensilios SET cantidad_total = cantidad_total - ? WHERE id = ?");
                    $stmt->execute([$cantidad, $utensilio_id]);
                    break;
            }
            
            db()->commit();
            $_SESSION['success'] = 'Movimiento registrado exitosamente';
            header('Location: /app-web-Enciso/public/inventario');
            exit;
            
        } catch (Exception $e) {
            db()->rollback();
            throw $e;
        }
    }
    
    // Obtener últimos movimientos
    $stmt = db()->prepare("SELECT m.*, u.nombre as usuario_nombre FROM movimientos_inventario m 
                           LEFT JOIN usuarios u ON m.usuario_id = u.id 
                           WHERE m.utensilio_id = ? ORDER BY m.fecha_movimiento DESC LIMIT 10");
    $stmt->execute([$utensilio_id]);
    $movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<?php 
$pageTitle = 'Movimiento de Inventario - Sistema CAYEJERO';



include __DIR__ . '/../partials/header.php'; 
?>

    <!-- Navbar -->
    <?php include __DIR__ . '/../partials/navbar-simple.php'; ?>
    
    <div class="container-fluid py-4">
        <div class="row">
            <!-- Formulario de movimiento -->
            <div class="col-md-8">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-exchange-alt text-info"></i> Registrar Movimiento</h2>
                    <a href="/app-web-Enciso/public/inventario" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver al Inventario
                    </a>
                </div>

                <!-- Información del utensilio -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-utensils"></i> <?php echo htmlspecialchars($utensilio['nombre']); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="badge bg-primary fs-6 mb-1">Cantidad Total</div>
                                <div class="h4"><?php echo $utensilio['cantidad_total']; ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="badge bg-info fs-6 mb-1">Código</div>
                                <div class="h6"><?php echo htmlspecialchars($utensilio['codigo'] ?? 'N/A'); ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="badge bg-<?php echo ($utensilio['cantidad_total'] ?? 0) <= ($utensilio['minimo'] ?? 0) ? 'danger' : 'success'; ?> fs-6 mb-1">Estado</div>
                                <div class="h6">
                                    <span class="badge bg-<?php echo ($utensilio['cantidad_total'] ?? 0) <= ($utensilio['minimo'] ?? 0) ? 'danger' : 'success'; ?>">
                                        <?php echo ($utensilio['cantidad_total'] ?? 0) <= ($utensilio['minimo'] ?? 0) ? 'Stock Bajo' : 'Disponible'; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mensajes -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Formulario -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Nuevo Movimiento</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tipo_movimiento" class="form-label">Tipo de Movimiento *</label>
                                    <select class="form-control" id="tipo_movimiento" name="tipo_movimiento" required>
                                        <option value="">Seleccione el tipo</option>
                                        <option value="entrada" <?php echo ($_POST['tipo_movimiento'] ?? '') === 'entrada' ? 'selected' : ''; ?>>
                                            📥 Entrada (Agregar al inventario)
                                        </option>
                                        <option value="salida" <?php echo ($_POST['tipo_movimiento'] ?? '') === 'salida' ? 'selected' : ''; ?>>
                                            📤 Salida (Pérdida o retiro del inventario)
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cantidad" class="form-label">Cantidad *</label>
                                    <input type="number" class="form-control" id="cantidad" name="cantidad" 
                                           value="<?php echo htmlspecialchars($_POST['cantidad'] ?? ''); ?>" min="1" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="motivo" class="form-label">
                                    Motivo 
                                    <span class="text-danger motivo-required" style="display: none;">*</span>
                                </label>
                                <textarea class="form-control" id="motivo" name="motivo" rows="3" 
                                          placeholder="Describe el motivo del movimiento..."><?php echo htmlspecialchars($_POST['motivo'] ?? ''); ?></textarea>
                                <div class="form-text">
                                    <span class="motivo-help text-muted" style="display: none;">
                                        <i class="fas fa-exclamation-triangle text-warning"></i>
                                        <strong>Obligatorio</strong> para todos los movimientos (mínimo 10 caracteres)
                                    </span>
                                    <div class="d-flex justify-content-between mt-1">
                                        <span></span>
                                        <small class="text-muted">
                                            <span id="char-count">0</span> caracteres
                                            <span id="char-status" class="ms-1"></span>
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="/app-web-Enciso/public/inventario" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-times"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-save"></i> Registrar Movimiento
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Historial de movimientos -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-history"></i> Últimos Movimientos</h6>
                    </div>
                    <div class="card-body">
                        <?php if (empty($movimientos)): ?>
                            <div class="text-center text-muted">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <p>No hay movimientos registrados</p>
                            </div>
                        <?php else: ?>
                            <div class="timeline">
                                <?php foreach ($movimientos as $mov): ?>
                                    <div class="mb-3 p-2 border-start border-3 border-<?php 
                                        echo $mov['tipo_movimiento'] === 'entrada' ? 'success' : 'danger'; 
                                    ?>">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <span class="badge bg-<?php 
                                                    echo $mov['tipo_movimiento'] === 'entrada' ? 'success' : 'danger'; 
                                                ?>">
                                                    <?php echo ucfirst($mov['tipo_movimiento']); ?>
                                                </span>
                                                <strong class="ms-2"><?php echo $mov['cantidad']; ?></strong>
                                            </div>
                                            <small class="text-muted">
                                                <?php echo date('d/m H:i', strtotime($mov['fecha_movimiento'])); ?>
                                            </small>
                                        </div>
                                        <?php if ($mov['motivo']): ?>
                                            <small class="text-muted d-block mt-1">
                                                <?php echo htmlspecialchars($mov['motivo']); ?>
                                            </small>
                                        <?php endif; ?>
                                        <?php if ($mov['usuario_nombre']): ?>
                                            <small class="text-muted d-block">
                                                Por: <?php echo htmlspecialchars($mov['usuario_nombre']); ?>
                                            </small>
                                        <?php endif; ?>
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