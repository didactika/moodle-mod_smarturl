---
title: How a resource looks and opens
summary: The course layout, where the resource opens, the viewer layout and the cover, and how they combine.
order: 10
---

The **Appearance** section makes four choices. A new activity starts with the [defaults of the site](page:guides/administrators/set-display-defaults).

| Choice | Decides | Options |
|---|---|---|
| **Course layout** | How the activity looks on the course page | Link, Card, Image only |
| **Open in** | What happens when someone selects it | Automatic, Activity page, Viewer tab, Viewer window, External site, External tab, External window, In the course |
| **Viewer layout** | How the Smart URL page shows the resource | Automatic, Embedded, Cover with button, External link, Dialog |
| **Cover source** | The image of the card and of the viewer | Automatic, Uploaded image, Image URL, Provider image, No image |

## Course layout

- **Link** looks like any activity: icon and name. Below them go the description, when **Display description on course page** is on, and up to three resource details as badges; another badge counts the rest and opens all of them in a dialog.
- **Card** shows the cover with the name, the icon and the details.
- **Image only** shows the cover alone.

Cards and images take a **Card width on the course page** (100, 75, 66, 50, 33 or 25 %) and an **Image proportion**: **Original image**, 2:1 (the default), 16:9, 4:3, 1:1 or 21:9. A card can hide its title or its icon, and both can show a play button over the cover of audio and video.

## Open in

| Option | Opens |
|---|---|
| **Automatic** | The activity page when the resource can be shown there, the external site when it is a plain web link |
| **Activity page** | The Smart URL page, with the navigation of the course |
| **Viewer tab** | The viewer, without the navigation of the course, in a new tab |
| **Viewer window** | The viewer in a pop-up window |
| **External site** | The address of the resource, in the same tab |
| **External tab** | The address of the resource, in a new tab |
| **External window** | The address of the resource, in a pop-up window |
| **In the course** | The resource below the activity, on the course page |

**Viewer window** and **External window** use **Pop-up width (px)** and **Pop-up height (px)**.

## Viewer layout

The viewer layout applies to the Smart URL page and to the viewer tab and window.

| Option | Shows |
|---|---|
| **Automatic** | Media, images and PDF embedded; a button for other web pages |
| **Embedded** | Everything embedded, web pages included |
| **Cover with button** | The cover; the resource loads when selected |
| **External link** | Only a button that opens the resource |
| **Dialog** | The resource in a dialog |

> [!NOTE]
> Many sites refuse to be framed. With **Embedded**, such a page shows a blank frame.

Images, PDF, audio and video files use the players of the browser. YouTube links become privacy-enhanced embeds, links of `vimeo.com` use the Moodle media player, and [player extensions](page:guides/administrators/extensions) add their own.

## Cover source

| Option | Image |
|---|---|
| **Automatic** | The uploaded image, then the image URL, then the image of the provider |
| **Uploaded image** | An image uploaded in the activity |
| **Image URL** | The address of an image |
| **Provider image** | The thumbnail of the video, for example from YouTube |
| **No image** | No cover |
