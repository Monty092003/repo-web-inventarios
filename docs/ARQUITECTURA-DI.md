# Arquitectura con Inyección de Dependencias

## 📋 Resumen

El sistema ahora implementa **Inyección de Dependencias (DI)** con un **Container** centralizado, siguiendo las mejores prácticas de desarrollo orientado a objetos.

---

## 🏗️ Estructura de Capas

```
┌─────────────────────────────────────────┐
│         VIEWS (Vistas PHP)              │
│  - Llaman a helpers: db(), app()        │
│  - Acceso directo a PDO para queries    │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│    CONTAINER (Service Locator)          │
│  - Registra todas las dependencias      │
│  - Resuelve el grafo de dependencias    │
│  - Implementa Lazy Loading              │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│       BLL (Business Logic Layer)        │
│  - AuthService                           │
│  - InventarioService                     │
│  - MovimientoService                     │
│  - ReporteService                        │
│  - DashboardService                      │
│  - Reciben repos por constructor         │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│       DAL (Data Access Layer)           │
│  - BaseRepository (abstracto)            │
│  - UsuarioRepository                     │
│  - UtensilioRepository                   │
│  - MovimientoRepository                  │
│  - AuditoriaRepository                   │
│  - Reciben Database por constructor      │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         DATABASE (Singleton)            │
│  - Única instancia de conexión PDO      │
│  - Patrón Singleton                      │
│  - Manejo de errores centralizado        │
└─────────────────────────────────────────┘
```

---

## 🔧 Container de Dependencias

### Ubicación
`src/Utils/Container.php`

### Características
- **Patrón Singleton**: Una sola instancia del container
- **Lazy Loading**: Los servicios se crean solo cuando se necesitan
- **Factory Pattern**: Cada servicio tiene su factory function
- **Singleton Services**: Los servicios se reutilizan (no se recrean)

### Servicios Registrados

```php
// DATABASE
'database' → Database::getInstance()

// REPOSITORIOS
'usuarioRepository' → UsuarioRepository($database)
'utensilioRepository' → UtensilioRepository($database)
'movimientoRepository' → MovimientoRepository($database)
'auditoriaRepository' → AuditoriaRepository($database)

// SERVICIOS BLL
'authService' → AuthService($usuarioRepo, $auditoriaRepo)
'inventarioService' → InventarioService($utensilioRepo, $movimientoRepo, $auditoriaRepo)
'movimientoService' → MovimientoService($movimientoRepo, $utensilioRepo, $auditoriaRepo)
'reporteService' → ReporteService($utensilioRepo, $movimientoRepo)
'dashboardService' → DashboardService($utensilioRepo, $movimientoRepo, $usuarioRepo)
```

---

## 📦 Uso del Container

### En config.php
```php
// Inicializar Container
$container = Container::getInstance();
$container->bootstrap();

// Helper global
function app($service = null) {
    $container = Container::getInstance();
    return $service ? $container->get($service) : $container;
}

// Helper para PDO (backward compatibility)
function db() {
    return app('database')->getConnection();
}
```

### En Vistas (Queries directas)
```php
// Obtener PDO directamente
$stmt = db()->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();
```

### En Controladores (Si existieran)
```php
// Obtener servicios desde el container
$authService = app('authService');
$usuario = $authService->login($email, $password);

// O directamente
$inventarioService = app('inventarioService');
$utensilios = $inventarioService->obtenerTodos();
```

---

## 🎯 Beneficios de esta Arquitectura

### 1. **Separación de Responsabilidades**
- Database: Solo maneja conexión PDO
- Repositorios: Solo acceso a datos
- Servicios: Solo lógica de negocio
- Vistas: Solo presentación

### 2. **Testabilidad**
```php
// Se pueden inyectar mocks para testing
$mockRepo = new MockUsuarioRepository();
$authService = new AuthService($mockRepo, $auditoriaRepo);
```

### 3. **Mantenibilidad**
- Un solo lugar donde se registran dependencias
- Fácil de cambiar implementaciones
- No hay acoplamiento fuerte

### 4. **Rendimiento**
- Database Singleton: Una sola conexión
- Lazy Loading: Se crea solo lo que se usa
- Service Reuse: Los servicios se reutilizan

### 5. **Escalabilidad**
- Fácil agregar nuevos servicios
- Fácil agregar nuevos repositorios
- El grafo de dependencias se resuelve automáticamente

---

## 🔄 Flujo de una Request

### Ejemplo: Login
```
1. Usuario → POST /login
2. router.php → Carga config.php
3. config.php → Inicializa Container
4. process-login.php → usa db()->prepare()
5. db() → Container::get('database')->getConnection()
6. Database (Singleton) → Retorna PDO
7. Query ejecutada
8. Sesión creada
9. Redirect a dashboard
```

### Ejemplo: Ver Inventario (con Servicio)
```
1. Usuario → GET /inventario
2. router.php → Incluye vista
3. Vista → $inventarioService = app('inventarioService')
4. Container → Resuelve dependencias:
   - InventarioService necesita:
     - UtensilioRepository (necesita Database)
     - MovimientoRepository (necesita Database)
     - AuditoriaRepository (necesita Database)
   - Database (Singleton) ya existe
5. Container → Crea repositorios con Database
6. Container → Crea InventarioService con repos
7. InventarioService → Ejecuta lógica de negocio
8. Vista → Recibe datos y renderiza
```

---

## 🚀 Cómo Extender

### Agregar Nuevo Repositorio
```php
// 1. Crear clase
class ProductoRepository extends BaseRepository {
    public function __construct(Database $database) {
        parent::__construct($database);
        $this->table = 'productos';
        $this->model = Producto::class;
    }
}

// 2. Registrar en Container
$this->register('productoRepository', function($c) {
    return new ProductoRepository($c->get('database'));
});
```

### Agregar Nuevo Servicio
```php
// 1. Crear clase con inyección
class VentaService {
    private $ventaRepo;
    private $productoRepo;
    
    public function __construct(
        VentaRepository $ventaRepo,
        ProductoRepository $productoRepo
    ) {
        $this->ventaRepo = $ventaRepo;
        $this->productoRepo = $productoRepo;
    }
}

// 2. Registrar en Container
$this->register('ventaService', function($c) {
    return new VentaService(
        $c->get('ventaRepo'),
        $c->get('productoRepo')
    );
});
```

---

## ⚠️ Reglas Importantes

### ✅ HACER
- Usar `db()` para queries directas en vistas
- Usar `app('servicio')` para obtener servicios
- Inyectar dependencias por constructor
- Registrar servicios en Container::bootstrap()
- Usar Database Singleton para conexión

### ❌ NO HACER
- ~~`new PDO()` en vistas~~
- ~~`new UsuarioRepository()` directamente~~
- ~~`Database::getInstance()` fuera de Container~~
- ~~Crear múltiples conexiones PDO~~
- ~~Servicios que instancian sus propias dependencias~~

---

## 📊 Comparación: Antes vs Ahora

### ❌ ANTES (Código Acoplado)
```php
// En cada vista
$pdo = new PDO($dsn, $username, $password, $options);

// En cada servicio
class AuthService {
    public function __construct() {
        $this->usuarioRepo = new UsuarioRepository();
    }
}
```

### ✅ AHORA (Inyección de Dependencias)
```php
// En config.php (una vez)
$container->bootstrap();

// En vistas
$stmt = db()->prepare("...");

// En servicios
class AuthService {
    public function __construct(
        UsuarioRepository $usuarioRepo,
        AuditoriaRepository $auditoriaRepo
    ) {
        $this->usuarioRepo = $usuarioRepo;
        $this->auditoriaRepo = $auditoriaRepo;
    }
}
```

---

## 🎓 Conceptos Clave

### Inyección de Dependencias
Las clases reciben sus dependencias por constructor en lugar de crearlas internamente.

### Inversión de Control
El Container controla la creación de objetos, no las clases mismas.

### Singleton Pattern
Database se crea una sola vez y se reutiliza en toda la aplicación.

### Lazy Loading
Los servicios se crean solo cuando se solicitan por primera vez.

### Service Locator
El Container actúa como registro centralizado de servicios.

---

## 📚 Referencias

- **SOLID Principles**: Dependency Inversion Principle
- **Design Patterns**: Singleton, Factory, Service Locator
- **PHP-FIG**: PSR-11 Container Interface
- **Clean Architecture**: Robert C. Martin

---

**Última actualización**: Enero 2026  
**Versión**: 2.0 con DI completa
