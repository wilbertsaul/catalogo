<?php
session_start();
require_once __DIR__ . '/../config.php';

$db = getDB();
$search = $_GET['search'] ?? '';
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Búsqueda de productos
$products = [];
if ($search) {
    $stmt = $db->prepare("SELECT * FROM products WHERE nombre COLLATE utf8mb4_unicode_ci LIKE ? OR codigo COLLATE utf8mb4_unicode_ci LIKE ? ORDER BY nombre");
    $searchTerm = "%{$search}%";
    $stmt->execute([$searchTerm, $searchTerm]);
} else {
    $stmt = $db->query("SELECT * FROM products ORDER BY nombre");
}
$products = $stmt->fetchAll();

if ($isAjax) {
    echo renderProductCards($products);
    exit;
}

function renderProductCards($products) {
    if (empty($products)) {
        return '<div class="text-center py-16">
                    <span class="material-symbols-outlined text-6xl text-gray-400">search_off</span>
                    <p class="text-xl text-gray-600 mt-4">No se encontraron productos</p>
                    <p class="text-gray-500 mt-2">Intenta con otro término de búsqueda</p>
                </div>';
    }

    $html = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">';
    foreach ($products as $product) {
        $html .= '<div class="bg-white rounded-[20px] p-4 md:p-6 flex flex-col gap-4 shadow-[0_2px_8px_rgba(0,0,0,0.06)] border border-gray-200 hover:border-blue-300 transition-colors">
                    <div class="w-full h-48 md:h-56 rounded-[16px] overflow-hidden bg-gray-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-6xl text-blue-200">inventory_2</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">' . ($product['codigo'] ? htmlspecialchars($product['codigo']) : 'N/A') . '</span>
                        <h2 class="text-lg md:text-xl font-bold text-gray-800">' . htmlspecialchars($product['nombre']) . '</h2>
                    </div>
                    <div class="grid grid-cols-2 gap-3 mt-2">
                        <div class="bg-gray-50 rounded-xl p-3 flex flex-col">
                            <span class="text-xs font-medium text-gray-500">Precio Unidad</span>
                            <span class="text-xl md:text-2xl font-semibold text-gray-800">S/ ' . number_format($product['precio_unidad'], 2) . '</span>
                        </div>';

        if ($product['precio_mayor']) {
            $html .= '<div class="bg-green-50 rounded-xl p-3 flex flex-col relative overflow-hidden border-2 border-green-200">
                            <div class="absolute top-0 right-0 bg-green-600 px-2 py-0.5 rounded-bl-lg">
                                <span class="text-[10px] font-bold text-white uppercase">Mejor Precio</span>
                            </div>
                            <span class="text-xs font-medium text-green-700">Precio por Mayor</span>
                            <span class="text-lg md:text-xl font-semibold text-green-600">S/ ' . number_format($product['precio_mayor'], 2) . '</span>
                        </div>';
        } else {
            $html .= '<div class="bg-gray-50 rounded-xl p-3 flex flex-col">
                            <span class="text-xs font-medium text-gray-500">Precio por Mayor</span>
                            <span class="text-lg md:text-xl font-semibold text-gray-400">No disponible</span>
                        </div>';
        }

        $html .= '</div></div>';
    }
    $html .= '</div>';
    return $html;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Tienda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- TopAppBar -->
    <header class="fixed top-0 w-full z-50 bg-blue-800 text-white shadow-md flex items-center justify-between px-4 md:px-8 h-16">
        <div class="flex items-center gap-4">
            <span class="material-symbols-outlined text-2xl">search</span>
            <h1 class="text-xl md:text-2xl font-bold">Catálogo</h1>
        </div>
        <div class="flex items-center gap-6">
            <span class="material-symbols-outlined text-2xl hover:bg-blue-700 p-2 rounded-full transition-transform active:scale-95 cursor-pointer">store</span>
        </div>
    </header>

    <main class="pt-24 pb-12 px-4 md:px-8 max-w-7xl mx-auto">
        <!-- Search Bar -->
        <section class="mb-12 flex justify-center">
            <div class="relative w-full max-w-3xl">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-gray-400">search</span>
                </div>
                <input id="search-input"
                       class="w-full bg-white border-none rounded-full py-4 pl-14 pr-6 text-gray-800 focus:ring-2 focus:ring-blue-500 shadow-sm text-lg"
                       placeholder="Buscar producto por nombre o código"
                       value="<?php echo htmlspecialchars($search); ?>"
                       type="text"/>
            </div>
        </section>

        <!-- Products Grid -->
        <div id="products-container">
            <?php echo renderProductCards($products); ?>
        </div>

        <!-- Footer -->
        <div class="mt-12 text-center pb-12">
            <p class="text-gray-600 opacity-60">
                <?php echo count($products) > 0 ? 'Mostrando ' . count($products) . ' producto(s) encontrado(s)' : 'Usa la barra de búsqueda para encontrar productos'; ?>
            </p>
        </div>
    </main>

    <!-- FAB Button -->
    <button class="fixed bottom-8 right-8 bg-blue-700 text-white rounded-full p-4 shadow-xl flex items-center gap-2 hover:bg-blue-800 active:scale-95 transition-all">
        <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">qr_code_scanner</span>
        <span class="font-bold pr-2">Escanear</span>
    </button>

    <script>
        let searchTimeout;
        const searchInput = document.getElementById('search-input');
        const productsContainer = document.getElementById('products-container');

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const search = this.value.trim();

            searchTimeout = setTimeout(() => {
                const url = new URL(window.location.href);
                url.searchParams.set('search', search);
                window.history.pushState({}, '', url);

                fetch(`?search=${encodeURIComponent(search)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    productsContainer.innerHTML = html;
                })
                .catch(error => console.error('Error:', error));
            }, 300);
        });
    </script>
</body>
</html>
