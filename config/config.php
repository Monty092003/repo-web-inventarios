<?php
/**
 * CONFIGURACIÓN GLOBAL DEL SISTEMA
 * Este archivo contiene todas las constantes y configuraciones necesarias
 */

// Evitar acceso directo
if (!defined('PHP_VERSION_ID') || PHP_VERSION_ID < 70400) {
    die('Este sistema requiere PHP 7.4 o superior');
}

// ==================================================
// RUTAS DEL SISTEMA (DINÁMICAS)
// ==================================================

// Detectar la ruta base del proyecto dinámicamente
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('SRC_PATH', ROOT_PATH . '/src');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('DATABASE_PATH', ROOT_PATH . '/database');
define('CONFIG_PATH', ROOT_PATH . '/config');

// Detectar la URL base dinámicamente
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';

// Detectar el directorio base desde la URL
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$baseDir = '';

// Si estamos en /public/index.php, extraer el directorio padre
if (strpos($scriptName, '/public/') !== false) {
    $parts = explode('/public/', $scriptName);
    $baseDir = $parts[0];
}

// Construir BASE_URL dinámicamente
define('BASE_URL', $protocol . '://' . $host . $baseDir . '/public');
define('ASSETS_URL', $protocol . '://' . $host . $baseDir . '/assets');

// ==================================================
// BASE DE DATOS
// ==================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'inventario_utensilios');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ==================================================
// CONFIGURACIÓN DE SESIÓN
// ==================================================

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Strict');
    
    session_start();
}

// ==================================================
// CONFIGURACIÓN DE SEGURIDAD
// ==================================================

define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_TIMEOUT', 3600); // 1 hora en segundos

// ==================================================
// CONFIGURACIÓN DE APLICACIÓN
// ==================================================

define('APP_NAME', 'Sistema de Inventario de Utensilios');
define('APP_VERSION', '1.0.0');
define('DEBUG_MODE', true); // Cambiar a false en producción
define('TIMEZONE', 'America/Mexico_City');

date_default_timezone_set(TIMEZONE);

// ==================================================
// CONFIGURACIÓN DE ERRORES
// ==================================================

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', ROOT_PATH . '/logs/php-errors.log');
}

// ==================================================
// CONFIGURACIÓN DE CACHE
// ==================================================

define('CACHE_ENABLED', true);
define('CACHE_DURATION', 3600); // 1 hora
define('CACHE_PATH', SRC_PATH . '/cache');

// ==================================================
// CONFIGURACIÓN DE PAGINACIÓN
// ==================================================

define('ITEMS_PER_PAGE', 20);
define('MAX_PAGINATION_LINKS', 5);

// ==================================================
// ROLES DEL SISTEMA
// ==================================================

define('ROL_ADMINISTRADOR', 'administrador');
define('ROL_ENCARGADO', 'encargado');
define('ROL_AUDITOR', 'auditor');

// ==================================================
// ESTADOS DE UTENSILIOS
// ==================================================

define('ESTADO_EXCELENTE', 'excelente');
define('ESTADO_BUENO', 'bueno');
define('ESTADO_REGULAR', 'regular');
define('ESTADO_MALO', 'malo');
define('ESTADO_EN_REVISION', 'en_revision');
define('ESTADO_FUERA_SERVICIO', 'fuera_de_servicio');

// ==================================================
// TIPOS DE MOVIMIENTO
// ==================================================

define('MOVIMIENTO_ENTRADA', 'entrada');
define('MOVIMIENTO_SALIDA', 'salida');

// ==================================================
// FUNCIONES AUXILIARES GLOBALES
// ==================================================

/**
 * Genera una URL completa del sistema
 */
function url($path = '') {
    $path = ltrim($path, '/');
    return BASE_URL . '/' . $path;
}

/**
 * Genera una URL de assets
 */
function asset($path = '') {
    $path = ltrim($path, '/');
    return ASSETS_URL . '/' . $path;
}

/**
 * Redirecciona a una URL
 */
function redirect($path = '', $statusCode = 302) {
    $url = empty($path) ? BASE_URL : url($path);
    header("Location: $url", true, $statusCode);
    exit;
}

/**
 * Sanitiza una cadena de texto
 */
function sanitize($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Verifica si el usuario está autenticado
 */
function isAuthenticated() {
    return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
}

/**
 * Genera un token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verifica un token CSRF
 */
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// ==================================================
// AUTOLOADER SIMPLE
// ==================================================

spl_autoload_register(function($class) {
    $paths = [
        SRC_PATH . '/Models/',
        SRC_PATH . '/DAL/',
        SRC_PATH . '/BLL/',
        SRC_PATH . '/Utils/'
    ];
    
    foreach($paths as $path) {
        $file = $path . $class . '.php';
        if(file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// ==================================================
// INICIALIZACIÓN
// ==================================================

// Inicializar Container de Dependencias
$container = Container::getInstance();
$container->bootstrap();

// Helper global para acceso rápido
function app($service = null) {
    $container = Container::getInstance();
    return $service ? $container->get($service) : $container;
}

// Helper para obtener PDO (backward compatibility)
function db() {
    return app('database')->getConnection();
}

// Registrar función de cierre de sesión por timeout
if (isAuthenticated()) {
    $lastActivity = $_SESSION['last_activity'] ?? 0;
    if (time() - $lastActivity > SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        redirect('login');
    }
    $_SESSION['last_activity'] = time();
}
