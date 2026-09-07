# WordPress

This package offers an optional WordPress settings page integration. With it,
the ZorgNed connection (base URL, mTLS certificates, gemeentecode, Wmo
"regeling" identificatie) can be configured by filling in some fields,
without writing any code.

Nothing about this integration is required to use the package - see
[Without WordPress](#without-wordpress) below.

## Setup

This integration requires the [CMB2 plugin](https://github.com/CMB2/CMB2).
Make sure you install it before you continue.

After installation, two providers have to be registered. The
`SettingsProvider` class adds the settings page to WordPress. The
`ClientProvider` builds the configured client from those settings.

It is recommended to register both providers on the `plugins_loaded` hook:

```php
use OWC\Api\ZorgNed\WordPress\ClientProvider;
use OWC\Api\ZorgNed\WordPress\SettingsProvider;

add_action('plugins_loaded', function () {
    (new SettingsProvider())->register();
    (new ClientProvider())->register();
});
```

After this, you'll be able to access the settings page. It's located in the
submenu of 'Settings' and is called 'ZorgNed instellingen'.

`ClientProvider` builds the client on the `init` hook, so it can be resolved
anywhere after that point:

```php
use function OWC\Api\ZorgNed\zorgnedApiClient;

$client = zorgnedApiClient();

if (null === $client) {
    // Not configured yet: no base URL filled in on the settings page.
    return;
}

$aanvragen = $client->aanvragen()->forPerson($request);
```

`zorgnedApiClient()` throws when `ClientProvider` was never registered -
that's a setup mistake, not a configuration one.

Other settings fields are readable through `zorgnedSetting()`:

```php
use function OWC\Api\ZorgNed\zorgnedSetting;

$gemeentecode = (string) zorgnedSetting('zorgned-gemeentecode');
```

## Without WordPress

None of the code above is required to use this package.
`OWC\Api\ZorgNed\Client\ClientFactory::make()` builds a client using a plain,
dependency-free `CurlRequestClient` by default - no WordPress function is
called:

```php
use OWC\Api\ZorgNed\Credentials;
use OWC\Api\ZorgNed\Client\ClientFactory;

$client = ClientFactory::make(new Credentials(), 'https://tenant.zorgned.nl/webservices/api');
```

Pass your own `OWC\Api\ZorgNed\Http\RequestClientInterface` implementation as
the third argument to use a different HTTP transport instead (Guzzle, for
example - or WordPress's own `WordPressRequestClient`, which is what
`WordPress\ClientProvider` does internally).
