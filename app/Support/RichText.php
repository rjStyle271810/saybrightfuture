<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Str;

class RichText
{
    public static function render(?string $text): string
    {
        $text ??= '';
        if (!preg_match('/^\s*</', $text)) {
            $text = Str::markdown($text, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
        }

        $document = new DOMDocument();
        $document->loadHTML('<?xml encoding="UTF-8"><html><body>'.$text.'</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $body = $document->getElementsByTagName('body')->item(0);
        if (!$body) {
            return '';
        }
        $elements = (new DOMXPath($document))->query('.//*', $body);
        $allowed = ['p', 'div', 'br', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'strong', 'b', 'em', 'i', 'u', 's',
            'blockquote', 'ul', 'ol', 'li', 'a', 'img', 'hr', 'pre', 'code', 'table', 'thead',
            'tbody', 'tr', 'th', 'td'];

        foreach ($elements as $element) {
            if (in_array($element->tagName, ['script', 'style', 'iframe', 'object', 'svg', 'math', 'template'], true)) {
                $element->parentNode?->removeChild($element);
                continue;
            }
            if (!in_array($element->tagName, $allowed, true)) {
                $parent = $element->parentNode;
                if ($parent) {
                    while ($element->firstChild) {
                        $parent->insertBefore($element->firstChild, $element);
                    }
                    $parent->removeChild($element);
                }
                continue;
            }
            self::cleanAttributes($element);
        }

        $html = '';
        foreach ($body->childNodes as $child) {
            $html .= $document->saveHTML($child);
        }

        return $html;
    }

    private static function cleanAttributes(DOMElement $element): void
    {
        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = $attribute->name;
            $value = $attribute->value;
            $allowed = match (true) {
                $name === 'style' => preg_match('/^text-align:\s*(left|right|center|justify);?$/i', $value),
                $name === 'href' && $element->tagName === 'a' => self::safeUrl($value, true),
                $name === 'src' && $element->tagName === 'img' => self::safeUrl($value, false),
                $name === 'alt' && $element->tagName === 'img' => true,
                default => false,
            };
            if (!$allowed) {
                $element->removeAttributeNode($attribute);
            }
        }
    }

    private static function safeUrl(string $value, bool $isLink): bool
    {
        if (preg_match('~[\x00-\x20\x5c]~', $value)) {
            return false;
        }

        return preg_match('~^https?://[^/]+~i', $value)
            || preg_match('~^/(?!/)~', $value)
            || ($isLink && (str_starts_with($value, '#') || preg_match('~^(?:mailto:|tel:)~i', $value)));
    }
}
