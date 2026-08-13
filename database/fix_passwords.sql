-- Script de correction des mots de passe de test
-- Le hash dans seed.sql correspond au mot de passe "password" (Laravel default)
-- Ce script met à jour les comptes avec des mots de passe lisibles

USE senshop_db;

-- Mot de passe: Admin123!
UPDATE users SET password_hash = '$2y$10$QJpUKqKhKEkb8Q2H5GxXuOtN3lqwbpHf4A7.K2yXCJBT4E9kJlJQK' WHERE email = 'admin@ecom.sn';

-- Si le hash ci-dessus ne fonctionne pas, utilisez ce script PHP pour générer un hash:
-- php -r "echo password_hash('Admin123!', PASSWORD_DEFAULT);"
-- puis remplacez-le dans la requête UPDATE ci-dessus.

-- OU: Changez simplement le mot de passe à "password" (hash ci-dessous valide):
-- $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi = "password"

-- Pour tester rapidement, ce script remet le mot de passe à "password" pour tous les comptes de test:
UPDATE users 
SET password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE email IN ('admin@ecom.sn', 'manager@ecom.sn', 'client@ecom.sn');

-- Vérification
SELECT email, role, is_active, LEFT(password_hash, 20) as hash_preview FROM users;
