---
title: Solución de problemas
summary: Problemas habituales y sus causas.
order: 90
---

| Problema | Causa y solución |
|---|---|
| Una página incrustada sale en blanco | El sitio no permite mostrarse en un marco. Use **Automático** o **Enlace externo** como vista del visor |
| Al guardar aparece **Detectado valor de parámetro no válido** | Un dato del recurso no encaja con el tipo de su campo. Vuelva atrás y corríjalo |
| El enlace se rechaza como dirección no válida | Tiene espacios, usuario y contraseña, o un protocolo distinto de HTTP o HTTPS |
| Una variable llega vacía | Está desactivada o eliminada, o el curso o el usuario no tienen ese valor |
| No se abre la ventana emergente | El navegador la ha bloqueado. Permita las ventanas emergentes o use una opción de pestaña |
| Parte del formulario es de solo lectura | A su rol le falta una [capacidad](page:reference/permissions), o una integración gestiona el enlace |
| Una tarjeta no tiene portada | El origen es **Sin imagen**, no se ha dado imagen o el proveedor no tiene miniatura (Vimeo no la ofrece) |
| No aparece **Elegir un recurso...** | No hay ningún catálogo activado o usted no puede editar el enlace |
| No se ofrece un tipo de campo | Su extensión está desactivada |
| Un campo no se ve en la página del curso | No es **Destacado**, él o su categoría están desactivados o la actividad elige sus propios campos |
| No se ve el título traducido | El idioma no tiene traducción |
| **Configuración** no está en el menú | Solo la ven los administradores del sitio |
| Se deniega un servicio web | Revise las [capacidades](page:reference/permissions), los usuarios autorizados del servicio y que los servicios web estén habilitados |

Comunique los problemas en el [gestor de incidencias](https://github.com/didactika/moodle-mod_smarturl/issues) indicando sus versiones de Moodle y PHP.
