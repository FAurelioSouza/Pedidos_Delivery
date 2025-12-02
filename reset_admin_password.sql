-- Script para resetar senha do admin
-- Execute este script se precisar alterar a senha do admin

USE delivery;

-- Alterar senha do admin para 'admin123'
UPDATE admin_users 
SET password = '$2y$10$WEWfg7IlsHP870ei10q2KOJBD52G0Uqu0S11n6rJiLf3Y9Jor450W'
WHERE username = 'admin';

-- Verificar se foi alterado
SELECT username, 'Senha alterada para: admin123' as status 
FROM admin_users 
WHERE username = 'admin';