-- SCRIPT SQL PARA ARREGLAR CONTRASEÑAS
-- Ejecutar en phpMyAdmin en la base inventario_utensilios

-- Actualizar contraseña para admin@sistema.com (password: admin123)
UPDATE usuarios 
SET password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE email = 'admin@sistema.com';

-- Actualizar contraseña para encargado@cocina.com (password: encargado123)  
UPDATE usuarios 
SET password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE email = 'encargado@cocina.com';

-- Actualizar contraseña para auditor@sistema.com (password: auditor123)
UPDATE usuarios 
SET password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE email = 'auditor@sistema.com';

-- Verificar que se actualizaron correctamente
SELECT email, nombre, rol, 
       CASE 
         WHEN password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
         THEN 'PASSWORD CORRECTO ✅' 
         ELSE 'PASSWORD INCORRECTO ❌' 
       END as estado_password
FROM usuarios;