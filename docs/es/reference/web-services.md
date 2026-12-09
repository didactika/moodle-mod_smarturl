---
title: Servicios web
summary: Cree, lea, cambie y elimine Smart URL desde otros sistemas, con su presentación, sus restricciones, sus detalles y sus traducciones.
order: 20
---

El plugin instala un servicio externo, **Smart URL External API** (`mod_smarturl`), restringido a los usuarios que autoriza. Autorice en él a un usuario que tenga `mod/smarturl:manageexternal` y use su token.

| Función | Tipo | Qué hace |
|---|---|---|
| `mod_smarturl_get_editor_context` | lectura | El catálogo que necesita un editor (categorías, campos y variables) en una sola llamada. |
| `mod_smarturl_get_instances` | lectura | Lee Smart URL, opcionalmente con una proyección ligera de sus detalles. |
| `mod_smarturl_save_instances` | escritura | Crea o actualiza un lote de recursos completos, con un resultado para cada uno. |
| `mod_smarturl_create_instances` | escritura | Crea Smart URL con sus restricciones, parámetros, detalles, presentación y traducciones. |
| `mod_smarturl_update_instances` | escritura | Actualiza Smart URL. |
| `mod_smarturl_delete_instances` | escritura | Elimina Smart URL por ID de módulo de curso o por número de identificación. |

El servicio también tiene las funciones que llama la interfaz del plugin: los detalles, el catálogo, la vista previa del enlace y el registro de las vistas. Cada función comprueba las capacidades del usuario que la llama.

```bash
curl -X POST "https://yourmoodle.example.com/webservice/rest/server.php" \
  -d "wstoken=YOUR_TOKEN" \
  -d "wsfunction=mod_smarturl_get_editor_context" \
  -d "moodlewsrestformat=json" \
  -d "courseid=2"
```

## Las reglas

- **El número de identificación es la clave de una integración.** `create_instances` devuelve la actividad existente de un número de identificación en lugar de crear otra, así que una llamada se puede repetir sin riesgo.
- **Restricciones estándar.** Las funciones reciben y devuelven la `availability` estándar del módulo de curso, en JSON.
- **Sin gobierno propio.** Smart URL no guarda bloqueos ni políticas. Una integración que gestiona una actividad usa los mecanismos de Moodle: el número de identificación del módulo de curso, sus restricciones, las capacidades y los elementos del formulario congelados desde la función `coursemodule_standard_elements`. El enlace se muestra de solo lectura en el formulario cuando `externalurl` está congelado.

## Presentación

Las funciones de escritura reciben la apariencia de un recurso como el objeto JSON `presentationjson`, y las de lectura la devuelven. Todas las claves son opcionales: una clave omitida conserva su valor guardado, o su valor por defecto en un recurso nuevo.

| Clave | Valores | Por defecto |
|---|---|---|
| `course` | `LINK`, `CARD`, `IMAGE` | `LINK` |
| `launch` | `AUTO`, `ACTIVITY`, `VIEWERTAB`, `VIEWERWINDOW`, `EXTERNAL`, `EXTERNALTAB`, `EXTERNALWINDOW`, `INLINE` | `AUTO` |
| `viewer` | `AUTO`, `EMBED`, `POSTER`, `LINK`, `MODAL` | `AUTO` |
| `poster` | `AUTO`, `UPLOAD`, `URL`, `PROVIDER`, `NONE` | `AUTO` |
| `title`, `icon` | Si una tarjeta muestra el nombre y el icono de la actividad | `true` |
| `play` | Un botón de reproducción sobre la portada de audios y vídeos | `false` |
| `deferred` | El recurso se carga cuando alguien lo abre, después de que Moodle compruebe el acceso | `false` |
| `coursefields`, `viewerfields` | `null` para los valores por defecto, `[]` para ninguno, o las claves de los campos que se muestran, en orden | `null` |
| `cardwidth` | Ancho de una tarjeta o una imagen en la página del curso, en %: `100`, `75`, `66`, `50`, `33` o `25` | `100` |
| `coverratio` | `ORIGINAL`, `2:1`, `16:9`, `4:3`, `1:1` o `21:9` | `2:1` |

Los valores de `course`, `launch`, `viewer` y `poster` son las opciones de [Cómo se ve y se abre un recurso](page:concepts/presentation). La descripción se muestra en la página del curso cuando el `showdescription` estándar del módulo de curso está activado. `deferred` no se ofrece en el formulario: una actividad conserva el valor que tiene, y una integración todavía puede fijarlo.
