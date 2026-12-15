# ZorgNed API

PHP implementation of the ZorgNed InkijkAPI, with an optional WordPress
integration.

## Requirements

- PHP 8.1+
- A ZorgNed client certificate and private key (ZorgNed authenticates via mTLS)
- Optional: the [CMB2 plugin](https://github.com/CMB2/CMB2) for the WordPress settings page

## Installation

```bash
composer require owc/zorgned-api
```

## Usage

```php
use OWC\Api\ZorgNed\Client\ClientFactory;
use OWC\Api\ZorgNed\Credentials;
use OWC\Api\ZorgNed\Request\AanvragenRequest;

$credentials = (new Credentials())
    ->setPublicCertificate('/path/to/client.crt')
    ->setPrivateCertificate('/path/to/client.key')
    ->setCaCertificate('/path/to/ca.crt'); // optional

$client = ClientFactory::make($credentials, 'https://tenant.zorgned.nl/webservices/api');

$aanvragen = $client->aanvragen()->forPerson(
    new AanvragenRequest('123456789', '0363')
);
```

By default the client uses a dependency-free cURL transport, so no WordPress
function is called. Pass your own `OWC\Api\ZorgNed\Http\RequestClientInterface`
implementation as the third argument to `ClientFactory::make()` to use a
different HTTP transport (Guzzle, for example).

Available endpoints:

| Endpoint                 | Methods                 |
| ------------------------ | ----------------------- |
| `$client->aanvragen()`   | `forPerson()`           |
| `$client->documenten()`  | `forPerson()`, `get()`  |
| `$client->codelijsten()` | `get()`, `regelingen()` |

## WordPress

The package includes an optional settings page that lets you configure the
connection (base URL, certificates, gemeentecode, regeling) in the WordPress
admin, without writing any code. See [docs/wordpress.md](docs/wordpress.md)
for setup and usage.

## Development

```bash
composer test      # run the Pest test suite
composer phpcs     # check coding standards
```

## License

[EUPL-1.2](https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12)
