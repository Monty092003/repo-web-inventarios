<style>
    /* === ESTILOS NAVBAR CAYEJERO === */
    nav.navbar {
        background: linear-gradient(135deg, #000000, #1a1a1a) !important;
        border-bottom: 3px solid rgba(255, 140, 0, 0.5) !important;
        padding: 0.8rem 1rem !important;
    }
    
    .navbar-logo {
        height: 70px !important;
        filter: drop-shadow(0 0 10px rgba(255, 140, 0, 0.5));
    }
    
    .navbar-brand {
        color: #FFD700 !important;
        font-weight: 800 !important;
        font-size: 1.5rem !important;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
    }
    
    .nav-link {
        color: #FFD700 !important;
        font-weight: 700 !important;
        transition: all 0.3s ease !important;
        padding: 0.5rem 1rem !important;
    }
    
    .nav-link:hover {
        color: #FF8C00 !important;
        transform: translateY(-2px);
    }
    
    .nav-link i {
        color: #FF8C00 !important;
    }
    
    .navbar-nav .dropdown-toggle,
    .navbar-nav .nav-link.dropdown-toggle {
        color: #FFD700 !important;
        font-weight: 700 !important;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8) !important;
    }
    
    .navbar-nav .dropdown-toggle:hover {
        color: #FF8C00 !important;
    }
    
    .dropdown-toggle::after {
        border-top-color: #FFD700 !important;
    }
    
    /* Forzar visibilidad del texto del usuario */
    #navbarDropdown {
        color: #FFD700 !important;
        font-weight: 700 !important;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8) !important;
    }
    
    .dropdown-menu {
        background: #1a1a1a !important;
        border: 2px solid rgba(255, 140, 0, 0.3) !important;
    }
    
    .dropdown-item {
        color: #FFD700 !important;
        font-weight: 600 !important;
    }
    
    .dropdown-item:hover {
        background: rgba(255, 140, 0, 0.2) !important;
        color: #FF8C00 !important;
    }
    
    .navbar-toggler {
        border-color: #FF8C00 !important;
    }
    
    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 215, 0, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }
    
    .badge.bg-danger {
        background: #dc3545 !important;
        color: #ffffff !important;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-cayejero">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="/app-web-Enciso/public/dashboard">
            <img src="/assets/images/logo_app.png" alt="Cayejero" class="navbar-logo">
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/app-web-Enciso/public/dashboard">
                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/app-web-Enciso/public/inventario">
                        <i class="fas fa-boxes me-1"></i> Inventario
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="/app-web-Enciso/public/reportes">
                        <i class="fas fa-chart-bar me-1"></i> Reportes
                        <?php
                        // Verificar alertas críticas
                        try {
                            $pdo = new PDO("mysql:host=localhost;dbname=inventario_utensilios;charset=utf8mb4", 'root', '');
                            $stmt = $pdo->query("SELECT COUNT(*) as criticas FROM utensilios WHERE activo = 1 AND cantidad_disponible = 0");
                            $alertas_criticas = $stmt->fetchColumn();
                            
                            if ($alertas_criticas > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $alertas_criticas; ?>
                                    <span class="visually-hidden">alertas críticas</span>
                                </span>
                            <?php endif;
                        } catch (Exception $e) {
                            // Silenciar errores de conexión
                        }
                        ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/app-web-Enciso/public/usuarios">
                        <i class="fas fa-users me-1"></i> Usuarios
                    </a>
                </li>
            </ul>
            
            <!-- Usuario -->
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" style="background: rgba(255, 140, 0, 0.3) !important; padding: 10px 20px !important; border-radius: 8px !important; gap: 8px !important;">
                        <i class="fas fa-user" style="color: #FF8C00 !important; font-size: 18px !important;"></i>
                        <span style="display: inline-block !important; color: #FFFFFF !important; font-weight: 800 !important; font-size: 16px !important; text-shadow: 2px 2px 4px rgba(0, 0, 0, 1) !important; letter-spacing: 0.5px !important;">
                        <?php 
                        $rol = $_SESSION['usuario_rol'] ?? '';
                        $display_name = 'Usuario';
                        
                        if ($rol === 'administrador') {
                            $display_name = 'Administrador';
                        } elseif ($rol === 'auditor') {
                            $display_name = 'Auditor';
                        } elseif ($rol === 'encargado') {
                            $display_name = 'Encargado Cocina';
                        } elseif (!empty($rol)) {
                            $display_name = ucfirst($rol);
                        }
                        
                        echo htmlspecialchars($display_name);
                        ?>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/app-web-Enciso/public/logout">
                            <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>