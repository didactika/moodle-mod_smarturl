---
title: Cómo se ve y se abre un recurso
summary: Las cuatro elecciones de la sección Apariencia, la vista en el curso, dónde se abre el recurso, la vista del visor y la portada, y cómo se combinan.
order: 10
---

La sección **Apariencia** de una Smart URL hace cuatro elecciones. Son independientes: cualquier vista en el curso funciona con cualquier forma de abrirse, y la vista del visor solo importa cuando el recurso se abre en Smart URL. Una actividad nueva empieza con los valores por defecto del sitio (consulte [Ajustes y capacidades](page:reference/settings-and-capabilities)).

| Elección | Decide | Opciones |
|---|---|---|
| **Vista en el curso** | Cómo se ve la actividad en la página del curso | Enlace, Tarjeta, Solo imagen |
| **Abrir en** | Qué ocurre al seleccionarla | Automático, Página de la actividad, Pestaña del visor, Ventana del visor, Sitio externo, Pestaña externa, Ventana externa, Dentro del curso |
| **Vista del visor** | Cómo muestra el recurso la página de Smart URL | Automático, Incrustado, Portada con botón, Enlace externo, Ventana de diálogo |
| **Origen de la portada** | La imagen de la tarjeta y del visor | Automática, Imagen subida, URL de imagen, Imagen del proveedor, Sin imagen |

## Vista en el curso

- **Enlace** se ve exactamente como cualquier actividad de Moodle: su icono y su nombre. Debajo van la descripción, cuando **Mostrar descripción en la página del curso** está activado, y hasta tres detalles del recurso como insignias, con una insignia que cuenta el resto y los abre todos en una ventana de diálogo.
- **Tarjeta** muestra la portada con el nombre, el icono y los detalles.
- **Solo imagen** muestra solo la portada, sin el nombre ni el icono.

Las tarjetas y las imágenes tienen un **Ancho de la tarjeta en la página del curso** (100, 75, 66, 50, 33 o 25 % de la actividad; en una pantalla estrecha ocupan todo el ancho) y una **Proporción de la imagen**: **Imagen original** conserva la forma de la imagen, y 2:1 (por defecto), 16:9, 4:3, 1:1 y 21:9 la recortan para llenar esa forma. Una tarjeta también puede ocultar su título o su icono, y una tarjeta o una imagen pueden mostrar un botón de reproducción sobre la portada de audios y vídeos.

**Mostrar descripción en la página del curso**, el ajuste estándar de Moodle, es el único control de la descripción en todas las vistas.

## Abrir en

| Opción | Abre |
|---|---|
| **Automático** | La página de la actividad si el recurso se puede mostrar en ella, y el sitio externo si no. |
| **Página de la actividad** | La página de Smart URL dentro del curso, con la navegación del curso. |
| **Pestaña del visor** | El visor de Smart URL, sin la navegación del curso, en una pestaña nueva. |
| **Ventana del visor** | El visor de Smart URL en una ventana emergente. |
| **Sitio externo** | La dirección del recurso en la misma pestaña, en lugar de la página del curso. |
| **Pestaña externa** | La dirección del recurso en una pestaña nueva. |
| **Ventana externa** | La dirección del recurso en una ventana emergente. |
| **Dentro del curso** | El recurso debajo de la actividad, en la página del curso. |

El tamaño de **Ventana del visor** y **Ventana externa** se fija en **Ancho de la ventana emergente (px)** y **Alto de la ventana emergente (px)**, que empiezan con el tamaño que fija el sitio.

## Vista del visor

La vista del visor es cómo muestran el recurso la página de Smart URL y la pestaña o la ventana del visor. No se usa cuando **Abrir en** lleva al sitio externo.

| Opción | Muestra |
|---|---|
| **Automático** | Incrusta los medios, las imágenes y los PDF, y da un botón para las demás páginas web. |
| **Incrustado** | Lo incrusta todo, también las páginas web. |
| **Portada con botón** | La portada; el recurso se carga al seleccionarla. |
| **Enlace externo** | Solo un botón que abre el recurso. |
| **Ventana de diálogo** | El recurso se abre en una ventana de diálogo. |

> [!NOTE]
> **Incrustado** enmarca todos los recursos, y muchos sitios no permiten que se los enmarque: el marco queda entonces en blanco. **Automático** incrusta lo que siempre se puede incrustar y enlaza el resto, que es la opción segura.

Lo que se puede incrustar depende de la dirección: las imágenes, los PDF y los archivos de audio y vídeo se muestran con los reproductores del navegador; los enlaces de YouTube se convierten en vídeos incrustados con privacidad mejorada; Vimeo y los demás medios que reconoce un reproductor multimedia de Moodle usan ese reproductor; y las [extensiones de reproductor](page:guides/extensions) añaden los suyos. Un recurso que no se puede incrustar siempre se puede abrir en su destino.

## Origen de la portada

| Opción | Imagen |
|---|---|
| **Automática** | La imagen subida, después la URL de imagen y después la imagen del proveedor. |
| **Imagen subida** | Una imagen subida en la actividad. |
| **URL de imagen** | La dirección de una imagen. |
| **Imagen del proveedor** | La miniatura del vídeo, por ejemplo de YouTube. |
| **Sin imagen** | Sin portada. |

## Detalles del recurso en el curso y en el visor

Cada actividad elige también qué [detalles del recurso](page:guides/resource-details) se muestran en la página del curso y cuáles en el visor: los del sitio, ninguno o una lista de campos en el orden dado.
