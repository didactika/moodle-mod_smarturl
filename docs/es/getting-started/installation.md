---
title: Instalación
summary: Requisitos, y cómo instalar, actualizar y desinstalar Smart URL y sus extensiones.
order: 10
---

Esta página es para administradores del sitio.

## Requisitos

- Moodle 5.3, con PHP 8.3 o posterior.
- Moodle 4.5 a 5.2 tienen una línea propia. Consulte [Compatibilidad](page:reference/compatibility).

## Instalar desde una versión publicada

1. Descargue el ZIP `-m503` más reciente de las [versiones publicadas](https://github.com/didactika/moodle-mod_smarturl/releases).
2. Vaya a **Administración del sitio > Extensiones > Instalar extensiones** y pulse **Seleccione un archivo...** (1) para elegir el ZIP.
3. Pulse **Instalar extensión desde el archivo ZIP** (2) y siga las indicaciones.

![El instalador de extensiones con el botón para elegir un archivo (1) y el botón para instalar desde el ZIP (2)](asset:es/install-zip.png)

Moodle coloca la extensión en `public/mod/smarturl`. El servidor web debe poder escribir en la carpeta de los módulos de actividad.

## Instalar con Git

Ejecute estas órdenes desde la raíz de Moodle:

```bash
git clone -b main https://github.com/didactika/moodle-mod_smarturl.git public/mod/smarturl
php admin/cli/upgrade.php
```

La instalación crea once variables de URL y catorce campos en las categorías General, Academic, Bibliographic y Technical. Puede editarlos, desactivarlos o eliminarlos: consulte [el catálogo](page:guides/administrators/catalogue).

## Instalar extensiones

Las extensiones se instalan dentro de Smart URL, en la carpeta de su tipo, después de Smart URL. Use la versión o la rama que corresponda a su Moodle. Cada una tiene su documentación:

| Extensión | Carpeta |
|---|---|
| [Reproductor para YouTube](https://docs.didactika.org/es/plugins/smarturlplayer-youtube/) | `public/mod/smarturl/media/player/youtube` |
| [Reproductor de Bunny Stream](https://docs.didactika.org/es/plugins/smarturlplayer-bunny/) | `public/mod/smarturl/media/player/bunny` |
| [Enlaces del curso](https://docs.didactika.org/es/plugins/smarturlsource-courseurls/) | `public/mod/smarturl/catalogue/source/courseurls` |
| [Identificadores bibliográficos](https://docs.didactika.org/es/plugins/smarturlmeta-identifier/) | `public/mod/smarturl/metadata/type/identifier` |

## Actualizar

Instale el ZIP nuevo de la misma forma, o ejecute `git pull` en la carpeta y después `php admin/cli/upgrade.php`.

## Desinstalar

La desinstalación elimina las actividades Smart URL de todos los cursos, los datos, las traducciones y los archivos guardados, y el catálogo del sitio. Haga antes una copia de seguridad.

1. Vaya a **Administración del sitio > Extensiones > Vista general de extensiones**.
2. Busque **Smart URL** y pulse **Desinstalar** (1). Moodle le pedirá confirmación.

![La fila de Smart URL en la vista general de extensiones con el enlace Desinstalar marcado como 1](asset:es/uninstall.png)

Moodle desinstala a la vez las extensiones de Smart URL.

## Siguiente paso

Siga el [inicio rápido](page:getting-started/quick-start).
