<?php

use OWC\Api\ZorgNed\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

/*
|--------------------------------------------------------------------------
| WordPress function stubs
|--------------------------------------------------------------------------
|
| Minimal stand-ins so the OWC\Api\ZorgNed\WordPress\* classes can be unit
| tested without booting WordPress. Options are kept in a plain in-memory
| array; tests write to it directly through $GLOBALS['__owc_zorgned_options'].
|
*/

if (! function_exists('get_option')) {
    function get_option(string $key, mixed $default = false): mixed
    {
        return $GLOBALS['__owc_zorgned_options'][$key] ?? $default;
    }
}

if (! function_exists('add_action')) {
    function add_action(string $hook, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
    {
        return true;
    }
}
