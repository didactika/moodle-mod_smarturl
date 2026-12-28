---
title: Migrar actividades URL
summary: Sustituya las actividades URL de un curso, una categoría o el sitio por Smart URL.
order: 60
---

Esta página es para administradores del sitio. El script `cli/migrate_from_url.php` sustituye actividades URL por Smart URL. Cada actividad nueva conserva el curso, la sección, la posición, el número de ID, las restricciones y los ajustes de finalización de la URL; se copian las finalizaciones del alumnado, las condiciones de otras actividades que apuntaban a la URL pasan a apuntar al Smart URL y la URL se elimina.

Los parámetros de la URL pasan a ser parámetros de URL del Smart URL cuando Smart URL tiene una variable equivalente: ID, nombre corto y número de ID del curso; ID, nombre de usuario, correo, número de ID e idioma del usuario; ID del módulo y dirección del sitio. Una URL con cualquier otra variable, como el nombre completo del sitio, no se migra: el informe la recoge en `skipped` con el parámetro y el motivo, también con `--dry-run`. Una URL cuya migración falla queda como estaba y se recoge en `failed`, y las demás se migran.

> [!CAUTION]
> La migración elimina las actividades URL que sustituye. Ejecútela primero con `--dry-run` y haga una copia de seguridad de los cursos.

## Ejecutarla

Desde la raíz de Moodle, con el usuario del servidor web:

```bash
php mod/smarturl/cli/migrate_from_url.php --courseid=42 --dry-run
php mod/smarturl/cli/migrate_from_url.php --categoryid=7 --url-pattern=library.example.org
```

Desde Moodle 5.1 la ruta es `public/mod/smarturl/cli/migrate_from_url.php`.

| Opción | Selecciona |
|---|---|
| `--courseid=<id>` | Las URL de un curso |
| `--categoryid=<id>` | Las URL de los cursos de una categoría |
| `--cmids=1,2,3` | Las URL con esos ID de módulo |
| `--idnumber-prefix=<texto>` | Las URL cuyo número de ID empieza por el texto |
| `--url-pattern=<texto o regex>` | Las URL cuya dirección contiene el texto o cumple el patrón PCRE |
| `--all-urls` | Todas las URL del sitio; obligatoria si no se da otro selector |
| `--dry-run` | Informa sin cambiar nada |
| `-h`, `--help` | Ayuda |

Los selectores se pueden combinar. El resultado se imprime en JSON.

## Cómo se abren las actividades nuevas

La vista en el curso es **Enlace**.

| Visualización de la URL | Abrir en | Vista del visor |
|---|---|---|
| Automática | Automático | Automático |
| Incrustar | Página de la actividad | Incrustado |
| Abrir | Sitio externo | Enlace externo |
| En ventana emergente | Ventana externa, con el mismo tamaño | Enlace externo |
| Ventana nueva | Pestaña externa | Enlace externo |

Para pasar las URL una a una, use [Enlaces del curso](https://docs.didactika.org/es/plugins/smarturlsource-courseurls/).
