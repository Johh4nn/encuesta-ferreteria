# Especificación: Encuesta para abrir una ferretería

## 1. Aplicación

Encuesta configurable para personas que quieren abrir una ferretería. Por cada respuesta se muestra una sugerencia para el negocio. Roles: administrador (con sesión) y participante (sin cuenta).

## 2. Tecnologías

Laravel 12 (API) con Sanctum, React + Vite + TypeScript, MariaDB 11.4 y Docker Compose.

## 3. Estructura

Carpetas `backend` y `frontend`. `docker-compose.yml` con los servicios `db` y `backend` (puerto 8000). Frontend en el puerto 5173 con proxy de `/api` al 8000. Script `preparar.ps1` que levanta todo.

## 4. Funciones

- `/admin`: iniciar sesión; crear y editar preguntas, opciones y sugerencias; activar, desactivar y marcar obligatorias. No se borran preguntas.
- `/encuesta`: responder las preguntas activas, mostrar obligatorias señaladas, ver la sugerencia al seleccionar y enviar.

## 5. Datos

- `preguntas`: `id`, `texto`, `tipo` (`opcion|texto`), `sugerencia` (solo tipo texto), `activa`, `obligatoria`.
- `opciones`: `id`, `pregunta_id`, `texto`, `sugerencia`.
- `envios`: `id`, `fecha_envio`.
- `respuestas`: `id`, `envio_id`, `pregunta_id`, `pregunta_texto`, `valor`.

Cada envío se guarda en una transacción. Editar o desactivar no cambia el historial.

## 6. API

- `POST /api/admin/login {email, password} -> {token}`
- `GET` y `POST /api/admin/preguntas` y `PUT /api/admin/preguntas/{id}` con token.
- `GET /api/preguntas`: solo activas, con `id`, `texto`, `tipo`, `sugerencia`, `obligatoria` y `opciones[id, texto, sugerencia]`.
- `POST /api/envios {respuestas: [{pregunta_id, opcion_id} o {pregunta_id, valor}]}`: responde 201 con `{id}` o 422 por validación.
- En `respuestas.valor` se guarda el texto enviado.

## 7. Diseño

CSS propio en `estilos.css` con variables de color, tipografía y espaciado. Adaptable a celular, contraste y etiquetas accesibles.

## 8. Calidad

Validación en el servidor, pruebas de funcionalidad y README.

## 9. Forma de trabajo

Proponer un plan por etapas y esperar aprobación antes de crear archivos. Cambios pequeños.
