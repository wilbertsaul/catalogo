<?php
require_once 'config.php';

echo "<h1>Prueba de Conexión a Base de Datos</h1>";

try {
    $db = getDB();
    echo "<p style='color:green'>✅ Conexión exitosa a MySQL</p>";

    // Verificar si la base de datos existe
    $stmt = $db->query("SELECT DATABASE() as db");
    $result = $stmt->fetch();
    echo "<p>Base de datos actual: <strong>" . $result['db'] . "</strong></p>";

    // Verificar si la tabla products existe
    $stmt = $db->query("SHOW TABLES LIKE 'products'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color:green'>✅ Tabla 'products' existe</p>";

        // Contar productos
        $stmt = $db->query("SELECT COUNT(*) as total FROM products");
        $result = $stmt->fetch();
        echo "<p>Total de productos: <strong>" . $result['total'] . "</strong></p>";
    } else {
        echo "<p style='color:orange'>⚠️ Tabla 'products' no existe. Ejecuta setup.sql</p>";
        echo "<p>Archivo: <code>" . realpath('setup.sql') . "</code></p>";
    }

} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2>Siguientes pasos:</h2>";
echo "<ol>";
echo "<li>Si hay error de conexión, verifica que MySQL esté corriendo en XAMPP</li>";
echo "<li>Ejecuta el archivo <code>setup.sql</code> en phpMyAdmin</li>";
echo "<li>Accede al catálogo: <a href='public/'>public/</a></li>";
echo "<li>Importa productos: <a href='public/import.php'>public/import.php</a></li>";
echo "</ol>";
