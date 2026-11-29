<?php
declare(strict_types=1);

// Valores locales predeterminados de XAMPP. Se pueden reemplazar con variables de entorno.
$host = getenv('DB_HOST') ?: '127.0.0.1';
$puerto = getenv('DB_PORT') ?: '3306';
$base = getenv('DB_NAME') ?: 'catalogo_videojuegos';
$usuario = getenv('DB_USER') ?: 'root';
$clave = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$puerto};dbname={$base};charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $error) {
    http_response_code(500);
    exit('No se pudo conectar a MySQL. Revisá los valores DB_HOST, DB_PORT, DB_NAME, DB_USER y DB_PASS.');
}
