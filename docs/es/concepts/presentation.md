---
title: Cómo se ve y se abre un recurso
summary: Las cuatro opciones de la sección Apariencia (vista en el curso, dónde se abre el recurso, vista del visor y portada) y cómo se combinan.
order: 10
---

La sección **Apariencia** de una Smart URL tiene cuatro opciones independientes. Cualquier vista en el curso se puede combinar con cualquier forma de abrirse, y la vista del visor solo se aplica cuando el recurso se abre dentro de Smart URL. Las actividades nuevas toman los valores por defecto del sitio (consulte [Ajustes y capacidades](page:reference/settings-and-capabilities)).

| Opción | Qué decide | Valores |
|---|---|---|
| **Vista en el curso** | Cómo aparece la actividad en la página del curso | Enlace, Tarjeta, Solo imagen |
| **Abrir en** | Qué ocurre al seleccionar la actividad | Automático, Página de la actividad, Pestaña del visor, Ventana del visor, Sitio externo, Pestaña externa, Ventana externa, Dentro del curso |
| **Vista del visor** | Cómo se muestra el recurso en la página de Smart URL | Automático, Incrustado, Portada con botón, Enlace externo, Ventana de diálogo |
| **Origen de la portada** | Qué imagen usan la tarjeta y el visor | Automática, Imagen subida, URL de imagen, Imagen del proveedor, Sin imagen |

## Vista en el curso

- **Enlace** se ve como cualquier actividad de Moodle, con su icono y su nombre. Debajo aparecen la descripción, si **Mostrar descripción en la página del curso** está activado, y hasta tres detalles del recurso como insignias. Si hay más, una última insignia indica cuántos faltan y, al seleccionarla, los muestra todos en una ventana de diálogo.
- **Tarjeta** muestra la portada junto con el nombre, el icono y los detalles.
- **Solo imagen** muestra únicamente la portada, sin nombre ni icono.

Las tarjetas y las imágenes tienen además un **Ancho de la tarjeta en la página del curso**, que puede ser el 100, 75, 66, 50, 33 o 25 % del espacio disponible. En pantallas estrechas ocupan siempre todo el ancho. También tienen una **Proporción de la imagen**: **Imagen original** respeta la forma de la imagen, y 2:1 (la opción por defecto), 16:9, 4:3, 1:1 y 21:9 la recortan a esa proporción. Una tarjeta puede ocultar el título o el icono. Las tarjetas y las imágenes pueden mostrar un botón de reproducción sobre la portada de los audios y los vídeos.

En todas las vistas, la descripción depende solo de **Mostrar descripción en la página del curso**, el ajuste estándar de Moodle.

## Abrir en

| Opción | Qué abre |
|---|---|
| **Automático** | La página de la actividad si el recurso se puede mostrar en ella; si no, el sitio externo. |
| **Página de la actividad** | La página de Smart URL dentro del curso, con la navegación del curso. |
| **Pestaña del visor** | El visor de Smart URL en una pestaña nueva, sin la navegación del curso. |
| **Ventana del visor** | El visor de Smart URL en una ventana emergente. |
| **Sitio externo** | La dirección del recurso en la misma pestaña, en lugar de la página del curso. |
| **Pestaña externa** | La dirección del recurso en una pestaña nueva. |
| **Ventana externa** | La dirección del recurso en una ventana emergente. |
| **Dentro del curso** | El recurso desplegado bajo la actividad, en la propia página del curso. |

El tamaño de **Ventana del visor** y **Ventana externa** se fija en **Ancho de la ventana emergente (px)** y **Alto de la ventana emergente (px)**. Por defecto, toman el tamaño configurado en el sitio.

## Vista del visor

La vista del visor decide cómo se muestra el recurso en la página de Smart URL y en la pestaña o ventana del visor. No se aplica cuando **Abrir en** lleva al sitio externo.

| Opción | Qué muestra |
|---|---|
| **Automático** | Incrusta los vídeos, los audios, las imágenes y los PDF, y muestra un botón para las demás páginas web. |
| **Incrustado** | Lo incrusta todo, incluidas las páginas web. |
| **Portada con botón** | La portada. El recurso se carga al seleccionarla. |
| **Enlace externo** | Solo un botón que abre el recurso. |
| **Ventana de diálogo** | El recurso, dentro de una ventana de diálogo. |

> [!NOTE]
> **Incrustado** carga cualquier recurso en un marco, pero muchos sitios no permiten que se los incruste y el marco queda en blanco. **Automático** es la opción segura: incrusta lo que siempre se puede incrustar y enlaza lo demás.

Lo que se puede incrustar depende de la dirección. Las imágenes, los PDF y los archivos de audio y vídeo se muestran con los reproductores del navegador. Los enlaces de YouTube se incrustan en modo de privacidad mejorada. Vimeo y los demás servicios que reconoce algún reproductor multimedia de Moodle usan ese reproductor, y las [extensiones de reproductor](page:guides/extensions) añaden otros. Un recurso que no se puede incrustar siempre se puede abrir en su sitio de origen.

## Origen de la portada

| Opción | Qué imagen usa |
|---|---|
| **Automática** | La imagen subida. Si no hay, la URL de imagen y, si tampoco hay, la imagen del proveedor. |
| **Imagen subida** | Una imagen subida a la actividad. |
| **URL de imagen** | Una imagen indicada por su dirección. |
| **Imagen del proveedor** | La miniatura que ofrece el proveedor, por ejemplo la de un vídeo de YouTube. |
| **Sin imagen** | Ninguna. |

## Detalles del recurso en el curso y en el visor

Cada actividad elige también qué [detalles del recurso](page:guides/resource-details) se muestran en la página del curso y en el visor: los que fija el sitio, ninguno o una lista de campos, en el orden que usted indique.
