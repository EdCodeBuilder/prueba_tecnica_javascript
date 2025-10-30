# API REST PHP (sin frameworks)

## Requerimiento
GET `/usuarios/recientes` devuelve usuarios registrados en los últimos 30 días desde la tabla `usuarios (id, nombre, email, fecha_registro)`.

## Configuración
- PHP 8+
- Extensión PDO y PDO MySQL habilitadas
- Variables de entorno para conexión:
  - `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`

## Ejecución local (servidor embebido de PHP)
```bash
# Windows PowerShell
$env:DB_HOST="127.0.0.1"; $env:DB_PORT="3306"; $env:DB_NAME="usuarios"; $env:DB_USER="root"; $env:DB_PASS="";
php -S localhost:8000 -t public
```

Abrir `http://localhost:8000/usuarios/recientes`.

## Manejo de errores
- 404 para endpoints inexistentes
- 405 para métodos no permitidos
- 500 para errores de base de datos o inesperados (no expone stack trace)

## Nota de seguridad
- Usar usuario de DB con mínimos privilegios.
- No exponer mensajes de errores sensibles en producción.