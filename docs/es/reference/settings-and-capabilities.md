---
title: Ajustes y capacidades
summary: Los ajustes del sitio, las capacidades que dividen por áreas la edición de una actividad, y lo que hacen la finalización, las copias de seguridad y la privacidad.
order: 10
---

## Ajustes

**Administración del sitio > Extensiones > Módulos de actividad > Smart URL** contiene los **Ajustes generales**, el [catálogo](page:guides/catalogue) (**Configuración**) y la página de [Extensiones](page:guides/extensions).

| Ajuste | Por defecto | Qué hace |
|---|---|---|
| **Usar iconos del tipo de archivo** | Activado | Muestra los iconos de Moodle para los tipos de archivo que reconoce, como PDF o audio, en lugar del icono de Smart URL. |
| **Vista en el curso** | Enlace | Preseleccionado en las actividades nuevas. |
| **Abrir en** | Automático | Preseleccionado en las actividades nuevas. |
| **Vista del visor** | Automático | Preseleccionado en las actividades nuevas. |
| **Origen de la portada** | Automática | Preseleccionado en las actividades nuevas. |
| **Ancho predeterminado de la ventana emergente (px)** | 1200 | Ancho de **Ventana del visor** y **Ventana externa** en las actividades nuevas. |
| **Alto predeterminado de la ventana emergente (px)** | 800 | Alto de **Ventana del visor** y **Ventana externa** en las actividades nuevas. |

Los valores por defecto solo se preseleccionan en las actividades nuevas: el profesor puede cambiarlos, y las actividades existentes conservan los suyos. Lo que hace cada opción está en [Cómo se ve y se abre un recurso](page:concepts/presentation).

<Screenshot src="asset:settings.webp" alt="Los ajustes generales de Smart URL, con los iconos del tipo de archivo, los valores de presentación y el tamaño de la ventana" caption="Los ajustes generales de Smart URL." url="/admin/settings.php?section=modsettingsmarturl" />

## Capacidades

La edición está dividida por áreas, así que a un rol, o a una integración que gestiona una actividad, se le puede impedir cambiar solo una parte. Una parte del formulario cuya capacidad está prohibida en la actividad se muestra de solo lectura.

| Capacidad | Contexto | Por defecto la tienen | Permite |
|---|---|---|---|
| `mod/smarturl:view` | Actividad | Invitado, Usuario identificado, Estudiante, Profesores, Gestor | Abrir una Smart URL |
| `mod/smarturl:addinstance` | Curso | Profesor, Gestor | Añadir una Smart URL |
| `mod/smarturl:editgeneral` | Actividad | Profesor, Gestor | Cambiar el título, la descripción y la portada |
| `mod/smarturl:editurl` | Actividad | Profesor, Gestor | Cambiar el enlace y sus variables de URL |
| `mod/smarturl:editdisplay` | Actividad | Profesor, Gestor | Cambiar cómo se abre y se muestra el recurso |
| `mod/smarturl:editmetadata` | Actividad | Profesor, Gestor | Cambiar los detalles del recurso |
| `mod/smarturl:editcompletion` | Actividad | Profesor, Gestor | Cambiar las condiciones de finalización |
| `mod/smarturl:editavailability` | Actividad | Profesor, Gestor | Cambiar las restricciones de acceso |
| `mod/smarturl:delete` | Actividad | Profesor, Gestor | Eliminar una Smart URL |
| `mod/smarturl:reorder` | Curso | Profesor, Gestor | Reordenar las Smart URL dentro de una sección |
| `mod/smarturl:movesection` | Curso | Profesor, Gestor | Mover Smart URL a otra sección |
| `mod/smarturl:manageschema` | Sistema | Gestor | Gestionar las categorías, los campos del recurso y las variables de URL |
| `mod/smarturl:manageexternal` | Sistema | Gestor | Gestionar Smart URL mediante los servicios web |

Una integración que gestiona una actividad también puede congelar campos del formulario desde la función `coursemodule_standard_elements`: cuando `externalurl` está congelado, el enlace y sus variables de URL se muestran de solo lectura.

## Finalización, copias de seguridad y privacidad

- **Finalización:** una Smart URL se completa al verla, como la actividad URL. Las [extensiones de reglas de finalización](page:guides/extensions) añaden sus propias condiciones.
- **Copia de seguridad y restauración:** el enlace, la apariencia, las traducciones, la portada y los detalles del recurso de una actividad van con su copia de seguridad, junto con los datos de sus extensiones de reglas de finalización. Los detalles se guardan por la clave de su campo. El catálogo del sitio no forma parte de la copia: para restaurar en otro sitio, defina allí los campos y las variables con las mismas claves.
- **Privacidad:** Smart URL no guarda datos personales. Implementa la API de privacidad y declara los datos del usuario que las [variables de URL](page:concepts/url-variables) envían a sitios externos.
