---
title: Servicios web
summary: Cree, consulte, modifique y elimine Smart URL desde otros sistemas, con su presentación, sus restricciones, sus detalles y sus traducciones.
order: 20
---

El plugin instala un servicio externo, **Smart URL External API** (`mod_smarturl`), al que solo pueden acceder los usuarios autorizados. Autorice a un usuario que tenga la capacidad `mod/smarturl:manageexternal` y use su token.

| Función | Tipo | Qué hace |
|---|---|---|
| `mod_smarturl_get_editor_context` | lectura | Devuelve en una sola llamada el catálogo que necesita un editor: categorías, campos y variables. |
| `mod_smarturl_get_instances` | lectura | Devuelve Smart URL y, si se pide, un resumen ligero de sus detalles. |
| `mod_smarturl_save_instances` | escritura | Crea o actualiza un lote de recursos completos y devuelve el resultado de cada uno. |
| `mod_smarturl_create_instances` | escritura | Crea Smart URL con sus restricciones, parámetros, detalles, presentación y traducciones. |
| `mod_smarturl_update_instances` | escritura | Actualiza Smart URL existentes. |
| `mod_smarturl_delete_instances` | escritura | Elimina Smart URL por ID de módulo de curso o por número de identificación. |

El servicio incluye también las funciones que usa la propia interfaz del plugin: detalles, catálogo, vista previa del enlace y registro de visualizaciones. Todas comprueban las capacidades del usuario que hace la llamada.

```bash
curl -X POST "https://yourmoodle.example.com/webservice/rest/server.php" \
  -d "wstoken=YOUR_TOKEN" \
  -d "wsfunction=mod_smarturl_get_editor_context" \
  -d "moodlewsrestformat=json" \
  -d "courseid=2"
```

## Reglas

- **El número de identificación es la referencia de una integración.** Si ya existe una actividad con ese número de identificación, `create_instances` la devuelve en lugar de crear otra, así que se puede repetir una llamada sin riesgo de duplicados.
- **Restricciones estándar.** Las funciones reciben y devuelven la `availability` estándar del módulo de curso, en formato JSON.
- **Sin mecanismos de control propios.** Smart URL no guarda bloqueos ni políticas propias. Una integración que gestiona una actividad usa los mecanismos de Moodle: el número de identificación del módulo de curso, sus restricciones, las capacidades y los campos del formulario bloqueados con la función `coursemodule_standard_elements`. Si `externalurl` está bloqueado, el enlace aparece en modo de solo lectura en el formulario.

## Presentación

Las funciones de escritura reciben la apariencia de un recurso en el objeto JSON `presentationjson`, y las de lectura la devuelven en ese mismo formato. Todas las claves son opcionales: si se omite una, se conserva el valor guardado o, en un recurso nuevo, el valor por defecto.

| Clave | Valores | Por defecto |
|---|---|---|
| `course` | `LINK`, `CARD`, `IMAGE` | `LINK` |
| `launch` | `AUTO`, `ACTIVITY`, `VIEWERTAB`, `VIEWERWINDOW`, `EXTERNAL`, `EXTERNALTAB`, `EXTERNALWINDOW`, `INLINE` | `AUTO` |
| `viewer` | `AUTO`, `EMBED`, `POSTER`, `LINK`, `MODAL` | `AUTO` |
| `poster` | `AUTO`, `UPLOAD`, `URL`, `PROVIDER`, `NONE` | `AUTO` |
| `title`, `icon` | Si una tarjeta muestra el nombre y el icono de la actividad | `true` |
| `play` | Botón de reproducción sobre la portada de audios y vídeos | `false` |
| `deferred` | El recurso se carga cuando alguien lo abre, después de que Moodle compruebe el acceso | `false` |
| `coursefields`, `viewerfields` | `null` para usar los valores por defecto, `[]` para no mostrar ninguno, o la lista de claves de los campos que se muestran, en orden | `null` |
| `cardwidth` | Ancho de una tarjeta o imagen en la página del curso, en %: `100`, `75`, `66`, `50`, `33` o `25` | `100` |
| `coverratio` | `ORIGINAL`, `2:1`, `16:9`, `4:3`, `1:1` o `21:9` | `2:1` |

Los valores de `course`, `launch`, `viewer` y `poster` corresponden a las opciones descritas en [Cómo se ve y se abre un recurso](page:concepts/presentation). La descripción se muestra en la página del curso si el `showdescription` estándar del módulo de curso está activado. `deferred` no aparece en el formulario: cada actividad conserva el valor que tenga, y una integración puede seguir fijándolo.
