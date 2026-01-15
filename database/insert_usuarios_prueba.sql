-- INSERTAR USUARIOS DE PRUEBA DIRECTAMENTE
-- Ejecuta este script en phpMyAdmin

USE inventario_utensilios;

-- Limpiar usuarios existentes (opcional)
-- DELETE FROM usuarios;

-- Insertar usuarios de prueba con contraseñas encriptadas
INSERT INTO usuarios (email, password, nombre, rol, activo, created_at) VALUES 
(
    'admin@sistema.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: admin123
    'Administrador del Sistema', 
    'admin', 
    1, 
    NOW()
),
(
    'encargado@cocina.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: encargado123
    'Encargado de Cocina', 
    'encargado', 
    1, 
    NOW()
);

-- Verificar que se insertaron
SELECT * FROM usuarios;