<?php

namespace App\Support;

class LinkField
{
    public static function format(mixed $value, ?string $fallbackLabel = null, ?string $fallbackUrl = null): ?array
    {
        $label = is_array($value) ? ($value['title'] ?? null) : null;
        $url = is_array($value) ? ($value['url'] ?? null) : null;
        $target = is_array($value) ? ($value['target'] ?? null) : null;
        $label = is_string($label) && trim($label) !== '' ? trim($label) : $fallbackLabel;
        $url = self::href(is_string($url) && trim($url) !== '' ? trim($url) : $fallbackUrl);
        $target = in_array($target, ['_blank', '_self'], true) ? $target : null;

        return filled($label) && $url !== null ? ['title' => $label, 'url' => $url, 'target' => $target] : null;
    }

    private static function href(?string $url): ?string
    {
        if ($url === null || preg_match('~[\x00-\x20\x5c]~', $url)) {
            return null;
        }

        if (preg_match('~^https?://[^/]+~i', $url)) {
            return $url;
        }

        if (preg_match('~^/(?!/)~', $url)) {
            return url($url);
        }

        if (preg_match('~^#[A-Za-z0-9_-]+$~', $url) || preg_match('~^(?:mailto:[^\s]+|tel:[+\d(). -]+)$~i', $url)) {
            return $url;
        }

        return null;
    }
}
