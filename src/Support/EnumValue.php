<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Support;

use BackedEnum;
use Closure;

/**
 * Maps an API value onto a backed enum. A value that is not part of the enum (e.g. a
 * value added in a newer ZorgNed API version) results in null, but is reported instead
 * of silently ignored: by default as an E_USER_NOTICE, or through a handler registered
 * with onUnknownValue() so an application can route it to its own logger.
 */
final class EnumValue
{
    private static ?Closure $unknownValueHandler = null;

    /**
     * @param (callable(string $message, string $field, string $value): void)|null $handler
     */
    public static function onUnknownValue(?callable $handler): void
    {
        self::$unknownValueHandler = null === $handler ? null : Closure::fromCallable($handler);
    }

    /**
     * @template T of BackedEnum
     *
     * @param class-string<T> $enum
     *
     * @return T|null
     */
    public static function tryFrom(string $enum, mixed $value, string $field): ?BackedEnum
    {
        if (null === $value || '' === $value) {
            return null;
        }

        $case = $enum::tryFrom((string) $value);

        if (null === $case) {
            self::reportUnknownValue($field, (string) $value);
        }

        return $case;
    }

    /**
     * The raw API value as a string, so it can still be shown when it is not a known enum case.
     */
    public static function code(mixed $value): ?string
    {
        if (null === $value || '' === $value) {
            return null;
        }

        return (string) $value;
    }

    private static function reportUnknownValue(string $field, string $value): void
    {
        $message = sprintf('Unknown ZorgNed value "%s" for "%s", the value is ignored.', $value, $field);

        if (null !== self::$unknownValueHandler) {
            (self::$unknownValueHandler)($message, $field, $value);

            return;
        }

        trigger_error($message, E_USER_NOTICE);
    }
}
