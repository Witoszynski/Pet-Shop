<?php
// Copie este arquivo para .env.php e configure suas variáveis

// Configurações do Banco de Dados
$_ENV['DB_HOST'] = 'localhost';
$_ENV['DB_NAME'] = 'petshop_db';
$_ENV['DB_USER'] = 'root';
$_ENV['DB_PASS'] = '';

// Configurações de Email
$_ENV['SMTP_HOST'] = 'smtp.gmail.com';
$_ENV['SMTP_PORT'] = '587';
$_ENV['SMTP_USER'] = 'seu-email@gmail.com';
$_ENV['SMTP_PASS'] = 'sua-senha-app';

// Chaves de Segurança
$_ENV['ENCRYPTION_KEY'] = 'sua-chave-de-32-caracteres-aqui';
$_ENV['JWT_SECRET'] = 'sua-chave-jwt-secreta-aqui';

// Configurações do Site
$_ENV['SITE_URL'] = 'http://localhost/petshop';
$_ENV['SITE_NAME'] = 'PetCare - Banho e Tosa';
?>
