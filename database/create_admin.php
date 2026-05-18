#!/usr/bin/env php
<?php

declare(strict_types=1)

require_once __DIR__ . '/../vendor/autoload.php';

use DoramaTracker\Core\Database;
use DoramaTracker\Core\Config;
use DoramaTracker\Core\Logger;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$config = Config::getInstance();
$config->load(__DIR__ . '/../config/config.php');

Logger::init($config);

try {
    $db = Database::getInstance();
    $connection = $db->getConnection();

    echo "Creating admin user...\n";

    $username = 'Liyo_admin';
    $email = 'Liyechkaadmin@gmail.com';
    $password = 'liendri90';
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $connection->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $existing = $stmt->fetch();

    if ($existing) {
        echo "Admin user already exists!\n";
} else {
        $stmt = $connection->prepare("
            INSERT INTO users (username, email, password_hash, role, created_at) 
            VALUES (:username, :email, :password_hash, 'admin', datetime('now'))
        ");
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password_hash' => $passwordHash
        ]);

        echo "Admin user created successfully!\n";
        echo "Username: {$username}\n";
        echo "Password: {$password}\n";
}

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}