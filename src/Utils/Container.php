<?php

/**
 * Container de Inyección de Dependencias
 * Implementa patrón Service Locator con Lazy Loading
 */
class Container {
    private static $instance = null;
    private $services = [];
    private $singletons = [];

    private function __construct() {}

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Registra un servicio con su factory
     */
    public function register($name, callable $factory, $singleton = true) {
        $this->services[$name] = [
            'factory' => $factory,
            'singleton' => $singleton
        ];
    }

    /**
     * Obtiene una instancia del servicio
     */
    public function get($name) {
        if (!isset($this->services[$name])) {
            throw new Exception("Servicio '{$name}' no registrado en el container");
        }

        $service = $this->services[$name];

        // Si es singleton y ya existe, retornarlo
        if ($service['singleton'] && isset($this->singletons[$name])) {
            return $this->singletons[$name];
        }

        // Crear nueva instancia
        $instance = call_user_func($service['factory'], $this);

        // Guardar si es singleton
        if ($service['singleton']) {
            $this->singletons[$name] = $instance;
        }

        return $instance;
    }

    /**
     * Verifica si un servicio está registrado
     */
    public function has($name) {
        return isset($this->services[$name]);
    }

    /**
     * Inicializa todos los servicios del sistema
     */
    public function bootstrap() {
        // Database (Singleton)
        $this->register('database', function() {
            return Database::getInstance();
        });

        // Repositorios (Singleton con DB inyectada)
        $this->register('usuarioRepository', function($c) {
            return new UsuarioRepository($c->get('database'));
        });

        $this->register('utensilioRepository', function($c) {
            return new UtensilioRepository($c->get('database'));
        });

        $this->register('movimientoRepository', function($c) {
            return new MovimientoRepository($c->get('database'));
        });

        $this->register('auditoriaRepository', function($c) {
            return new AuditoriaRepository($c->get('database'));
        });

        // Servicios BLL (Singleton con repos inyectados)
        $this->register('authService', function($c) {
            return new AuthService(
                $c->get('usuarioRepository'),
                $c->get('auditoriaRepository')
            );
        });

        $this->register('inventarioService', function($c) {
            return new InventarioService(
                $c->get('utensilioRepository'),
                $c->get('movimientoRepository'),
                $c->get('auditoriaRepository')
            );
        });

        $this->register('movimientoService', function($c) {
            return new MovimientoService(
                $c->get('movimientoRepository'),
                $c->get('utensilioRepository'),
                $c->get('auditoriaRepository')
            );
        });

        $this->register('reporteService', function($c) {
            return new ReporteService(
                $c->get('utensilioRepository'),
                $c->get('movimientoRepository'),
                $c->get('usuarioRepository')
            );
        });

        $this->register('dashboardService', function($c) {
            return new DashboardService(
                $c->get('utensilioRepository'),
                $c->get('movimientoRepository'),
                $c->get('usuarioRepository')
            );
        });
    }

    /**
     * Helper global para acceder al container
     */
    public static function app() {
        return self::getInstance();
    }
}
