# 📦 Instalación en XAMPP (Otra Máquina)

## Requisitos Previos
- XAMPP instalado (Apache y MySQL)
- PHP 8.2 o superior (incluido en XAMPP)
- MySQL con contraseña `root`
- Cable USB o transferencia de archivos

---

## Paso 1: Transferir Archivos desde USB

1. Copiar **toda la carpeta** `Catalogo de Tienda` desde el USB
2. Pegar en: `C:\xampp\htdocs\catalogo`
3. Verificar estructura resultante:
```
C:\xampp\htdocs\catalogo\
├── config.php
├── setup.sql
├── setup.php
├── plantilla_ejemplo.csv
├── INSTALACION.md
├── INSTALACION_XAMPP.md
└── public\
    ├── index.php
    ├── import.php
    ├── test.php
    └── .htaccess
```

---

## Paso 2: Configurar XAMPP

1. Abrir el **Panel de Control de XAMPP**
2. Iniciar los servicios:
   - **Apache** → Click en "Start"
   - **MySQL** → Click en "Start"
3. Verificar que los servicios estén en verde

---

## Paso 3: Configurar Base de Datos

### Opción A: Automática (Recomendada)
1. Abrir en navegador: `http://localhost/catalogo/setup.php`
2. Debería mostrar:
   ```
   ✅ Base de datos 'catalogo' verificada/creada.
   ✅ Base de datos configurada correctamente.
   Se han insertado productos de ejemplo.
   ```
3. Hacer clic en "Ir al Catálogo"

### Opción B: Manual (phpMyAdmin)
1. Abrir: `http://localhost/phpmyadmin`
2. Crear nueva base de datos: `catalogo`
3. Seleccionar cotejamiento: `utf8mb4_unicode_ci`
4. Ir a pestaña "SQL" y pegar contenido de `setup.sql`
5. Ejecutar

---

## Paso 4: Verificar Configuración MySQL

Editar `C:\xampp\htdocs\catalogo\config.php`:
```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'catalogo');
define('DB_USER', 'root');
define('DB_PASS', 'root');  // Misma contraseña que tu máquina original
```

**⚠️ Si tu XAMPP tiene otra contraseña, cámbiala aquí.**

---

## Paso 5: Habilitar ZipArchive (Para Excel)

1. Editar `C:\xampp\php\php.ini`
2. Buscar la línea: `;extension=zip`
3. Descomentarla (quitar el `;`):
   ```ini
   extension=zip
   ```
4. Guardar y **reiniciar Apache** en XAMPP

---

## Paso 6: Acceder al Sistema

### Desde la computadora (XAMPP):
```
Catálogo: http://localhost/catalogo/public/
Importar: http://localhost/catalogo/public/import.php/admin-import-84721
```

### Desde celulares/tablets (misma red WiFi):
1. Obtener IP del servidor:
   - CMD → `ipconfig` → "Dirección IPv4"
2. Acceder desde celular:
   ```
   http://192.168.X.X/catalogo/public/
   ```

---

## Paso 7: Importar Productos (Excel)

1. Acceder a: `http://localhost/catalogo/public/import.php/admin-import-84721`
2. Descargar plantilla: `http://localhost/catalogo/plantilla_ejemplo.csv`
3. Llenar con tus productos (mantener columnas: codigo, nombre, precio_unidad, precio_mayor)
4. Guardar como CSV o Excel (.xlsx)
5. Subir archivo
6. ¡Listo! Productos aparecerán en el catálogo

---

## Configuración de Firewall (Si celulares no acceden)

1. Abrir "Firewall de Windows Defender"
2. "Configuración avanzada"
3. "Reglas de entrada" → "Nueva regla"
4. Tipo: "Puerto" → TCP → Puerto local: `80`
5. "Permitir la conexión"
6. Marcar todos los perfiles
7. Nombre: "Apache XAMPP Puerto 80"

---

## Solución de Problemas

| Problema | Causa | Solución |
|----------|-------|----------|
| Error 404 | Ruta incorrecta | Verificar que esté en `/catalogo/public/` |
| Error MySQL | Contraseña incorrecta | Editar `config.php` con la contraseña correcta |
| No carga Excel | ZipArchive deshabilitado | Descomentar `extension=zip` en `php.ini` |
| Celulares no acceden | Firewall bloqueando | Agregar regla para puerto 80 |
| Error "Acceso no autorizado" | URL incorrecta | Asegurar `/admin-import-84721` al final |

---

## Mantenimiento (Servidor Siempre Encendido)

### Configurar energía:
1. Panel de control → "Opciones de energía"
2. "Cambiar cuando se apague la pantalla" → "Nunca"
3. "Cambiar configuración combinada" → Desactivar "Suspender" y "Hibernar"

### Inicio automático XAMPP:
1. XAMPP Control Panel → "Config" → "Autostart of modules"
2. Marcar: Apache y MySQL

---

## Diferencias entre PHP Built-in y XAMPP

| Aspecto | PHP Built-in (Tu máquina actual) | XAMPP (Nueva máquina) |
|---------|-------------------------------|--------------------------|
| URL | http://localhost:8000 | http://localhost/catalogo/public/ |
| Puerto | 8000 | 80 (por defecto) |
| Servidor | PHP interno | Apache |
| .htaccess | No aplica | Sí aplica |
| Firewall | Puerto 8000 | Puerto 80 |

---

## Verificación Rápida

Ejecutar este archivo para verificar todo:
```
http://localhost/catalogo/test_products.php
```

Debería mostrar:
```
Total de productos: X
P001 - Producto 1 - Unidad: S/ X.XX
...
```

---

## Notas Importantes

✅ **Protección de importación:** La ruta `/admin-import-84721` está oculta y no aparece en el catálogo
✅ **Datos eliminados al importar:** Cada importación reemplaza todos los productos anteriores
✅ **Sin login:** El catálogo es público para consulta rápida
✅ **Mobile-first:** Optimizado para celulares en tienda

---

## Estructura Final en XAMPP

```
C:\xampp\htdocs\catalogo\
├── config.php              ← Conexión MySQL
├── setup.php               ← Configuración automática
├── setup.sql               ← Script SQL
├── test_products.php       ← Verificación
├── plantilla_ejemplo.csv   ← Formato de importación
├── INSTALACION.md          ← Guía PHP Built-in
├── INSTALACION_XAMPP.md    ← Esta guía
└── public\
    ├── index.php           ← Catálogo (Punto de entrada)
    ├── import.php          ← Importación protegida
    ├── test.php            ← Prueba de servidor
    └── .htaccess          ← Reglas Apache
```

¡Listo! El sistema funcionará idéntico en la nueva máquina con XAMPP.
