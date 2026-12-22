# Encuesta para abrir una ferretería

Sistema web para configurar y responder una encuesta sobre la creación de una ferretería. Incluye una interfaz administrativa y una interfaz pública para participantes.

## Requisitos

- Windows con Docker Desktop.
- PowerShell.
- Node.js y npm para ejecutar el frontend Vite en Windows.

No es necesario instalar PHP, Composer ni MariaDB directamente en Windows; backend y base de datos se ejecutan dentro de Docker.

## Instalación y ejecución

1. Clona el repositorio y abre una terminal en la raíz del proyecto.
2. Ejecuta el script de preparación:

```powershell
powershell -ExecutionPolicy Bypass -File .\preparar.ps1
```

El script ejecuta `docker compose up --build -d` y inicia el frontend localmente desde `frontend` con `npm.cmd run dev -- --host 0.0.0.0`.

También puedes iniciar manualmente los servicios:

```powershell
docker compose up --build -d
cd frontend
npm.cmd install
npm.cmd run dev -- --host 0.0.0.0
```

Para ejecutar únicamente las migraciones del backend:

```powershell
docker compose exec backend php artisan migrate
```

## Servicios y puertos

- Frontend React y Vite: http://localhost:5173
- Página inicial: http://localhost:5173/
- Encuesta: http://localhost:5173/encuesta
- Administración: http://localhost:5173/admin
- Backend Laravel: http://localhost:8000
- phpMyAdmin: http://localhost:8080
- MariaDB: puerto `3306`

## API

- `GET /api/preguntas`: lista las preguntas activas y sus opciones.
- `POST /api/envios`: guarda un envío y sus respuestas.
- `POST /api/admin/login`: inicia sesión administrativa.
- `GET /api/admin/preguntas`: lista preguntas para el administrador.
- `POST /api/admin/preguntas`: crea una pregunta.
- `PUT /api/admin/preguntas/{id}`: edita una pregunta.

Las rutas administrativas protegidas requieren el token Sanctum obtenido al iniciar sesión.

## Usuario administrador de demostración

El seeder `DatabaseSeeder` configura estos datos:

- Nombre: `Administrador`
- Usuario o correo: `admin@encuesta.test`
- Contraseña: `password`

El seeder puede ejecutarse manualmente si se necesitan los datos iniciales:

```powershell
docker compose exec backend php artisan db:seed
```

No es obligatorio ejecutarlo al iniciar el proyecto. El seeder utiliza `updateOrCreate` y puede actualizar la contraseña del administrador identificado por `admin@encuesta.test`, además de actualizar preguntas y opciones iniciales coincidentes. No crea nuevas preguntas si encuentran el mismo texto.

## Pruebas del backend

Ejecuta toda la suite dentro del contenedor backend:

```powershell
docker compose exec backend php artisan test
```

Para ejecutar las pruebas de la encuesta:

```powershell
docker compose exec backend php artisan test --testsuite=Feature --filter=EncuestaApiTest
```

Las pruebas Feature usan SQLite en memoria según `backend/phpunit.xml`.

## Detener el proyecto

```powershell
docker compose down
```

MariaDB conserva sus datos en el volumen Docker `encuesta-db` al detener los contenedores con `docker compose down`.

No uses `migrate:fresh`, `db:wipe` ni `docker compose down -v`, porque pueden eliminar tablas, datos o volúmenes existentes.
