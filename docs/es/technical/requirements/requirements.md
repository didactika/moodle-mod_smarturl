---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Catálogo de requisitos

## Funcionales

| ID | Requisito | Prioridad | Origen | Confirmado por | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| RF-001 | Abrir un recurso y leer sus datos, incrustado, cargado a petición o en su sitio. | Debe | `view.php:60` | Responsable del producto | UC-001 |
| RF-002 | Llegar al sitio de un recurso con una dirección compuesta para la persona y el curso. | Debe | `go.php:45` | Responsable del producto | UC-002 |
| RF-003 | Usar un recurso sin salir de la página del curso. | Debe | `lib.php:417` | Responsable del producto | UC-003 |
| RF-004 | Ver en la página del curso qué es un recurso, con algunos datos y un diálogo con todos. | Debe | `lib.php:417` | Responsable del producto | UC-004 |
| RF-005 | Listar las Smart URL de un curso. | Debe | `index.php:34` | Responsable del producto | UC-005 |
| RF-006 | Añadir una Smart URL con su enlace, aspecto, variables, datos y traducciones. | Debe | `mod_form.php:63` | Responsable del producto | UC-006 |
| RF-007 | Cambiar cada grupo de ajustes solo con su capacidad. | Debe | `mod_form.php:273` | Responsable del producto | UC-007 |
| RF-008 | Eliminar una Smart URL con sus datos. | Debe | `lib.php:269` | Responsable del producto | UC-008 |
| RF-009 | Ver un borrador antes de guardarlo, sin registrar nada. | Debe | `preview.php:43` | Responsable del producto | UC-009 |
| RF-010 | Rellenar un enlace desde un catálogo de recursos. | Debe | `mod_form.php:351` | Responsable del producto | UC-010 |
| RF-011 | Duplicar, copiar y restaurar una Smart URL con sus archivos y datos. | Debe | `backup/moodle2/backup_smarturl_stepslib.php:31`, `backup/moodle2/restore_smarturl_stepslib.php:78` | Responsable del producto | UC-011, UC-012 |
| RF-012 | Consultar las categorías, campos y variables del sitio. | Debe | `admin.php:29` | Responsable del producto | UC-013 |
| RF-013 | Añadir, cambiar y eliminar categorías. | Debe | `classes/form/schema_item.php:238` | Responsable del producto | UC-014, UC-015, UC-016 |
| RF-014 | Añadir, cambiar y eliminar campos de recurso, conservando los valores guardados. | Debe | `classes/form/schema_item.php:238` | Responsable del producto | UC-017, UC-018, UC-019 |
| RF-015 | Añadir, cambiar y eliminar variables de URL. | Debe | `classes/form/schema_item.php:238` | Responsable del producto | UC-020, UC-021, UC-022 |
| RF-016 | Fijar con qué empiezan los recursos nuevos. | Debe | `settings.php:49` | Responsable del producto | UC-023 |
| RF-017 | Activar y desactivar las extensiones instaladas. | Debe | `plugins.php:45` | Responsable del producto | UC-024 |
| RF-018 | Sustituir actividades URL por Smart URL, conservando finalización y restricciones. | Debe | `cli/migrate_from_url.php:67` | Responsable del producto | UC-025 |
| RF-019 | Dar a otro sistema lo que necesita para editar recursos y probar un enlace. | Debe | `classes/external/get_editor_context.php:56`, `classes/external/preview_url.php:66` | Responsable del producto | UC-026, UC-027 |
| RF-020 | Crear, actualizar y eliminar Smart URL desde otro sistema. | Debe | `classes/external/create_instances.php:97`, `classes/external/save_instances.php:53`, `classes/external/update_instances.php:92` | Responsable del producto | UC-028, UC-029, UC-031, UC-032 |
| RF-021 | Listar las Smart URL de cursos desde otro sistema. | Debe | `classes/external/get_instances.php:58` | Responsable del producto | UC-030 |
| RF-022 | Escribir y buscar los datos de un recurso por servicio web. | Debe | `classes/external/set_metadata.php:59`, `classes/external/get_metadata.php:60` | Responsable del producto | UC-033, UC-034 |
| RF-023 | Permitir que subplugins añadan reproductores, tipos de campo y catálogos. | Debe | `classes/local/url/player.php:26`, `classes/local/metadata/field_type.php:26`, `classes/local/catalogue/source.php:26` | Responsable del producto | UC-035, UC-036, UC-037 |
| RF-024 | Permitir que plugins añadan condiciones de finalización. | Debe | `classes/completion/rule_provider.php:27` | Responsable del producto | UC-038 |
| RF-025 | Permitir que otros plugins ofrezcan los campos de apariencia en sus formularios. | Debe | `classes/local/appearance_fields.php:35` | Responsable del producto | UC-039 |

## No funcionales

| ID | Atributo de calidad | Requisito | Medida | Prioridad |
| --- | --- | --- | --- | --- |
| RNF-001 | Compatibilidad | El plugin funciona en Moodle 4.5 - 5.2, con PostgreSQL y MariaDB. | 10 trabajos de pruebas automáticas, con PHP 8.1 - 8.4 (`version.php:33`). | Debe |
| RNF-002 | Accesibilidad | El objetivo es WCAG 2.2 AA. La página de catálogo, una página de curso y el visor pasan las comprobaciones automáticas de WCAG 2.0 A y AA. | 3 escenarios de Behat con `@accessibility`. | Debe |
| RNF-003 | Privacidad | El plugin no guarda datos personales y declara lo que un enlace puede enviar a otro sitio. Quien administra el sitio elige qué datos personales envían sus enlaces. | 8 datos declarados (`classes/privacy/provider.php:48`). | Debe |
| RNF-004 | Idiomas | La interfaz está en inglés, español, francés, italiano y portugués. | 5 idiomas con 255 textos cada uno. | Debe |
| RNF-005 | Rendimiento | La página del curso lee los recursos y sus datos una vez por curso. | Una lectura por curso (`lib.php:417`). | Debería |

## Reglas de negocio

| ID | Regla | Origen |
| --- | --- | --- |
| RN-001 | Un enlace es una dirección `http` o `https` con servidor y sin usuario, contraseña ni espacios, o una ruta del sitio que empieza por una sola barra. Sin esquema se añade `https`. | `classes/local/url/resource_target.php:34` |
| RN-002 | Cada \{\{clave\}\} de un enlace y cada parámetro se sustituye por el valor de la persona y del curso, codificado para una URL. Después de `#` no se sustituye nada. | `classes/local/url/url_resolver.php:52` |
| RN-003 | Una variable desactivada no se ofrece en el formulario, y los enlaces que la usan siguen recibiendo su valor. Una variable eliminada llega vacía. | `classes/local/url/url_resolver.php:69` |
| RN-004 | Una fila de parámetro sin nombre se ignora. | `classes/local/url/url_resolver.php:141` |
| RN-005 | Cada grupo de ajustes se bloquea en el formulario y no se guarda sin su capacidad `mod/smarturl:edit*`. | `classes/local/field_access.php:46` |
| RN-006 | Una presentación guardada prevalece sobre el modo de visualización antiguo. | `classes/local/presentation.php:57` |
| RN-007 | La apertura automática va al sitio externo cuando el destino es un enlace simple. | `view.php:58` |
| RN-008 | Una dirección se incrusta cuando un reproductor o la detección propia la reconocen como medio o documento; si no, es un enlace. | `classes/local/url/resource_target.php:64` |
| RN-009 | En la página del curso la descripción sigue la opción de Moodle de mostrarla allí. | `lib.php:417` |
| RN-010 | Un dato se comprueba y normaliza según el tipo de su campo al guardarlo. Los valores ya guardados no se vuelven a comprobar. | `classes/local/metadata/field_types.php:57` |
| RN-011 | Los valores de un campo o una categoría desactivados, y los archivados, se conservan y no se muestran. | `classes/local/metadata/metadata_repository.php:34` |
| RN-012 | Al eliminar un campo sus valores quedan como datos propios con su clave; si el campo estaba desactivado, era oculto o de una categoría desactivada, se archivan. | `classes/local/metadata/metadata_type_manager.php:121` |
| RN-013 | Una copia privada la sirve Moodle y solo a quien puede ver la actividad. | `lib.php:586` |
| RN-014 | La entrega desde el servidor, retirada, no se muestra; al guardar la actividad pasa a cargarse a petición. | `classes/local/viewer_data.php:43` |
| RN-015 | Crear con un número ID que ya tiene una Smart URL del curso devuelve esa actividad. | `classes/external/create_instances.php:97` |
| RN-016 | La migración elimina cada actividad URL que sustituye. | `classes/local/migration/url_migrator.php:59` |
| RN-017 | El título y la descripción siguen la traducción del idioma de la persona, cuando la hay. | `classes/local/activity_content.php:132` |
| RN-018 | Las claves de campos y variables y los nombres de categorías son únicos; el nombre de una categoría tiene como máximo 64 caracteres. | `classes/local/metadata/category_manager.php:81` |
| RN-019 | Una extensión desactivada no se usa. | `classes/plugininfo/smarturlplayer.php:45` |
| RN-020 | Los reproductores de extensiones se consultan antes que la detección propia. | `classes/local/url/resource_target.php:64` |
| RN-021 | Un catálogo solo copia un enlace y un nombre; las direcciones no válidas o repetidas se descartan. | `classes/local/catalogue/catalogue.php:54` |
| RN-022 | La copia de seguridad lleva los datos por clave de campo; el catálogo del sitio no va en ella. | `backup/moodle2/backup_smarturl_stepslib.php:31` |
| RN-023 | Al eliminar una categoría sus campos pasan a otra o quedan desactivados. | `classes/local/metadata/category_manager.php:112` |
| RN-024 | La clave de un tipo de campo tiene de 2 a 24 mayúsculas, dígitos o guiones bajos y no puede sustituir a un tipo propio. | `classes/local/metadata/field_types.php:35` |
| RN-025 | La regla de finalización de una extensión se ofrece en la sección de finalización y se guarda con la actividad; guardar con la finalización desbloqueada y sin ninguna regla activada quita las guardadas. | `classes/completion/rule_registry.php:33` |
