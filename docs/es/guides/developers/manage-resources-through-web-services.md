---
title: Gestionar recursos mediante servicios web
summary: Cree, localice, actualice y elimine Smart URL desde otro sistema.
order: 10
---

Esta página es para desarrolladores de integraciones. Necesita una ficha de **Smart URL External API**: consulte [Permitir que una integración gestione Smart URL](page:guides/administrators/let-an-integration-manage-smart-urls). Los parámetros están en [Servicios web](page:reference/web-services).

## Crear

```bash
curl "https://moodle.example.org/webservice/rest/server.php" \
  -d "wstoken=TOKEN" -d "moodlewsrestformat=json" \
  -d "wsfunction=mod_smarturl_create_instances" \
  -d "instances[0][courseid]=42" -d "instances[0][section]=1" \
  -d "instances[0][name]=Open movies" \
  --data-urlencode "instances[0][externalurl]=https://library.example.org/open-movies" \
  -d "instances[0][idnumber]=catalogue-001"
```

Dé a cada recurso su propio `idnumber`: crearlo de nuevo devuelve `created=false` en lugar de duplicarlo.

## Cambiar y eliminar

Use el `cmid` devuelto con `mod_smarturl_update_instances`, que cambia solo los campos enviados, y con `mod_smarturl_delete_instances`, que recibe ID de módulo. `mod_smarturl_get_instances` lista las actividades de los cursos.

`mod_smarturl_save_instances` crea o actualiza hasta 100 elementos en una llamada e informa del error de cada uno.
