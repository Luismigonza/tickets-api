# Tickets API

API REST desarrollada en Laravel para la gestión de tickets de soporte técnico,
asignación de dispositivos y control de incidentes.

---

## Tecnologías

- PHP 8.3
- Laravel 11
- SQL Server 2022
- Docker
- Laravel Sanctum
- Sentry
- Discord Webhooks

---

## Requisitos previos

- Docker Desktop instalado y corriendo
- Git

No necesitas tener PHP, Composer ni SQL Server instalados localmente.

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/tickets-api.git
cd tickets-api
```

### 2. Copiar el archivo de variables de entorno

```bash
cp .env.example .env
```

### 3. Configurar las variables de entorno

Abre el archivo `.env` y completa los valores necesarios:

```env
# Base de datos
DB_CONNECTION=sqlsrv
DB_HOST=sqlserver
DB_PORT=1433
DB_DATABASE=tickets_db
DB_USERNAME=sa
DB_PASSWORD=YourStrong@Passw0rd
DB_ENCRYPT=yes
DB_TRUST_SERVER_CERTIFICATE=true

# Discord
DISCORD_WEBHOOK_URL=https://discord.com/api/webhooks/tu-webhook-aqui

# Sentry
SENTRY_LARAVEL_DSN=https://tu-dsn-aqui@sentry.io/proyecto
SENTRY_TRACES_SAMPLE_RATE=1.0
```

### 4. Levantar los contenedores

```bash
docker-compose up -d
```

La primera vez tarda varios minutos porque Docker descarga las imágenes necesarias.

### 5. Crear la base de datos

```bash
docker exec -it tickets_sqlserver /opt/mssql-tools18/bin/sqlcmd \
  -S localhost -U sa -P "YourStrong@Passw0rd" -No \
  -Q "CREATE DATABASE tickets_db"
```

### 6. Ejecutar migraciones y seeders

```bash
docker exec -it tickets_app php artisan migrate --seed
```

### 7. Verificar que todo funciona

Abre en el navegador:

http://localhost:8000

Deberías ver la pantalla de bienvenida de Laravel.

---

## Uso diario

### Levantar el entorno

```bash
docker-compose up -d
```

### Apagar el entorno

```bash
docker-compose down
```

> ⚠️ No uses `docker-compose down -v` porque elimina la base de datos.

### Ver logs en tiempo real

```bash
docker-compose logs -f app
```

---

## Endpoints

### Autenticación (públicos)

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| POST | `/api/register` | Registrar usuario |
| POST | `/api/login` | Iniciar sesión |

### Autenticación (requieren token)

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| POST | `/api/logout` | Cerrar sesión |
| GET | `/api/me` | Usuario autenticado |

### Tickets (requieren token)

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/tickets` | Listar tickets |
| GET | `/api/tickets/{id}` | Obtener ticket |
| POST | `/api/tickets` | Crear ticket |
| PUT | `/api/tickets/{id}` | Actualizar ticket |
| DELETE | `/api/tickets/{id}` | Eliminar ticket |

### Dispositivos (requieren token)

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/devices` | Listar dispositivos |
| GET | `/api/devices/{id}` | Obtener dispositivo |
| POST | `/api/devices` | Crear dispositivo |
| POST | `/api/devices/assign` | Asignar dispositivo |

---

## Autenticación

Todos los endpoints protegidos requieren un token Bearer en el header:

Authorization: Bearer {token}

El token se obtiene al hacer login o register.

---

## Rate Limiting

| Grupo | Límite |
|-------|--------|
| Login / Register | 5 peticiones por minuto por IP |
| Usuarios autenticados | 60 peticiones por minuto por usuario |
| Usuarios no autenticados | 10 peticiones por minuto por IP |

Cuando se supera el límite la API responde con HTTP 429 y envía
una alerta automática al canal de Discord configurado.

---

## Monitoreo

### Discord
Las siguientes situaciones generan alertas automáticas en Discord:
- Error interno del servidor (500)
- Rate limit excedido (429)

### Sentry
Sentry captura y registra todas las excepciones con:
- Stack trace completo
- Usuario que causó el error
- Request que lo originó
- Historial de ocurrencias

---

## Variables de entorno

| Variable | Descripción | Requerida |
|----------|-------------|-----------|
| `DB_HOST` | Host de SQL Server | ✓ |
| `DB_DATABASE` | Nombre de la base de datos | ✓ |
| `DB_USERNAME` | Usuario de SQL Server | ✓ |
| `DB_PASSWORD` | Contraseña de SQL Server | ✓ |
| `DISCORD_WEBHOOK_URL` | URL del webhook de Discord | ✓ |
| `SENTRY_LARAVEL_DSN` | DSN del proyecto en Sentry | ✓ |
| `SENTRY_TRACES_SAMPLE_RATE` | Porcentaje de trazas (0.0 - 1.0) | ✗ |

---

## Colección Postman

Importa el archivo `postman_collection.json` incluido en el repositorio.

La colección incluye todos los endpoints con ejemplos de request y response.

Para configurar el token automáticamente en Postman:
1. Haz login
2. Copia el token de la respuesta
3. En la colección ve a `Variables`
4. Pega el token en la variable `token`

---

## Estructura del proyecto

tickets-api/
├── app/
│   ├── Exceptions/
│   │   └── Handler.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       ├── TicketController.php
│   │   │       └── DeviceController.php
│   │   ├── Middleware/
│   │   │   └── SentryContext.php
│   │   └── Requests/
│   │       ├── StoreTicketRequest.php
│   │       ├── UpdateTicketRequest.php
│   │       └── StoreDeviceRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Ticket.php
│   │   ├── Device.php
│   │   ├── Assignment.php
│   │   ├── Incident.php
│   │   └── Log.php
│   └── Services/
│       ├── TicketService.php
│       ├── DeviceService.php
│       └── DiscordService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   └── api.php
├── docker-compose.yml
├── Dockerfile
├── nginx/
│   └── default.conf
└── README.md

---

## Comandos útiles

```bash
# Ver contenedores corriendo
docker-compose ps

# Ver logs de un contenedor
docker-compose logs -f app
docker-compose logs -f sqlserver

# Entrar al contenedor de PHP
docker exec -it tickets_app bash

# Limpiar caché de Laravel
docker exec -it tickets_app php artisan cache:clear
docker exec -it tickets_app php artisan config:clear

# Resetear base de datos
docker exec -it tickets_app php artisan migrate:fresh --seed

# Verificar rutas registradas
docker exec -it tickets_app php artisan route:list

# Probar conexión con Sentry
docker exec -it tickets_app php artisan sentry:test
```

---

## Errores comunes

### La API no responde en localhost:8000
```bash
# Verificar que los contenedores están corriendo
docker-compose ps

# Si no están corriendo
docker-compose up -d
```

### Error de conexión a SQL Server
```bash
# Verificar que SQL Server está listo
docker-compose logs sqlserver

# SQL Server tarda ~30 segundos en iniciar completamente
# Si el error persiste, espera y vuelve a intentar
```

### Error SSL en las migraciones
Verifica que el `.env` tenga:
```env
DB_ENCRYPT=yes
DB_TRUST_SERVER_CERTIFICATE=true
```
