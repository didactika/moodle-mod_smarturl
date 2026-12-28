---
title: Smart URL
summary: Una actividad de URL que muestra el recurso dentro de Moodle, lo describe y construye su enlace para cada usuario.
order: 1
---

Smart URL (`mod_smarturl`) es una actividad de Moodle para sitios web, documentos, imágenes, audio, vídeo y cualquier otro recurso que esté en una dirección web. La actividad URL estándar es un enlace; Smart URL decide además cómo se ve el recurso en la página del curso, dónde se abre y cómo se muestra, lo describe con campos que define el sitio y puede construir su enlace para cada usuario.

![Una sección de curso con tres Smart URL: un enlace estándar con datos del recurso, una tarjeta con la portada de un vídeo y una imagen](asset:es/course-page.png)

## Qué hace

- Tres vistas en el curso: **Enlace**, **Tarjeta** y **Solo imagen**.
- Abre el recurso en la página de la actividad, en una pestaña o ventana del visor, en el sitio externo o debajo de la actividad en la página del curso.
- Incrusta imágenes, PDF, audio y vídeo, y reproduce los vídeos de YouTube en un marco de privacidad mejorada.
- [Datos del recurso](page:guides/teachers/resource-details) como el tipo, el idioma o los autores.
- [Variables de URL](page:concepts/url-variables), como el nombre corto del curso o el idioma del usuario, en el enlace.
- Título y descripción traducidos para cada idioma instalado.
- [Servicios web](page:reference/web-services) y un script para [migrar actividades URL](page:guides/administrators/migrate-url-activities).

## Por dónde empezar

| Usted | Empiece aquí |
|---|---|
| Da clase | [Inicio rápido](page:getting-started/quick-start) y después [Añadir o cambiar un Smart URL](page:guides/teachers/add-a-smart-url) |
| Administra el sitio | [Instalación](page:getting-started/installation), [valores de presentación](page:guides/administrators/set-display-defaults) y [el catálogo](page:guides/administrators/catalogue) |
| Desarrolla o integra | [Servicios web](page:guides/developers/manage-resources-through-web-services) y [extensiones](page:guides/developers/develop-an-extension) |

## Extensiones

| Extensión | Añade |
|---|---|
| [Reproductor para YouTube](https://docs.didactika.org/es/plugins/smarturlplayer-youtube/) | Opciones del reproductor de YouTube para todo el sitio |
| [Reproductor de Bunny Stream](https://docs.didactika.org/es/plugins/smarturlplayer-bunny/) | Los vídeos de Bunny Stream en su propio reproductor |
| [Enlaces del curso](https://docs.didactika.org/es/plugins/smarturlsource-courseurls/) | Las actividades URL del curso, para elegirlas en el formulario |
| [Identificadores bibliográficos](https://docs.didactika.org/es/plugins/smarturlmeta-identifier/) | El tipo de campo ISBN |
