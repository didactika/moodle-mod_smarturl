---
title: Cómo se ve y se abre un recurso
summary: La vista en el curso, dónde se abre el recurso, la vista del visor y la portada, y cómo se combinan.
order: 10
---

La sección **Apariencia** decide cuatro cosas. Una actividad nueva parte de los [valores del sitio](page:guides/administrators/set-display-defaults).

| Elección | Decide | Opciones |
|---|---|---|
| **Vista en el curso** | Cómo se ve la actividad en la página del curso | Enlace, Tarjeta, Solo imagen |
| **Abrir en** | Qué ocurre al seleccionarla | Automático, Página de la actividad, Pestaña del visor, Ventana del visor, Sitio externo, Pestaña externa, Ventana externa, Dentro del curso |
| **Vista del visor** | Cómo muestra el recurso la página de Smart URL | Automático, Incrustado, Portada con botón, Enlace externo, Ventana de diálogo |
| **Origen de la portada** | La imagen de la tarjeta y del visor | Automática, Imagen subida, URL de imagen, Imagen del proveedor, Sin imagen |

## Vista en el curso

- **Enlace** se ve como cualquier actividad: icono y nombre. Debajo van la descripción, si está activada **Muestra la descripción en la página del curso**, y hasta tres datos del recurso como insignias; otra insignia cuenta el resto y los abre todos en un diálogo.
- **Tarjeta** muestra la portada con el nombre, el icono y los datos.
- **Solo imagen** muestra únicamente la portada.

Las tarjetas y las imágenes tienen un **Ancho de la tarjeta en la página del curso** (100, 75, 66, 50, 33 o 25 %) y una **Proporción de la imagen**: **Imagen original**, 2:1 (la predeterminada), 16:9, 4:3, 1:1 o 21:9. Una tarjeta puede ocultar el título o el icono, y ambas pueden mostrar un botón de reproducción sobre la portada de audio y vídeo.

## Abrir en

| Opción | Abre |
|---|---|
| **Automático** | La página de la actividad cuando el recurso puede mostrarse en ella, y el sitio externo cuando es un enlace web sin más |
| **Página de la actividad** | La página de Smart URL, con la navegación del curso |
| **Pestaña del visor** | El visor, sin la navegación del curso, en una pestaña nueva |
| **Ventana del visor** | El visor en una ventana emergente |
| **Sitio externo** | La dirección del recurso, en la misma pestaña |
| **Pestaña externa** | La dirección del recurso, en una pestaña nueva |
| **Ventana externa** | La dirección del recurso, en una ventana emergente |
| **Dentro del curso** | El recurso debajo de la actividad, en la página del curso |

**Ventana del visor** y **Ventana externa** usan **Ancho de la ventana emergente (px)** y **Alto de la ventana emergente (px)**.

## Vista del visor

La vista del visor se aplica a la página de Smart URL y a la pestaña y la ventana del visor.

| Opción | Muestra |
|---|---|
| **Automático** | Medios, imágenes y PDF incrustados; un botón para el resto de páginas web |
| **Incrustado** | Todo incrustado, también las páginas web |
| **Portada con botón** | La portada; el recurso se carga al seleccionarla |
| **Enlace externo** | Solo un botón que abre el recurso |
| **Ventana de diálogo** | El recurso en un diálogo |

> [!NOTE]
> Muchos sitios no permiten mostrarse dentro de un marco. Con **Incrustado**, esas páginas salen en blanco.

Las imágenes, los PDF y los archivos de audio y vídeo usan los reproductores del navegador. Los enlaces de YouTube se incrustan con privacidad mejorada, los de `vimeo.com` usan el reproductor multimedia de Moodle y las [extensiones de reproductor](page:guides/administrators/extensions) añaden los suyos.

## Origen de la portada

| Opción | Imagen |
|---|---|
| **Automática** | La imagen subida, si no la de la URL, si no la del proveedor |
| **Imagen subida** | Una imagen subida en la actividad |
| **URL de imagen** | La dirección de una imagen |
| **Imagen del proveedor** | La miniatura del vídeo, por ejemplo la de YouTube |
| **Sin imagen** | Sin portada |
