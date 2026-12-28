---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Configuración del proyecto

| Elemento | Valor |
| --- | --- |
| Lenguaje | PHP 8.1 - 8.4; JavaScript |
| Framework | Moodle 4.5 - 5.2, módulo de actividad (`version.php:33`) |
| Persistencia | Moodle XMLDB (`db/install.xml`) |
| Pruebas | PHPUnit, Behat |
| Construcción y ejecución | Se instala como `mod/smarturl`; los módulos AMD se construyen con Grunt. |
| Integración continua | `.github/workflows/ci.yml`, 10 trabajos de pruebas |

## Ajustes del sitio

| Ajuste | Por defecto | Qué hace | Ubicación |
| --- | --- | --- | --- |
| usemimeicons | 1 | Muestra iconos por tipo de archivo. | `settings.php:57` |
| defaultcoursestyle | LINK | Cómo se ve una actividad nueva en el curso. | `settings.php:65` |
| defaultlaunch, defaultviewer, defaultposter | AUTO | Dónde se abre, cómo se muestra, su portada. | `settings.php:79` |
| defaultpopupwidth, defaultpopupheight | 1200, 800 | Tamaño de la ventana. | `settings.php:94` |

## Variables de entorno

Ninguna: el plugin solo lee la configuración de Moodle.
