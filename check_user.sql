
-- Vérifier si l'utilisateur existe
SELECT * FROM users WHERE email = 'nsamb2275@gmail.com';

-- Si l'utilisateur n'existe pas, le créer
-- INSERT INTO users (name, email, password, email_verified_at, created_at, updated_at) 
-- VALUES ('Ndiaga Samb', 'nsamb2275@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

-- Si le mot de passe semble incorrect, le mettre à jour
-- UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE email = 'nsamb2275@gmail.com';
