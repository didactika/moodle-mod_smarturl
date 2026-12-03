<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Spanish language strings for mod_smarturl.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['adminconfiglink'] = 'Configuración';
$string['adminconfigsubtitle'] = 'Gestiona las categorías, los campos y las variables de URL del sitio.';
$string['adminconfigtitle'] = 'Configuración de Smart URL';
$string['appearance'] = 'Apariencia';
$string['archivecategoryfields'] = 'Conservar los campos inactivos';
$string['aspectratio'] = 'Proporción del marco';
$string['aspectratio_help'] = 'Determina la forma del marco del contenido incrustado.';
$string['cataloguechoose'] = 'Elegir un recurso...';
$string['catalogueerror'] = 'No se pudieron cargar los recursos de este catálogo.';
$string['cataloguelist'] = 'Catálogos';
$string['cataloguenomatch'] = 'Ningún recurso coincide con la búsqueda.';
$string['cataloguenone'] = 'Este catálogo no tiene recursos para este curso.';
$string['catalogueresource'] = 'Elegir un recurso';
$string['catalogueresource_help'] = 'Elige un recurso de los catálogos instalados en Smart URL en lugar de escribir su enlace. Se copian en este formulario su enlace, y su título si el título está vacío; la Smart URL no queda vinculada al recurso.';
$string['cataloguesearch'] = 'Buscar recursos';
$string['categories'] = 'Categorías';
$string['category'] = 'Categoría';
$string['categorysort'] = 'Orden de aparición';
$string['choose'] = 'Elige un campo';
$string['clearfilters'] = 'Quitar filtros';
$string['closepreview'] = 'Cerrar';
$string['confirmdelete'] = '¿Eliminar la definición «{$a}»? Puedes desactivarla para conservar su configuración.';
$string['constantvalue'] = 'Valor fijo';
$string['course_card'] = 'Tarjeta';
$string['course_image'] = 'Solo imagen';
$string['course_link'] = 'Enlace';
$string['courseappearance'] = 'Vista en el curso';
$string['coursefieldsmode'] = 'Detalles en el curso';
$string['coverratio_original'] = 'Imagen original';
$string['createcategory'] = 'Añadir categoría';
$string['datatype'] = 'Tipo de campo';
$string['datatype_badge'] = 'Insignia';
$string['datatype_boolean'] = 'Sí o no';
$string['datatype_date'] = 'Fecha';
$string['datatype_duration'] = 'Duración';
$string['datatype_json'] = 'Datos estructurados';
$string['datatype_list'] = 'Lista';
$string['datatype_multiline'] = 'Texto largo';
$string['datatype_number'] = 'Número';
$string['datatype_tags'] = 'Etiquetas';
$string['datatype_text'] = 'Texto';
$string['datatype_url'] = 'Dirección web';
$string['defaultappearance'] = 'Valores de presentación';
$string['defaultappearance_desc'] = 'Preseleccionados en las actividades nuevas. El profesor puede cambiarlos y las actividades existentes conservan sus valores.';
$string['defaultcategory'] = 'General';
$string['defaultpopupheight'] = 'Alto predeterminado de la ventana emergente (px)';
$string['defaultpopupwidth'] = 'Ancho predeterminado de la ventana emergente (px)';
$string['defaultqueryparam'] = 'Parámetro sugerido';
$string['defaultwindowsize'] = 'Tamaño de la ventana';
$string['defaultwindowsize_desc'] = 'Se usa con **Ventana del visor** y **Ventana externa**.';
$string['deferred_preview'] = 'El recurso se carga cuando alguien lo abre.';
$string['delete_fields'] = 'Se conservan los valores. Los de los campos ocultos siguen ocultos.';
$string['delete_variables'] = 'Los enlaces que usan esta variable dejarán de recibir su valor.';
$string['deletecategoryheading'] = '¿Eliminar {$a}?';
$string['deletecategoryinfo'] = 'Esta categoría contiene {$a} campos. Elige qué hacer con ellos.';
$string['deliveryretired'] = 'Este modo ya no está disponible. Pide a un editor que actualice la actividad.';
$string['deliveryretired_edit'] = 'Esta actividad usaba la entrega desde el servidor, que ya no está disponible. Guarda la actividad para publicarla de nuevo: el recurso se cargará cuando alguien lo abra.';
$string['disabled'] = 'Desactivado';
$string['displaymode'] = 'Abrir como';
$string['duplicateschemaitem'] = 'Este nombre ya está en uso.';
$string['durationseconds'] = 'Duración (segundos)';
$string['durationseconds_help'] = 'Duración en segundos, si corresponde al recurso.';
$string['dynamicparams'] = 'Variables de URL';
$string['dynamicparams_help'] = 'Inserta una variable en el enlace o envía un valor como parámetro.';
$string['emptycategories'] = 'Aún no hay categorías';
$string['emptycategories_text'] = 'Las categorías agrupan los campos del recurso en el formulario de la actividad y en la página del recurso.';
$string['emptyfields'] = 'Aún no hay campos del recurso';
$string['emptyfields_text'] = 'Los campos describen cada recurso, como su autor o su nivel.';
$string['emptyresults'] = 'No hay resultados';
$string['emptyresults_text'] = 'Prueba con otras palabras o quita los filtros.';
$string['emptyvariables'] = 'Aún no hay variables de URL';
$string['emptyvariables_text'] = 'Las variables añaden datos del curso, del usuario o del sitio a los enlaces de las actividades.';
$string['enabled'] = 'Activado';
$string['enableextension'] = 'Activar {$a}';
$string['eventresourcemoved'] = 'Recurso de Smart URL movido';
$string['eventresourceopened'] = 'Recurso de Smart URL abierto';
$string['eventsectionreordered'] = 'Sección de Smart URL reordenada';
$string['extensionsettings'] = 'Ajustes de {$a}';
$string['externalurl'] = 'Enlace';
$string['externalurl_help'] = 'Introduce la dirección del recurso. Puedes insertar variables o añadir parámetros de URL más abajo.';
$string['fieldmode_default'] = 'Usar valores por defecto';
$string['fieldmode_none'] = 'Ocultar detalles';
$string['fieldmode_select'] = 'Elegir campos';
$string['fieldselection'] = 'Campos en orden de aparición';
$string['fieldselection_help'] = 'Escribe las claves de los campos separadas por comas y en el orden en que quieres que aparezcan.';
$string['fieldsmode'] = 'Vista de metadatos';
$string['fieldsmode_help'] = 'Muestra los campos predeterminados, oculta los detalles o elige qué campos estarán disponibles.';
$string['filterable'] = 'Filtrable';
$string['groupname'] = 'Categoría';
$string['invalidmetadata'] = 'Introduce un valor válido para el tipo de campo {$a}.';
$string['invalidplugin'] = 'Esta extensión de Smart URL no está instalada.';
$string['invalidurl'] = 'Escribe una dirección web válida (por ejemplo, https://example.org/...).';
$string['launch_activity'] = 'Página de la actividad';
$string['launch_auto'] = 'Automático';
$string['launch_external'] = 'Sitio externo';
$string['launch_externaltab'] = 'Pestaña externa';
$string['launch_externalwindow'] = 'Ventana externa';
$string['launch_inline'] = 'Dentro del curso';
$string['launch_viewertab'] = 'Pestaña del visor';
$string['launch_viewerwindow'] = 'Ventana del visor';
$string['launchiframe'] = 'Ver el recurso';
$string['launchmodal'] = 'Abrir la vista previa';
$string['launchpopup'] = 'Abrir en una ventana emergente';
$string['manageplugins'] = 'Extensiones de Smart URL';
$string['manageplugins_help'] = 'Activa o desactiva las extensiones instaladas y abre sus ajustes.';
$string['managepluginslink'] = 'Extensiones';
$string['meta_addmore'] = 'Añadir campo';
$string['meta_customkey'] = 'Campo personalizado';
$string['meta_value'] = 'Valor';
$string['metadataheading'] = 'Detalles del recurso';
$string['metadatasection'] = 'Detalles del recurso';
$string['metadatasection_help'] = 'Añade datos como autor, idioma o formato. Elige dónde aparecen en Apariencia.';
$string['metadatatypes'] = 'Campos del recurso';
$string['modulename'] = 'Smart URL';
$string['modulename_help'] = 'Añade un enlace a una web, un vídeo, un audio o un documento. Elige cómo se abre y añade detalles del recurso.';
$string['modulenameplural'] = 'Smart URL';
$string['moredetails'] = 'Ver {$a} detalles más';
$string['morepages'] = 'Más ajustes de Smart URL';
$string['movecategoryfields'] = 'Mover los campos a';
$string['nav_audio'] = 'Audio';
$string['nav_image'] = 'Imagen';
$string['nav_video'] = 'Vídeo';
$string['newfield'] = 'Añadir campo';
$string['newvariable'] = 'Añadir variable';
$string['nopluginsinstalled'] = 'No hay extensiones de Smart URL instaladas.';
$string['nopluginsinstalled_text'] = 'Las extensiones son plugins de Moodle que se instalan dentro de Smart URL, como reproductores o tipos de metadatos.';
$string['nosmarturls'] = 'Aún no hay enlaces avanzados en este curso.';
$string['openactivity'] = 'Abrir recurso';
$string['openexternal'] = 'Abrir en el sitio externo';
$string['openresource'] = 'Abrir en otra pestaña';
$string['pagerange'] = '{$a->from}–{$a->to} de {$a->total}';
$string['pagerlabel'] = 'Filas por página';
$string['param_addmore'] = 'Añadir parámetro';
$string['param_choose'] = 'Elige una variable';
$string['param_preview'] = 'Vista previa del enlace';
$string['param_queryname'] = 'Nombre del parámetro';
$string['param_remove'] = 'Quitar fila';
$string['param_staticvalue'] = 'Valor fijo';
$string['paramdefs'] = 'Variables de URL';
$string['pluginadministration'] = 'Administración de Smart URL';
$string['pluginname'] = 'Smart URL';
$string['popupheight'] = 'Alto de la ventana emergente (px)';
$string['popupwidth'] = 'Ancho de la ventana emergente (px)';
$string['poster_auto'] = 'Automática';
$string['poster_none'] = 'Sin imagen';
$string['poster_provider'] = 'Imagen del proveedor';
$string['poster_upload'] = 'Imagen subida';
$string['poster_url'] = 'URL de imagen';
$string['posterimage'] = 'Subir imagen';
$string['presentation_cardwidth'] = 'Ancho de la tarjeta en la página del curso';
$string['presentation_cardwidth_help'] = 'Parte del ancho de la actividad que ocupa la tarjeta o la imagen en la página del curso. En una pantalla estrecha ocupa todo el ancho.';
$string['presentation_course'] = 'Vista en el curso';
$string['presentation_course_desc'] = 'Cómo aparece la actividad en la página del curso.';
$string['presentation_course_help'] = 'Cómo aparece la actividad en la página del curso.

* **Enlace**: el enlace estándar de la actividad.
* **Tarjeta**: portada con los detalles debajo.
* **Solo imagen**: solo la portada, sin nombre ni icono.';
$string['presentation_coverratio'] = 'Proporción de la imagen';
$string['presentation_coverratio_help'] = 'Forma de la portada en la página del curso. **Imagen original** mantiene la forma de la imagen; las demás proporciones recortan la imagen para llenar esa forma.';
$string['presentation_icon'] = 'Mostrar el icono';
$string['presentation_icon_help'] = 'Muestra el icono del tipo junto al título en el curso.';
$string['presentation_launch'] = 'Abrir en';
$string['presentation_launch_desc'] = 'Qué ocurre al seleccionar la actividad.';
$string['presentation_launch_help'] = 'Qué ocurre al seleccionar la actividad.

* **Automático**: la página de la actividad si puede mostrar el recurso; si no, el sitio externo.
* **Página de la actividad**: la página de Smart URL dentro del curso.
* **Pestaña del visor**: el visor de Smart URL, sin la navegación del curso, en una pestaña nueva del navegador.
* **Ventana del visor**: el visor de Smart URL en una ventana emergente.
* **Sitio externo**: la dirección del recurso en la misma pestaña, en lugar de la página del curso.
* **Pestaña externa**: la dirección del recurso en una pestaña nueva del navegador.
* **Ventana externa**: la dirección del recurso en una ventana emergente.
* **Dentro del curso**: debajo de la actividad en la página del curso.';
$string['presentation_play'] = 'Mostrar un botón de reproducción sobre la imagen';
$string['presentation_play_help'] = 'Muestra el botón de reproducción sobre la portada de audios y vídeos.';
$string['presentation_poster'] = 'Origen de la portada';
$string['presentation_poster_desc'] = 'Imagen de portada en la página del curso y en el visor.';
$string['presentation_poster_help'] = 'Imagen de portada.

* **Automática**: imagen subida, después URL de imagen, después imagen del proveedor.
* **Imagen subida** o **URL de imagen**: se indican en cada actividad.
* **Imagen del proveedor**: la miniatura del vídeo, por ejemplo de YouTube.
* **Sin imagen**: sin portada.

Las copias privadas y los recursos que se cargan cuando alguien los abre solo usan una imagen subida.';
$string['presentation_title'] = 'Mostrar el título';
$string['presentation_title_help'] = 'Muestra el título sobre la tarjeta en el curso.';
$string['presentation_viewer'] = 'Vista del visor';
$string['presentation_viewer_desc'] = 'Cómo muestra el recurso la página de Smart URL.';
$string['presentation_viewer_help'] = 'Cómo muestra el recurso la página de Smart URL.

* **Automático**: incrusta multimedia, imágenes y PDF; enlaza las demás páginas web.
* **Incrustado**: lo incrusta todo, también páginas web. Algunos sitios lo bloquean.
* **Portada con botón**: el recurso se carga al seleccionar la portada.
* **Enlace externo**: solo un botón para abrir el recurso.
* **Ventana de diálogo**: el recurso se abre en un diálogo.

No se usa cuando **Abrir en** va al sitio externo.';
$string['previewactivity'] = 'En la actividad';
$string['previewauxiliary'] = 'Visor auxiliar';
$string['previewcourse'] = 'En el curso';
$string['previewcurrentlanguage'] = 'Idioma actual';
$string['previewmobile'] = 'Vista móvil';
$string['previewpending'] = 'Preparando la vista previa…';
$string['previewresource'] = 'Vista previa';
$string['priority'] = 'Prioridad de visualización';
$string['privacy:metadata:externalresource'] = 'Cuando la dirección de un recurso usa variables de URL, la actividad envía datos del usuario que lo abre al sitio externo del recurso, en esa dirección. La actividad no los guarda.';
$string['privacy:metadata:externalresource:email'] = 'El correo electrónico del usuario.';
$string['privacy:metadata:externalresource:fullname'] = 'El nombre completo del usuario (nombre y apellidos).';
$string['privacy:metadata:externalresource:idnumber'] = 'El número de ID del usuario.';
$string['privacy:metadata:externalresource:lang'] = 'El idioma del usuario.';
$string['privacy:metadata:externalresource:profilefields'] = 'Los campos personalizados del perfil del usuario elegidos como variables.';
$string['privacy:metadata:externalresource:roles'] = 'Los nombres cortos de los roles del usuario en el curso.';
$string['privacy:metadata:externalresource:userid'] = 'El ID del usuario en el sitio.';
$string['privacy:metadata:externalresource:username'] = 'El nombre de usuario.';
$string['protectedmissing'] = 'Sube un archivo compatible para servir una copia privada.';
$string['resourceinformation'] = 'Información del recurso';
$string['schemaoptions'] = 'Opciones';
$string['searchable'] = 'Se puede buscar';
$string['settingscatalogue_help'] = 'Gestiona las categorías, los campos de metadatos y las variables de URL.';
$string['shortname'] = 'Clave';
$string['smarturl:addinstance'] = 'Añadir una actividad Smart URL';
$string['smarturl:delete'] = 'Eliminar actividades Smart URL';
$string['smarturl:editavailability'] = 'Editar las restricciones de acceso del curso';
$string['smarturl:editcompletion'] = 'Editar las condiciones de finalización';
$string['smarturl:editdisplay'] = 'Editar cómo se abre y se muestra el recurso';
$string['smarturl:editgeneral'] = 'Editar el título, la descripción y la imagen de portada';
$string['smarturl:editmetadata'] = 'Editar los campos del recurso';
$string['smarturl:editurl'] = 'Editar el enlace y sus variables';
$string['smarturl:manageexternal'] = 'Gestionar Smart URL mediante servicios web';
$string['smarturl:manageschema'] = 'Configurar los campos del recurso y las variables de enlace';
$string['smarturl:movesection'] = 'Mover Smart URL a otra sección';
$string['smarturl:reorder'] = 'Reordenar Smart URL dentro de una sección';
$string['smarturl:view'] = 'Ver la actividad Smart URL';
$string['smarturlname'] = 'Título';
$string['source_builtin'] = 'Datos de Moodle';
$string['source_course_custom_field'] = 'Campo personalizado del curso';
$string['source_static'] = 'Valor fijo';
$string['source_user_profile_field'] = 'Campo personalizado del perfil';
$string['sourcekey'] = 'Clave de origen o valor';
$string['sourcetype'] = 'Origen';
$string['subplugintype_smarturlcomp'] = 'Regla de finalización de Smart URL';
$string['subplugintype_smarturlcomp_plural'] = 'Reglas de finalización de Smart URL';
$string['subplugintype_smarturlmeta'] = 'Tipo de metadato de Smart URL';
$string['subplugintype_smarturlmeta_plural'] = 'Tipos de metadato de Smart URL';
$string['subplugintype_smarturlplayer'] = 'Reproductor de Smart URL';
$string['subplugintype_smarturlplayer_plural'] = 'Reproductores de Smart URL';
$string['subplugintype_smarturlsource'] = 'Catálogo de Smart URL';
$string['subplugintype_smarturlsource_plural'] = 'Catálogos de Smart URL';
$string['thumbnailurl'] = 'URL de la imagen';
$string['thumbnailurl_help'] = 'Introduce la dirección de la imagen si la portada usa una URL.';
$string['translate'] = 'Traducciones';
$string['translationdescription'] = 'Descripción traducida';
$string['translationhint'] = 'Deja un campo en blanco para usar el texto original.';
$string['translationlanguage'] = 'Idioma que quieres editar';
$string['translationtitle'] = 'Título traducido';
$string['usemimeicons'] = 'Usar iconos del tipo de archivo';
$string['usemimeicons_desc'] = 'Muestra iconos de Moodle para tipos reconocidos, como PDF o audio.';
$string['variable_cm_id'] = 'ID de la actividad';
$string['variable_course_category'] = 'ID de la categoría del curso';
$string['variable_course_format'] = 'Formato del curso';
$string['variable_course_fullname'] = 'Nombre completo del curso';
$string['variable_course_id'] = 'ID del curso';
$string['variable_course_idnumber'] = 'Número de identificación del curso';
$string['variable_course_lang'] = 'Idioma del curso';
$string['variable_course_shortname'] = 'Nombre corto del curso';
$string['variable_site_shortname'] = 'Nombre corto del campus';
$string['variable_site_url'] = 'Dirección del campus';
$string['variable_user_email'] = 'Correo del usuario';
$string['variable_user_firstname'] = 'Nombre';
$string['variable_user_id'] = 'ID del usuario';
$string['variable_user_idnumber'] = 'Número de identificación del usuario';
$string['variable_user_lang'] = 'Idioma del usuario';
$string['variable_user_lastname'] = 'Apellidos';
$string['variable_user_roles'] = 'Roles del usuario';
$string['variable_user_username'] = 'Nombre de usuario';
$string['viewer_auto'] = 'Automático';
$string['viewer_embed'] = 'Incrustado';
$string['viewer_link'] = 'Enlace externo';
$string['viewer_modal'] = 'Ventana de diálogo';
$string['viewer_poster'] = 'Portada con botón';
$string['viewerappearance'] = 'Visor del recurso';
$string['viewerfieldsmode'] = 'Detalles en el visor';
$string['visibility_hidden'] = 'Oculto';
$string['visibility_primary'] = 'Destacado';
$string['visibility_secondary'] = 'Normal';
$string['windowdimensions'] = 'Tamaño de la ventana';
$string['windowdimensions_help'] = 'Tamaño inicial en píxeles para **Ventana del visor** y **Ventana externa**.';
