
<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

<p align="center">
  <a href="https://packagist.org/packages/laravel/framework">
    <img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version">
  </a>
</p>

# Sistema de Gestión de Tareas



Este proyecto es una **API RESTful** desarrollada con Laravel, diseñada para la gestión eficiente de proyectos y tareas en equipos de trabajo y organizaciones. No incluye vistas ni frontend; está enfocada exclusivamente en proveer endpoints seguros y estructurados para el consumo por aplicaciones externas (web, móvil, etc).

La API está protegida mediante Laravel Sanctum para autenticación segura y cuenta con registro de actividad por middleware personalizado. Permite la integración sencilla con cualquier cliente que requiera gestionar proyectos y tareas de forma centralizada.

### Funcionalidades principales
- Gestión de proyectos: creación, edición, consulta y eliminación.
- Gestión de tareas: asignación, edición, consulta, eliminación y vinculación a proyectos.
- Filtrado de tareas vencidas y proyectos pendientes.
- Autenticación de usuarios mediante tokens (Sanctum).
- Registro de actividad con middleware personalizado.

### Paquetes y tecnologías utilizadas
- **Laravel Framework**: Estructura principal del proyecto.
- **Sanctum**: Autenticación basada en tokens para APIs.
- **PHPUnit**: Pruebas unitarias y de integración.
- **Eloquent ORM**: Abstracción para el acceso y manipulación de la base de datos.

### Patrones y buenas prácticas
- **MVC (Modelo-Vista-Controlador)**: Separación clara de responsabilidades.
- **Repository Pattern**: Abstracción de la lógica de acceso a datos.
- **Service Layer**: Encapsulamiento de la lógica de negocio.
- **Observer Pattern**: Observadores para eventos de modelos (ej. notificaciones al completar tareas).
- **Middleware**: Para autenticación y registro de actividad.

El proyecto está preparado para ser extendido fácilmente y seguir buenas prácticas de desarrollo en Laravel, facilitando el mantenimiento y escalabilidad.

## Guía de Instalación

1. **Clona el repositorio:**
   ```bash
   git clone https://github.com/Joan-Carvajal/sistema-de-gestion-de-tarea.git
   cd sistema-de-gesti-n-de-tareas
   ```

2. **Instala dependencias de PHP:**
   ```bash
   composer install
   ```

3. **Instala dependencias de Node.js:**
   ```bash
   npm install
   ```

4. **Configura el archivo de entorno:**
   ```bash
   cp .env.example .env
   ```
   Ajusta las variables de entorno según tu configuración local (base de datos, correo, etc).

5. **Genera la clave de la aplicación:**
   ```bash
   php artisan key:generate
   ```

6. **Ejecuta las migraciones:**
   ```bash
   php artisan migrate
   ```

7. **(Opcional) Ejecuta los seeders:**
   ```bash
   php artisan db:seed
   ```

8. **Compila los assets:**
   ```bash
   npm run build
   ```

9. **Inicia el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```

## Uso del Proyecto

El sistema expone una API para gestionar proyectos y tareas. Todas las rutas están protegidas por autenticación Sanctum.

### Endpoints principales

#### Proyectos
- `GET /api/projects` — Lista todos los proyectos.
- `GET /api/projects/{id}` — Muestra los detalles de un proyecto.
- `POST /api/projects` — Crea un nuevo proyecto.
- `PUT /api/projects/{id}` — Actualiza un proyecto.
- `DELETE /api/projects/{id}` — Elimina un proyecto.
- `GET /api/projects/pending` — Lista los proyectos pendientes.

#### Tareas
- `GET /api/tasks` — Lista todas las tareas.
- `GET /api/tasks/{id}` — Muestra los detalles de una tarea.
- `POST /api/tasks` — Crea una nueva tarea.
- `PUT /api/tasks/{id}` — Actualiza una tarea.
- `DELETE /api/tasks/{id}` — Elimina una tarea.
- `GET /api/projects/{projectId}/tasks` — Lista las tareas de un proyecto.
- `GET /api/tasks/overdue` — Lista las tareas vencidas.

### Autenticación

Para consumir la API, primero debes autenticarte usando Sanctum. Consulta la documentación de Laravel Sanctum para obtener un token y usarlo en las peticiones.

Todas las respuestas son en formato JSON.
