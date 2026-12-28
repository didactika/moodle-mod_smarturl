---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requisitos

## Índice

- [Visión](./vision.md)
- [Actores](./actors.md)
- [Catálogo de requisitos](./requirements.md)

## Casos de uso

<!-- use-cases:start -->

39 casos de uso, 5 actores.

| ID | Caso de uso | Actor | Paquete | Requisito | Análisis | Diseño | Implementación | Estado |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Abrir un recurso](./use-cases/openResource/README.md) | [Participante](./context-participant.svg) | Consulta | RF-001 | [ficha](../analysis/use-cases/openResource/README.md) | [ficha](../design/use-cases/openResource/README.md) | [ficha](../implementation/use-cases/openResource/README.md) | borrador |
| UC-002 | [Abrir un recurso en su sitio](./use-cases/openDestination/README.md) | [Participante](./context-participant.svg) | Consulta | RF-002 | [ficha](../analysis/use-cases/openDestination/README.md) | [ficha](../design/use-cases/openDestination/README.md) | [ficha](../implementation/use-cases/openDestination/README.md) | borrador |
| UC-003 | [Mostrar un recurso en la página del curso](./use-cases/showResourceInCourse/README.md) | [Participante](./context-participant.svg) | Consulta | RF-003 | [ficha](../analysis/use-cases/showResourceInCourse/README.md) | [ficha](../design/use-cases/showResourceInCourse/README.md) | [ficha](../implementation/use-cases/showResourceInCourse/README.md) | borrador |
| UC-004 | [Leer los datos de un recurso en la página del curso](./use-cases/openResourceDetails/README.md) | [Participante](./context-participant.svg) | Consulta | RF-004 | [ficha](../analysis/use-cases/openResourceDetails/README.md) | [ficha](../design/use-cases/openResourceDetails/README.md) | [ficha](../implementation/use-cases/openResourceDetails/README.md) | borrador |
| UC-005 | [Ver las Smart URL de un curso](./use-cases/openSmartUrls/README.md) | [Participante](./context-participant.svg) | Consulta | RF-005 | [ficha](../analysis/use-cases/openSmartUrls/README.md) | [ficha](../design/use-cases/openSmartUrls/README.md) | [ficha](../implementation/use-cases/openSmartUrls/README.md) | borrador |
| UC-006 | [Añadir una Smart URL](./use-cases/createSmartUrl/README.md) | [Profesorado](./context-teacher.svg) | Edición | RF-006 | [ficha](../analysis/use-cases/createSmartUrl/README.md) | [ficha](../design/use-cases/createSmartUrl/README.md) | [ficha](../implementation/use-cases/createSmartUrl/README.md) | borrador |
| UC-007 | [Cambiar una Smart URL](./use-cases/editSmartUrl/README.md) | [Profesorado](./context-teacher.svg) | Edición | RF-007 | [ficha](../analysis/use-cases/editSmartUrl/README.md) | [ficha](../design/use-cases/editSmartUrl/README.md) | [ficha](../implementation/use-cases/editSmartUrl/README.md) | borrador |
| UC-008 | [Eliminar una Smart URL](./use-cases/deleteSmartUrl/README.md) | [Profesorado](./context-teacher.svg) | Edición | RF-008 | [ficha](../analysis/use-cases/deleteSmartUrl/README.md) | [ficha](../design/use-cases/deleteSmartUrl/README.md) | [ficha](../implementation/use-cases/deleteSmartUrl/README.md) | borrador |
| UC-009 | [Ver una Smart URL antes de guardarla](./use-cases/previewSmartUrl/README.md) | [Profesorado](./context-teacher.svg) | Edición | RF-009 | [ficha](../analysis/use-cases/previewSmartUrl/README.md) | [ficha](../design/use-cases/previewSmartUrl/README.md) | [ficha](../implementation/use-cases/previewSmartUrl/README.md) | borrador |
| UC-010 | [Elegir el enlace de un catálogo](./use-cases/chooseCatalogueResource/README.md) | [Profesorado](./context-teacher.svg) | Edición | RF-010 | [ficha](../analysis/use-cases/chooseCatalogueResource/README.md) | [ficha](../design/use-cases/chooseCatalogueResource/README.md) | [ficha](../implementation/use-cases/chooseCatalogueResource/README.md) | borrador |
| UC-011 | [Duplicar una Smart URL](./use-cases/duplicateSmartUrl/README.md) | [Profesorado](./context-teacher.svg) | Edición | RF-011 | [ficha](../analysis/use-cases/duplicateSmartUrl/README.md) | [ficha](../design/use-cases/duplicateSmartUrl/README.md) | [ficha](../implementation/use-cases/duplicateSmartUrl/README.md) | borrador |
| UC-012 | [Restaurar una Smart URL de una copia de seguridad](./use-cases/restoreSmartUrl/README.md) | [Profesorado](./context-teacher.svg) | Edición | RF-011 | [ficha](../analysis/use-cases/restoreSmartUrl/README.md) | [ficha](../design/use-cases/restoreSmartUrl/README.md) | [ficha](../implementation/use-cases/restoreSmartUrl/README.md) | borrador |
| UC-013 | [Consultar el catálogo del sitio](./use-cases/openCatalogue/README.md) | [Administrador](./context-administrator.svg), Sistema externo | Catálogo | RF-012 | [ficha](../analysis/use-cases/openCatalogue/README.md) | [ficha](../design/use-cases/openCatalogue/README.md) | [ficha](../implementation/use-cases/openCatalogue/README.md) | borrador |
| UC-014 | [Añadir una categoría](./use-cases/createCategory/README.md) | [Administrador](./context-administrator.svg) | Catálogo | RF-013 | [ficha](../analysis/use-cases/createCategory/README.md) | [ficha](../design/use-cases/createCategory/README.md) | [ficha](../implementation/use-cases/createCategory/README.md) | borrador |
| UC-015 | [Cambiar una categoría](./use-cases/editCategory/README.md) | [Administrador](./context-administrator.svg) | Catálogo | RF-013 | [ficha](../analysis/use-cases/editCategory/README.md) | [ficha](../design/use-cases/editCategory/README.md) | [ficha](../implementation/use-cases/editCategory/README.md) | borrador |
| UC-016 | [Eliminar una categoría](./use-cases/deleteCategory/README.md) | [Administrador](./context-administrator.svg) | Catálogo | RF-013 | [ficha](../analysis/use-cases/deleteCategory/README.md) | [ficha](../design/use-cases/deleteCategory/README.md) | [ficha](../implementation/use-cases/deleteCategory/README.md) | borrador |
| UC-017 | [Añadir un campo de recurso](./use-cases/createField/README.md) | [Administrador](./context-administrator.svg), Sistema externo | Catálogo | RF-014 | [ficha](../analysis/use-cases/createField/README.md) | [ficha](../design/use-cases/createField/README.md) | [ficha](../implementation/use-cases/createField/README.md) | borrador |
| UC-018 | [Cambiar un campo de recurso](./use-cases/editField/README.md) | [Administrador](./context-administrator.svg), Sistema externo | Catálogo | RF-014 | [ficha](../analysis/use-cases/editField/README.md) | [ficha](../design/use-cases/editField/README.md) | [ficha](../implementation/use-cases/editField/README.md) | borrador |
| UC-019 | [Eliminar un campo de recurso](./use-cases/deleteField/README.md) | [Administrador](./context-administrator.svg), Sistema externo | Catálogo | RF-014 | [ficha](../analysis/use-cases/deleteField/README.md) | [ficha](../design/use-cases/deleteField/README.md) | [ficha](../implementation/use-cases/deleteField/README.md) | borrador |
| UC-020 | [Añadir una variable de URL](./use-cases/createVariable/README.md) | [Administrador](./context-administrator.svg), Sistema externo | Catálogo | RF-015 | [ficha](../analysis/use-cases/createVariable/README.md) | [ficha](../design/use-cases/createVariable/README.md) | [ficha](../implementation/use-cases/createVariable/README.md) | borrador |
| UC-021 | [Cambiar una variable de URL](./use-cases/editVariable/README.md) | [Administrador](./context-administrator.svg), Sistema externo | Catálogo | RF-015 | [ficha](../analysis/use-cases/editVariable/README.md) | [ficha](../design/use-cases/editVariable/README.md) | [ficha](../implementation/use-cases/editVariable/README.md) | borrador |
| UC-022 | [Eliminar una variable de URL](./use-cases/deleteVariable/README.md) | [Administrador](./context-administrator.svg), Sistema externo | Catálogo | RF-015 | [ficha](../analysis/use-cases/deleteVariable/README.md) | [ficha](../design/use-cases/deleteVariable/README.md) | [ficha](../implementation/use-cases/deleteVariable/README.md) | borrador |
| UC-023 | [Fijar los valores de presentación](./use-cases/setDisplayDefaults/README.md) | [Administrador](./context-administrator.svg) | Sitio | RF-016 | [ficha](../analysis/use-cases/setDisplayDefaults/README.md) | [ficha](../design/use-cases/setDisplayDefaults/README.md) | [ficha](../implementation/use-cases/setDisplayDefaults/README.md) | borrador |
| UC-024 | [Activar o desactivar una extensión](./use-cases/changeExtensionStatus/README.md) | [Administrador](./context-administrator.svg) | Sitio | RF-017 | [ficha](../analysis/use-cases/changeExtensionStatus/README.md) | [ficha](../design/use-cases/changeExtensionStatus/README.md) | [ficha](../implementation/use-cases/changeExtensionStatus/README.md) | borrador |
| UC-025 | [Migrar actividades URL](./use-cases/migrateUrlActivities/README.md) | [Administrador](./context-administrator.svg) | Sitio | RF-018 | [ficha](../analysis/use-cases/migrateUrlActivities/README.md) | [ficha](../design/use-cases/migrateUrlActivities/README.md) | [ficha](../implementation/use-cases/migrateUrlActivities/README.md) | borrador |
| UC-026 | [Leer lo que necesita un editor de recursos](./use-cases/readEditorContext/README.md) | Sistema externo | Integración | RF-019 | [ficha](../analysis/use-cases/readEditorContext/README.md) | [ficha](../design/use-cases/readEditorContext/README.md) | [ficha](../implementation/use-cases/readEditorContext/README.md) | borrador |
| UC-027 | [Comprobar cómo se compone un enlace](./use-cases/resolveLink/README.md) | Sistema externo | Integración | RF-019 | [ficha](../analysis/use-cases/resolveLink/README.md) | [ficha](../design/use-cases/resolveLink/README.md) | [ficha](../implementation/use-cases/resolveLink/README.md) | borrador |
| UC-028 | [Crear Smart URL por servicio web](./use-cases/createSmartUrlsByService/README.md) | Sistema externo | Integración | RF-020 | [ficha](../analysis/use-cases/createSmartUrlsByService/README.md) | [ficha](../design/use-cases/createSmartUrlsByService/README.md) | [ficha](../implementation/use-cases/createSmartUrlsByService/README.md) | borrador |
| UC-029 | [Guardar un lote de Smart URL](./use-cases/saveSmartUrlBatch/README.md) | Sistema externo | Integración | RF-020 | [ficha](../analysis/use-cases/saveSmartUrlBatch/README.md) | [ficha](../design/use-cases/saveSmartUrlBatch/README.md) | [ficha](../implementation/use-cases/saveSmartUrlBatch/README.md) | borrador |
| UC-030 | [Listar las Smart URL de cursos](./use-cases/listSmartUrlsByService/README.md) | Sistema externo | Integración | RF-021 | [ficha](../analysis/use-cases/listSmartUrlsByService/README.md) | [ficha](../design/use-cases/listSmartUrlsByService/README.md) | [ficha](../implementation/use-cases/listSmartUrlsByService/README.md) | borrador |
| UC-031 | [Actualizar Smart URL por servicio web](./use-cases/updateSmartUrlsByService/README.md) | Sistema externo | Integración | RF-020 | [ficha](../analysis/use-cases/updateSmartUrlsByService/README.md) | [ficha](../design/use-cases/updateSmartUrlsByService/README.md) | [ficha](../implementation/use-cases/updateSmartUrlsByService/README.md) | borrador |
| UC-032 | [Eliminar Smart URL por servicio web](./use-cases/deleteSmartUrlsByService/README.md) | Sistema externo | Integración | RF-020 | [ficha](../analysis/use-cases/deleteSmartUrlsByService/README.md) | [ficha](../design/use-cases/deleteSmartUrlsByService/README.md) | [ficha](../implementation/use-cases/deleteSmartUrlsByService/README.md) | borrador |
| UC-033 | [Fijar los datos de un recurso](./use-cases/setResourceDetails/README.md) | Sistema externo | Integración | RF-022 | [ficha](../analysis/use-cases/setResourceDetails/README.md) | [ficha](../design/use-cases/setResourceDetails/README.md) | [ficha](../implementation/use-cases/setResourceDetails/README.md) | borrador |
| UC-034 | [Buscar en los datos de un recurso](./use-cases/searchResourceDetails/README.md) | Sistema externo | Integración | RF-022 | [ficha](../analysis/use-cases/searchResourceDetails/README.md) | [ficha](../design/use-cases/searchResourceDetails/README.md) | [ficha](../implementation/use-cases/searchResourceDetails/README.md) | borrador |
| UC-035 | [Añadir un reproductor para un tipo de medio](./use-cases/addPlayer/README.md) | [Extensión](./context-extension.svg) | Extensión | RF-023 | [ficha](../analysis/use-cases/addPlayer/README.md) | [ficha](../design/use-cases/addPlayer/README.md) | [ficha](../implementation/use-cases/addPlayer/README.md) | borrador |
| UC-036 | [Añadir un tipo de campo](./use-cases/addFieldType/README.md) | [Extensión](./context-extension.svg) | Extensión | RF-023 | [ficha](../analysis/use-cases/addFieldType/README.md) | [ficha](../design/use-cases/addFieldType/README.md) | [ficha](../implementation/use-cases/addFieldType/README.md) | borrador |
| UC-037 | [Añadir un catálogo de recursos](./use-cases/addCatalogue/README.md) | [Extensión](./context-extension.svg) | Extensión | RF-023 | [ficha](../analysis/use-cases/addCatalogue/README.md) | [ficha](../design/use-cases/addCatalogue/README.md) | [ficha](../implementation/use-cases/addCatalogue/README.md) | borrador |
| UC-038 | [Añadir una condición de finalización](./use-cases/addCompletionRule/README.md) | [Extensión](./context-extension.svg) | Extensión | RF-024 | [ficha](../analysis/use-cases/addCompletionRule/README.md) | [ficha](../design/use-cases/addCompletionRule/README.md) | [ficha](../implementation/use-cases/addCompletionRule/README.md) | borrador |
| UC-039 | [Ofrecer los campos de apariencia en otro formulario](./use-cases/reuseAppearance/README.md) | [Extensión](./context-extension.svg) | Extensión | RF-025 | [ficha](../analysis/use-cases/reuseAppearance/README.md) | [ficha](../design/use-cases/reuseAppearance/README.md) | [ficha](../implementation/use-cases/reuseAppearance/README.md) | borrador |

### Diagrama de casos de uso

![Casos de uso](./use-case-overview.svg)

### Por actor

#### Administrador

![Administrador](./use-cases-administrator.svg)

#### Extensión

![Extensión](./use-cases-extension.svg)

#### Sistema externo

![Sistema externo](./use-cases-externalsystem.svg)

#### Participante

![Participante](./use-cases-participant.svg)

#### Profesorado

![Profesorado](./use-cases-teacher.svg)

### Por paquete

#### Consulta

![Consulta](./use-cases-package_viewing.svg)

#### Edición

![Edición](./use-cases-package_authoring.svg)

#### Catálogo

![Catálogo](./use-cases-package_catalogue.svg)

#### Sitio

![Sitio](./use-cases-package_site.svg)

#### Integración

![Integración](./use-cases-package_integration.svg)

#### Extensión

![Extensión](./use-cases-package_extending.svg)

<!-- use-cases:end -->
