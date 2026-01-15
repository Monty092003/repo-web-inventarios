# Sistema de Gestión de Inventario de Utensilios de Cocina

## 📝 Descripción
Sistema web para control, registro y trazabilidad de utensilios de cocina con arquitectura n-capas monolítica en PHP.

## 🎯 Funcionalidades Principales
- ✅ Control de inventario con estados y ubicaciones
- ✅ Registro de entradas y salidas justificadas
- ✅ Auditoría completa de movimientos
- ✅ Reportes semanales y mensuales
- ✅ Sistema de roles y permisos
- ✅ Alertas de stock bajo

## 🏗️ Arquitectura
- **Presentación (UI)**: HTML, CSS, JavaScript
- **Lógica de Negocio (BLL)**: PHP Services
- **Acceso a Datos (DAL)**: PHP Repository Pattern
- **Base de Datos**: MySQL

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
├── config/          # ✅ Configuraciones (BASE_URL, DB, rutas dinámicas)
├── src/
│   ├── DAL/         # Data Access Layer
│   ├── BLL/         # Business Logic Layer
│   ├── Models/      # Modelos de datos
│   └── Utils/       # Utilidades
├── public/          # Archivos públicos (punto de entrada)
├── views/           # Vistas HTML/PHP
├── assets/          # CSS, JS, imágenes
└── database/        # Scripts SQL
```

## 🚀 Instalación y Configuración

### 1. Requisitos Previos
- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx) o PHP built-in server

### 2. Configuración de Base de Datos
```bash
# Crear la base de datos
mysql -u root -p < database/create_database.sql

# Insertar datos iniciales
mysql -u root -p < database/insert_initial_data.sql
```

### 3. Configuración del Sistema
El archivo `config/config.php` ya está configurado con:
- ✅ Rutas dinámicas (BASE_URL se detecta automáticamente)
- ✅ Configuración de base de datos
- ✅ Variables de sesión y seguridad

**Solo necesitas ajustar** (si es necesario):
```php
// En config/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'inventario_utensilios');
define('DB_USER', 'root');
define('DB_PASS', ''); // Tu contraseña de MySQL
```

### 4. Iniciar el Servidor
```bash
# Opción 1: Servidor PHP integrado
cd repo-web
php -S localhost:8000 -t public

# Opción 2: XAMPP/WAMP
# Copiar carpeta a htdocs y acceder vía http://localhost/repo-web/public
```

### 5. Acceder al Sistema
```
URL: http://localhost:8000
```

**Credenciales de prueba:**
- Admin: `admin@sistema.com` / `admin123`
- Encargado: `encargado@cocina.com` / `encargado123`

## 🔧 Características del Sistema de Rutas

### Sistema Dinámico Implementado
✅ **No más rutas hardcoded** - El sistema detecta automáticamente la carpeta donde está instalado
✅ **Funciones helper disponibles**:
```php
url('dashboard')          // Genera: http://localhost:8000/dashboard
asset('css/style.css')    // Genera: http://localhost:8000/assets/css/style.css
redirect('login')         // Redirige dinámicamente
```

### Migración de Carpeta
El proyecto **ya está listo** para moverse a cualquier carpeta. Las rutas se ajustan automáticamente.