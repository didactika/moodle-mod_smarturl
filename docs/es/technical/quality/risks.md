---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Riesgos

| ID | Riesgo | Exposición | Arquitectura | Mitigación | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| R-001 | Las interfaces de la página de curso cambian entre versiones de Moodle. | Media | Sí | No cambiar el marcado de Moodle; pruebas en cada extremo admitido. | UC-003, UC-004 |
| R-002 | Las dos líneas del plugin se separan. | Media | Sí | Los mismos servicios PHP en ambas; solo cambia la interfaz. | UC-001, UC-006 |
| R-003 | Un enlace envía datos personales a otro sitio en su dirección. | Alta | No | Lo declara el proveedor de privacidad; quien administra el sitio elige qué datos personales envían sus enlaces. | UC-002 |
| R-004 | El otro sitio no permite mostrarse en un marco. | Media | No | La actividad puede abrirlo en su sitio. | UC-001 |
| R-005 | La migración elimina actividades URL. | Alta | No | Modo de prueba, selector obligatorio y una transacción por URL; las URL con un parámetro sin equivalente se dejan. | UC-025 |
| R-006 | Se quita una extensión que las actividades usan. | Baja | Sí | La detección propia y el estado incompleto como respaldo. | UC-035, UC-038 |
