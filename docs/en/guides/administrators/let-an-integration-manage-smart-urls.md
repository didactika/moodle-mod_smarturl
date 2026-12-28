---
title: Let an integration manage Smart URLs
summary: Give an external system a token to create and change Smart URLs through web services.
order: 50
---

This page is for site administrators.

The account of the integration needs `mod/smarturl:manageexternal` and `webservice/rest:use`, plus the capabilities each function asks for. See [Permissions](page:reference/permissions).

1. In **Site administration > General > Advanced features**, turn **Enable web services** on.
2. In **Site administration > Server > Web services > Manage protocols**, enable **REST**.
3. In **Site administration > Server > Web services > External services**, select **Authorised users** (1) of **Smart URL External API** and add the account.

![The list of external services with the Authorised users link of Smart URL External API marked as 1](asset:en/service.png)

4. In **Site administration > Server > Web services > Manage tokens**, create a token. Choose the **User** (1) and the **Service** (2) **Smart URL External API**, then select **Save changes** (3).

![The Create token form with the user (1), the service (2) and Save changes (3)](asset:en/token.png)

Keep the token secret. Then follow [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).
