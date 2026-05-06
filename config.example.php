<?php
// Configuración de base de datos - COPIAR A config.php Y CONFIGURAR
// NOTA: config.php NO debe subirse a Git (ver .gitignore)

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'catalogo');
define('DB_USER', 'root');
define('DB_PASS', '');  // Cambiar según tu MySQL: '' para XAMPP por defecto, 'root' si configuraste contraseña

// Ruta protegida para importación (NO cambiar a menos que sepas lo que haces)
define('IMPORT_SECRET', 'admin-import-84721');

// Conexión a base de datos
function getDB() {
    static $pdo;
    if ($pdo) return $pdo;

    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}
