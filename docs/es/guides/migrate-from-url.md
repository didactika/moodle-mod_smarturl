---
title: Migrar actividades URL
summary: Sustituya las actividades URL de un curso, una categoría o el sitio por Smart URL, conservando su lugar, sus ajustes y sus finalizaciones.
order: 80
---

El script `cli/migrate_from_url.php` sustituye actividades del módulo URL estándar por Smart URL. Cada actividad nueva conserva el curso, la sección, la posición, el número de identificación, las restricciones y los ajustes de finalización de la URL; las finalizaciones de los estudiantes se reproducen; las condiciones de finalización de otras actividades que apuntaban a la URL pasan a apuntar a la Smart URL; y la URL se elimina. Todo pasa por las API de Moodle, así que cualquier observador de eventos de Moodle ve cada cambio.

> [!CAUTION]
> La migración elimina las actividades URL que sustituye. Ejecútela primero con `--dry-run` y haga una copia de seguridad de los cursos afectados.

## Ejecutarla

Ejecútela desde la raíz de Moodle, con el usuario del servidor web:

```bash
# Ver qué cambiaría, sin escribir nada
php public/mod/smarturl/cli/migrate_from_url.php --courseid=42 --dry-run

# Migrar las URL de una categoría cuya dirección contiene un dominio
php public/mod/smarturl/cli/migrate_from_url.php --categoryid=7 --url-pattern=library.example.org
```

| Opción | Selecciona |
|---|---|
| `--courseid=<id>` | Las URL de un curso |
| `--categoryid=<id>` | Las URL de los cursos de una categoría |
| `--cmids=1,2,3` | Las URL con esos ID de módulo de curso |
| `--idnumber-prefix=<texto>` | Las URL cuyo número de identificación empieza por el texto |
| `--url-pattern=<texto o regex>` | Las URL cuya dirección contiene el texto o cumple el patrón PCRE |
| `--all-urls` | Todas las URL del sitio; obligatoria para ejecutarla sin ninguna otra opción |
| `--dry-run` | Informa de lo que se migraría, sin cambiar nada |

Las opciones se pueden combinar: `--courseid=42 --url-pattern=youtube` migra solo los enlaces de YouTube del curso 42. El informe se imprime en JSON, con el resultado de cada URL.

## Cómo se abren las Smart URL nuevas

Cada Smart URL se abre como lo hacía su URL. Su vista en el curso es **Enlace**, así que la página del curso se ve igual.

| Visualización de la URL | Abrir en | Vista del visor |
|---|---|---|
| Automático | **Automático** | **Automático** |
| Incrustar | **Página de la actividad** | **Incrustado** |
| Abrir | **Sitio externo** | **Enlace externo** |
| En ventana emergente | **Ventana externa**, con el tamaño de la ventana emergente de la URL | **Enlace externo** |
| Nueva ventana | **Pestaña externa** | **Enlace externo** |

Para mostrarlas después como tarjetas o en el visor, edítelas una a una o cambie su presentación mediante los [servicios web](page:reference/web-services).

> [!TIP]
> Para pasar las URL de un curso una a una, use el catálogo [Course links](https://github.com/didactika/moodle-smarturlsource_courseurls): el profesor crea cada Smart URL a partir de una URL del curso con **Elegir un recurso...**, y elimina la URL cuando esté listo.
