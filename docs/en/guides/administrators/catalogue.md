---
title: Categories and resource fields
summary: Define the fields that describe the resources of the site, and their categories.
order: 20
---

This page is for site administrators. Open **Site administration > Plugins > Activity modules > Smart URL > Configuration**.

## Look around

1. The tabs (1): **Categories**, **Resource fields** and **URL variables**.
2. **Add field** (2); the button follows the tab.
3. **Search** (3) filters as you type.
4. Show all, enabled or disabled rows (4).
5. The pencil edits a row and the bin deletes it (5).

![The configuration page with tabs (1), add button (2), search (3), status filter (4) and row actions (5)](asset:en/catalogue.png)

## Add a field

1. Enter the **Name** (1).
2. Enter the **Key** (2), used by integrations and by **Choose fields**.
3. Choose the **Category** (3).
4. Choose the **Field type** (4): Text, Long text, Number, Date, Duration, Yes or no, Web address, Tags or Badge, or a type of an extension.
5. Choose the **Display priority** (5): **Highlighted** shows on the course page by default, **Standard** on the activity page and the viewer, **Hidden** nowhere.
6. Select **Save changes** (6).

![The Add field dialog with name (1), key (2), category (3), type (4), display priority (5) and Save changes (6)](asset:en/new-field.png)

**Searchable** fields are matched by the search of the [web services](page:reference/web-services); **Filterable** is only returned by them.

## Disable or delete

- A disabled field, or a field of a disabled category, is not shown. Its stored values are kept.
- Deleting a field removes it from the catalogue. Stored values remain and show as custom details, named after their key. If the field was disabled, **Hidden** or in a disabled category, its values are archived and stay hidden.
- Deleting a category with fields asks to **Move fields to** another category or to **Keep fields inactive**.
