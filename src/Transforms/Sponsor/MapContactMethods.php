<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Sponsor;

/**
 * Maps the ACF "contact_method" select values to ContactPoint property names.
 */
final class MapContactMethods
{
    public const PROPERTY = 'sponsor:preferredContactMethod';

    private const METHODS = [
        'mail'  => 'email',
        'phone' => 'telephone',
    ];

    /**
     * @param mixed $value Raw ACF value, e.g. ["mail", "phone"], "mail", false or null.
     * @return string[]|null Unique ContactPoint property names in source order, or null when none are known.
     */
    public static function fromValue(mixed $value): ?array
    {
        $methods = [];
        foreach (is_array($value) ? $value : [$value] as $item) {
            $key = is_array($item) ? ($item['value'] ?? null) : $item;
            if (!is_string($key) || !isset(self::METHODS[$key])) {
                continue;
            }

            if (!in_array(self::METHODS[$key], $methods, true)) {
                $methods[] = self::METHODS[$key];
            }
        }

        return $methods ?: null;
    }
}
