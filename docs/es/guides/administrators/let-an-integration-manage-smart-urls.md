---
title: Permitir que una integración gestione Smart URL
summary: Dé a un sistema externo una ficha para crear y cambiar Smart URL mediante servicios web.
order: 50
---

Esta página es para administradores del sitio.

La cuenta de la integración necesita `mod/smarturl:manageexternal` y `webservice/rest:use`, además de las capacidades que pida cada función. Consulte [Permisos](page:reference/permissions).

1. En **Administración del sitio > General > Opciones avanzadas**, active **Habilitar servicios web**.
2. En **Administración del sitio > Servidor > Servicios Web > Administrar protocolos**, habilite **REST**.
3. En **Administración del sitio > Servidor > Servicios Web > Servicios externos**, pulse **Usuarios autorizados** (1) en **Smart URL External API** y añada la cuenta.

![La lista de servicios externos con el enlace Usuarios autorizados de Smart URL External API marcado como 1](asset:es/service.png)

4. En **Administración del sitio > Servidor > Servicios Web > Administrar fichas (tokens)**, cree una ficha. Elija el **Usuario** (1) y el **Servicio** (2) **Smart URL External API**, y pulse **Guardar cambios** (3).

![El formulario de creación de ficha con el usuario (1), el servicio (2) y Guardar cambios (3)](asset:es/token.png)

Guarde la ficha en secreto. Después siga [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).
