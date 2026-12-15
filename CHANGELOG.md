# Changelog

## [v0.1.0] - 2026-12-15

-   Added: Client for the ZorgNed InkijkAPI, authenticated via mTLS (client certificate, private key and optional CA certificate).
-   Added: `aanvragen()` endpoint to retrieve the aanvragen of a person.
-   Added: `documenten()` endpoint to list the documents of a person and retrieve a single document.
-   Added: `codelijsten()` endpoint, including a `regelingen()` shortcut.
-   Added: Typed errors for 400, 401, 403, 404 and 5xx responses.
-   Added: Unknown enum values keep their raw code and can be reported through `EnumValue::onUnknownValue()`.
-   Added: An 8-digit burgerservicenummer is padded to 9 digits, and the gemeentecode is validated as a 4-digit CBS code.
-   Added: Dependency-free cURL transport by default; a custom `RequestClientInterface` can be passed to `ClientFactory::make()`.
-   Added: Optional WordPress settings page (requires CMB2) with `zorgnedApiClient()` and `zorgnedSetting()` helpers.
