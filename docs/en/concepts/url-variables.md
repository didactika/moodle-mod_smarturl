---
title: URL variables
summary: How the link of a Smart URL takes values of the course, the user, the activity and the site, in the address or as URL parameters.
order: 20
---

A URL variable is a value that changes with the course or with the person who opens the resource, such as the short name of the course or the language of the user. A link uses variables so that each learner opens the address built for them: a library that shows the reading list of each course, a platform that signs in the user by their ID number, a site in the language of the learner.

```text
https://library.example.org/course/{{course_shortname}}/reading-list?lang={{user_lang}}
```

For a learner of the course `HIST101` whose language is Spanish, that link opens `https://library.example.org/course/HIST101/reading-list?lang=es`.

## Two ways to use a variable

They can be combined in the same link.

- **In the address:** `{{key}}` is replaced by the value of the variable, encoded for a URL. A key that is not a variable is replaced by nothing.
- **As a URL parameter:** each row of **URL variables** under the link adds a query parameter, with a variable or a **Fixed value**. The parameter is named after the **Suggested parameter** of the variable unless the row gives a **Parameter name**.

The **Link preview** under the rows shows the whole link, with each variable in its place, and [Preview appearance](page:guides/preview) shows the resource as a learner would see it.

## Where a variable takes its value

Each variable has a **Source**:

| Source | Takes |
|---|---|
| **Moodle information** | A value of the course, the user, the activity or the site. |
| **Custom course field** | A custom field of the course, by its short name. |
| **Custom profile field** | A custom profile field of the user, by its short name. |
| **Constant value** | The same text everywhere, such as a key of the site for an external platform. |

The values of **Moodle information** are:

| Value | Variable installed | Suggested parameter |
|---|---|---|
| `course.id` | `course_id` | `courseid` |
| `course.shortname` | `course_shortname` | `course` |
| `course.idnumber` | `course_idnumber` | `course_code` |
| `course.fullname`, `course.category`, `course.format`, `course.lang` | | |
| `user.id` | `user_id` | `userid` |
| `user.username` | `user_username` | `username` |
| `user.email` | `user_email` | `email` |
| `user.idnumber` | `user_idnumber` | `user_idnumber` |
| `user.lang` | `user_lang` | `lang` |
| `user.roles` | `user_roles` | `roles` |
| `user.firstname`, `user.lastname` | | |
| `cm.id` | `cm_id` | `cmid` |
| `site.url` | `site_url` | `campus` |
| `site.shortname` | | |

`course.lang` is the language forced in the course, or the current language when the course forces none. `user.roles` is the short names of the roles of the user in the activity, separated by commas. The values with no variable installed can be used by [adding a variable](page:guides/catalogue#url-variables).

A variable that is disabled, or a value that is empty (a course with no ID number, a user with an empty profile field), reaches the site empty.

> [!WARNING]
> A variable taken from the user, such as the email, the username or a profile field, is sent to the external site in the address. Smart URL does not store it, and its privacy declaration says so, but only use those variables with sites that are meant to receive them.
