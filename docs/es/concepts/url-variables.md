---
title: Variables de URL
summary: Cómo toma el enlace de una Smart URL valores del curso, del usuario, de la actividad y del sitio, en la dirección o como parámetros de URL.
order: 20
---

Una variable de URL es un valor que cambia con el curso o con la persona que abre el recurso, como el nombre corto del curso o el idioma del usuario. Un enlace usa variables para que cada estudiante abra la dirección construida para él: una biblioteca que muestra la bibliografía de cada curso, una plataforma que identifica al usuario por su número de identificación, un sitio en el idioma del estudiante.

```text
https://library.example.org/course/{{course_shortname}}/reading-list?lang={{user_lang}}
```

Para un estudiante del curso `HIST101` cuyo idioma es el español, ese enlace abre `https://library.example.org/course/HIST101/reading-list?lang=es`.

## Dos formas de usar una variable

Se pueden combinar en el mismo enlace.

- **En la dirección:** `{{clave}}` se sustituye por el valor de la variable, codificado para una URL. Una clave que no es una variable se sustituye por nada.
- **Como parámetro de URL:** cada fila de **Variables de URL** bajo el enlace añade un parámetro a la consulta, con una variable o un **Valor fijo**. El parámetro recibe el **Parámetro sugerido** de la variable salvo que la fila indique un **Nombre del parámetro**.

La **Vista previa del enlace** bajo las filas muestra el enlace completo, con cada variable en su sitio, y la [Vista previa](page:guides/preview) muestra el recurso como lo vería un estudiante.

## De dónde toma su valor una variable

Cada variable tiene un **Origen**:

| Origen | Toma |
|---|---|
| **Datos de Moodle** | Un valor del curso, del usuario, de la actividad o del sitio. |
| **Campo personalizado del curso** | Un campo personalizado del curso, por su nombre corto. |
| **Campo personalizado del perfil** | Un campo personalizado del perfil del usuario, por su nombre corto. |
| **Valor fijo** | El mismo texto en todas partes, como una clave del sitio para una plataforma externa. |

Los valores de **Datos de Moodle** son:

| Valor | Variable instalada | Parámetro sugerido |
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

`course.lang` es el idioma forzado en el curso, o el idioma actual cuando el curso no fuerza ninguno. `user.roles` son los nombres cortos de los roles del usuario en la actividad, separados por comas. Los valores sin variable instalada se pueden usar [añadiendo una variable](page:guides/catalogue#variables-de-url).

Una variable desactivada, o un valor vacío (un curso sin número de identificación, un usuario con un campo del perfil vacío), llega vacío al sitio.

> [!WARNING]
> Una variable tomada del usuario, como el correo, el nombre de usuario o un campo del perfil, se envía al sitio externo en la dirección. Smart URL no la guarda, y su declaración de privacidad lo indica, pero use esas variables solo con sitios que deban recibirlas.
