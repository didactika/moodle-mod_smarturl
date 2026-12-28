---
id: ANA-UC-013
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Look through the catalogue of the site — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openCatalogue/README.md) | **Analysis** | [Design](../../../design/use-cases/openCatalogue/README.md) | [Implementation](../../../implementation/use-cases/openCatalogue/README.md) | [Tests](../../../implementation/use-cases/openCatalogue/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openCatalogue/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenCatalogueView | boundary | The configuration page. |
| CategoryController | control | Lists and changes the categories of the site. |
| ResourceFieldController | control | Lists and changes the resource fields of the site. |
| UrlVariableController | control | Lists and changes the URL variables of the site. |
| Category | entity | A group of resource fields. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |
| UrlVariable | entity | A named value that changes with the course or the person, for links. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `CategoryController` refuses. |
| A2 | The view filters on its own. |

## Collaboration

![Collaboration](./collaboration.svg)
