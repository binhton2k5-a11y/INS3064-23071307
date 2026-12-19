<?php
/**
 * INS3064 - Week 11 - Exercises B & C: MVC App Database Configuration & Auto-Seed
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 */

function getMvcPdo(): PDO
{
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS mvc_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE mvc_store');
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            description TEXT
        ) ENGINE=InnoDB'
    );

    $count = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare('INSERT INTO products (name, price, stock, description) VALUES (:name, :price, :stock, :description)');
        $samples = [
            ['Laptop Pro 14',       1499.00, 12, 'Lightweight developer laptop with 16GB RAM.'],
            ['Wireless Mouse',        35.50, 80, 'Silent ergonomic Bluetooth mouse.'],
            ['Mechanical Keyboard',   95.00, 40, 'Compact tactile switch keyboard.'],
            ['4K Monitor 27"',       389.00, 18, 'IPS color-accurate display for coding & design.'],
        ];
        foreach ($samples as $row) {
            $stmt->execute([
                ':name' => $row[0],
                ':price' => $row[1],
                ':stock' => $row[2],
                ':description' => $row[3],
            ]);
        }
    }

    return $pdo;
}
