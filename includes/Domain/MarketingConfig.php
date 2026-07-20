<?php

declare(strict_types=1);

namespace ContentPortal\Domain;

final class MarketingConfig
{
    public static function gtmId(string $value): string
    {
        $normalized = strtoupper(trim($value));

        return preg_match('/^GTM-[A-Z0-9]{4,}$/', $normalized) === 1
            ? $normalized
            : '';
    }

    public static function formEmbedUrl(string $value): string
    {
        $normalized = trim($value);
        if ($normalized === '' || filter_var($normalized, FILTER_VALIDATE_URL) === false) {
            return '';
        }

        $parts = parse_url($normalized);
        if (!is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])) {
            return '';
        }

        return $normalized;
    }
}
