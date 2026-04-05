# millones_de_ojos

Proyecto legacy abierto con dos componentes:

- backend: API Laravel 5.2 (PHP)
- frontend: app AngularJS estática

## Estructura

- backend/
- frontend/

## Requisitos locales

- PHP 7.4
- MySQL 8.x (o compatible)
- Composer

## Base de datos local

El backend está configurado para usar la base `80m` en `127.0.0.1:3306` con usuario `root` sin password.

Si querés recrearla desde cero:

1. Crear la base:
   - `CREATE DATABASE 80m CHARACTER SET latin1;`
2. Importar el dump:
   - `backend/database/dumps/80m 20170131 1446.sql`
3. Ejecutar procedimientos faltantes (si hiciera falta):
   - `backend/database/dumps/create_missing_80m_procs.sql`

## Ejecutar backend

Desde `backend/`:

1. Instalar dependencias:
   - `php composer.phar install --no-scripts`
2. Preparar entorno:
   - copiar `.env.example` a `.env` si no existe
   - `php artisan key:generate`
3. Levantar servidor:
   - `php artisan serve --host=127.0.0.1 --port=8000`

Health check:

- `http://127.0.0.1:8000/`
- `http://127.0.0.1:8000/api/categorias`

## Ejecutar frontend

El frontend consume `http://127.0.0.1:8000/`.

Servilo de forma estática desde `frontend/` con cualquier servidor web local.

Ejemplo con PHP:

- `php -S 127.0.0.1:8080`

Abrí:

- `http://127.0.0.1:8080/`

## Notas

- Se eliminaron repos bare y carpetas auxiliares para dejar una estructura limpia para publicación open source.
- Las URLs del frontend fueron normalizadas para entorno local.
