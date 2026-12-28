---
title: Extend the activity from another plugin
summary: Completion hooks and the public appearance class for other plugins.
order: 30
---

This page is for developers of other plugins.

## Completion rules through hooks

- `\mod_smarturl\hook\collect_completion_rules`: register a rule with `register()`.
- `\mod_smarturl\hook\evaluate_completion_rule`: set the result with `set_state()`.

## Reuse the appearance fields

`\mod_smarturl\local\appearance_fields` provides `add()`, `field_names()`, `poster_draft()` and `save_poster()` to offer the Smart URL appearance in another form.

## Lock the link

A plugin can freeze form elements in `coursemodule_standard_elements`. When `externalurl` is frozen, the link builder of the form is read-only.
