<?php
require_once __DIR__ . '/../config.php';

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    http_response_code(400);
    exit('ID inválido');
}

$db = getDB();
$stmt = $db->prepare("SELECT imagen, updated_at FROM products WHERE id = ?");
$stmt->bindParam(1, $id, PDO::PARAM_INT);
$stmt->execute();
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    exit('Producto no encontrado');
}

$imagen = $product['imagen'];

if (is_resource($imagen)) {
    $imagen = stream_get_contents($imagen);
}

if (!$imagen) {
    http_response_code(404);
    exit('Imagen no encontrada');
}

$lastModified = gmdate('D, d M Y H:i:s', strtotime($product['updated_at'])) . ' GMT';
$etag = md5($imagen);

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_buffer($finfo, $imagen);
finfo_close($finfo);

if (!str_starts_with($mimeType, 'image/')) {
    $mimeType = 'image/jpeg';
}

header('Content-Type: ' . $mimeType);
header('Content-Length: ' . strlen($imagen));
header('Last-Modified: ' . $lastModified);
header('ETag: "' . $etag . '"');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

echo $imagen;
