---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Diseño

## Arquitectura

Smart URL es un módulo de actividad de Moodle. Páginas, servicios web, formularios y las funciones de `lib.php` son puntos de entrada ligeros; las clases de `classes/local` componen enlaces, presentación y datos. Cuatro tipos de subplugin y dos hooks añaden comportamiento. La interfaz del navegador es React: las clases de salida pasan sus propiedades a los componentes de `js/esm/src`.

[Configuración del proyecto](./project-configuration.md)

## Puntos de extensión

| Punto | Contrato | Lo encuentra | Lo ocupa |
| --- | --- | --- | --- |
| Reproductor (`smarturlplayer`) | `classes/local/url/player.php:26` | `classes/local/url/resource_target.php:64` | `smarturlplayer_youtube`, `smarturlplayer_bunny` |
| Tipo de campo (`smarturlmeta`) | `classes/local/metadata/field_type.php:26` | `classes/local/metadata/field_types.php:35` | `smarturlmeta_identifier` |
| Catálogo (`smarturlsource`) | `classes/local/catalogue/source.php:26` | `classes/local/catalogue/catalogue.php:34` | `smarturlsource_courseurls` |
| Regla de finalización (`smarturlcomp`) | `classes/completion/rule_provider.php:27` | `classes/completion/rule_registry.php:33` | ninguno publicado |
| Hooks | `classes/hook/collect_completion_rules.php:30`, `classes/hook/evaluate_completion_rule.php:28` | `classes/completion/rule_registry.php:33` | cualquier plugin |
| Campos de apariencia | `classes/local/appearance_fields.php:35` | lo llama el otro plugin | cualquier plugin |

## Clases de diseño

![Paquetes](./class-diagram.svg)

![Consulta](./class-diagram-viewing.svg)

![Edición](./class-diagram-authoring.svg)

![Catálogo](./class-diagram-catalogue.svg)

![Puntos de extensión](./class-diagram-extension.svg)

## Componentes

![Componentes](./components/components.svg)

## Modelo de datos

![Modelo de datos](./data-model/data-model.svg)

## Despliegue

![Despliegue](./deployment/deployment.svg)

## Realizaciones de casos de uso

| ID | Caso de uso | Secuencia |
| --- | --- | --- |
| UC-001 | Abrir un recurso | [openResource](./use-cases/openResource/README.md) |
| UC-002 | Abrir un recurso en su sitio | [openDestination](./use-cases/openDestination/README.md) |
| UC-003 | Mostrar un recurso en la página del curso | [showResourceInCourse](./use-cases/showResourceInCourse/README.md) |
| UC-004 | Leer los datos de un recurso en la página del curso | [openResourceDetails](./use-cases/openResourceDetails/README.md) |
| UC-005 | Ver las Smart URL de un curso | [openSmartUrls](./use-cases/openSmartUrls/README.md) |
| UC-006 | Añadir una Smart URL | [createSmartUrl](./use-cases/createSmartUrl/README.md) |
| UC-007 | Cambiar una Smart URL | [editSmartUrl](./use-cases/editSmartUrl/README.md) |
| UC-008 | Eliminar una Smart URL | [deleteSmartUrl](./use-cases/deleteSmartUrl/README.md) |
| UC-009 | Ver una Smart URL antes de guardarla | [previewSmartUrl](./use-cases/previewSmartUrl/README.md) |
| UC-010 | Elegir el enlace de un catálogo | [chooseCatalogueResource](./use-cases/chooseCatalogueResource/README.md) |
| UC-011 | Duplicar una Smart URL | [duplicateSmartUrl](./use-cases/duplicateSmartUrl/README.md) |
| UC-012 | Restaurar una Smart URL de una copia de seguridad | [restoreSmartUrl](./use-cases/restoreSmartUrl/README.md) |
| UC-013 | Consultar el catálogo del sitio | [openCatalogue](./use-cases/openCatalogue/README.md) |
| UC-014 | Añadir una categoría | [createCategory](./use-cases/createCategory/README.md) |
| UC-015 | Cambiar una categoría | [editCategory](./use-cases/editCategory/README.md) |
| UC-016 | Eliminar una categoría | [deleteCategory](./use-cases/deleteCategory/README.md) |
| UC-017 | Añadir un campo de recurso | [createField](./use-cases/createField/README.md) |
| UC-018 | Cambiar un campo de recurso | [editField](./use-cases/editField/README.md) |
| UC-019 | Eliminar un campo de recurso | [deleteField](./use-cases/deleteField/README.md) |
| UC-020 | Añadir una variable de URL | [createVariable](./use-cases/createVariable/README.md) |
| UC-021 | Cambiar una variable de URL | [editVariable](./use-cases/editVariable/README.md) |
| UC-022 | Eliminar una variable de URL | [deleteVariable](./use-cases/deleteVariable/README.md) |
| UC-023 | Fijar los valores de presentación | [setDisplayDefaults](./use-cases/setDisplayDefaults/README.md) |
| UC-024 | Activar o desactivar una extensión | [changeExtensionStatus](./use-cases/changeExtensionStatus/README.md) |
| UC-025 | Migrar actividades URL | [migrateUrlActivities](./use-cases/migrateUrlActivities/README.md) |
| UC-026 | Leer lo que necesita un editor de recursos | [readEditorContext](./use-cases/readEditorContext/README.md) |
| UC-027 | Comprobar cómo se compone un enlace | [resolveLink](./use-cases/resolveLink/README.md) |
| UC-028 | Crear Smart URL por servicio web | [createSmartUrlsByService](./use-cases/createSmartUrlsByService/README.md) |
| UC-029 | Guardar un lote de Smart URL | [saveSmartUrlBatch](./use-cases/saveSmartUrlBatch/README.md) |
| UC-030 | Listar las Smart URL de cursos | [listSmartUrlsByService](./use-cases/listSmartUrlsByService/README.md) |
| UC-031 | Actualizar Smart URL por servicio web | [updateSmartUrlsByService](./use-cases/updateSmartUrlsByService/README.md) |
| UC-032 | Eliminar Smart URL por servicio web | [deleteSmartUrlsByService](./use-cases/deleteSmartUrlsByService/README.md) |
| UC-033 | Fijar los datos de un recurso | [setResourceDetails](./use-cases/setResourceDetails/README.md) |
| UC-034 | Buscar en los datos de un recurso | [searchResourceDetails](./use-cases/searchResourceDetails/README.md) |
| UC-035 | Añadir un reproductor para un tipo de medio | [addPlayer](./use-cases/addPlayer/README.md) |
| UC-036 | Añadir un tipo de campo | [addFieldType](./use-cases/addFieldType/README.md) |
| UC-037 | Añadir un catálogo de recursos | [addCatalogue](./use-cases/addCatalogue/README.md) |
| UC-038 | Añadir una condición de finalización | [addCompletionRule](./use-cases/addCompletionRule/README.md) |
| UC-039 | Ofrecer los campos de apariencia en otro formulario | [reuseAppearance](./use-cases/reuseAppearance/README.md) |
