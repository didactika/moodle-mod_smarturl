---
title: Troubleshooting
summary: The usual problems, and what causes them.
order: 90
---

| Problem | Possible cause |
|---|---|
| An embedded web page is blank | The site refuses to be framed. Use **Automatic** or **External link** as the viewer layout, or open it on the external site |
| A variable reaches the site empty | The variable is disabled or was deleted, or the course or the user has no value for it, such as an empty ID number or profile field |
| The viewer window or the external window does not open | The browser blocked the pop-up. Allow pop-ups for the site, or choose **Viewer tab** or **External tab** |
| The link or the details can not be edited | `mod/smarturl:editurl` or `mod/smarturl:editmetadata` is prohibited in the activity, or an integration froze `externalurl` |
| A YouTube or Vimeo resource has no cover | The cover source is not **Automatic** or **Provider image**, or the provider has no thumbnail for it |
| **Choose a resource...** is not under the link | No resource catalogue is enabled, or you can not edit the link |
| A field type is not offered in **Field type** | Its metadata type extension is disabled |
| An extension has no settings button | The extension has no settings of its own |
| A field does not show on the course page | Its display priority is not **Highlighted**, it is disabled or its category is, or the activity chooses its own fields |
| The translated title is not shown | The language of the person has no translation, or the translated title is empty |
| The web service is denied | The user needs `mod/smarturl:manageexternal` and must be authorised on **Smart URL External API**, which is restricted to the users it lists |

To report a bug or ask for a feature, open an [issue](https://github.com/didactika/moodle-mod_smarturl/issues) with your Moodle and PHP versions, the settings of the activity and what you expected to happen.
