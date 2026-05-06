# 📦 Catálogo de Precios en Red Local - Guía de Instalación

## Requisitos Previos
- XAMPP instalado (Apache y MySQL)
- PHP 8.2 o superior
- Navegador web moderno

## Paso 1: Configurar XAMPP

1. Abrir el **Panel de Control de XAMPP**
2. Iniciar los servicios:
   - **Apache** (hacer clic en "Start")
   - **MySQL** (hacer clic en "Start")

### Configurar inicio automático (Opcional)
- En XAMPP Control Panel, hacer clic en el botón "Config" y seleccionar "Autostart of modules"
- Marcar Apache y MySQL para que inicien automáticamente

## Paso 2: Crear la Base de Datos

### Opción A: Usando phpMyAdmin
1. Abrir: http://localhost/phpmyadmin
2. Crear nueva base de datos: `catalogo`
3. Seleccionar cotejamiento: `utf8mb4_unicode_ci`
4. Ir a la pestaña "SQL" y ejecutar el contenido del archivo `setup.sql`

### Opción B: Importar usando la consola
1. Abrir terminal/PowerShell en `C:\xampp\mysql\bin`
2. Ejecutar: `mysql -u root -p`
3. Copiar y pegar el contenido de `setup.sql`

## Paso 3: Configurar la Aplicación

1. Editar el archivo `config.php`:
```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'catalogo');
define('DB_USER', 'root');
define('DB_PASS', ''); // Si tienes contraseña, agrégala aquí
```

2. Verificar que los archivos estén en:
```
C:\xampp\htdocs\catalogo\
    ├── config.php
    ├── setup.sql
    ├── plantilla_ejemplo.csv
    └── public\
        ├── index.php
        └── import.php
```

## Paso 4: Acceder al Sistema

### Desde la computadora servidor:
- Catálogo: http://localhost/catalogo/public/
- Importación: http://localhost/catalogo/public/import.php

### Desde celulares/tablets en la misma red WiFi:
1. Obtener la IP local del servidor:
   - Abrir CMD y ejecutar: `ipconfig`
   - Buscar "Dirección IPv4" (ejemplo: 192.168.1.100)

2. Acceder desde el celular:
   - Catálogo: http://192.168.1.100/catalogo/public/
   - Importación: http://192.168.1.100/catalogo/public/import.php

## Paso 5: Importar Productos

1. Acceder a la ruta protegida: `/catalogo/public/import.php`
2. Descargar y usar la plantilla: `plantilla_ejemplo.csv`
3. Llenar con tus productos (mantener las columnas: codigo,nombre,precio_unidad,precio_mayor)
4. Subir el archivo CSV
5. ¡Listo! Los productos aparecerán en el catálogo

## Configuración de Firewall (Si no acceden desde celulares)

1. Abrir "Firewall de Windows Defender"
2. "Configuración avanzada"
3. "Reglas de entrada" > "Nueva regla"
4. Tipo de regla: "Puerto"
5. TCP > Puertos locales específicos: `80`
6. "Permitir la conexión"
7. Marcar todos los perfiles
8. Nombre: "Apache XAMPP Puerto 80"

## Mantenimiento

### Mantener servidor encendido
- Configurar en "Opciones de energía" > "Apagar disco duro" > "Nunca"
- Desactivar "Suspender" y "Hibernar"

### Respaldar datos
- Exportar base de datos desde phpMyAdmin
- O copiar archivo SQL generado

## Solución de Problemas

| Problema | Solución |
|----------|----------|
| No carga la página | Verificar que Apache esté corriendo en XAMPP |
| Error de base de datos | Verificar credenciales en `config.php` |
| No acceden desde celulares | Revisar firewall y que estén en la misma red WiFi |
| Error al importar | Verificar que el CSV tenga las columnas correctas |

## Características del Sistema

✅ Diseño mobile-first (optimizado para celulares)
✅ Búsqueda en tiempo real
✅ Tarjetas de productos con precios claros
✅ Precio mayor resaltado en verde
✅ Interfaz limpia tipo supermercado
✅ Sin login, sin registro, sin complicaciones
✅ Ruta de importación protegida

## Seguridad

- La ruta de importación tiene una clave secreta: `admin-import-84721`
- Solo personal autorizado debe conocer esta ruta
- No se muestra esta ruta en la interfaz principal
- Para mayor seguridad, cambiar la clave en `config.php` (define('IMPORT_SECRET', 'tu-clave-aqui'))

## Estructura de la Base de Datos

Tabla: `products`
- `id` - Identificador único
- `codigo` - Código del producto (opcional)
- `nombre` - Nombre del producto (obligatorio)
- `precio_unidad` - Precio por unidad (obligatorio)
- `precio_mayor` - Precio por mayor (opcional)
- `created_at` - Fecha de creación
- `updated_at` - Fecha de actualización

## Notas Importantes

- El sistema elimina todos los productos anteriores al importar uno nuevo
- Usar la plantilla CSV proporcionada para evitar errores
- El sistema está optimizado para consulta rápida en tienda
- No requiere mantenimiento constante una vez configurado
