---
title: Solución de problemas
summary: Problemas habituales y sus causas.
order: 90
---

| Problema | Posible causa |
|---|---|
| Una página web incrustada aparece en blanco | El sitio no permite que se le incruste. Use **Automático** o **Enlace externo** como vista del visor, o ábrala en el sitio externo |
| Una variable llega vacía al sitio | La variable está desactivada o se ha eliminado, o el curso o el usuario no tienen ese dato, por ejemplo un número de identificación o un campo del perfil vacío |
| No se abre la ventana del visor o la ventana externa | El navegador ha bloqueado la ventana emergente. Permita las ventanas emergentes del sitio o elija **Pestaña del visor** o **Pestaña externa** |
| No se puede editar el enlace o los detalles | Las capacidades `mod/smarturl:editurl` o `mod/smarturl:editmetadata` están prohibidas en la actividad, o una integración ha bloqueado `externalurl` |
| Un vídeo de YouTube o Vimeo no tiene portada | El origen de la portada no es **Automática** ni **Imagen del proveedor**, o el proveedor no ofrece miniatura para ese vídeo |
| No aparece **Elegir un recurso...** debajo del enlace | No hay ningún catálogo de recursos activado, o usted no tiene permiso para editar el enlace |
| Falta un tipo en **Tipo de campo** | La extensión de tipo de metadatos que lo añade está desactivada |
| Una extensión no tiene botón de ajustes | La extensión no tiene ajustes propios |
| Un campo no aparece en la página del curso | Su prioridad de visualización no es **Destacado**, el campo o su categoría están desactivados, o la actividad usa su propia selección de campos |
| No se muestra el título traducido | No hay traducción para el idioma de esa persona, o el título traducido está vacío |
| El servicio web devuelve acceso denegado | El usuario necesita la capacidad `mod/smarturl:manageexternal` y estar autorizado en **Smart URL External API**, que solo admite a los usuarios autorizados |

Para informar de un error o proponer una mejora, abra una [incidencia](https://github.com/didactika/moodle-mod_smarturl/issues) indicando sus versiones de Moodle y PHP, la configuración de la actividad y lo que esperaba que ocurriera.
