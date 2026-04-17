# Bitácora de Desarrollo: Task Manager API (Arquitectura Hexagonal)

Este documento resume el proceso de construcción de la API utilizando Laravel 13 y una estructura de Puertos y Adaptadores.

## 1. Configuración Inicial
- **Framework:** Laravel 13.
- **Namespace Raíz:** `yangpimpollo` mapeado a la carpeta `src/`.
- **Estructura de Carpetas:**
  - `src/Domain`: Entidades, Objetos de Valor, Interfaces de Repositorio y Excepciones.
  - `src/Application`: Casos de Uso y DTOs.
  - `src/Infrastructure`: Controladores, Rutas y Persistencia (Eloquent).

## 2. Personalización de Rutas
Se movió el control de las rutas de la API a la infraestructura:
- Archivo: `src/Infrastructure/Routes/api.php`.
- Configuración en `bootstrap/app.php` para apuntar al nuevo archivo.

## 3. Definición del Dominio (Core)
Se crearon las bases del negocio sin dependencias externas:
- **Value Object `TaskId`**: Validación de UUIDs.
- **Entidad `Task`**: Lógica de estado y atributos de la tarea.
- **`TaskRepositoryInterface`**: Contrato para la persistencia.

## 4. Capa de Infraestructura (Persistencia)
- **Migración**: Tabla `tasks` con soporte para UUID.
- **Modelo Eloquent**: `App\Models\Task` configurado para IDs no incrementales.
- **`EloquentTaskRepository`**: Implementación del repositorio que traduce entre el Dominio y Eloquent.
- **Inyección de Dependencias**: Registro en `AppServiceProvider`.

## 5. Casos de Uso (Aplicación)
Se implementaron los siguientes flujos:
- **Crear Tarea**: `CreateTaskUseCase` + `CreateTaskRequest` (DTO).
- **Listar Tareas**: `ListTasksUseCase`.
- **Eliminar Tarea**: `DeleteTaskUseCase`.
- **Completar Tarea**: `CompleteTaskUseCase` (Cambio de estado en el dominio).
- **Actualizar Tarea**: `UpdateTaskUseCase` (Edición de título y descripción).

## 6. Mejoras de Calidad
- **Manejo Global de Excepciones**: Configuración en `bootstrap/app.php` para capturar `TaskNotFoundException` y devolver un error 404 JSON automáticamente.
- **Simplificación de Controladores**: Eliminación de bloques try-catch repetitivos, dejando controladores limpios que solo orquestan.

---
*Documento generado automáticamente para registrar la sesión de desarrollo.*
