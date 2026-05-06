<?php
session_start();
require_once __DIR__ . '/../config.php';

// Verificar ruta protegida
$requestUri = $_SERVER['REQUEST_URI'];
$secretPath = '/' . IMPORT_SECRET;
if (strpos($requestUri, $secretPath) === false) {
    die('Acceso no autorizado');
}

$db = getDB();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Error al subir el archivo.';
    } else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['csv', 'txt', 'xlsx', 'xls'];

        if (!in_array($ext, $allowed)) {
            $error = 'Solo se permiten archivos CSV y Excel (.xlsx, .xls).';
        } else {
            $imported = 0;
            $errors = [];
            $data = [];

            try {
                // Leer archivo según tipo
                if ($ext === 'csv' || $ext === 'txt') {
                    $data = readCSV($file['tmp_name']);
                } else {
                    $data = readExcel($file['tmp_name']);
                }

                if (empty($data)) {
                    throw new Exception('El archivo está vacío o no tiene un formato válido.');
                }

                $db->exec("TRUNCATE TABLE products");

                foreach ($data as $index => $row) {
                    if (empty($row['nombre']) && empty($row['codigo'])) {
                        continue;
                    }

                    if (empty($row['nombre'])) {
                        $errors[] = "Fila " . ($index + 2) . ": nombre es obligatorio";
                        continue;
                    }

                    if (empty($row['precio_unidad']) || !is_numeric($row['precio_unidad'])) {
                        $errors[] = "Fila " . ($index + 2) . ": precio_unidad es obligatorio y debe ser numérico";
                        continue;
                    }

                    $stmt = $db->prepare("INSERT INTO products (codigo, nombre, precio_unidad, precio_mayor, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
                    $stmt->execute([
                        $row['codigo'] ?? null,
                        $row['nombre'],
                        $row['precio_unidad'],
                        isset($row['precio_mayor']) && is_numeric($row['precio_mayor']) ? $row['precio_mayor'] : null
                    ]);

                    $imported++;
                }

                if (!empty($errors)) {
                    $error = "Se importaron {$imported} productos, pero hubo errores:<br>" . implode('<br>', $errors);
                } else {
                    $message = "Se importaron {$imported} productos correctamente.";
                }

            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    }
}

function readCSV($path) {
    $data = [];
    if (($handle = fopen($path, 'r')) !== false) {
        $header = fgetcsv($handle, 1000, ',');
        if ($header) {
            $header = array_map('trim', $header);
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                if (count($row) === count($header)) {
                    $data[] = array_combine($header, array_map('trim', $row));
                }
            }
        }
        fclose($handle);
    }
    return $data;
}

function readExcel($path) {
    $data = [];

    // Para archivos .xlsx (formato ZIP)
    if (class_exists('ZipArchive')) {
        $zip = new ZipArchive;
        if ($zip->open($path) === TRUE) {
            $xml = simplexml_load_string($zip->getFromName('xl/sharedStrings.xml'));
            $strings = [];
            if ($xml) {
                foreach ($xml->si as $val) {
                    $strings[] = (string)$val->t;
                }
            }

            $sheet = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'));
            $zip->close();

            if ($sheet) {
                $rows = $sheet->sheetData->row;
                $header = null;

                foreach ($rows as $row) {
                    $cells = [];
                    $colIndex = 0;
                    foreach ($row->c as $cell) {
                        $value = (string)$cell->v;

                        // Si es referencia a string compartido
                        if ((string)$cell['t'] === 's') {
                            $value = $strings[(int)$value] ?? '';
                        }

                        $cells[$colIndex] = trim($value);
                        $colIndex++;
                    }

                    if ($header === null) {
                        $header = $cells;
                    } else {
                        if (count($cells) === count($header)) {
                            $data[] = array_combine($header, $cells);
                        }
                    }
                }
            }
        }
    }

    return $data;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importar Productos - Catálogo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center mb-8">
                <i class="fas fa-file-import text-6xl text-blue-600 mb-4"></i>
                <h1 class="text-3xl font-bold text-gray-800">Importar Productos</h1>
                <p class="text-gray-600 mt-2">Sube un archivo Excel (.xlsx) o CSV</p>
            </div>

            <?php if ($message): ?>
                <div class="bg-green-100 border-2 border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border-2 border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-6">
                    <label class="block text-gray-700 text-lg font-bold mb-3">
                        Seleccionar archivo
                    </label>
                    <div class="border-3 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-500 transition-colors">
                        <input type="file" name="file" accept=".csv,.txt,.xlsx,.xls" class="hidden" id="file-input" required>
                        <label for="file-input" class="cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-5xl text-gray-400 mb-3"></i>
                            <p class="text-gray-600">Haz clic aquí para seleccionar el archivo</p>
                            <p class="text-sm text-gray-500 mt-2">Formatos: .csv, .xlsx, .xls</p>
                        </label>
                        <p id="file-name" class="mt-3 text-blue-600 font-semibold"></p>
                    </div>
                </div>

                <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4 mb-6">
                    <h3 class="font-bold text-blue-800 mb-2">
                        <i class="fas fa-info-circle mr-2"></i>Formato del archivo:
                    </h3>
                    <p class="text-blue-700">El archivo debe tener las columnas:</p>
                    <code class="block mt-2 text-sm bg-white p-3 rounded border">
                        codigo | nombre | precio_unidad | precio_mayor
                    </code>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-xl text-lg transition-colors">
                    <i class="fas fa-upload mr-2"></i>
                    Importar Productos
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="index.php" class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-arrow-left mr-2"></i>Volver al catálogo
                </a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('file-input').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || '';
            document.getElementById('file-name').textContent = fileName;
        });
    </script>
</body>
</html>
