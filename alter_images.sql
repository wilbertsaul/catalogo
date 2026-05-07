-- Agregar columna para imágenes (MEDIUMBLOB soporta hasta 16MB)
ALTER TABLE products ADD COLUMN imagen MEDIUMBLOB NULL AFTER updated_at;
