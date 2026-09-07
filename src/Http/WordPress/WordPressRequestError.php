<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\WordPress;

use WP_Error;
use OWC\Api\ZorgNed\Http\RequestError;

class WordPressRequestError extends RequestError
{
    public static function fromWpError(WP_Error $error): self
    {
        return new self($error->get_error_message());
    }
}
