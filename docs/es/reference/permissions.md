---
title: Permisos
summary: Las capacidades de Smart URL y los roles que las reciben al instalar.
order: 20
---

| Capacidad | Contexto | Roles por defecto | Permite |
|---|---|---|---|
| `mod/smarturl:addinstance` | Curso | Profesor con permiso de edición, gestor | Añadir un Smart URL |
| `mod/smarturl:view` | Actividad | Invitado, usuario, estudiante, profesor, profesor con permiso de edición, gestor | Ver la actividad |
| `mod/smarturl:editgeneral` | Actividad | Profesor con permiso de edición, gestor | Editar título, descripción, traducciones y portada |
| `mod/smarturl:editurl` | Actividad | Profesor con permiso de edición, gestor | Editar el enlace y sus variables, y elegir de catálogos |
| `mod/smarturl:editdisplay` | Actividad | Profesor con permiso de edición, gestor | Editar la apariencia |
| `mod/smarturl:editmetadata` | Actividad | Profesor con permiso de edición, gestor | Editar los datos del recurso |
| `mod/smarturl:editcompletion` | Actividad | Profesor con permiso de edición, gestor | Editar la finalización |
| `mod/smarturl:editavailability` | Actividad | Profesor con permiso de edición, gestor | Editar las restricciones de acceso |
| `mod/smarturl:manageexternal` | Sistema | Gestor | Usar los servicios web que gestionan actividades |
| `mod/smarturl:manageschema` | Sistema | Gestor | Gestionar campos y variables mediante servicios web |

`mod/smarturl:delete`, `mod/smarturl:reorder` y `mod/smarturl:movesection` están declaradas, pero eliminar y mover Smart URL se rige por los permisos de curso de Moodle.

Las páginas **Configuración** y **Extensiones** de la administración están disponibles para los administradores del sitio.
