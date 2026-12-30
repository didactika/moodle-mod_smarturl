---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Risks

| ID | Risk | Exposure | Architecture | Mitigation | Use cases |
| --- | --- | --- | --- | --- | --- |
| R-001 | The interfaces of the course page change between Moodle versions. | Medium | Yes | No change to the markup of Moodle; tests on each supported end. | UC-003, UC-004 |
| R-002 | The two lines of the plugin drift apart. | Medium | Yes | The same PHP services in both; only the interface differs. | UC-001, UC-006 |
| R-003 | A link sends personal data to another site in its address. | High | No | Declared by the privacy provider; whoever administers the site chooses which personal data its links send. | UC-002 |
| R-004 | The other site refuses to be framed. | Medium | No | The activity can open it at its site. | UC-001 |
| R-005 | The migration deletes URL activities. | High | No | Dry run, a required selector and one transaction for each URL; a URL with a parameter that has no equivalent is left. | UC-025 |
| R-006 | An extension is removed while activities use it. | Low | Yes | Built-in detection and incomplete state as fallbacks. | UC-035, UC-038 |
