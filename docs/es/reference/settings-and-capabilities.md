---
title: Ajustes y capacidades
summary: Los ajustes del sitio, las capacidades que dividen la edición de una actividad por áreas, y cómo funcionan la finalización, las copias de seguridad y la privacidad.
order: 10
---

## Ajustes

En **Administración del sitio > Extensiones > Módulos de actividad > Smart URL** encontrará los **Ajustes generales**, el [catálogo](page:guides/catalogue) (**Configuración**) y la página de [Extensiones](page:guides/extensions).

| Ajuste | Por defecto | Qué hace |
|---|---|---|
| **Usar iconos del tipo de archivo** | Activado | Muestra los iconos de Moodle de los tipos de archivo que reconoce, como PDF o audio, en lugar del icono de Smart URL. |
| **Vista en el curso** | Enlace | Valor preseleccionado en las actividades nuevas. |
| **Abrir en** | Automático | Valor preseleccionado en las actividades nuevas. |
| **Vista del visor** | Automático | Valor preseleccionado en las actividades nuevas. |
| **Origen de la portada** | Automática | Valor preseleccionado en las actividades nuevas. |
| **Ancho predeterminado de la ventana emergente (px)** | 1200 | Ancho de **Ventana del visor** y **Ventana externa** en las actividades nuevas. |
| **Alto predeterminado de la ventana emergente (px)** | 800 | Alto de **Ventana del visor** y **Ventana externa** en las actividades nuevas. |

Estos valores solo se preseleccionan en las actividades nuevas: el profesor puede cambiarlos, y las actividades que ya existen conservan los suyos. Lo que hace cada opción se explica en [Cómo se ve y se abre un recurso](page:concepts/presentation).

<Screenshot src="asset:settings.webp" alt="Los ajustes generales de Smart URL, con los iconos del tipo de archivo, los valores de presentación y el tamaño de la ventana" caption="Los ajustes generales de Smart URL." url="/admin/settings.php?section=modsettingsmarturl" />

## Capacidades

La edición está dividida por áreas, de modo que se puede impedir que un rol, o una integración que gestiona la actividad, cambie solo una parte. Las partes del formulario cuya capacidad esté prohibida en la actividad se muestran en modo de solo lectura.

| Capacidad | Contexto | Roles por defecto | Permite |
|---|---|---|---|
| `mod/smarturl:view` | Actividad | Invitado, Usuario identificado, Estudiante, Profesor sin permiso de edición, Profesor, Gestor | Abrir una Smart URL |
| `mod/smarturl:addinstance` | Curso | Profesor, Gestor | Añadir una Smart URL |
| `mod/smarturl:editgeneral` | Actividad | Profesor, Gestor | Cambiar el título, la descripción y la portada |
| `mod/smarturl:editurl` | Actividad | Profesor, Gestor | Cambiar el enlace y sus variables de URL |
| `mod/smarturl:editdisplay` | Actividad | Profesor, Gestor | Cambiar cómo se abre y se muestra el recurso |
| `mod/smarturl:editmetadata` | Actividad | Profesor, Gestor | Cambiar los detalles del recurso |
| `mod/smarturl:editcompletion` | Actividad | Profesor, Gestor | Cambiar las condiciones de finalización |
| `mod/smarturl:editavailability` | Actividad | Profesor, Gestor | Cambiar las restricciones de acceso |
| `mod/smarturl:delete` | Actividad | Profesor, Gestor | Eliminar una Smart URL |
| `mod/smarturl:reorder` | Curso | Profesor, Gestor | Cambiar el orden de las Smart URL dentro de una sección |
| `mod/smarturl:movesection` | Curso | Profesor, Gestor | Mover una Smart URL a otra sección |
| `mod/smarturl:manageschema` | Sistema | Gestor | Gestionar las categorías, los campos del recurso y las variables de URL |
| `mod/smarturl:manageexternal` | Sistema | Gestor | Gestionar Smart URL mediante los servicios web |

Una integración que gestiona una actividad también puede bloquear campos del formulario mediante la función `coursemodule_standard_elements`: si `externalurl` está bloqueado, el enlace y sus variables de URL aparecen en modo de solo lectura.

## Finalización, copias de seguridad y privacidad

- **Finalización:** una Smart URL se marca como completada al verla, igual que la actividad URL. Las [extensiones de reglas de finalización](page:guides/extensions) añaden otras condiciones.
- **Copia de seguridad y restauración:** la copia de seguridad de una actividad incluye su enlace, su apariencia, sus traducciones, su portada y sus detalles, además de los datos de sus extensiones de reglas de finalización. Los detalles se guardan asociados a la clave de su campo. El catálogo del sitio no se incluye en la copia: para restaurar en otro sitio, cree allí los campos y las variables con las mismas claves.
- **Privacidad:** Smart URL no almacena datos personales. Implementa la API de privacidad de Moodle y declara los datos del usuario que las [variables de URL](page:concepts/url-variables) envían a sitios externos.
