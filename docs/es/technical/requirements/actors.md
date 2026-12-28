---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actores

| Actor | Tipo | Objetivo | Casos de uso relacionados |
| --- | --- | --- | --- |
| Participante | Principal | Quien puede ver la actividad (`mod/smarturl:view`): invitado, usuario, estudiante o profesor. Abre recursos y lee sus datos. | UC-001, UC-002, UC-003, UC-004, UC-005 |
| Profesorado | Principal | Gestiona las actividades de un curso. Cada grupo de ajustes de una actividad tiene su capacidad `mod/smarturl:edit*`. | UC-006, UC-007, UC-008, UC-009, UC-010, UC-011, UC-012 |
| Administrador | Principal | Configura el sitio: catálogo, valores por defecto, extensiones y migración. Las páginas de administración necesitan el permiso de configuración del sitio. | UC-013, UC-014, UC-015, UC-016, UC-017, UC-018, UC-019, UC-020, UC-021, UC-022, UC-023, UC-024, UC-025 |
| Sistema externo | Sistema | Otro sistema que trabaja con los servicios web, con `mod/smarturl:manageexternal` o la capacidad de cada función. | UC-013, UC-017, UC-018, UC-019, UC-020, UC-021, UC-022, UC-026, UC-027, UC-028, UC-029, UC-030, UC-031, UC-032, UC-033, UC-034 |
| Extensión | Sistema | Un subplugin u otro plugin que añade comportamiento mediante los contratos de Smart URL. | UC-035, UC-036, UC-037, UC-038, UC-039 |

Lo que permite cada capacidad está en [Permisos](page:reference/permissions).
