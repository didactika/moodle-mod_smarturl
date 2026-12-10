---
title: Cómo se ve y se abre un recurso
summary: Las cuatro opciones de la sección Apariencia (vista en el curso, dónde se abre el recurso, vista del visor y portada) y cómo se combinan.
order: 10
---

La sección **Apariencia** de una Smart URL tiene cuatro opciones independientes: cualquier vista en el curso funciona con cualquier forma de abrirse, y la vista del visor solo cuenta cuando el recurso se abre dentro de Smart URL. Las actividades nuevas parten de los valores por defecto del sitio (consulte [Ajustes y capacidades](page:reference/settings-and-capabilities)).

| Opción | Qué decide | Valores |
|---|---|---|
| **Vista en el curso** | Cómo aparece la actividad en la página del curso | Enlace, Tarjeta, Solo imagen |
| **Abrir en** | Qué pasa al seleccionarla | Automático, Página de la actividad, Pestaña del visor, Ventana del visor, Sitio externo, Pestaña externa, Ventana externa, Dentro del curso |
| **Vista del visor** | Cómo muestra el recurso la página de Smart URL | Automático, Incrustado, Portada con botón, Enlace externo, Ventana de diálogo |
| **Origen de la portada** | Qué imagen usan la tarjeta y el visor | Automática, Imagen subida, URL de imagen, Imagen del proveedor, Sin imagen |

## Vista en el curso

- **Enlace** tiene el mismo aspecto que cualquier actividad de Moodle: icono y nombre. Debajo aparecen la descripción, si **Mostrar descripción en la página del curso** está activado, y hasta tres detalles del recurso en forma de insignias; si hay más, una insignia indica cuántos faltan y, al seleccionarla, los muestra todos en una ventana de diálogo.
- **Tarjeta** muestra la portada junto con el nombre, el icono y los detalles.
- **Solo imagen** muestra únicamente la portada, sin nombre ni icono.

Las tarjetas y las imágenes tienen además un **Ancho de la tarjeta en la página del curso** (el 100, 75, 66, 50, 33 o 25 % del espacio disponible; en pantallas estrechas ocupan todo el ancho) y una **Proporción de la imagen**: **Imagen original** respeta la forma de la imagen, mientras que 2:1 (la opción por defecto), 16:9, 4:3, 1:1 y 21:9 la recortan para ajustarla a esa proporción. Una tarjeta puede ocultar el título o el icono, y tanto las tarjetas como las imágenes pueden mostrar un botón de reproducción sobre la portada de audios y vídeos.

La descripción se controla, en todas las vistas, solo con **Mostrar descripción en la página del curso**, el ajuste estándar de Moodle.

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

El tamaño de **Ventana del visor** y de **Ventana externa** se define en **Ancho de la ventana emergente (px)** y **Alto de la ventana emergente (px)**, que de entrada toman el tamaño configurado para el sitio.

## Vista del visor

La vista del visor determina cómo muestran el recurso la página de Smart URL y la pestaña o ventana del visor. No se aplica cuando **Abrir en** lleva al sitio externo.

| Opción | Qué muestra |
|---|---|
| **Automático** | Incrusta los vídeos, los audios, las imágenes y los PDF, y muestra un botón para el resto de páginas web. |
| **Incrustado** | Lo incrusta todo, incluidas las páginas web. |
| **Portada con botón** | La portada; el recurso se carga al seleccionarla. |
| **Enlace externo** | Solo un botón que abre el recurso. |
| **Ventana de diálogo** | El recurso, dentro de una ventana de diálogo. |

> [!NOTE]
> **Incrustado** mete todos los recursos en un marco, pero muchos sitios no permiten que se les incruste y el marco queda en blanco. **Automático** es la opción segura: incrusta lo que siempre se puede incrustar y enlaza lo demás.

Lo que se puede incrustar depende de la dirección: las imágenes, los PDF y los archivos de audio y vídeo se muestran con los reproductores del navegador; los enlaces de YouTube se convierten en vídeos incrustados en modo de privacidad mejorada; Vimeo y el resto de servicios que reconoce algún reproductor multimedia de Moodle usan ese reproductor; y las [extensiones de reproductor](page:guides/extensions) añaden los suyos. Un recurso que no se puede incrustar siempre se puede abrir en su sitio de origen.

## Origen de la portada

| Opción | Qué imagen usa |
|---|---|
| **Automática** | La imagen subida; si no la hay, la URL de imagen; y si tampoco, la imagen del proveedor. |
| **Imagen subida** | Una imagen subida a la actividad. |
| **URL de imagen** | Una imagen indicada por su dirección. |
| **Imagen del proveedor** | La miniatura que ofrece el proveedor, por ejemplo la de un vídeo de YouTube. |
| **Sin imagen** | Ninguna. |

## Detalles del recurso en el curso y en el visor

Cada actividad decide también qué [detalles del recurso](page:guides/resource-details) se muestran en la página del curso y cuáles en el visor: los que fija el sitio, ninguno o una lista de campos en el orden que se indique.
