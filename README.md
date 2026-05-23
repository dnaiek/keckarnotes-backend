# KeckarNotes - Backend API

Servicio de API REST desarrollado en Laravel para la gestión centralizada de notas corporativas y personales. La aplicación implementa una arquitectura desacoplada y orientada a la seguridad de los datos.

## Características Técnicas
* **Validación en Capa de Requerimiento:** Desacoplamiento de las reglas de validación del controlador mediante el uso de Laravel Form Requests (`StoreNoteRequest` y `UpdateNoteRequest`).
* **Ciclo de Vida de Datos Seguro (Soft Deletes):** Implementación de borrado lógico para mitigar la pérdida accidental de registros transaccionales en la base de datos.
* **Manejo Estricto de Excepciones HTTP:** Control de respuestas estandarizadas para el manejo de validaciones incorrectas (HTTP 422) y protección contra abusos de peticiones (HTTP 429 Rate Limiting).
* **Control de Integridad Referencial:** Módulo de baja definitiva de usuarios que purga registros dependientes en cascada controlada tras validar el hash de seguridad de la contraseña actual.

## Requisitos del Sistema
* PHP >= 8.2
* Composer
* Motor de Base de Datos MySQL / PostgreSQL

## Instrucciones de Instalación Local

1. Clonar el repositorio:
   ```bash
   git clone <url-del-repositorio>
   cd backend