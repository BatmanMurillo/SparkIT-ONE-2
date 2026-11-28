<?php
// Datos de configuración de la Base de Datos
$host = 'localhost';
$db   = 'cotizaciones';
$user = 'root';     // Cambia por tu usuario de MySQL
$pass = '';         // Cambia por tu contraseña de MySQL
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Se crea la instancia de conexión PDO
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Si falla la conexión, se detiene la ejecución y se muestra un mensaje controlado
    http_response_code(500);
    exit("Error de conexión a la base de datos: " . $e->getMessage());
}
?>