# Sistema de Gestión de Inventario de Utensilios de Cocina CAYEJERO

## 📝 Descripción
Sistema web profesional para control, registro y trazabilidad de utensilios de cocina con arquitectura n-capas, inyección de dependencias y patrones de diseño modernos en PHP.

## 🎯 Funcionalidades Principales
- ✅ Control de inventario con estados y ubicaciones
- ✅ Registro de entradas y salidas justificadas
- ✅ Auditoría completa de movimientos
- ✅ Reportes semanales y mensuales
- ✅ Sistema de roles y permisos
- ✅ Alertas de stock bajo
- ✅ Dashboard con métricas en tiempo real
- ✅ Gestión de usuarios y perfiles

## 🏗️ Arquitectura

### Patrón de Capas
- **Presentación (Views)**: HTML, CSS (Bootstrap 5), JavaScript
- **Lógica de Negocio (BLL)**: PHP Services con Inyección de Dependencias
- **Acceso a Datos (DAL)**: PHP Repository Pattern
- **Base de Datos**: MySQL con PDO

### Patrones Implementados
- ✅ **Singleton Pattern**: Database, Container, Cache Manager
- ✅ **Repository Pattern**: Abstracción de acceso a datos
- ✅ **Dependency Injection**: Container IoC con Lazy Loading
- ✅ **Service Locator**: Resolución automática de dependencias
- ✅ **MVC Simplificado**: Router → Controller/View → Services → Repositories

## 🎨 Características Técnicas

### Sistema de Dependencias
```php
// Container IoC con inyección automática
$container = Container::getInstance();
$container->bootstrap();

// Acceso a servicios
$authService = app('authService');
$inventarioService = app('inventarioService');

// Acceso a base de datos
$pdo = db();
```

### Rutas Dinámicas
```php
// Helpers disponibles globalmente
url('dashboard')           // → http://localhost:8000/public/dashboard
asset('css/style.css')     // → http://localhost:8000/assets/css/style.css
redirect('login')          // Redirige dinámicamente
```

### Vistas con Headers Compartidos
```php
<?php 
$pageTitle = 'Mi Página';
$cssFile = 'custom.css';
$jsFile = 'custom.js';
include __DIR__ . '/partials/header.php'; 
?>
<!-- Contenido -->
<?php include __DIR__ . '/partials/footer.php'; ?>
```

## 👥 Roles de Usuario
- **Administrador**: Control total del sistema
- **Encargado de Cocina**: Gestión diaria de inventario
- **Auditor**: Solo lectura y reportes

## 📊 Módulos
1. Autenticación y Roles
2. Gestión de Utensilios
3. Movimientos de Inventario
4. Reportes y Estadísticas
5. Auditoría y Control

## 🚀 Instalación
[Instrucciones de instalación se completarán durante el desarrollo]

## 📁 Estructura del Proyecto
```
repo-web/
├── config/
│   └── config.php              # ✅ Configuración centralizada + Container bootstrap
├── src/
│   ├── DAL/                    # Data Access Layer
│   │   ├── Database.php        # Singleton PDO connection
│   │   ├── BaseRepository.php  # Repositorio base con DI
│   │   ├── UsuarioRepository.php
│   │   ├── UtensilioRepository.php
│   │   ├── MovimientoRepository.php
│   │   └── AuditoriaRepository.php
│   ├── BLL/                    # Business Logic Layer
│   │   ├── AuthService.php
│   │   ├── InventarioService.php
│   │   ├── MovimientoService.php
│   │   ├── ReporteService.php
│   │   └── DashboardService.php
│   ├── Models/                 # Modelos de datos
│   │   ├── Usuario.php
│   │   ├── Utensilio.php
│   │   └── Movimiento.php
│   └── Utils/                  # Utilidades
│       ├── Container.php       # ✅ IoC Container (DI)
│       ├── CacheManager.php
│       ├── PerformanceMonitor.php
│       └── SecurityManager.php
├── public/                     # Punto de entrada
│   ├── index.php               # Front controller
│   ├── router.php              # Sistema de rutas
│   ├── process-login.php
│   └── server.php
├── views/                      # Vistas MVC
│   ├── partials/
│   │   ├── header.php          # ✅ Header compartido
│   │   ├── footer.php          # ✅ Footer compartido
│   │   └── navbar-simple.php
│   ├── auth/
│   ├── dashboard-simple.php
│   ├── inventario/
│   ├── usuarios/
│   ├── reportes/
│   └── movimientos/
├── assets/                     # Recursos estáticos
│   ├── css/                    # Estilos personalizados
│   ├── js/                     # Scripts JavaScript
│   └── images/
├── database/                   # Scripts SQL
│   ├── create_database.sql     # ✅ Schema completo
│   ├── insert_initial_data.sql
│   └── insert_usuarios_prueba.sql
├── docs/                       # Documentación
│   ├── ARQUITECTURA-DI.md      # ✅ Doc. Inyección Dependencias
│   └── FASE-*.md
└── scripts/                    # Scripts utilitarios
    └── refactor-views.php      # Script de migración de vistas
```

## 🚀 Instalación y Configuración

### 1. Requisitos Previos
- **PHP** 7.4 o superior (recomendado 8.0+)
- **MySQL** 5.7 o superior
- **Composer** (opcional, no requerido actualmente)
- Servidor web (Apache/Nginx) o PHP built-in server

### 2. Clonar el Repositorio
```bash
git clone https://github.com/tu-usuario/repo-web.git
cd repo-web
```

### 3. Configuración de Base de Datos
```bash
# Opción 1: Desde terminal MySQL
mysql -u root -p

# Crear base de datos y tablas
mysql> source database/create_database.sql
mysql> source database/insert_initial_data.sql
mysql> source database/insert_usuarios_prueba.sql

# Opción 2: PHPMyAdmin
# Importar los 3 archivos SQL en orden
```

### 4. Configuración del Sistema
El archivo `config/config.php` detecta automáticamente rutas, pero verifica la conexión DB:

```php
// En config/config.php líneas 44-48
define('DB_HOST', 'localhost');
define('DB_NAME', 'inventario_utensilios');
define('DB_USER', 'root');
define('DB_PASS', '');  // ⚠️ Cambia si tienes contraseña en MySQL
```

### 5. Iniciar el Servidor
```bash
# Navegar a la carpeta del proyecto
cd repo-web

# Iniciar servidor PHP integrado
php -S localhost:8000 -t public

# Alternativa: public/server.php
php public/server.php
```

**Con XAMPP/WAMP:**
```bash
# Copiar carpeta a htdocs
C:/xampp/htdocs/repo-web

# Acceder vía
http://localhost/repo-web/public
```

### 6. Acceder al Sistema
```
URL: http://localhost:8000
```

**Credenciales de prueba:**
| Usuario | Email | Contraseña | Rol |
|---------|-------|------------|-----|
| Admin | `admin@sistema.com` | `password` | Administrador |
| Encargado | `encargado@cocina.com` | `password` | Encargado |
| Auditor | `auditor@revision.com` | `password` | Auditor |

## 🔧 Características Técnicas Avanzadas

### Sistema de Inyección de Dependencias

El proyecto implementa un **Container IoC** completo con resolución automática de dependencias:

```php
// config/config.php - Se inicializa automáticamente
$container = Container::getInstance();
$container->bootstrap();

// Grafo de dependencias resuelto automáticamente:
Database (Singleton)
    ↓
Repositories (reciben Database)
    ↓
Services (reciben Repositories)
```

**Uso en código:**
```php
// Obtener servicios desde cualquier vista
$authService = app('authService');
$usuario = $authService->login($email, $password);

// Acceso directo a PDO
$stmt = db()->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
```

### Headers y Footers Compartidos

Todas las vistas usan partials compartidos para evitar duplicación:

```php
// En cualquier vista
<?php 
$pageTitle = 'Mi Página';
$cssFile = 'custom.css';
$jsFile = 'custom.js';
include __DIR__ . '/../partials/header.php'; 
?>

<div class="container">
    <!-- Tu contenido aquí -->
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
```

**Ventajas:**
- ✅ Un solo lugar para actualizar Bootstrap, Font Awesome, etc.
- ✅ Mejor caché del navegador
- ✅ Código más limpio y mantenible

### Sistema de Rutas Dinámico

**No más rutas hardcoded**. El sistema detecta automáticamente:
- Protocolo (http/https)
- Host (localhost, dominio)
- Carpeta de instalación

```php
// Funciona en cualquier ubicación
url('dashboard')           // → /public/dashboard
asset('css/style.css')     // → /assets/css/style.css
redirect('login')          // Redirige dinámicamente
```

## 📚 Documentación Adicional

- **[ARQUITECTURA-DI.md](docs/ARQUITECTURA-DI.md)** - Sistema completo de Inyección de Dependencias
- **[CONTRIBUTING.md](CONTRIBUTING.md)** - Guía para contribuir al proyecto

## 🛠️ Stack Tecnológico

### Backend
- PHP 7.4+ con POO avanzada
- MySQL 5.7+ con PDO
- Patrón Repository + Service Layer
- Inyección de Dependencias (IoC Container)

### Frontend
- Bootstrap 5.3.0
- Font Awesome 6.0.0  
- JavaScript Vanilla
- CSS personalizado con tema CAYEJERO

## 🔐 Seguridad

- ✅ Password hashing con bcrypt
- ✅ Prepared Statements (anti SQL Injection)
- ✅ Sanitización de inputs
- ✅ Gestión segura de sesiones
- ✅ Control de acceso por roles
- ✅ Rate limiting (SecurityManager)

## 📈 Próximas Mejoras

- [ ] Testing con PHPUnit
- [ ] Protección CSRF
- [ ] API REST
- [ ] Exportación PDF/Excel
- [ ] Docker containerization
- [ ] CI/CD con GitHub Actions

## 🤝 Contribuir

1. Fork el proyecto
2. Crea feature branch (`git checkout -b feature/NuevaCaracteristica`)
3. Commit cambios (`git commit -m 'Agrega nueva característica'`)
4. Push al branch (`git push origin feature/NuevaCaracteristica`)
5. Abre Pull Request

## 📄 Licencia

MIT License - Ver [LICENSE](LICENSE) para más detalles

---

**Desarrollado con ❤️ para CAYEJERO**  
**Versión:** 2.0 con Inyección de Dependencias  
**Última actualización:** Enero 2026