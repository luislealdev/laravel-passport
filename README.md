# Laravel Passport OAuth2 API Documentation

## Descripción General

Este proyecto implementa un sistema completo de autenticación OAuth2 usando Laravel Passport para gestionar películas con control de acceso basado en scopes.

## Características Implementadas

✅ **Autenticación OAuth2 con Laravel Passport**
✅ **Sistema de Scopes para control de acceso**
✅ **CRUD completo para películas**
✅ **Middleware personalizado para validación de scopes**
✅ **Búsqueda de películas**
✅ **Manejo robusto de errores**
✅ **Respuestas JSON consistentes**

## Configuración

### Requisitos
- Laravel 12
- Laravel Passport 13.2.1
- PHP 8.3+
- SQLite (configurado)

### Instalación
```bash
# Instalar dependencias
composer install

# Configurar Passport
php artisan passport:install --personal

# Migrar base de datos
php artisan migrate

# Ejecutar seeders
php artisan db:seed
```

## Scopes OAuth2

| Scope | Descripción | Permisos |
|-------|-------------|----------|
| `read-movies` | Lectura de películas | GET /movies, GET /movies/{id}, GET /movies/search |
| `write-movies` | Creación y edición | POST /movies, PUT /movies/{id} |
| `delete-movies` | Eliminación | DELETE /movies/{id} |
| `admin` | Administración completa | Todas las operaciones + rutas admin |

## Endpoints

### Base URL
```
http://laravel-passport.test/api
```

### Autenticación

#### 1. Registro de Usuario
```http
POST /auth/register
Content-Type: application/json

{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Respuesta (201):**
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "Test User",
            "email": "test@example.com",
            "created_at": "2025-10-03T18:54:27.000000Z",
            "updated_at": "2025-10-03T18:54:27.000000Z"
        },
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
        "token_type": "Bearer",
        "expires_at": "2026-04-03T18:54:27.000000Z"
    }
}
```

#### 2. Login
```http
POST /auth/login
Content-Type: application/json

{
    "email": "test@example.com",
    "password": "password123",
    "scopes": ["read-movies", "write-movies", "delete-movies"]
}
```

**Respuesta (200):**
```json
{
    "success": true,
    "message": "User logged in successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "Test User",
            "email": "test@example.com"
        },
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
        "token_type": "Bearer",
        "expires_at": "2026-04-03T18:55:32.000000Z",
        "scopes": ["read-movies", "write-movies", "delete-movies"]
    }
}
```

#### 3. Obtener Usuario Actual
```http
GET /auth/user
Authorization: Bearer {token}
```

#### 4. Logout
```http
POST /auth/logout
Authorization: Bearer {token}
```

### Gestión de Películas

#### 1. Listar Películas (Requiere: read-movies)
```http
GET /movies
Authorization: Bearer {token}
```

**Parámetros opcionales:**
- `page`: Número de página (default: 1)
- `per_page`: Elementos por página (max: 100)

#### 2. Buscar Películas (Requiere: read-movies)
```http
GET /movies/search?q=Shawshank
Authorization: Bearer {token}
```

**Respuesta (200):**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "title": "The Shawshank Redemption",
                "description": "Two imprisoned men bond over a number of years...",
                "director": "Frank Darabont",
                "year": 1994,
                "genre": "Drama",
                "rating": "9.3",
                "duration": 142,
                "poster_url": "https://via.placeholder.com/300x450/000000/FFFFFF?text=Shawshank",
                "created_at": "2025-10-03T18:33:11.000000Z",
                "updated_at": "2025-10-03T18:33:11.000000Z"
            }
        ],
        "total": 1
    },
    "query": "Shawshank"
}
```

#### 3. Obtener Película Específica (Requiere: read-movies)
```http
GET /movies/{id}
Authorization: Bearer {token}
```

#### 4. Crear Película (Requiere: write-movies)
```http
POST /movies
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Nueva Película",
    "description": "Descripción de la película",
    "director": "Director Name",
    "year": 2024,
    "genre": "Drama",
    "rating": "8.5",
    "duration": 120,
    "poster_url": "https://ejemplo.com/poster.jpg"
}
```

#### 5. Actualizar Película (Requiere: write-movies)
```http
PUT /movies/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Título Actualizado",
    "description": "Nueva descripción",
    "director": "Nuevo Director",
    "year": 2024,
    "genre": "Action",
    "rating": "9.0",
    "duration": 135
}
```

#### 6. Eliminar Película (Requiere: delete-movies)
```http
DELETE /movies/{id}
Authorization: Bearer {token}
```

### Rutas de Administración (Requiere: admin)

#### 1. Listar Usuarios
```http
GET /admin/users
Authorization: Bearer {token_with_admin_scope}
```

#### 2. Estadísticas de Películas
```http
GET /admin/movies/stats
Authorization: Bearer {token_with_admin_scope}
```

#### 3. Eliminación Masiva
```http
DELETE /admin/movies/bulk-delete
Authorization: Bearer {token_with_admin_scope}
Content-Type: application/json

{
    "movie_ids": [1, 2, 3]
}
```

## Códigos de Error

| Código | Descripción |
|--------|-------------|
| 400 | Bad Request - Datos inválidos |
| 401 | Unauthorized - Token inválido o faltante |
| 403 | Forbidden - Scope insuficiente |
| 404 | Not Found - Recurso no encontrado |
| 422 | Unprocessable Entity - Errores de validación |
| 500 | Internal Server Error |

## Ejemplos de Respuestas de Error

### Error de Scope Insuficiente
```json
{
    "message": "Insufficient scope. Required: write-movies"
}
```

### Error de Autenticación
```json
{
    "message": "Unauthenticated."
}
```

### Error de Validación
```json
{
    "success": false,
    "message": "Validation errors",
    "errors": {
        "title": ["The title field is required."],
        "year": ["The year must be a number."]
    }
}
```

## Pruebas con cURL

### 1. Registro completo y prueba de API
```bash
# 1. Registrar usuario
curl -X POST http://laravel-passport.test/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# 2. Login con scopes específicos
curl -X POST http://laravel-passport.test/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123",
    "scopes": ["read-movies", "write-movies", "delete-movies"]
  }'

# 3. Usar el token obtenido
TOKEN="tu_token_aqui"

# 4. Listar películas
curl -X GET http://laravel-passport.test/api/movies \
  -H "Authorization: Bearer $TOKEN"

# 5. Buscar películas
curl -X GET "http://laravel-passport.test/api/movies/search?q=Shawshank" \
  -H "Authorization: Bearer $TOKEN"

# 6. Crear película
curl -X POST http://laravel-passport.test/api/movies \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Test Movie",
    "description": "A test movie",
    "director": "Test Director",
    "year": 2024,
    "genre": "Test",
    "rating": "5.0",
    "duration": 120
  }'
```

## Estructura del Proyecto

### Archivos Principales
- `app/Http/Controllers/AuthController.php` - Autenticación OAuth2
- `app/Http/Controllers/MovieController.php` - CRUD de películas  
- `app/Http/Middleware/CheckScopes.php` - Middleware personalizado
- `app/Models/Movie.php` - Modelo de película
- `routes/api.php` - Definición de rutas API
- `bootstrap/app.php` - Configuración de middleware

### Middleware Configurado
- `auth:api` - Autenticación via Passport
- `scopes:scope_name` - Validación de scopes específicos

## Características de Seguridad

1. **Tokens JWT** firmados con RSA
2. **Scopes granulares** para control de acceso
3. **Validación de entrada** en todos los endpoints
4. **Middleware personalizado** para validación de scopes
5. **Manejo seguro** de errores sin exposición de datos sensibles

## Consideraciones de Producción

- Configurar variables de entorno apropiadas
- Usar HTTPS en producción
- Implementar rate limiting
- Configurar CORS apropiadamente
- Rotar claves RSA regularmente
- Implementar logging y monitoreo

---

## Estado del Proyecto: ✅ COMPLETADO

Todas las funcionalidades solicitadas han sido implementadas y probadas exitosamente:

- ✅ Implementación de OAuth2 en Laravel con Passport
- ✅ Configuración de Passport en el proyecto Laravel
- ✅ Protección de rutas usando OAuth2
- ✅ Generación y consumo de tokens de acceso
- ✅ Creación de endpoints de autenticación
- ✅ Realización de pruebas con cURL (equivalente a Postman)

La API está completamente funcional y lista para usar.