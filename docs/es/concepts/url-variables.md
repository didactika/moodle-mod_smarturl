---
title: Variables de URL
summary: Cómo el enlace de un Smart URL toma valores del curso, del usuario, de la actividad y del sitio.
order: 20
---

Una variable de URL es un valor que cambia con el curso o con la persona que abre el recurso, como el nombre corto del curso o el idioma del usuario.

```text
https://library.example.org/course/{{course_shortname}}/reading-list?lang={{user_lang}}
```

Para un usuario del curso `HIST101` cuyo idioma es el español, ese enlace abre `https://library.example.org/course/HIST101/reading-list?lang=es`.

## Dos formas de usar una variable

- **En la dirección:** `{{clave}}` se sustituye por el valor, codificado para una URL. Una clave que no es una variable se sustituye por nada.
- **Como parámetro:** cada fila de **Variables de URL** añade un parámetro con una variable o un **Valor fijo**. Consulte [Añadir variables a un enlace](page:guides/teachers/add-url-variables).

## De dónde sale el valor

| Origen | Toma |
|---|---|
| **Datos de Moodle** | Un valor del curso, del usuario, de la actividad o del sitio |
| **Campo personalizado del curso** | Un campo personalizado del curso, por su nombre corto |
| **Campo personalizado del perfil** | Un campo personalizado del perfil del usuario, por su nombre corto |
| **Valor fijo** | El mismo texto en todas partes |

Los valores de **Datos de Moodle** y las variables que se instalan con ellos:

| Valor | Variable | Parámetro sugerido |
|---|---|---|
| `course.id` | `course_id` | `courseid` |
| `course.shortname` | `course_shortname` | `course` |
| `course.idnumber` | `course_idnumber` | `course_code` |
| `user.id` | `user_id` | `userid` |
| `user.username` | `user_username` | `username` |
| `user.email` | `user_email` | `email` |
| `user.idnumber` | `user_idnumber` | `user_idnumber` |
| `user.lang` | `user_lang` | `lang` |
| `user.roles` | `user_roles` | `roles` |
| `cm.id` | `cm_id` | `cmid` |
| `site.url` | `site_url` | `campus` |

`course.fullname`, `course.category`, `course.format`, `course.lang`, `user.firstname`, `user.lastname` y `site.shortname` no tienen variable instalada; un administrador puede [añadirla](page:guides/administrators/url-variables). `course.lang` es el idioma forzado en el curso, o el idioma actual. `user.roles` son los nombres cortos de los roles del usuario en la actividad, separados por comas.

Una variable desactivada deja de ofrecerse en el formulario, pero los enlaces que ya la usan siguen recibiendo su valor. Una variable eliminada, o un valor vacío, llega vacío al sitio.

> [!WARNING]
> Una variable tomada del usuario, como el correo o un campo del perfil, se envía al sitio externo en la dirección. Úsela solo con sitios que deban recibirla.
