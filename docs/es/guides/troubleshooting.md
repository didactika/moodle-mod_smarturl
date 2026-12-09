---
title: Solución de problemas
summary: Los problemas habituales y lo que los causa.
order: 90
---

| Problema | Posible causa |
|---|---|
| Una página web incrustada aparece en blanco | El sitio no permite que se le enmarque. Use **Automático** o **Enlace externo** como vista del visor, o ábrala en el sitio externo |
| Una variable llega vacía al sitio | La variable está desactivada o se eliminó, o el curso o el usuario no tienen valor para ella, como un número de identificación o un campo del perfil vacíos |
| La ventana del visor o la ventana externa no se abren | El navegador bloqueó la ventana emergente. Permita las ventanas emergentes del sitio, o elija **Pestaña del visor** o **Pestaña externa** |
| No se pueden editar el enlace o los detalles | `mod/smarturl:editurl` o `mod/smarturl:editmetadata` están prohibidas en la actividad, o una integración congeló `externalurl` |
| Un recurso de YouTube o Vimeo no tiene portada | El origen de la portada no es **Automática** ni **Imagen del proveedor**, o el proveedor no tiene miniatura para él |
| **Elegir un recurso...** no aparece bajo el enlace | No hay ningún catálogo de recursos activado, o usted no puede editar el enlace |
| Un tipo de campo no aparece en **Tipo de campo** | Su extensión de tipo de metadatos está desactivada |
| Una extensión no tiene botón de ajustes | La extensión no tiene ajustes propios |
| Un campo no aparece en la página del curso | Su prioridad de visualización no es **Destacado**, está desactivado o lo está su categoría, o la actividad elige sus propios campos |
| No se muestra el título traducido | El idioma de la persona no tiene traducción, o el título traducido está vacío |
| Se deniega el servicio web | El usuario necesita `mod/smarturl:manageexternal` y estar autorizado en **Smart URL External API**, que está restringido a los usuarios que enumera |

Para informar de un error o pedir una función, abra una [incidencia](https://github.com/didactika/moodle-mod_smarturl/issues) con sus versiones de Moodle y de PHP, los ajustes de la actividad y lo que esperaba que ocurriera.
