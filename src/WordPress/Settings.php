<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\WordPress;

class Settings
{
    public static function get(string $key): mixed
    {
        $options = (array) get_option(SettingsProvider::OPTION_KEY, []);

        return $options[$key] ?? '';
    }
}
