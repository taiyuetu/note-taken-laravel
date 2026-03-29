<?php

namespace App\Support;

class RichTextSanitizer
{
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $allowedTags = [
            'p', 'br', 'strong', 'em', 'u', 's', 'blockquote',
            'pre', 'code', 'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'a', 'span', 'div', 'img',
        ];

        $allowedAttrs = [
            'a' => ['href', 'title', 'target', 'rel'],
            'img' => ['src', 'alt'],
            'pre' => ['class'],
            'code' => ['class'],
            'span' => ['class'],
            'p' => ['class'],
            'div' => ['class'],
            'h1' => ['class'],
            'h2' => ['class'],
            'h3' => ['class'],
            'h4' => ['class'],
            'h5' => ['class'],
            'h6' => ['class'],
        ];

        $dom = new \DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $dom->loadHTML('<!DOCTYPE html><html><body>' . $html . '</body></html>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $body = $dom->getElementsByTagName('body')->item(0);
        if (!$body) {
            return '';
        }

        $children = [];
        foreach ($body->childNodes as $child) {
            $children[] = $child;
        }
        foreach ($children as $child) {
            self::sanitizeNode($child, $allowedTags, $allowedAttrs);
        }

        $clean = '';
        foreach ($body->childNodes as $child) {
            $clean .= $dom->saveHTML($child);
        }

        return $clean;
    }

    private static function sanitizeNode(\DOMNode $node, array $allowedTags, array $allowedAttrs): void
    {
        if ($node->hasChildNodes()) {
            $children = [];
            foreach ($node->childNodes as $child) {
                $children[] = $child;
            }
            foreach ($children as $child) {
                self::sanitizeNode($child, $allowedTags, $allowedAttrs);
            }
        }

        if ($node->nodeType !== XML_ELEMENT_NODE) {
            return;
        }

        $tag = strtolower($node->nodeName);
        if (!in_array($tag, $allowedTags, true)) {
            self::unwrapNode($node);
            return;
        }

        $allowed = $allowedAttrs[$tag] ?? [];
        if ($node->hasAttributes()) {
            $attrs = [];
            foreach ($node->attributes as $attr) {
                $attrs[] = $attr->nodeName;
            }
            foreach ($attrs as $attrName) {
                if (!in_array($attrName, $allowed, true)) {
                    $node->removeAttribute($attrName);
                }
            }
        }

        if ($tag === 'a' && $node->hasAttribute('href')) {
            $href = $node->getAttribute('href');
            if (!self::isSafeUrl($href, false)) {
                $node->removeAttribute('href');
            } else {
                $target = $node->getAttribute('target');
                if ($target === '_blank') {
                    $node->setAttribute('rel', 'noopener noreferrer');
                }
            }
        }

        if ($tag === 'img' && $node->hasAttribute('src')) {
            $src = $node->getAttribute('src');
            if (!self::isSafeUrl($src, true)) {
                $node->removeAttribute('src');
            }
        }
    }

    private static function unwrapNode(\DOMNode $node): void
    {
        $parent = $node->parentNode;
        if (!$parent) {
            return;
        }
        while ($node->firstChild) {
            $parent->insertBefore($node->firstChild, $node);
        }
        $parent->removeChild($node);
    }

    private static function isSafeUrl(string $url, bool $allowImageData): bool
    {
        $url = trim($url);
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '#') || str_starts_with($url, '/') || str_starts_with($url, './') || str_starts_with($url, '../')) {
            return true;
        }

        $lower = strtolower($url);
        if (str_starts_with($lower, 'http://') || str_starts_with($lower, 'https://') || str_starts_with($lower, 'mailto:')) {
            return true;
        }

        if ($allowImageData && str_starts_with($lower, 'data:image/')) {
            return true;
        }

        return false;
    }
}
