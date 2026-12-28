---
title: Desarrollar una extensión
summary: Los cuatro tipos de subplugin de Smart URL y la interfaz que implementa cada uno.
order: 20
---

Esta página es para desarrolladores. Una extensión es un plugin de Moodle de uno de estos tipos de subplugin. Las rutas parten de la raíz de Moodle; desde Moodle 5.1 están bajo `public/`.

| Tipo | Carpeta | Clase | Interfaz |
|---|---|---|---|
| `smarturlplayer` | `mod/smarturl/media/player/<name>` | `\smarturlplayer_<name>\player` | `\mod_smarturl\local\url\player` |
| `smarturlmeta` | `mod/smarturl/metadata/type/<name>` | `\smarturlmeta_<name>\field_type` | `\mod_smarturl\local\metadata\field_type` |
| `smarturlsource` | `mod/smarturl/catalogue/source/<name>` | `\smarturlsource_<name>\source` | `\mod_smarturl\local\catalogue\source` |
| `smarturlcomp` | `mod/smarturl/completion/rule/<name>` | `\smarturlcomp_<name>\completion\rule_provider` | `\mod_smarturl\completion\rule_provider` |

- Un **reproductor** implementa `describe(string $url): ?array`, que devuelve `kind`, `embedurl`, `poster`, `markup`, `playable` y `allow`, o `null` si la dirección no es suya.
- Un **tipo de campo** implementa `key()` (de 2 a 24 caracteres `A-Z`, `0-9` y `_`, empezando por letra, distinta de los tipos propios), `label()` y `normalise(string)`.
- Un **catálogo** implementa `resources(\context_course)`, que devuelve elementos con `title`, `url` y, opcionalmente, `description`.
- Una **regla de finalización** implementa `get_rule_key`, `extend_form`, `extract_config`, `get_state` y `get_description`. Los campos de su formulario parten de los valores guardados de la actividad: guardar sin la regla la quita, salvo que la finalización esté bloqueada. Sus datos se copian con la estructura de copia de seguridad de subplugins.

Un `settings.php` en la extensión añade sus ajustes, que se abren desde la página **Extensiones**. Las extensiones desactivadas no se usan.
