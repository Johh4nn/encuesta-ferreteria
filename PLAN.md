# Plan aprobado

## Etapa 1: Esqueleto y Docker

- Crear backend Laravel 12 con `install:api`.
- Crear frontend React + Vite + TypeScript.
- Crear `docker-compose.yml` con MariaDB 11.4, volumen persistente y backend en el puerto 8000.
- Crear `.env.example`, `.gitignore`, `preparar.ps1` y rutas vacías.
- Crear páginas vacías `/admin` y `/encuesta` y proxy de `/api` al 8000.
- Comprobar `db` y `backend` en estado `Up`, abrir `http://localhost:5173`, revisar `git status` y confirmar que ningún `.env` se rastrea.

## Etapa 2: Backend y datos

- Crear migraciones y modelos de `preguntas`, `opciones`, `envios` y `respuestas`.
- Crear relaciones y seeder con usuario administrador y seis preguntas de ferretería.
- Implementar autenticación con Sanctum y endpoints de administración.
- Implementar endpoints públicos de encuesta y guardado transaccional.
- Comprobar migraciones y pruebas de funcionalidad.

## Etapa 3: Pantallas y diseño

- Crear variables y estilos compartidos con estética de ferretería.
- Implementar `/admin`: login, lista, formulario, interruptores y mensajes.
- Implementar `/encuesta`: preguntas activas, obligatoriedad, sugerencias, envío y confirmación.
- Comprobar navegación, adaptabilidad y estados de error.

## Etapa 4: Pruebas y publicación

- Añadir pruebas de 500 caracteres y contador `pregunta 2 de 5`.
- Crear CI para push y pull_request.
- Crear trabajo CD para publicar una imagen Docker como artefacto.
- Actualizar README y comprobar persistencia después de reiniciar contenedores sin borrar el volumen.
- Ejecutar pruebas y revisar el Pull Request antes de integrar.
