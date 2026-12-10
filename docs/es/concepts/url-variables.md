---
title: Variables de URL
summary: Cómo el enlace de una Smart URL incorpora datos del curso, del usuario, de la actividad y del sitio, ya sea dentro de la dirección o como parámetros.
order: 20
---

Una variable de URL es un dato que cambia según el curso o la persona que abre el recurso, como el nombre corto del curso o el idioma del usuario. Al usar variables en un enlace, cada estudiante abre una dirección adaptada a él: una biblioteca que muestra la bibliografía de su curso, una plataforma que lo identifica por su número de identificación, un sitio en su idioma.

```text
https://library.example.org/course/{{course_shortname}}/reading-list?lang={{user_lang}}
```

Para un estudiante del curso `HIST101` que usa Moodle en español, ese enlace abre `https://library.example.org/course/HIST101/reading-list?lang=es`.

## Dos formas de usar una variable

Puede combinar las dos en un mismo enlace.

- **Dentro de la dirección:** `{{clave}}` se sustituye por el valor de la variable, codificado para URL. Si la clave no corresponde a ninguna variable, se sustituye por una cadena vacía.
- **Como parámetro:** cada fila de **Variables de URL**, debajo del enlace, añade un parámetro a la consulta con el valor de una variable o con un **Valor fijo**. El parámetro toma el **Parámetro sugerido** de la variable, salvo que la fila indique otro en **Nombre del parámetro**.

La **Vista previa del enlace**, debajo de las filas, muestra el enlace completo con cada variable en su lugar, y la [Vista previa](page:guides/preview) muestra el recurso tal como lo vería un estudiante.

## De dónde sale el valor de una variable

Cada variable tiene un **Origen**:

| Origen | Qué toma |
|---|---|
| **Datos de Moodle** | Un dato del curso, del usuario, de la actividad o del sitio. |
| **Campo personalizado del curso** | Un campo personalizado del curso, indicado por su nombre corto. |
| **Campo personalizado del perfil** | Un campo personalizado del perfil del usuario, indicado por su nombre corto. |
| **Valor fijo** | Siempre el mismo texto, como la clave que una plataforma externa asigna al sitio. |

Los datos disponibles en **Datos de Moodle** son:

| Dato | Variable instalada | Parámetro sugerido |
|---|---|---|
| `course.id` | `course_id` | `courseid` |
| `course.shortname` | `course_shortname` | `course` |
| `course.idnumber` | `course_idnumber` | `course_code` |
| `course.fullname`, `course.category`, `course.format`, `course.lang` | | |
| `user.id` | `user_id` | `userid` |
| `user.username` | `user_username` | `username` |
| `user.email` | `user_email` | `email` |
| `user.idnumber` | `user_idnumber` | `user_idnumber` |
| `user.lang` | `user_lang` | `lang` |
| `user.roles` | `user_roles` | `roles` |
| `user.firstname`, `user.lastname` | | |
| `cm.id` | `cm_id` | `cmid` |
| `site.url` | `site_url` | `campus` |
| `site.shortname` | | |

`course.lang` es el idioma forzado en el curso o, si el curso no fuerza ninguno, el idioma actual. `user.roles` contiene los nombres cortos de los roles del usuario en la actividad, separados por comas. Para usar los datos que no tienen variable instalada, [añada una variable](page:guides/catalogue#variables-de-url).

Si una variable está desactivada o su valor está vacío (un curso sin número de identificación, un usuario con un campo del perfil sin rellenar), el sitio la recibe vacía.

> [!WARNING]
> Las variables con datos del usuario, como el correo, el nombre de usuario o un campo del perfil, se envían al sitio externo dentro de la dirección. Smart URL no las almacena, y así lo indica su declaración de privacidad, pero úselas solo con sitios que deban recibir esos datos.
