<?php
require_once __DIR__ . '/../config.php';

$requestUri = $_SERVER['REQUEST_URI'];
$secretPath = '/' . IMPORT_SECRET;
if (strpos($requestUri, $secretPath) === false) {
    die('Acceso no autorizado');
}

$db = getDB();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'upload' && isset($_FILES['image']) && isset($_POST['product_id'])) {
        $productId = (int)$_POST['product_id'];
        $file = $_FILES['image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = 'Error al subir el archivo.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $error = 'La imagen no debe superar los 2MB.';
        } else {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mimeType, $allowedTypes)) {
                $error = 'Solo se permiten imágenes JPG, PNG o WebP.';
            } else {
                $imageData = file_get_contents($file['tmp_name']);
                $stmt = $db->prepare("UPDATE products SET imagen = ?, updated_at = NOW() WHERE id = ?");
                $stmt->bindParam(1, $imageData, PDO::PARAM_LOB);
                $stmt->bindParam(2, $productId, PDO::PARAM_INT);
                $stmt->execute();
                $message = 'Imagen actualizada correctamente.';
            }
        }
    } elseif ($_POST['action'] === 'delete' && isset($_POST['product_id'])) {
        $productId = (int)$_POST['product_id'];
        $stmt = $db->prepare("UPDATE products SET imagen = NULL, updated_at = NOW() WHERE id = ?");
        $stmt->bindParam(1, $productId, PDO::PARAM_INT);
        $stmt->execute();
        $message = 'Imagen eliminada correctamente.';
    }
}

$page = (int)($_GET['page'] ?? 1);
$perPage = 20;
$offset = ($page - 1) * $perPage;

$stmt = $db->query("SELECT COUNT(*) as total FROM products");
$total = $stmt->fetch()['total'];
$totalPages = ceil($total / $perPage);

$stmt = $db->prepare("SELECT id, codigo, nombre, imagen FROM products ORDER BY nombre LIMIT ? OFFSET ?");
$stmt->execute([$perPage, $offset]);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Imágenes - Catálogo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-blue-800 text-white shadow-md px-4 md:px-8 py-4">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <h1 class="text-xl md:text-2xl font-bold">
                <i class="fas fa-images mr-2"></i>Gestión de Imágenes
            </h1>
            <a href="index.php" class="text-sm bg-blue-700 hover:bg-blue-600 px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Volver al catálogo
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 md:px-8 py-8">
        <?php if ($message): ?>
            <div class="bg-green-100 border-2 border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <i class="fas fa-check-circle mr-2"></i><?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 border-2 border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4 mb-6">
            <p class="text-blue-700">
                <i class="fas fa-info-circle mr-2"></i>
                Sube una imagen por producto. Máximo <strong>2MB</strong>. Formatos: <strong>JPG, PNG, WebP</strong>.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($products as $product): ?>
                <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-200">
                    <div class="relative w-full h-48 bg-gray-100 flex items-center justify-center overflow-hidden">
                        <?php if (!empty($product['imagen'])): ?>
                            <img src="/catalogo/public/image.php?id=<?php echo $product['id']; ?>" alt="<?php echo htmlspecialchars($product['nombre']); ?>" class="w-full h-full object-contain">
                        <?php else: ?>
                            <span class="material-symbols-outlined text-6xl text-gray-300">image</span>
                        <?php endif; ?>
                    </div>

                    <div class="p-4">
                        <p class="text-xs text-gray-500 uppercase"><?php echo htmlspecialchars($product['codigo'] ?: 'N/A'); ?></p>
                        <h3 class="font-semibold text-gray-800 mt-1 truncate"><?php echo htmlspecialchars($product['nombre']); ?></h3>

                        <div class="flex gap-2 mt-3">
                            <form method="POST" enctype="multipart/form-data" class="flex-1">
                                <input type="hidden" name="action" value="upload">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <label class="cursor-pointer block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-lg transition-colors text-sm">
                                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="hidden" onchange="this.form.submit()">
                                    <i class="fas fa-upload mr-1"></i><?php echo !empty($product['imagen']) ? 'Reemplazar' : 'Subir'; ?>
                                </label>
                            </form>
                            <?php if (!empty($product['imagen'])): ?>
                                <form method="POST">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-2 px-3 rounded-lg transition-colors text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="flex justify-center items-center gap-2 mt-8">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>" class="bg-white border border-gray-300 hover:bg-gray-100 px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <span class="text-gray-600">Página <?php echo $page; ?> de <?php echo $totalPages; ?></span>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>" class="bg-white border border-gray-300 hover:bg-gray-100 px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <p class="text-center text-gray-500 mt-6"><?php echo $total; ?> productos en total</p>
    </main>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</body>
</html>
