---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Dominio

## Propósito

Una Smart URL es un recurso de un curso que está en una dirección web. El dominio es ese recurso, lo que dice cómo se ve y adónde lleva, y el catálogo del sitio que lo describe.

## Jerarquía de entidades

| Nivel | Significado | Entidades | Por qué están aquí |
| --- | --- | --- | --- |
| 1 | Núcleo | SmartUrl | Todo lo demás lo describe. |
| 2 | Estructura | Presentation, ParameterBinding, MetadataValue | Cada recurso los tiene y van con él. |
| 3 | Detalle | Translation, UrlVariable, ResourceField, Category | Son del sitio o completan un recurso. |
| 4 | Apoyo | Extension, SiteDefaults | Cambian el comportamiento, no el contenido de un curso. |

## Diagramas

![Modelo de dominio](./domain-model.svg)

![Modelo de dominio, solo nombres](./domain-model-simple.svg)

## Diccionario de entidades

| Entidad | Nivel | Definición | Atributos principales | Atributos omitidos y motivo |
| --- | --- | --- | --- | --- |
| SmartUrl | 1 | La actividad: un recurso que está en una dirección web, dentro de un curso. | name, externalurl, intro, timemodified | Tamaño de ventana, proporción del marco y duración: en el modelo de datos. |
| Presentation | 2 | Cómo se ve el recurso en la página del curso, dónde se abre y cómo se muestra. | course, launch, viewer, poster, coursefields, viewerfields | Marcas y tamaños: se leen con la presentación. |
| ParameterBinding | 2 | Un parámetro de consulta que se añade al enlace, con una variable o un valor fijo. | param, mode, var, value | Ninguno. |
| MetadataValue | 2 | Un dato de un recurso: el valor de un campo o de una clave propia. | value_text, custom_key, archived, sortorder | Fechas. |
| Translation | 3 | Título y descripción de un recurso en un idioma. | lang, title, description | Formato del texto. |
| UrlVariable | 3 | Un valor con nombre que cambia según el curso o la persona, para los enlaces. | shortname, source_type, source_key, enabled | Orden y fechas. |
| ResourceField | 3 | Un campo del sitio que describe recursos, con su tipo y su prioridad. | shortname, datatype, display_priority, enabled | Icono y marcas de búsqueda y filtro. |
| Category | 3 | Un grupo de campos de recurso. | name, enabled, sortorder | Ninguno. |
| Extension | 4 | Un subplugin que añade un reproductor, un tipo de campo, un catálogo o una regla de finalización. | type, name, disabled | Lo que guarda cada uno es suyo. |
| SiteDefaults | 4 | Con qué empieza una actividad nueva y los iconos por tipo de archivo. | defaultcoursestyle, defaultlaunch, defaultviewer, defaultposter, usemimeicons | Tamaño de ventana. |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Un enlace es una dirección `http` o `https` con servidor y sin usuario, contraseña ni espacios, o una ruta del sitio que empieza por una sola barra. Sin esquema se añade `https`. |
| RN-002 | Cada \{\{clave\}\} de un enlace y cada parámetro se sustituye por el valor de la persona y del curso, codificado para una URL. Después de `#` no se sustituye nada. |
| RN-003 | Una variable desactivada no se ofrece en el formulario, y los enlaces que la usan siguen recibiendo su valor. Una variable eliminada llega vacía. |
| RN-004 | Una fila de parámetro sin nombre se ignora. |
| RN-005 | Cada grupo de ajustes se bloquea en el formulario y no se guarda sin su capacidad `mod/smarturl:edit*`. |
| RN-006 | Una presentación guardada prevalece sobre el modo de visualización antiguo. |
| RN-007 | La apertura automática va al sitio externo cuando el destino es un enlace simple. |
| RN-008 | Una dirección se incrusta cuando un reproductor o la detección propia la reconocen como medio o documento; si no, es un enlace. |
| RN-009 | En la página del curso la descripción sigue la opción de Moodle de mostrarla allí. |
| RN-010 | Un dato se comprueba y normaliza según el tipo de su campo al guardarlo. Los valores ya guardados no se vuelven a comprobar. |
| RN-011 | Los valores de un campo o una categoría desactivados, y los archivados, se conservan y no se muestran. |
| RN-012 | Al eliminar un campo sus valores quedan como datos propios con su clave; si el campo estaba desactivado, era oculto o de una categoría desactivada, se archivan. |
| RN-013 | Una copia privada la sirve Moodle y solo a quien puede ver la actividad. |
| RN-014 | La entrega desde el servidor, retirada, no se muestra; al guardar la actividad pasa a cargarse a petición. |
| RN-015 | Crear con un número ID que ya tiene una Smart URL del curso devuelve esa actividad. |
| RN-016 | La migración elimina cada actividad URL que sustituye. |
| RN-017 | El título y la descripción siguen la traducción del idioma de la persona, cuando la hay. |
| RN-018 | Las claves de campos y variables y los nombres de categorías son únicos; el nombre de una categoría tiene como máximo 64 caracteres. |
| RN-019 | Una extensión desactivada no se usa. |
| RN-020 | Los reproductores de extensiones se consultan antes que la detección propia. |
| RN-021 | Un catálogo solo copia un enlace y un nombre; las direcciones no válidas o repetidas se descartan. |
| RN-022 | La copia de seguridad lleva los datos por clave de campo; el catálogo del sitio no va en ella. |
| RN-023 | Al eliminar una categoría sus campos pasan a otra o quedan desactivados. |
| RN-024 | La clave de un tipo de campo tiene de 2 a 24 mayúsculas, dígitos o guiones bajos y no puede sustituir a un tipo propio. |
| RN-025 | La regla de finalización de una extensión se ofrece en la sección de finalización y se guarda con la actividad; guardar con la finalización desbloqueada y sin ninguna regla activada quita las guardadas. |

## Ciclos de vida

![Estados de las entidades](./entity-states/entity-states.svg)

![Estados de una extensión](./entity-states/extension-states.svg)
