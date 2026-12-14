---
title: Migrar actividades URL
summary: Sustituya por Smart URL las actividades URL de un curso, una categoría o todo el sitio, conservando su posición, sus ajustes y su finalización.
order: 80
---

El script `cli/migrate_from_url.php` sustituye actividades URL estándar por Smart URL. Cada actividad nueva conserva el curso, la sección, la posición, el número de identificación, las restricciones y los ajustes de finalización de la URL original; se mantiene la finalización de los estudiantes; las condiciones de finalización de otras actividades que dependían de la URL pasan a depender de la Smart URL; y, por último, se elimina la URL. Todo se hace a través de las API de Moodle, así que cualquier observador de eventos registra cada cambio.

> [!CAUTION]
> La migración elimina las actividades URL que sustituye. Pruébela antes con `--dry-run` y haga una copia de seguridad de los cursos afectados.

## Cómo ejecutarla

Ejecute el script desde la raíz de Moodle con el usuario del servidor web:

```bash
# Ver qué cambiaría, sin modificar nada
php public/mod/smarturl/cli/migrate_from_url.php --courseid=42 --dry-run

# Migrar las URL de una categoría cuya dirección contiene un dominio
php public/mod/smarturl/cli/migrate_from_url.php --categoryid=7 --url-pattern=library.example.org
```

| Opción | Qué selecciona |
|---|---|
| `--courseid=<id>` | Las URL de un curso |
| `--categoryid=<id>` | Las URL de los cursos de una categoría |
| `--cmids=1,2,3` | Las URL con esos ID de módulo de curso |
| `--idnumber-prefix=<texto>` | Las URL cuyo número de identificación empieza por ese texto |
| `--url-pattern=<texto o regex>` | Las URL cuya dirección contiene el texto o coincide con el patrón PCRE |
| `--all-urls` | Todas las URL del sitio; es obligatoria si no se indica ninguna otra opción de selección |
| `--dry-run` | Muestra lo que se migraría, sin cambiar nada |

Puede combinar opciones: `--courseid=42 --url-pattern=youtube` migra solo los enlaces de YouTube del curso 42. El resultado se muestra en JSON, con el estado de cada URL.

## Cómo se abren las Smart URL nuevas

Cada Smart URL se abre igual que la URL a la que sustituye. Su vista en el curso es **Enlace**, así que la página del curso no cambia de aspecto.

| Visualización de la URL | Abrir en | Vista del visor |
|---|---|---|
| Automático | **Automático** | **Automático** |
| Incrustar | **Página de la actividad** | **Incrustado** |
| Abrir | **Sitio externo** | **Enlace externo** |
| En ventana emergente | **Ventana externa**, con el tamaño de ventana emergente de la URL | **Enlace externo** |
| Nueva ventana | **Pestaña externa** | **Enlace externo** |

Si después quiere mostrarlas como tarjetas o en el visor, edítelas una a una o cambie su presentación con los [servicios web](page:reference/web-services).

> [!TIP]
> Para convertir las URL de un curso una a una, use el catálogo [Course links](https://github.com/didactika/moodle-smarturlsource_courseurls): el profesor crea cada Smart URL a partir de una URL del curso con **Elegir un recurso...** y elimina la URL cuando lo considere oportuno.
