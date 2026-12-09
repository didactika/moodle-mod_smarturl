---
title: How a resource looks and opens
summary: The four choices of the Appearance section, the course layout, where the resource opens, the viewer layout and the cover, and how they combine.
order: 10
---

The **Appearance** section of a Smart URL makes four choices. They are independent: any course layout works with any launch, and the viewer layout only matters when the resource opens in Smart URL. A new activity starts with the defaults of the site (see [Settings and capabilities](page:reference/settings-and-capabilities)).

| Choice | Decides | Options |
|---|---|---|
| **Course layout** | How the activity looks on the course page | Link, Card, Image only |
| **Open in** | What happens when someone selects it | Automatic, Activity page, Viewer tab, Viewer window, External site, External tab, External window, In the course |
| **Viewer layout** | How the Smart URL page shows the resource | Automatic, Embedded, Cover with button, External link, Dialog |
| **Cover source** | The image of the card and of the viewer | Automatic, Uploaded image, Image URL, Provider image, No image |

## Course layout

- **Link** looks exactly like any activity of Moodle: its icon and its name. Under them go the description, when **Display description on course page** is on, and up to three resource details as badges, with a badge that counts the rest and opens all of them in a dialog.
- **Card** shows the cover with the name, the icon and the details below it.
- **Image only** shows the cover alone, without the name or the icon.

Cards and images take a **Card width on the course page** (100, 75, 66, 50, 33 or 25 % of the activity; on a narrow screen they take the whole width) and an **Image proportion**: **Original image** keeps the shape of the image, and 2:1 (the default), 16:9, 4:3, 1:1 and 21:9 crop it to fill that shape. A card can also hide its title or its icon, and a card or an image can show a play button over the cover of audio and video.

**Display description on course page**, the standard setting of Moodle, is the one control of the description for every layout.

## Open in

| Option | Opens |
|---|---|
| **Automatic** | The activity page if the resource can be shown there, and the external site if it can not. |
| **Activity page** | The Smart URL page inside the course, with the navigation of the course. |
| **Viewer tab** | The Smart URL viewer, without the navigation of the course, in a new tab. |
| **Viewer window** | The Smart URL viewer in a pop-up window. |
| **External site** | The address of the resource in the same tab, instead of the course page. |
| **External tab** | The address of the resource in a new tab. |
| **External window** | The address of the resource in a pop-up window. |
| **In the course** | The resource below the activity, on the course page. |

The size of **Viewer window** and **External window** is set in **Pop-up width (px)** and **Pop-up height (px)**, which start with the size the site sets.

## Viewer layout

The viewer layout is how the Smart URL page, and the viewer tab or window, show the resource. It is not used when **Open in** goes to the external site.

| Option | Shows |
|---|---|
| **Automatic** | Embeds media, images and PDFs, and gives a button to the other web pages. |
| **Embedded** | Embeds everything, web pages included. |
| **Cover with button** | The cover; the resource loads when the cover is selected. |
| **External link** | Only a button that opens the resource. |
| **Dialog** | The resource opens in a dialog. |

> [!NOTE]
> **Embedded** frames every resource, and many sites refuse to be framed: the frame is then blank. **Automatic** embeds what can always be embedded and links to the rest, which is the safe choice.

What can be embedded depends on the address: images, PDF, audio and video files are shown with the players of the browser; YouTube links become privacy-enhanced embeds; Vimeo and the other media that a media player of Moodle recognises use that player; and [player extensions](page:guides/extensions) add their own. A resource that can not be embedded can always be opened at its destination.

## Cover source

| Option | Image |
|---|---|
| **Automatic** | The uploaded image, then the image URL, then the image of the provider. |
| **Uploaded image** | An image uploaded in the activity. |
| **Image URL** | The address of an image. |
| **Provider image** | The thumbnail of the video, for example from YouTube. |
| **No image** | No cover. |

## Resource details on the course page and in the viewer

Each activity also chooses which [resource details](page:guides/resource-details) show on the course page and which in the viewer: the defaults of the site, none, or a list of fields in the order given.
