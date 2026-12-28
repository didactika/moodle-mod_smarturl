---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements

## Index

- [Vision](./vision.md)
- [Actors](./actors.md)
- [Requirements catalogue](./requirements.md)

## Use cases

<!-- use-cases:start -->

39 use cases, 5 actors.

| ID | Use case | Actor | Package | Requirement | Analysis | Design | Implementation | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Open a resource](./use-cases/openResource/README.md) | [Participant](./context-participant.svg) | Viewing | RF-001 | [card](../analysis/use-cases/openResource/README.md) | [card](../design/use-cases/openResource/README.md) | [card](../implementation/use-cases/openResource/README.md) | draft |
| UC-002 | [Open a resource on its site](./use-cases/openDestination/README.md) | [Participant](./context-participant.svg) | Viewing | RF-002 | [card](../analysis/use-cases/openDestination/README.md) | [card](../design/use-cases/openDestination/README.md) | [card](../implementation/use-cases/openDestination/README.md) | draft |
| UC-003 | [Show a resource inside the course page](./use-cases/showResourceInCourse/README.md) | [Participant](./context-participant.svg) | Viewing | RF-003 | [card](../analysis/use-cases/showResourceInCourse/README.md) | [card](../design/use-cases/showResourceInCourse/README.md) | [card](../implementation/use-cases/showResourceInCourse/README.md) | draft |
| UC-004 | [Read the details of a resource on the course page](./use-cases/openResourceDetails/README.md) | [Participant](./context-participant.svg) | Viewing | RF-004 | [card](../analysis/use-cases/openResourceDetails/README.md) | [card](../design/use-cases/openResourceDetails/README.md) | [card](../implementation/use-cases/openResourceDetails/README.md) | draft |
| UC-005 | [See the Smart URLs of a course](./use-cases/openSmartUrls/README.md) | [Participant](./context-participant.svg) | Viewing | RF-005 | [card](../analysis/use-cases/openSmartUrls/README.md) | [card](../design/use-cases/openSmartUrls/README.md) | [card](../implementation/use-cases/openSmartUrls/README.md) | draft |
| UC-006 | [Add a Smart URL](./use-cases/createSmartUrl/README.md) | [Teacher](./context-teacher.svg) | Authoring | RF-006 | [card](../analysis/use-cases/createSmartUrl/README.md) | [card](../design/use-cases/createSmartUrl/README.md) | [card](../implementation/use-cases/createSmartUrl/README.md) | draft |
| UC-007 | [Change a Smart URL](./use-cases/editSmartUrl/README.md) | [Teacher](./context-teacher.svg) | Authoring | RF-007 | [card](../analysis/use-cases/editSmartUrl/README.md) | [card](../design/use-cases/editSmartUrl/README.md) | [card](../implementation/use-cases/editSmartUrl/README.md) | draft |
| UC-008 | [Delete a Smart URL](./use-cases/deleteSmartUrl/README.md) | [Teacher](./context-teacher.svg) | Authoring | RF-008 | [card](../analysis/use-cases/deleteSmartUrl/README.md) | [card](../design/use-cases/deleteSmartUrl/README.md) | [card](../implementation/use-cases/deleteSmartUrl/README.md) | draft |
| UC-009 | [Preview a Smart URL before saving](./use-cases/previewSmartUrl/README.md) | [Teacher](./context-teacher.svg) | Authoring | RF-009 | [card](../analysis/use-cases/previewSmartUrl/README.md) | [card](../design/use-cases/previewSmartUrl/README.md) | [card](../implementation/use-cases/previewSmartUrl/README.md) | draft |
| UC-010 | [Choose the link from a catalogue](./use-cases/chooseCatalogueResource/README.md) | [Teacher](./context-teacher.svg) | Authoring | RF-010 | [card](../analysis/use-cases/chooseCatalogueResource/README.md) | [card](../design/use-cases/chooseCatalogueResource/README.md) | [card](../implementation/use-cases/chooseCatalogueResource/README.md) | draft |
| UC-011 | [Duplicate a Smart URL](./use-cases/duplicateSmartUrl/README.md) | [Teacher](./context-teacher.svg) | Authoring | RF-011 | [card](../analysis/use-cases/duplicateSmartUrl/README.md) | [card](../design/use-cases/duplicateSmartUrl/README.md) | [card](../implementation/use-cases/duplicateSmartUrl/README.md) | draft |
| UC-012 | [Restore a Smart URL from a backup](./use-cases/restoreSmartUrl/README.md) | [Teacher](./context-teacher.svg) | Authoring | RF-011 | [card](../analysis/use-cases/restoreSmartUrl/README.md) | [card](../design/use-cases/restoreSmartUrl/README.md) | [card](../implementation/use-cases/restoreSmartUrl/README.md) | draft |
| UC-013 | [Look through the catalogue of the site](./use-cases/openCatalogue/README.md) | [Administrator](./context-administrator.svg), External system | Catalogue | RF-012 | [card](../analysis/use-cases/openCatalogue/README.md) | [card](../design/use-cases/openCatalogue/README.md) | [card](../implementation/use-cases/openCatalogue/README.md) | draft |
| UC-014 | [Add a category](./use-cases/createCategory/README.md) | [Administrator](./context-administrator.svg) | Catalogue | RF-013 | [card](../analysis/use-cases/createCategory/README.md) | [card](../design/use-cases/createCategory/README.md) | [card](../implementation/use-cases/createCategory/README.md) | draft |
| UC-015 | [Change a category](./use-cases/editCategory/README.md) | [Administrator](./context-administrator.svg) | Catalogue | RF-013 | [card](../analysis/use-cases/editCategory/README.md) | [card](../design/use-cases/editCategory/README.md) | [card](../implementation/use-cases/editCategory/README.md) | draft |
| UC-016 | [Delete a category](./use-cases/deleteCategory/README.md) | [Administrator](./context-administrator.svg) | Catalogue | RF-013 | [card](../analysis/use-cases/deleteCategory/README.md) | [card](../design/use-cases/deleteCategory/README.md) | [card](../implementation/use-cases/deleteCategory/README.md) | draft |
| UC-017 | [Add a resource field](./use-cases/createField/README.md) | [Administrator](./context-administrator.svg), External system | Catalogue | RF-014 | [card](../analysis/use-cases/createField/README.md) | [card](../design/use-cases/createField/README.md) | [card](../implementation/use-cases/createField/README.md) | draft |
| UC-018 | [Change a resource field](./use-cases/editField/README.md) | [Administrator](./context-administrator.svg), External system | Catalogue | RF-014 | [card](../analysis/use-cases/editField/README.md) | [card](../design/use-cases/editField/README.md) | [card](../implementation/use-cases/editField/README.md) | draft |
| UC-019 | [Delete a resource field](./use-cases/deleteField/README.md) | [Administrator](./context-administrator.svg), External system | Catalogue | RF-014 | [card](../analysis/use-cases/deleteField/README.md) | [card](../design/use-cases/deleteField/README.md) | [card](../implementation/use-cases/deleteField/README.md) | draft |
| UC-020 | [Add a URL variable](./use-cases/createVariable/README.md) | [Administrator](./context-administrator.svg), External system | Catalogue | RF-015 | [card](../analysis/use-cases/createVariable/README.md) | [card](../design/use-cases/createVariable/README.md) | [card](../implementation/use-cases/createVariable/README.md) | draft |
| UC-021 | [Change a URL variable](./use-cases/editVariable/README.md) | [Administrator](./context-administrator.svg), External system | Catalogue | RF-015 | [card](../analysis/use-cases/editVariable/README.md) | [card](../design/use-cases/editVariable/README.md) | [card](../implementation/use-cases/editVariable/README.md) | draft |
| UC-022 | [Delete a URL variable](./use-cases/deleteVariable/README.md) | [Administrator](./context-administrator.svg), External system | Catalogue | RF-015 | [card](../analysis/use-cases/deleteVariable/README.md) | [card](../design/use-cases/deleteVariable/README.md) | [card](../implementation/use-cases/deleteVariable/README.md) | draft |
| UC-023 | [Set the display defaults](./use-cases/setDisplayDefaults/README.md) | [Administrator](./context-administrator.svg) | Site | RF-016 | [card](../analysis/use-cases/setDisplayDefaults/README.md) | [card](../design/use-cases/setDisplayDefaults/README.md) | [card](../implementation/use-cases/setDisplayDefaults/README.md) | draft |
| UC-024 | [Enable or disable an extension](./use-cases/changeExtensionStatus/README.md) | [Administrator](./context-administrator.svg) | Site | RF-017 | [card](../analysis/use-cases/changeExtensionStatus/README.md) | [card](../design/use-cases/changeExtensionStatus/README.md) | [card](../implementation/use-cases/changeExtensionStatus/README.md) | draft |
| UC-025 | [Migrate URL activities](./use-cases/migrateUrlActivities/README.md) | [Administrator](./context-administrator.svg) | Site | RF-018 | [card](../analysis/use-cases/migrateUrlActivities/README.md) | [card](../design/use-cases/migrateUrlActivities/README.md) | [card](../implementation/use-cases/migrateUrlActivities/README.md) | draft |
| UC-026 | [Read what an editor of resources needs](./use-cases/readEditorContext/README.md) | External system | Integration | RF-019 | [card](../analysis/use-cases/readEditorContext/README.md) | [card](../design/use-cases/readEditorContext/README.md) | [card](../implementation/use-cases/readEditorContext/README.md) | draft |
| UC-027 | [Check how a link is built](./use-cases/resolveLink/README.md) | External system | Integration | RF-019 | [card](../analysis/use-cases/resolveLink/README.md) | [card](../design/use-cases/resolveLink/README.md) | [card](../implementation/use-cases/resolveLink/README.md) | draft |
| UC-028 | [Create Smart URLs by web service](./use-cases/createSmartUrlsByService/README.md) | External system | Integration | RF-020 | [card](../analysis/use-cases/createSmartUrlsByService/README.md) | [card](../design/use-cases/createSmartUrlsByService/README.md) | [card](../implementation/use-cases/createSmartUrlsByService/README.md) | draft |
| UC-029 | [Save a batch of Smart URLs](./use-cases/saveSmartUrlBatch/README.md) | External system | Integration | RF-020 | [card](../analysis/use-cases/saveSmartUrlBatch/README.md) | [card](../design/use-cases/saveSmartUrlBatch/README.md) | [card](../implementation/use-cases/saveSmartUrlBatch/README.md) | draft |
| UC-030 | [List the Smart URLs of courses](./use-cases/listSmartUrlsByService/README.md) | External system | Integration | RF-021 | [card](../analysis/use-cases/listSmartUrlsByService/README.md) | [card](../design/use-cases/listSmartUrlsByService/README.md) | [card](../implementation/use-cases/listSmartUrlsByService/README.md) | draft |
| UC-031 | [Update Smart URLs by web service](./use-cases/updateSmartUrlsByService/README.md) | External system | Integration | RF-020 | [card](../analysis/use-cases/updateSmartUrlsByService/README.md) | [card](../design/use-cases/updateSmartUrlsByService/README.md) | [card](../implementation/use-cases/updateSmartUrlsByService/README.md) | draft |
| UC-032 | [Delete Smart URLs by web service](./use-cases/deleteSmartUrlsByService/README.md) | External system | Integration | RF-020 | [card](../analysis/use-cases/deleteSmartUrlsByService/README.md) | [card](../design/use-cases/deleteSmartUrlsByService/README.md) | [card](../implementation/use-cases/deleteSmartUrlsByService/README.md) | draft |
| UC-033 | [Set the details of a resource](./use-cases/setResourceDetails/README.md) | External system | Integration | RF-022 | [card](../analysis/use-cases/setResourceDetails/README.md) | [card](../design/use-cases/setResourceDetails/README.md) | [card](../implementation/use-cases/setResourceDetails/README.md) | draft |
| UC-034 | [Search the details of a resource](./use-cases/searchResourceDetails/README.md) | External system | Integration | RF-022 | [card](../analysis/use-cases/searchResourceDetails/README.md) | [card](../design/use-cases/searchResourceDetails/README.md) | [card](../implementation/use-cases/searchResourceDetails/README.md) | draft |
| UC-035 | [Add a player for a kind of media](./use-cases/addPlayer/README.md) | [Extension](./context-extension.svg) | Extending | RF-023 | [card](../analysis/use-cases/addPlayer/README.md) | [card](../design/use-cases/addPlayer/README.md) | [card](../implementation/use-cases/addPlayer/README.md) | draft |
| UC-036 | [Add a type of resource field](./use-cases/addFieldType/README.md) | [Extension](./context-extension.svg) | Extending | RF-023 | [card](../analysis/use-cases/addFieldType/README.md) | [card](../design/use-cases/addFieldType/README.md) | [card](../implementation/use-cases/addFieldType/README.md) | draft |
| UC-037 | [Add a resource catalogue](./use-cases/addCatalogue/README.md) | [Extension](./context-extension.svg) | Extending | RF-023 | [card](../analysis/use-cases/addCatalogue/README.md) | [card](../design/use-cases/addCatalogue/README.md) | [card](../implementation/use-cases/addCatalogue/README.md) | draft |
| UC-038 | [Add a completion condition](./use-cases/addCompletionRule/README.md) | [Extension](./context-extension.svg) | Extending | RF-024 | [card](../analysis/use-cases/addCompletionRule/README.md) | [card](../design/use-cases/addCompletionRule/README.md) | [card](../implementation/use-cases/addCompletionRule/README.md) | draft |
| UC-039 | [Offer the appearance fields in another form](./use-cases/reuseAppearance/README.md) | [Extension](./context-extension.svg) | Extending | RF-025 | [card](../analysis/use-cases/reuseAppearance/README.md) | [card](../design/use-cases/reuseAppearance/README.md) | [card](../implementation/use-cases/reuseAppearance/README.md) | draft |

### Use-case diagram

![Use cases](./use-case-overview.svg)

### By actor

#### Administrator

![Administrator](./use-cases-administrator.svg)

#### Extension

![Extension](./use-cases-extension.svg)

#### External system

![External system](./use-cases-externalsystem.svg)

#### Participant

![Participant](./use-cases-participant.svg)

#### Teacher

![Teacher](./use-cases-teacher.svg)

### By package

#### Viewing

![Viewing](./use-cases-package_viewing.svg)

#### Authoring

![Authoring](./use-cases-package_authoring.svg)

#### Catalogue

![Catalogue](./use-cases-package_catalogue.svg)

#### Site

![Site](./use-cases-package_site.svg)

#### Integration

![Integration](./use-cases-package_integration.svg)

#### Extending

![Extending](./use-cases-package_extending.svg)

<!-- use-cases:end -->
