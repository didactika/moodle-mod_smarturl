---
title: Define a URL variable
summary: Add a value that teachers can put in the link of a Smart URL.
order: 30
---

This page is for site administrators. In **Site administration > Plugins > Activity modules > Smart URL > Configuration**, open the **URL variables** tab and select **Add variable**.

1. Enter the **Name** (1).
2. Enter the **Key** (2), what a link writes between double braces.
3. Choose the **Source** (3): **Moodle information**, **Custom course field**, **Custom profile field** or **Constant value**.
4. Choose or enter the **Source key or literal** (4): the Moodle value, the short name of the custom field or the constant text.
5. Enter the **Suggested parameter** (5), the parameter name a new row starts with.
6. Select **Save changes** (6).

![The Add variable dialog with name (1), key (2), source (3), source key (4), suggested parameter (5) and Save changes (6)](asset:en/new-variable.png)

Disabling a variable only stops offering it in the form: links that already use it still take its value. A link that uses a deleted variable gets it empty. See [URL variables](page:concepts/url-variables).
