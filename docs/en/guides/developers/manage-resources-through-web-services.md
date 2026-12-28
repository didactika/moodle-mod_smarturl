---
title: Manage resources through web services
summary: Create, find, update and delete Smart URLs from another system.
order: 10
---

This page is for developers of integrations. You need a token of **Smart URL External API**: see [Let an integration manage Smart URLs](page:guides/administrators/let-an-integration-manage-smart-urls). The parameters are in [Web services](page:reference/web-services).

## Create

```bash
curl "https://moodle.example.org/webservice/rest/server.php" \
  -d "wstoken=TOKEN" -d "moodlewsrestformat=json" \
  -d "wsfunction=mod_smarturl_create_instances" \
  -d "instances[0][courseid]=42" -d "instances[0][section]=1" \
  -d "instances[0][name]=Open movies" \
  --data-urlencode "instances[0][externalurl]=https://library.example.org/open-movies" \
  -d "instances[0][idnumber]=catalogue-001"
```

Give each resource your own `idnumber`: creating it again returns `created=false` instead of a duplicate.

## Change and delete

Use the returned `cmid` with `mod_smarturl_update_instances`, which changes only the fields you send, and `mod_smarturl_delete_instances`, which takes course module IDs. `mod_smarturl_get_instances` lists the activities of courses.

`mod_smarturl_save_instances` creates or updates up to 100 items in one call and reports the error of each item.
