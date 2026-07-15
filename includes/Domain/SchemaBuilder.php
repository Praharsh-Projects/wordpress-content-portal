<?php

declare(strict_types=1);

namespace ContentPortal\Domain;

use InvalidArgumentException;

final class SchemaBuilder
{
    /**
     * @return array<string, string>
     */
    public static function collectionPage(string $url, string $name, string $description): array
    {
        $canonicalUrl = filter_var($url, FILTER_VALIDATE_URL);

        if ($canonicalUrl === false) {
            throw new InvalidArgumentException('A valid absolute URL is required for structured data.');
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            '@id' => $canonicalUrl,
            'url' => $canonicalUrl,
            'name' => trim($name),
            'description' => trim($description),
        ];
    }
}
