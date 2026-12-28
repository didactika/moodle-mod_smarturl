---
title: URL variables
summary: How the link of a Smart URL takes values of the course, the user, the activity and the site.
order: 20
---

A URL variable is a value that changes with the course or the person who opens the resource, such as the course short name or the user language.

```text
https://library.example.org/course/{{course_shortname}}/reading-list?lang={{user_lang}}
```

For a user of the course `HIST101` whose language is Spanish, that link opens `https://library.example.org/course/HIST101/reading-list?lang=es`.

## Two ways to use a variable

- **In the address:** `{{key}}` is replaced by the value, encoded for a URL. A key that is not a variable is replaced by nothing.
- **As a parameter:** each row of **URL variables** adds a query parameter with a variable or a **Fixed value**. See [Add variables to a link](page:guides/teachers/add-url-variables).

## Where a variable takes its value

| Source | Takes |
|---|---|
| **Moodle information** | A value of the course, the user, the activity or the site |
| **Custom course field** | A custom field of the course, by its short name |
| **Custom profile field** | A custom profile field of the user, by its short name |
| **Constant value** | The same text everywhere |

The values of **Moodle information** and the variables installed with them:

| Value | Variable | Suggested parameter |
|---|---|---|
| `course.id` | `course_id` | `courseid` |
| `course.shortname` | `course_shortname` | `course` |
| `course.idnumber` | `course_idnumber` | `course_code` |
| `user.id` | `user_id` | `userid` |
| `user.username` | `user_username` | `username` |
| `user.email` | `user_email` | `email` |
| `user.idnumber` | `user_idnumber` | `user_idnumber` |
| `user.lang` | `user_lang` | `lang` |
| `user.roles` | `user_roles` | `roles` |
| `cm.id` | `cm_id` | `cmid` |
| `site.url` | `site_url` | `campus` |

`course.fullname`, `course.category`, `course.format`, `course.lang`, `user.firstname`, `user.lastname` and `site.shortname` have no installed variable; an administrator can [add one](page:guides/administrators/url-variables). `course.lang` is the language forced in the course, or the current language. `user.roles` is the role short names of the user in the activity, separated by commas.

A disabled variable is no longer offered in the form, but links that already use it still take its value. A deleted variable, or an empty value, reaches the site empty.

> [!WARNING]
> A variable taken from the user, such as the email or a profile field, is sent to the external site in the address. Use it only with sites that are meant to receive it.
