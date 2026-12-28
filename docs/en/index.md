---
title: Smart URL
summary: A URL activity that shows the resource inside Moodle, describes it and builds its link for each learner.
order: 1
---

Smart URL (`mod_smarturl`) is a Moodle activity for websites, documents, images, audio, video and any other resource that lives at a web address. Where the standard URL activity is a link, Smart URL also decides how the resource looks on the course page, where it opens and how it is shown, describes it with fields defined by the site and can build its link for each learner.

![A course section with three Smart URLs: a standard activity link with detail badges, a card with a video cover and an image](asset:en/course-page.png)

## What it does

- Three course layouts: **Link**, **Card** and **Image only**.
- It opens the resource on the activity page, in a viewer tab or window, on the external site or below the activity on the course page.
- Images, PDF, audio and video files are embedded, and YouTube videos play in a privacy-enhanced frame.
- [Resource details](page:guides/teachers/resource-details) such as type, language or authors.
- [URL variables](page:concepts/url-variables) such as the course short name or the user language in the link.
- A translated title and description for each installed language.
- [Web services](page:reference/web-services) and a script to [migrate URL activities](page:guides/administrators/migrate-url-activities).

## Find your way

| You | Start here |
|---|---|
| Teach | [Quick start](page:getting-started/quick-start), then [Add or change a Smart URL](page:guides/teachers/add-a-smart-url) |
| Administer the site | [Installation](page:getting-started/installation), [display defaults](page:guides/administrators/set-display-defaults) and [the catalogue](page:guides/administrators/catalogue) |
| Develop or integrate | [Web services](page:guides/developers/manage-resources-through-web-services) and [extensions](page:guides/developers/develop-an-extension) |

## Extensions

| Extension | Adds |
|---|---|
| [Player for YouTube](https://docs.didactika.org/en/plugins/smarturlplayer-youtube/) | Options of the YouTube player for the whole site |
| [Bunny Stream player](https://docs.didactika.org/en/plugins/smarturlplayer-bunny/) | Bunny Stream videos in their own player |
| [Course links](https://docs.didactika.org/en/plugins/smarturlsource-courseurls/) | The URL activities of the course, to choose from in the form |
| [Bibliographic identifiers](https://docs.didactika.org/en/plugins/smarturlmeta-identifier/) | The field type ISBN |
