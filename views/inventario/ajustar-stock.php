<?php
/**
 * PÁGINA PARA AJUSTAR STOCK DE INVENTARIO
 */

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    redirect('login');
}


// Obtener ID del utensilio
$utensilio_id = $_GET['id'] ?? null;

if (!$utensilio_id) {
    $_SESSION['error'] = 'ID de utensilio requerido';
    redirect('inventario');
}

try {
    
    // Obtener datos del utensilio
    $stmt = db()->prepare("SELECT * FROM utensilios WHERE id = ? AND activo = 1");
    $stmt->execute([$utensilio_id]);
    $utensilio = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$utensilio) {
        $_SESSION['error'] = 'Utensilio no encontrado';
        header('Location: /app-web-Enciso/public/inventario');
        exit;
    }
    
    // Procesar formulario de ajuste
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nueva_cantidad_total = (int)($_POST['nueva_cantidad_total'] ?? 0);
        $tipo_ajuste = $_POST['tipo_ajuste'] ?? '';
        $motivo = trim($_POST['motivo'] ?? '');
        
        // Validaciones
        if ($nueva_cantidad_total < 0) {
            throw new Exception('La cantidad no puede ser negativa');
        }
        
        if (empty($tipo_ajuste)) {
            throw new Exception('❌ OBLIGATORIO: Debe seleccionar un tipo de ajuste');
        }
        
        // Validación del motivo - OBLIGATORIO con mínimo de caracteres
        if (empty($motivo)) {
            throw new Exception('El motivo es obligatorio para mantener la trazabilidad');
        }
        
        if (strlen($motivo) < 10) {
            throw new Exception('El motivo debe tener al menos 10 caracteres');
        }
        
        // Calcular diferencia y nueva cantidad disponible
        $cantidad_actual = $utensilio['cantidad_total'];
        $diferencia = $nueva_cantidad_total - $cantidad_actual;
        $nueva_cantidad_disponible = $utensilio['cantidad_disponible'] + $diferencia;
        
        // Validar que cantidad disponible no sea negativa
        if ($nueva_cantidad_disponible < 0) {
            $max_reduccion = $utensilio['cantidad_disponible'];
            throw new Exception("No se puede reducir más de {$max_reduccion} unidades. Hay {$utensilio['cantidad_en_uso']} unidades en uso que no se pueden eliminar.");
        }
        
        // Iniciar transacción
        db()->beginTransaction();
        
        try {
            // Actualizar cantidades del utensilio
            $stmt = db()->prepare("UPDATE utensilios SET cantidad_total = ?, cantidad_disponible = ?, fecha_actualizacion = NOW() WHERE id = ?");
            $stmt->execute([$nueva_cantidad_total, $nueva_cantidad_disponible, $utensilio_id]);
            
            // Registrar movimiento para auditoría
            $movimiento_tipo = ($diferencia > 0) ? 'entrada' : 'salida';
            $cantidad_movimiento = abs($diferencia);
            
            if ($cantidad_movimiento > 0) {
                $stmt = db()->prepare("
                    INSERT INTO movimientos_inventario 
                    (utensilio_id, tipo, cantidad, motivo, usuario_id, fecha, observaciones) 
                    VALUES (?, ?, ?, ?, ?, NOW(), ?)
                ");
                
                $observaciones = "Ajuste de inventario: {$tipo_ajuste}. De {$cantidad_actual} a {$nueva_cantidad_total} unidades.";
                
                $stmt->execute([
                    $utensilio_id,
                    $movimiento_tipo,
                    $cantidad_movimiento,
                    $motivo,
                    $_SESSION['usuario_id'],
                    $observaciones
                ]);
            }
            
            db()->commit();
            
            $_SESSION['success'] = "Stock ajustado exitosamente. {$tipo_ajuste}: {$cantidad_actual} → {$nueva_cantidad_total} unidades";
            header('Location: /app-web-Enciso/public/inventario');
            exit;
            
        } catch (Exception $e) {
            db()->rollback();
            throw $e;
        }
    }
    
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<?php 
$pageTitle = 'Ajustar Stock - Sistema CAYEJERO';



include __DIR__ . '/../partials/header.php'; 
?>

    <!-- Navbar -->
    <?php include __DIR__ . '/../partials/navbar-simple.php'; ?>
    
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2><i class="fas fa-calculator text-primary"></i> Ajustar Stock de Inventario</h2>
                        <small class="text-muted">
                            <i class="fas fa-shield-alt"></i> 
                            Todos los ajustes quedan registrados para auditoría y trazabilidad completa
                        </small>
                    </div>
                    <div class="btn-group">
                        <a href="/app-web-Enciso/public/inventario/editar?id=<?php echo $utensilio_id; ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar Info
                        </a>
                        <a href="/app-web-Enciso/public/inventario" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <!-- Mensajes -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Información del Utensilio -->
                <div class="stock-info">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4><i class="fas fa-utensils me-2"></i><?php echo htmlspecialchars($utensilio['nombre']); ?></h4>
                            <p class="mb-2"><?php echo htmlspecialchars($utensilio['descripcion'] ?? 'Sin descripción'); ?></p>
                            <small><i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($utensilio['categoria']); ?></small>
                        </div>
                        <div class="col-md-6">
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="stock-badge badge bg-light text-dark">
                                        <div style="font-size: 1.5em;"><?php echo $utensilio['cantidad_total']; ?></div>
                                        <small>Total</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulario de Ajuste -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-cogs"></i> Realizar Ajuste de Stock
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="formAjusteStock" novalidate>
                            <!-- Tipo de Ajuste -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Tipo de Ajuste *</label>
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <div class="card tipo-ajuste-card h-100" onclick="seleccionarTipo('inventario_fisico')">
                                            <div class="card-body text-center">
                                                <i class="fas fa-clipboard-check fa-2x text-info mb-2"></i>
                                                <h6>Inventario Físico</h6>
                                                <small class="text-muted">Corrección por conteo</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="card tipo-ajuste-card h-100" onclick="seleccionarTipo('compra')">
                                            <div class="card-body text-center">
                                                <i class="fas fa-shopping-cart fa-2x text-success mb-2"></i>
                                                <h6>Compra/Entrada</h6>
                                                <small class="text-muted">Nueva adquisición</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="card tipo-ajuste-card h-100" onclick="seleccionarTipo('perdida')">
                                            <div class="card-body text-center">
                                                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                                                <h6>Pérdida/Rotura</h6>
                                                <small class="text-muted">Reducción no registrada</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="card tipo-ajuste-card h-100" onclick="seleccionarTipo('correccion')">
                                            <div class="card-body text-center">
                                                <i class="fas fa-tools fa-2x text-secondary mb-2"></i>
                                                <h6>Corrección</h6>
                                                <small class="text-muted">Ajuste general</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="tipo_ajuste" name="tipo_ajuste" required>
                            </div>

                            <!-- Nueva Cantidad -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nueva_cantidad_total" class="form-label fw-bold">
                                        Nueva Cantidad Total *
                                    </label>
                                    <input type="number" 
                                           class="form-control form-control-lg" 
                                           id="nueva_cantidad_total" 
                                           name="nueva_cantidad_total" 
                                           value="<?php echo $utensilio['cantidad_total']; ?>"
                                           min="0" 
                                           required
                                           oninput="calcularDiferencia()">
                                    <div class="form-text">
                                        Cantidad actual: <strong><?php echo $utensilio['cantidad_total']; ?></strong> unidades
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Cálculo de Diferencia</label>
                                    <div id="diferencia-display" class="diferencia-display diferencia-neutral">
                                        <div class="d-flex justify-content-between">
                                            <span>Cantidad actual:</span>
                                            <span><strong><?php echo $utensilio['cantidad_total']; ?></strong></span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Nueva cantidad:</span>
                                            <span id="nueva-cantidad-display"><strong><?php echo $utensilio['cantidad_total']; ?></strong></span>
                                        </div>
                                        <hr class="my-2">
                                        <div class="d-flex justify-content-between">
                                            <span>Diferencia:</span>
                                            <span id="diferencia-valor"><strong>0</strong></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Motivo -->
                            <div class="mb-4">
                                <label for="motivo" class="form-label fw-bold">
                                    Motivo del Ajuste *
                                </label>
                                <textarea class="form-control" 
                                          id="motivo" 
                                          name="motivo" 
                                          rows="4" 
                                          placeholder="Describa el motivo del ajuste de inventario (mínimo 10 caracteres)..."
                                          required
                                          oninput="validarMotivo()"></textarea>
                                <div class="d-flex justify-content-between">
                                    <div class="form-text">
                                        <i class="fas fa-info-circle"></i> 
                                        Requerido para mantener trazabilidad
                                    </div>
                                    <div id="contador-caracteres" class="form-text">
                                        <span id="caracteres-actuales">0</span> / 10 mínimo
                                    </div>
                                </div>
                            </div>

                            <!-- Botones -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="/app-web-Enciso/public/inventario" class="btn btn-secondary me-md-2">
                                            <i class="fas fa-times"></i> Cancelar
                                        </a>
                                        <button type="submit" class="btn btn-secondary" id="btn-ajustar" disabled>
                                            <i class="fas fa-lock"></i> Complete todos los campos obligatorios
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../partials/footer.php'; ?>