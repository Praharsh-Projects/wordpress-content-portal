<?php

declare(strict_types=1);

namespace ContentPortal\Domain;

final class ResourceFilter
{
    private const MAX_PER_PAGE = 24;
    private const MAX_PAGE = 100;
    private const MAX_SEARCH_LENGTH = 80;

    /**
     * @param array<string, mixed> $input
     * @return array{topic: string, search: string, page: int, per_page: int}
     */
    public static function fromArray(array $input): array
    {
        return [
            'topic' => self::slug((string) ($input['topic'] ?? '')),
            'search' => self::search((string) ($input['search'] ?? '')),
            'page' => self::integer($input['page'] ?? 1, 1, self::MAX_PAGE),
            'per_page' => self::integer($input['per_page'] ?? 9, 1, self::MAX_PER_PAGE),
        ];
    }

    private static function slug(string $value): string
    {
        $normalized = strtolower(trim($value));
        $normalized = preg_replace('/[^a-z0-9]+/', '-', $normalized) ?? '';

        return trim($normalized, '-');
    }

    private static function search(string $value): string
    {
        $normalized = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $value) ?? '';
        $normalized = trim(preg_replace('/\s+/', ' ', $normalized) ?? '');

        return substr($normalized, 0, self::MAX_SEARCH_LENGTH);
    }

    private static function integer(mixed $value, int $minimum, int $maximum): int
    {
        $parsed = filter_var($value, FILTER_VALIDATE_INT);

        if ($parsed === false) {
            return $minimum;
        }

        return min(max((int) $parsed, $minimum), $maximum);
    }
}
