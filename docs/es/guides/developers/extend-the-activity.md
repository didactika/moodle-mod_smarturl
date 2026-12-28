---
title: Ampliar la actividad desde otro plugin
summary: Hooks de finalización y la clase pública de apariencia para otros plugins.
order: 30
---

Esta página es para desarrolladores de otros plugins.

## Reglas de finalización mediante hooks

- `\mod_smarturl\hook\collect_completion_rules`: registre una regla con `register()`.
- `\mod_smarturl\hook\evaluate_completion_rule`: fije el resultado con `set_state()`.

## Reutilizar los campos de apariencia

`\mod_smarturl\local\appearance_fields` ofrece `add()`, `field_names()`, `poster_draft()` y `save_poster()` para incluir la apariencia de Smart URL en otro formulario.

## Bloquear el enlace

Un plugin puede congelar elementos del formulario en `coursemodule_standard_elements`. Con `externalurl` congelado, el constructor del enlace queda en modo de solo lectura.
